<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Support\PaymentGateway;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /** Le client lance un paiement en ligne (apport, versement d'épargne ou échéance). */
    public function start(Request $request, Order $order)
    {
        abort_unless(PaymentGateway::enLigne() && $order->status !== 'annulee' && $order->remaining() > 0, 404);

        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:100', 'max:'.$order->remaining()],
        ]);

        $url = PaymentGateway::demarrer($order, (int) $data['amount']);

        if (! $url) {
            return back()->with('erreur', 'Le paiement en ligne est indisponible pour le moment. Réessayez dans quelques minutes ou écrivez-nous sur WhatsApp.');
        }

        return redirect()->away($url);
    }

    /** Page affichée au retour du prestataire de paiement. */
    public function back(Payment $payment)
    {
        PaymentGateway::verifierWave($payment);

        return view('orders.payment', ['payment' => $payment->fresh()->load('order')]);
    }

    /** Appel automatique du prestataire quand un paiement aboutit. */
    public function notify(Request $request, string $prestataire)
    {
        return PaymentGateway::notification($prestataire, $request)
            ? response('OK')
            : response('Refusé', 403);
    }
}
