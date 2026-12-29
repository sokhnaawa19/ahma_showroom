<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Paiement en ligne par Wave Checkout ou PayTech.
 *
 * IMPORTANT : ces deux connexions ont été écrites d'après la documentation
 * des prestataires et n'ont pas pu être essayées avec de vrais identifiants.
 * Testez-les en mode essai avant d'encaisser de vrais clients.
 */
class PaymentGateway
{
    public static function passerelle(): string
    {
        $choix = (string) config('ahma.paiement.passerelle');

        return match (true) {
            $choix === 'wave' && config('ahma.paiement.wave.cle') => 'wave',
            $choix === 'paytech' && config('ahma.paiement.paytech.cle') => 'paytech',
            default => 'manuel',
        };
    }

    /** Peut-on payer en ligne avec ce moyen de paiement ? */
    public static function enLigne(?string $moyen = null): bool
    {
        return match (self::passerelle()) {
            'wave' => $moyen === null || $moyen === 'wave',
            'paytech' => $moyen === null || in_array($moyen, ['wave', 'orange_money'], true),
            default => false,
        };
    }

    /**
     * Prépare un paiement et renvoie l'adresse où envoyer le client, ou null en cas d'échec.
     */
    public static function demarrer(Order $order, int $montant): ?string
    {
        $payment = $order->payments()->create([
            'reference' => 'PAY-'.Str::upper(Str::random(12)),
            'provider' => self::passerelle(),
            'amount' => $montant,
            'status' => 'en_attente',
        ]);

        try {
            return match ($payment->provider) {
                'wave' => self::demarrerWave($payment),
                'paytech' => self::demarrerPaytech($payment),
                default => null,
            };
        } catch (Throwable $e) {
            report($e);
            $payment->update(['status' => 'echoue']);

            return null;
        }
    }

    private static function demarrerWave(Payment $payment): ?string
    {
        $reponse = Http::withToken(config('ahma.paiement.wave.cle'))->timeout(15)
            ->post('https://api.wave.com/v1/checkout/sessions', [
                'amount' => (string) $payment->amount,
                'currency' => 'XOF',
                'client_reference' => $payment->reference,
                'success_url' => route('payment.return', $payment),
                'error_url' => route('payment.return', $payment),
            ])->throw()->json();

        $payment->update(['provider_id' => $reponse['id'] ?? null]);

        return $reponse['wave_launch_url'] ?? null;
    }

    private static function demarrerPaytech(Payment $payment): ?string
    {
        $paytech = config('ahma.paiement.paytech');

        $reponse = Http::asForm()->timeout(15)
            ->withHeaders(['API_KEY' => $paytech['cle'], 'API_SECRET' => $paytech['secret']])
            ->post('https://paytech.sn/api/payment/request-payment', [
                'item_name' => 'Commande '.$payment->order->reference,
                'item_price' => $payment->amount,
                'currency' => 'XOF',
                'ref_command' => $payment->reference,
                'command_name' => 'Ahma Showroom — commande '.$payment->order->reference,
                'env' => $paytech['env'],
                'ipn_url' => route('payment.notify', 'paytech'),
                'success_url' => route('payment.return', $payment),
                'cancel_url' => route('payment.return', $payment),
            ])->throw()->json();

        $payment->update(['provider_id' => $reponse['token'] ?? null]);

        return (int) ($reponse['success'] ?? 0) === 1 ? ($reponse['redirect_url'] ?? null) : null;
    }

    /**
     * Wave : on redemande à Wave l'état réel du paiement (au retour du client et à la notification).
     */
    public static function verifierWave(Payment $payment): void
    {
        if ($payment->status === 'paye' || $payment->provider !== 'wave' || ! $payment->provider_id) {
            return;
        }

        try {
            $session = Http::withToken(config('ahma.paiement.wave.cle'))->timeout(15)
                ->get('https://api.wave.com/v1/checkout/sessions/'.$payment->provider_id)->throw()->json();

            if (($session['payment_status'] ?? '') === 'succeeded' && (int) ($session['amount'] ?? 0) === $payment->amount) {
                self::valider($payment);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Notification envoyée par le prestataire (webhook). Renvoie true si elle est authentique et traitée. */
    public static function notification(string $prestataire, Request $request): bool
    {
        if ($prestataire === 'wave') {
            $secret = (string) config('ahma.paiement.wave.secret_webhook');

            if ($secret !== '' && ! self::signatureWaveValide($request, $secret)) {
                return false;
            }

            $payment = Payment::where('reference', (string) $request->input('data.client_reference'))->first();

            if ($payment) {
                self::verifierWave($payment); // on ne croit jamais la notification seule
            }

            return true;
        }

        if ($prestataire === 'paytech') {
            $paytech = config('ahma.paiement.paytech');

            $authentique = $paytech['cle'] && $paytech['secret']
                && hash_equals(hash('sha256', $paytech['cle']), (string) $request->input('api_key_sha256'))
                && hash_equals(hash('sha256', $paytech['secret']), (string) $request->input('api_secret_sha256'));

            if (! $authentique) {
                return false;
            }

            $payment = Payment::where('reference', (string) $request->input('ref_command'))->where('provider', 'paytech')->first();

            if ($payment && $request->input('type_event') === 'sale_complete' && (int) $request->input('item_price') === $payment->amount) {
                self::valider($payment);
            }

            return true;
        }

        return false;
    }

    private static function signatureWaveValide(Request $request, string $secret): bool
    {
        // En-tête « Wave-Signature: t=<horodatage>,v1=<signature> »
        $parties = [];
        foreach (explode(',', (string) $request->header('Wave-Signature')) as $partie) {
            [$cle, $valeur] = array_pad(explode('=', trim($partie), 2), 2, '');
            $parties[$cle][] = $valeur;
        }

        $horodatage = $parties['t'][0] ?? '';

        // Une notification vieille de plus de 5 minutes est refusée (protection contre le rejeu).
        if (abs(time() - (int) $horodatage) > 300) {
            return false;
        }

        $attendue = hash_hmac('sha256', $horodatage.$request->getContent(), $secret);

        foreach ($parties['v1'] ?? [] as $signature) {
            if (hash_equals($attendue, $signature)) {
                return true;
            }
        }

        return false;
    }

    /** Enregistre un paiement réussi, une seule fois, et met la commande à jour. */
    public static function valider(Payment $payment): void
    {
        $nouveau = DB::transaction(function () use ($payment) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if (! $payment || $payment->status === 'paye') {
                return null;
            }

            $payment->update(['status' => 'paye', 'paid_at' => now()]);

            $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
            $order->amount_paid = min($order->total, $order->amount_paid + $payment->amount);
            if ($order->status === 'nouvelle') {
                $order->status = 'confirmee';
            }
            $order->save();

            return $payment;
        });

        if ($nouveau) {
            Notifier::paiementRecu($nouveau->load('order'));
        }
    }
}
