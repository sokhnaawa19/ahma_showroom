<?php

/*
|--------------------------------------------------------------------------
| Réglages de la boutique Ahma Showroom
|--------------------------------------------------------------------------
| Tout ce qui concerne les coordonnées, les prix à crédit et l'épargne-achat
| se règle ici (ou dans le fichier .env pour les coordonnées).
|
| IMPORTANT : les majorations de crédit ci-dessous sont des EXEMPLES.
| Faites valider vos taux et vos conditions par un juriste avant la mise
| en ligne (réglementation UEMOA sur le crédit et le taux d'usure).
*/

return [

    'contact' => [
        'whatsapp' => env('AHMA_WHATSAPP', '221000000000'),
        'telephone' => env('AHMA_TELEPHONE', '+221 00 000 00 00'),
        'email' => env('AHMA_EMAIL', 'contact@ahmashowroom.com'),
        'adresse' => env('AHMA_ADRESSE', 'Dakar, Sénégal — vente en ligne'),
        'horaires' => env('AHMA_HORAIRES', 'Lundi – Samedi, 9h – 19h'),
    ],

    // Référencement : code de validation Google Search Console (facultatif).
    'seo' => [
        'google_verification' => env('AHMA_GOOGLE_VERIFICATION'),
    ],

    // Mesure d'audience Google Analytics 4 : identifiant du type G-XXXXXXXXXX (facultatif).
    'analytics' => env('AHMA_GA_ID'),

    // Informations légales affichées dans les mentions légales et les CGV.
    'societe' => [
        'raison_sociale' => env('AHMA_RAISON_SOCIALE', 'Ahma Showroom'),
        'forme' => env('AHMA_FORME_JURIDIQUE', '[forme juridique à compléter]'),
        'ninea' => env('AHMA_NINEA', '[NINEA à compléter]'),
        'rccm' => env('AHMA_RCCM', '[RCCM à compléter]'),
        'responsable' => env('AHMA_RESPONSABLE', '[nom du responsable à compléter]'),
        'hebergeur' => env('AHMA_HEBERGEUR', '[nom et adresse de l\'hébergeur à compléter]'),
    ],

    /*
    | Paiement en ligne.
    |   manuel  : aucun paiement sur le site, un conseiller contacte le client (par défaut).
    |   wave    : Wave Checkout (paiements Wave uniquement).
    |   paytech : PayTech (Wave, Orange Money, Free Money et cartes en un seul contrat).
    */
    'paiement' => [
        'passerelle' => env('AHMA_PAIEMENT', 'manuel'),
        'wave' => [
            'cle' => env('WAVE_API_KEY'),
            'secret_webhook' => env('WAVE_WEBHOOK_SECRET'),
        ],
        'paytech' => [
            'cle' => env('PAYTECH_API_KEY'),
            'secret' => env('PAYTECH_API_SECRET'),
            'env' => env('PAYTECH_ENV', 'test'),
        ],
    ],

    /*
    | Notifications.
    |   sms : « log » écrit les SMS dans storage/logs (pour essayer), « twilio » les envoie vraiment.
    |   email_commandes : adresse prévenue à chaque nouvelle commande (facultatif).
    */
    'notifications' => [
        'sms' => env('AHMA_SMS', 'log'),
        'email_commandes' => env('AHMA_EMAIL_COMMANDES'),
        'twilio' => [
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_TOKEN'),
            'expediteur' => env('TWILIO_FROM', 'Ahma'),
        ],
    ],

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@ahmashowroom.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'credit' => [
        // Majoration du prix comptant selon la durée (en mois => taux).
        // Exemple : 6 => 0.08 signifie « prix à crédit sur 6 mois = prix comptant + 8 % ».
        'majorations' => [
            3 => 0.04,
            6 => 0.08,
            9 => 0.12,
            12 => 0.16,
        ],

        // Apports proposés au client (en % du prix à crédit) et apport par défaut.
        'apports' => [30, 40, 50],
        'apport_defaut' => 40,
        'duree_defaut' => 6,

        // Rythmes de paiement : nombre de paiements par mois et arrondi de l'échéance (FCFA).
        'rythmes' => [
            'jour' => ['label' => 'Chaque jour', 'mot' => 'jour', 'par_mois' => 30, 'arrondi' => 50],
            'semaine' => ['label' => 'Chaque semaine', 'mot' => 'semaine', 'par_mois' => 52 / 12, 'arrondi' => 100],
            'mois' => ['label' => 'Chaque mois', 'mot' => 'mois', 'par_mois' => 1, 'arrondi' => 500],
        ],
        'rythme_defaut' => 'jour',

        // En dessous de ce montant, le paiement progressif n'est pas proposé.
        'montant_minimum' => 50000,

        // Réglages utilisés pour afficher « dès X FCFA / jour » sur les cartes produits.
        'vitrine' => ['apport' => 40, 'duree' => 12],
    ],

    'epargne' => [
        // Part du prix à verser avant la livraison du produit (0.60 = 60 %).
        'seuil_livraison' => 0.60,
        // Premier versement minimum pour ouvrir une épargne-achat (FCFA).
        'premier_versement' => 5000,
    ],

    'paiements' => [
        'wave' => 'Wave',
        'orange_money' => 'Orange Money',
        'livraison' => 'Espèces à la livraison',
    ],

    'zones' => [
        'dakar' => ['label' => 'Dakar', 'frais' => 2000],
        'banlieue' => ['label' => 'Pikine, Guédiawaye, Rufisque', 'frais' => 3000],
        'regions' => ['label' => 'Autres régions', 'frais' => 6000],
    ],

    /*
    | Textes modifiables depuis Administration → Textes.
    | Dans un titre, entourez un mot d'étoiles (*mot*) pour le mettre en couleur.
    */
    'textes' => [
        'bandeau_1' => ['groupe' => 'Bandeau et pied de page', 'label' => 'Bandeau du haut, à gauche', 'defaut' => 'Boutique 100 % en ligne : livraison partout au Sénégal'],
        'bandeau_2' => ['groupe' => 'Bandeau et pied de page', 'label' => 'Bandeau du haut, à droite', 'defaut' => 'Colis ouvert devant vous à la livraison'],
        'slogan' => ['groupe' => 'Bandeau et pied de page', 'label' => 'Slogan du pied de page', 'defaut' => 'Achetez en confiance.'],
        'hero_etiquette' => ['groupe' => 'Accueil : haut de page', 'label' => 'Petite étiquette', 'defaut' => 'Achat en ligne • Sénégal'],
        'hero_titre' => ['groupe' => 'Accueil : haut de page', 'label' => 'Grand titre', 'defaut' => 'Qu\'est-ce que vous voulez *équiper* ?'],
        'hero_texte' => ['groupe' => 'Accueil : haut de page', 'label' => 'Texte sous le titre', 'defaut' => 'Choisissez le produit, puis la manière de le payer : comptant, en épargne-achat ou à votre rythme.'],
        'hero_argument_1' => ['groupe' => 'Accueil : haut de page', 'label' => 'Argument 1 (bas de l\'image)', 'defaut' => 'Prix comptant toujours affiché'],
        'hero_argument_2' => ['groupe' => 'Accueil : haut de page', 'label' => 'Argument 2', 'defaut' => 'Wave · Orange Money, à votre rythme'],
        'hero_argument_3' => ['groupe' => 'Accueil : haut de page', 'label' => 'Argument 3', 'defaut' => 'Colis ouvert devant vous'],
        'guide_titre' => ['groupe' => 'Accueil : sections', 'label' => '« Comment Ahma vous guide » : titre', 'defaut' => "Vous choisissez le produit.\nEnsuite, la façon de le payer."],
        'guide_texte' => ['groupe' => 'Accueil : sections', 'label' => '« Comment Ahma vous guide » : texte', 'defaut' => 'Le prix comptant est toujours visible. Le paiement progressif est une option, jamais une obligation.'],
        'budget_titre' => ['groupe' => 'Accueil : sections', 'label' => '« Mon budget » : titre', 'defaut' => 'Dites-nous combien vous pouvez payer. Nous vous montrons ce que vous pouvez avoir.'],
        'budget_texte' => ['groupe' => 'Accueil : sections', 'label' => '« Mon budget » : texte', 'defaut' => 'Que vous gagniez votre argent au jour le jour, à la semaine ou au mois, le site calcule pour vous.'],
        'facons_titre' => ['groupe' => 'Accueil : sections', 'label' => '« 4 façons d\'acheter » : titre', 'defaut' => 'Pas besoin d\'un salaire fixe.'],
        'facons_texte' => ['groupe' => 'Accueil : sections', 'label' => '« 4 façons d\'acheter » : texte', 'defaut' => 'Commerçant, chauffeur, salarié ou étudiant : choisissez ce qui correspond à la façon dont vous gagnez votre argent.'],
        'confiance_titre' => ['groupe' => 'Accueil : sections', 'label' => '« Acheter en confiance » : titre', 'defaut' => 'Chez Ahma, *pas de mauvaise surprise.*'],
        'wa_titre' => ['groupe' => 'Accueil : sections', 'label' => 'Bande WhatsApp : titre', 'defaut' => 'Vous préférez parler ?'],
        'wa_texte' => ['groupe' => 'Accueil : sections', 'label' => 'Bande WhatsApp : texte', 'defaut' => 'Envoyez-nous une note vocale en wolof ou en français sur WhatsApp. Nous vous répondons et nous préparons votre commande avec vous.'],
    ],

    // Notes vocales (Administration → Notes vocales) : où elles apparaissent et ce qu'elles expliquent.
    'voix' => [
        'accueil' => ['label' => 'Accueil : présentation d\'Ahma', 'titre' => 'Ahma vous explique tout'],
        'paiement' => ['label' => 'Fiche produit : les façons de payer', 'titre' => 'Écouter les façons de payer'],
        'epargne' => ['label' => 'Page épargne-achat', 'titre' => 'L\'épargne-achat en une minute'],
        'commande' => ['label' => 'Après la commande : la suite et la sécurité', 'titre' => 'Ce qui se passe maintenant'],
    ],

    // Emplacements où l'on peut afficher des images et des affiches (Administration → Affiches).
    'emplacements' => [
        'accueil-photo' => ['label' => 'Accueil : grande image de fond (plein écran)', 'format' => 'Grande image horizontale, environ 2000 × 1200 px, en WebP ou JPG. Placez les produits à droite et en bas : le texte du site se pose en haut à gauche. Une seule est affichée.'],
        'accueil-milieu' => ['label' => 'Accueil : après les catégories', 'format' => 'Affiche large, environ 1600 × 600 px.'],
        'accueil-bas' => ['label' => 'Accueil : avant « Acheter en confiance »', 'format' => 'Affiche large, environ 1600 × 600 px.'],
        'catalogue' => ['label' => 'Catalogue : en haut de la liste', 'format' => 'Affiche large, environ 1600 × 400 px.'],
        'produit' => ['label' => 'Fiche produit : sous le produit', 'format' => 'Affiche large, environ 1600 × 400 px.'],
        'panier' => ['label' => 'Panier : sous le résumé', 'format' => 'Affiche large, environ 1600 × 400 px.'],
    ],

    'statuts' => [
        'nouvelle' => 'Commande reçue',
        'confirmee' => 'Confirmée',
        'preparation' => 'En préparation',
        'livraison' => 'En cours de livraison',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
    ],
];
