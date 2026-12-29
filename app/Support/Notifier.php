<?php

namespace App\Support;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Messages envoyés aux clients (SMS) et à la boutique (e-mail).
 * Une notification qui échoue n'empêche jamais une commande ou un paiement.
 */
class Notifier
{
    public static function commandeRecue(Order $order): void
    {
        self::sms($order->phone, "Ahma : commande {$order->reference} bien reçue. Un conseiller vous contacte pour la confirmer. Suivi : ".route('tracking'));

        self::emailClient($order);

        self::emailBoutique(
            "Nouvelle commande {$order->reference}",
            "Client : {$order->customer_name} ({$order->phone})\n"
            ."Façon d'acheter : {$order->modeLabel()}\n"
            .'Coût total : '.self::montant($order->total)."\n"
            .'À régler pour démarrer : '.self::montant($order->due_now)."\n\n"
            .route('admin.orders.show', $order)
        );
    }

    public static function statutChange(Order $order): void
    {
        self::sms($order->phone, "Ahma : votre commande {$order->reference} est maintenant « {$order->statusLabel()} ». Suivi : ".route('tracking'));
    }

    public static function paiementRecu(Payment $payment): void
    {
        $order = $payment->order;

        self::sms($order->phone, 'Ahma : paiement de '.self::montant($payment->amount)." reçu pour la commande {$order->reference}. Reste à payer : ".self::montant($order->remaining()).'. Merci.');

        self::emailBoutique(
            "Paiement reçu — {$order->reference}",
            self::montant($payment->amount)." reçus de {$order->customer_name} ({$order->phone}).\n\n".route('admin.orders.show', $order)
        );
    }

    public static function retourEnStock(string $phone, \App\Models\Product $product): void
    {
        self::sms($phone, "Ahma : « {$product->name} » est de retour en stock. ".route('products.show', $product));
    }

    public static function panierOublie(\App\Models\User $user): void
    {
        self::sms((string) $user->phone, "Ahma : bonjour {$user->firstName()}, votre panier vous attend. Payez comptant, en épargne-achat ou à votre rythme : ".route('cart.index'));
    }

    public static function echeanceEnRetard(Order $order): void
    {
        self::sms($order->phone, "Ahma : bonjour, il reste ".self::montant($order->lateAmount())." à régler sur votre commande {$order->reference}. Un souci ? Écrivez-nous, on trouve une solution. ".route('tracking'));
    }

    /** Texte d'un message WhatsApp que l'administrateur peut envoyer en un clic. */
    public static function messageWhatsApp(Order $order): string
    {
        return "Bonjour {$order->customer_name}, ici Ahma Showroom. Votre commande {$order->reference} est « {$order->statusLabel()} ».";
    }

    public static function sms(string $phone, string $message): void
    {
        $numero = self::international($phone);

        try {
            if (config('ahma.notifications.sms') === 'twilio' && config('ahma.notifications.twilio.sid')) {
                $twilio = config('ahma.notifications.twilio');

                Http::asForm()->timeout(10)
                    ->withBasicAuth($twilio['sid'], $twilio['token'])
                    ->post("https://api.twilio.com/2010-04-01/Accounts/{$twilio['sid']}/Messages.json", [
                        'From' => $twilio['expediteur'],
                        'To' => $numero,
                        'Body' => $message,
                    ])->throw();

                return;
            }

            Log::info("SMS (non envoyé, mode essai) à {$numero} : {$message}");
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** E-mail de confirmation envoyé au client, aux couleurs du site (si une adresse a été donnée). */
    public static function emailClient(Order $order): void
    {
        if (! $order->email) {
            return;
        }

        try {
            Mail::send('emails.commande', ['order' => $order->loadMissing('items'), 'facture' => self::lienFacture($order)],
                fn ($message) => $message->to($order->email)->subject("Votre commande {$order->reference} — Ahma Showroom"));
        } catch (Throwable $e) {
            report($e);
        }
    }

    /** Lien personnel vers la facture, valable 60 jours, utilisable sans se connecter. */
    public static function lienFacture(Order $order): string
    {
        return \Illuminate\Support\Facades\URL::temporarySignedRoute('invoice', now()->addDays(60), $order);
    }

    private static function emailBoutique(string $sujet, string $texte): void
    {
        $adresse = config('ahma.notifications.email_commandes');

        if (! $adresse) {
            return;
        }

        try {
            Mail::raw($texte, fn ($message) => $message->to($adresse)->subject($sujet));
        } catch (Throwable $e) {
            report($e);
        }
    }

    private static function international(string $phone): string
    {
        $chiffres = preg_replace('/\D+/', '', $phone);

        return '+'.(strlen($chiffres) === 9 ? '221'.$chiffres : $chiffres);
    }

    private static function montant(int $valeur): string
    {
        return number_format($valeur, 0, ',', ' ').' FCFA';
    }
}
