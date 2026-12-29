<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * Textes du site et coordonnées, modifiables sans toucher au code.
 */
class SettingController extends Controller
{
    /** Coordonnées modifiables (elles remplacent celles du fichier .env). */
    private const CONTACT = [
        'contact_whatsapp' => ['label' => 'Numéro WhatsApp', 'aide' => 'Format international, sans + ni espaces : 221770000000'],
        'contact_telephone' => ['label' => 'Téléphone affiché', 'aide' => 'Tel qu\'il s\'affiche sur le site : +221 77 000 00 00'],
        'contact_email' => ['label' => 'E-mail', 'aide' => ''],
        'contact_adresse' => ['label' => 'Adresse ou zone', 'aide' => ''],
        'contact_horaires' => ['label' => 'Horaires', 'aide' => ''],
    ];

    public function edit()
    {
        return view('admin.settings', [
            'groupes' => collect(config('ahma.textes'))->groupBy('groupe', true),
            'contact' => self::CONTACT,
            'valeurs' => Setting::tous(),
        ]);
    }

    public function update(Request $request)
    {
        $cles = array_merge(array_keys(config('ahma.textes')), array_keys(self::CONTACT));

        $data = $request->validate([
            'textes' => ['array'],
            'textes.*' => ['nullable', 'string', 'max:400'],
            'textes.contact_whatsapp' => ['nullable', 'regex:/^[0-9]{9,15}$/'],
            'textes.contact_email' => ['nullable', 'email'],
        ]);

        foreach ($cles as $cle) {
            $valeur = trim((string) ($data['textes'][$cle] ?? ''));
            $defaut = (string) (config('ahma.textes')[$cle]['defaut'] ?? '');

            // Champ vide ou identique au texte d'origine : on revient au texte par défaut.
            if ($valeur === '' || str_replace("\r\n", "\n", $valeur) === $defaut) {
                Setting::where('key', $cle)->delete();
            } else {
                Setting::updateOrCreate(['key' => $cle], ['value' => str_replace("\r\n", "\n", $valeur)]);
            }
        }

        Setting::oublier();

        return back()->with('succes', 'Textes enregistrés. Ils sont en ligne tout de suite.');
    }
}
