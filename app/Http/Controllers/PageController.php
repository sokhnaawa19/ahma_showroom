<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Seller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function epargne()
    {
        return view('pages.epargne');
    }

    public function aide()
    {
        return view('pages.aide');
    }

    public function mentions()
    {
        return view('pages.mentions');
    }

    public function cgv()
    {
        return view('pages.cgv');
    }

    public function confidentialite()
    {
        return view('pages.confidentialite');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function envoyer(Request $request)
    {
        // Champ piège : invisible pour les visiteurs, rempli seulement par les robots.
        if ($request->filled('site_web')) {
            return redirect()->route('contact')->with('succes', 'Merci, votre message a bien été envoyé.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\s().-]{9,25}$/'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')->with('succes', 'Merci, votre message a bien été envoyé. Nous vous rappelons rapidement.');
    }

    public function vendeur(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code')));

        return view('pages.vendeur', [
            'code' => $code,
            'seller' => $code !== '' ? Seller::where('code', $code)->where('active', true)->first() : null,
        ]);
    }
}
