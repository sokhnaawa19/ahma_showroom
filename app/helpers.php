<?php

if (! function_exists('fcfa')) {
    /** Affiche un montant : 285000 → « 285 000 FCFA ». */
    function fcfa(int|float|null $montant, bool $unite = true): string
    {
        return number_format((float) $montant, 0, ',', "\u{202F}").($unite ? "\u{00A0}FCFA" : '');
    }
}

if (! function_exists('wa_lien')) {
    /** Lien WhatsApp vers la boutique, avec un message pré-rempli facultatif. */
    function wa_lien(string $message = ''): string
    {
        $numero = preg_replace('/\D+/', '', (string) config('ahma.contact.whatsapp'));

        return 'https://wa.me/'.$numero.($message !== '' ? '?text='.rawurlencode($message) : '');
    }
}

if (! function_exists('icone')) {
    /** Petite icône SVG au trait (aucune image à télécharger). */
    function icone(string $nom, int $taille = 24, string $classe = ''): string
    {
        $traits = [
            'telephone' => '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
            'tv' => '<rect x="2.5" y="4.5" width="19" height="12.5" rx="2"/><path d="M8 20.5h8M12 17v3.5"/>',
            'froid' => '<rect x="6" y="2.5" width="12" height="19" rx="2"/><path d="M6 9.5h12M9 5.5v1.5M9 12.5v3"/>',
            'clim' => '<rect x="2.5" y="5" width="19" height="8" rx="2"/><path d="M6 9.5h9M7 16.5c0 1.5-1 2-1 3.5M12 16.5v3.5M17 16.5c0 1.5 1 2 1 3.5"/>',
            'maison' => '<rect x="4.5" y="2.5" width="15" height="19" rx="2"/><circle cx="12" cy="13.5" r="4"/><path d="M7.5 6h3M15.5 6h1"/>',
            'coeur' => '<path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/>',
            'filtre' => '<path d="M4 6h16M7 12h10M10 18h4"/>',
            'compte' => '<circle cx="12" cy="8.5" r="3.7"/><path d="M4.5 20c.6-4 3.6-6 7.5-6s6.9 2 7.5 6"/>',
            'etoile' => '<path d="m12 3.2 2.7 5.6 6.1.8-4.5 4.2 1.1 6-5.4-3-5.4 3 1.1-6-4.5-4.2 6.1-.8z"/>',
            'panier' => '<path d="M3 4h2.2l2.3 10.5h9.8L19.5 7H7"/><circle cx="9" cy="19" r="1.4"/><circle cx="16.5" cy="19" r="1.4"/>',
            'recherche' => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'fermer' => '<path d="m6 6 12 12M18 6 6 18"/>',
            'coche' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
            'bouclier' => '<path d="M12 2.8 4.5 5.5v6c0 4.6 3.1 8 7.5 9.7 4.4-1.7 7.5-5.1 7.5-9.7v-6z"/><path d="m9 12 2.2 2.2L15.2 10"/>',
            'eclair' => '<path d="M13 2.5 5 13.5h6l-1 8 8-11h-6z"/>',
            'camion' => '<path d="M2.5 6.5h11v10h-11zM13.5 10h4l3.5 3.5v3h-7.5z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
            'bulle' => '<path d="M4 5.5h16v11H10l-4.5 3.5v-3.5H4z"/>',
            'boutique' => '<path d="M3.5 9.5 5 4h14l1.5 5.5M4.5 10v10h15V10M9.5 20v-5.5h5V20"/><path d="M3.5 9.5c0 1.4 1.1 2.3 2.4 2.3s2.4-.9 2.4-2.3c0 1.4 1.1 2.3 2.4 2.3s2.4-.9 2.4-2.3c0 1.4 1.1 2.3 2.4 2.3s2.4-.9 2.4-2.3"/>',
            'tirelire' => '<path d="M4 12c0-3.3 3.4-5.5 7.5-5.5 1.2 0 2.3.2 3.3.5L17.5 5v3.3c1 .8 1.7 1.8 2 2.9h1.5v3.3h-1.9c-.5 1-1.3 1.8-2.3 2.4V19.5h-2.5v-1.3c-.9.2-1.9.3-2.8.3s-1.8-.1-2.6-.3v1.3H6.4v-2.7C4.9 15.7 4 14 4 12z"/><path d="M9.5 9.5h3.5"/>',
            'calendrier' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
            'groupe' => '<circle cx="8.5" cy="8.5" r="3"/><circle cx="16.5" cy="9.5" r="2.3"/><path d="M2.5 19.5c.4-3.3 2.9-5 6-5s5.6 1.7 6 5M15.5 14.6c2.9-.2 5.3 1.3 5.9 4.9"/>',
            'billet' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6 9.5v5M18 9.5v5"/>',
            'fleche' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'colis' => '<path d="M12 2.8 3.5 7v10l8.5 4.2 8.5-4.2V7zM3.5 7l8.5 4.2L20.5 7M12 11.2v10M7.7 4.9l8.6 4.2"/>',
        ];

        $corps = $traits[$nom] ?? $traits['coche'];

        return '<svg class="ico'.($classe !== '' ? ' '.$classe : '').'" width="'.$taille.'" height="'.$taille.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$corps.'</svg>';
    }
}

if (! function_exists('fichier')) {
    /** Adresse d'un fichier de public/ avec sa date de modification, pour que les navigateurs voient les mises à jour. */
    function fichier(string $chemin): string
    {
        $complet = public_path($chemin);

        return asset($chemin).(is_file($complet) ? '?v='.filemtime($complet) : '');
    }
}

if (! function_exists('etoiles')) {
    /** Note sur 5 affichée en étoiles, lisible aussi par les lecteurs d'écran. */
    function etoiles(float $note): string
    {
        $pleines = (int) round($note);

        return '<span class="etoiles" role="img" aria-label="'.str_replace('.', ',', (string) $note).' sur 5">'
            .str_repeat('★', $pleines).'<span>'.str_repeat('★', 5 - $pleines).'</span></span>';
    }
}

if (! function_exists('texte')) {
    /** Texte du site : la version saisie dans l'administration, sinon le texte par défaut. */
    function texte(string $cle): string
    {
        return (string) (\App\Models\Setting::tous()[$cle] ?? config('ahma.textes')[$cle]['defaut'] ?? '');
    }
}

if (! function_exists('texte_titre')) {
    /** Comme texte(), pour un titre : les mots entourés d'étoiles (*mot*) sont mis en couleur. */
    function texte_titre(string $cle): string
    {
        return preg_replace('/\*(.+?)\*/u', '<span>$1</span>', nl2br(e(texte($cle)), false));
    }
}
