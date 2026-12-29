<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Facture (ou bon de commande tant que tout n'est pas payé).
     * Accessible au client qui vient de commander, au titulaire du compte, à l'administrateur,
     * ou par le lien personnel envoyé par e-mail.
     */
    public function __invoke(Request $request, Order $order)
    {
        $user = $request->user();

        abort_unless(
            $request->hasValidSignature()
            || session('derniere_commande') === $order->reference
            || ($user && ($user->is_admin || $order->user_id === $user->id)),
            403
        );

        $order->load('items');
        $logo = public_path('img/logo.png');

        $html = view('orders.facture', [
            'order' => $order,
            'payee' => $order->remaining() === 0,
            'logo' => is_file($logo) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logo)) : null,
        ])->render();

        // PDF si la bibliothèque dompdf est installée (elle l'est avec « composer install ») ;
        // sinon la même page s'affiche, prête à être imprimée ou enregistrée en PDF depuis le navigateur.
        if (class_exists(\Dompdf\Dompdf::class)) {
            $pdf = new \Dompdf\Dompdf(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false]);
            $pdf->loadHtml($html, 'UTF-8');
            $pdf->setPaper('A4');
            $pdf->render();

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="ahma-'.$order->reference.'.pdf"',
            ]);
        }

        return response($html);
    }
}
