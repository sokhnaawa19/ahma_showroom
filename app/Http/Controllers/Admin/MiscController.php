<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Seller;
use Illuminate\Http\Request;

/**
 * Messages reçus et liste des vendeurs/livreurs (page « Vérifier mon vendeur »).
 */
class MiscController extends Controller
{
    public function messages()
    {
        return view('admin.messages', ['messages' => ContactMessage::latest()->paginate(30)]);
    }

    public function toggleMessage(ContactMessage $message)
    {
        $message->update(['handled' => ! $message->handled]);

        return back();
    }

    public function sellers()
    {
        return view('admin.sellers', ['sellers' => Seller::orderBy('code')->paginate(30)]);
    }

    public function storeSeller(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9-]+$/', 'unique:sellers,code'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:80'],
        ]);

        $data['code'] = strtoupper($data['code']);
        Seller::create($data);

        return back()->with('succes', 'Vendeur ajouté.');
    }

    public function toggleSeller(Seller $seller)
    {
        $seller->update(['active' => ! $seller->active]);

        return back();
    }

    public function destroySeller(Seller $seller)
    {
        $seller->delete();

        return back()->with('succes', 'Vendeur supprimé.');
    }
}
