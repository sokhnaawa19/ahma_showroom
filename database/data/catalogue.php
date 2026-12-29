<?php

/*
| Catalogue de démonstration : 5 catégories × 5 produits.
| Les prix, caractéristiques et consommations Woyofal sont des exemples
| à remplacer par vos vraies données (depuis l'administration du site).
|
| Format d'un produit :
| [nom, marque, prix comptant, résumé, caractéristiques, Woyofal/mois (ou null), garantie en mois, mis en avant ?]
*/

return [
    [
        'name' => 'Smartphones', 'slug' => 'smartphones', 'icon' => 'telephone', 'tint' => 'p2',
        'tagline' => 'Du premier smartphone au haut de gamme',
        'products' => [
            ['Itel A70 — 64 Go', 'Itel', 55000, 'Un premier smartphone simple, avec une batterie qui tient la journée.',
                ['Écran' => '6,6 pouces', 'Mémoire' => '64 Go', 'Batterie' => '5 000 mAh', 'SIM' => 'Double SIM'], null, 12, false],
            ['Tecno Spark 20 — 128 Go', 'Tecno', 85000, 'Bon équilibre entre photo, mémoire et autonomie.',
                ['Écran' => '6,56 pouces 90 Hz', 'Mémoire' => '128 Go', 'Appareil photo' => '50 MP', 'Batterie' => '5 000 mAh'], null, 12, false],
            ['Infinix Hot 40i — 128 Go', 'Infinix', 95000, 'Grand écran fluide pour les vidéos et les réseaux sociaux.',
                ['Écran' => '6,56 pouces 90 Hz', 'Mémoire' => '128 Go', 'Appareil photo' => '50 MP', 'Batterie' => '5 000 mAh'], null, 12, false],
            ['Samsung Galaxy A15 — 128 Go', 'Samsung', 125000, 'Écran AMOLED lumineux et mises à jour suivies.',
                ['Écran' => '6,5 pouces AMOLED', 'Mémoire' => '128 Go', 'Appareil photo' => '50 MP', 'Batterie' => '5 000 mAh'], null, 12, true],
            ['Samsung Galaxy A55 5G — 256 Go', 'Samsung', 285000, 'Le milieu de gamme complet : 5G, belle photo, finition soignée.',
                ['Écran' => '6,6 pouces AMOLED 120 Hz', 'Mémoire' => '256 Go', 'Réseau' => '5G', 'Batterie' => '5 000 mAh'], null, 12, false],
        ],
    ],
    [
        'name' => 'TV & Audio', 'slug' => 'tv-audio', 'icon' => 'tv', 'tint' => 'p1',
        'tagline' => 'Téléviseurs et son pour le salon',
        'products' => [
            ['Hisense TV LED 32" HD', 'Hisense', 85000, 'Un téléviseur compact pour la chambre ou un petit salon.',
                ['Taille' => '32 pouces (81 cm)', 'Image' => 'HD', 'Connectique' => '2 HDMI, 1 USB'], 1500, 12, false],
            ['TCL Smart TV 43" Full HD', 'TCL', 165000, 'Smart TV avec YouTube et Netflix, sans décodeur supplémentaire.',
                ['Taille' => '43 pouces (108 cm)', 'Image' => 'Full HD', 'Smart TV' => 'Wi-Fi, YouTube, Netflix', 'Connectique' => '2 HDMI, 1 USB'], 2500, 12, true],
            ['Samsung Smart TV 50" 4K', 'Samsung', 295000, 'Image 4K nette pour le salon familial.',
                ['Taille' => '50 pouces (125 cm)', 'Image' => '4K UHD', 'Smart TV' => 'Wi-Fi, applications', 'Connectique' => '3 HDMI, 2 USB'], 3000, 24, false],
            ['LG Smart TV 55" 4K', 'LG', 365000, 'Grand écran 4K pour les matchs et les soirées en famille.',
                ['Taille' => '55 pouces (139 cm)', 'Image' => '4K UHD', 'Smart TV' => 'Wi-Fi, applications', 'Connectique' => '3 HDMI, 2 USB'], 3500, 24, false],
            ['Barre de son 2.1 — 300 W', 'Samsung', 95000, 'Un son plus ample que celui du téléviseur, avec caisson de basses.',
                ['Puissance' => '300 W', 'Canaux' => '2.1 avec caisson', 'Connexion' => 'Bluetooth, HDMI'], 800, 12, false],
        ],
    ],
    [
        'name' => 'Froid', 'slug' => 'froid', 'icon' => 'froid', 'tint' => 'p3',
        'tagline' => 'Réfrigérateurs et congélateurs',
        'products' => [
            ['Réfrigérateur 1 porte — 90 L', 'Nasco', 95000, 'Petit format pour une chambre, un studio ou une boutique.',
                ['Volume' => '90 litres', 'Portes' => '1', 'Froid' => 'Statique'], 3000, 12, false],
            ['Réfrigérateur 2 portes — 210 L', 'Hisense', 215000, 'Le format familial le plus demandé, avec congélateur séparé.',
                ['Volume' => '210 litres', 'Portes' => '2', 'Froid' => 'Statique', 'Classe énergie' => 'A+'], 5500, 12, true],
            ['Réfrigérateur combiné No Frost — 320 L', 'Samsung', 385000, 'Pas de givre à enlever et un grand volume pour la famille.',
                ['Volume' => '320 litres', 'Portes' => '2, congélateur en bas', 'Froid' => 'No Frost', 'Classe énergie' => 'A+'], 7500, 24, false],
            ['Congélateur coffre — 200 L', 'Nasco', 185000, 'Pour stocker poisson, viande et glace à la maison.',
                ['Volume' => '200 litres', 'Type' => 'Coffre', 'Fonction' => 'Congélation rapide'], 6500, 12, false],
            ['Congélateur coffre — 400 L', 'Hisense', 320000, 'Grande capacité pour le commerce ou les grandes familles.',
                ['Volume' => '400 litres', 'Type' => 'Coffre, 2 paniers', 'Fonction' => 'Congélation rapide'], 10000, 12, false],
        ],
    ],
    [
        'name' => 'Clim & ventilation', 'slug' => 'clim-ventilation', 'icon' => 'clim', 'tint' => 'p4',
        'tagline' => 'Rester au frais, même en pleine chaleur',
        'products' => [
            ['Ventilateur sur pied 18"', 'Binatone', 22000, 'Trois vitesses, tête oscillante, hauteur réglable.',
                ['Diamètre' => '18 pouces', 'Vitesses' => '3', 'Oscillation' => 'Oui'], 1200, 6, false],
            ['Ventilateur rechargeable 16"', 'Kenwood', 45000, 'Continue de tourner pendant les coupures de courant.',
                ['Diamètre' => '16 pouces', 'Autonomie' => 'Jusqu\'à 6 h sur batterie', 'Extras' => 'Lampe LED, port USB'], 900, 6, false],
            ['Climatiseur split 1 CV', 'TCL', 195000, 'Pour une chambre jusqu\'à 12 m².',
                ['Puissance' => '1 CV (9 000 BTU)', 'Surface' => 'Jusqu\'à 12 m²', 'Gaz' => 'R410A'], 14000, 12, false],
            ['Climatiseur split 1,5 CV Inverter', 'Hisense', 285000, 'Technologie Inverter : il consomme moins une fois la pièce rafraîchie.',
                ['Puissance' => '1,5 CV (12 000 BTU)', 'Surface' => 'Jusqu\'à 18 m²', 'Technologie' => 'Inverter', 'Gaz' => 'R32'], 15000, 24, true],
            ['Climatiseur split 2 CV', 'LG', 365000, 'Pour un salon ou un bureau jusqu\'à 25 m².',
                ['Puissance' => '2 CV (18 000 BTU)', 'Surface' => 'Jusqu\'à 25 m²', 'Gaz' => 'R410A'], 26000, 12, false],
        ],
    ],
    [
        'name' => 'Cuisine & lavage', 'slug' => 'cuisine-lavage', 'icon' => 'maison', 'tint' => 'p5',
        'tagline' => 'Équiper la cuisine et simplifier le linge',
        'products' => [
            ['Régulateur de tension 2 000 VA', 'Binatone', 18000, 'Protège frigo, TV et clim contre les surtensions au retour du courant.',
                ['Puissance' => '2 000 VA', 'Protection' => 'Surtension et sous-tension', 'Temporisation' => 'Oui'], null, 12, false],
            ['Mixeur blender 1,5 L', 'Moulinex', 25000, 'Pour les jus, les sauces et les purées du quotidien.',
                ['Capacité' => '1,5 litre', 'Puissance' => '500 W', 'Vitesses' => '2 + pulse'], null, 12, false],
            ['Micro-ondes 20 L', 'Sharp', 45000, 'Réchauffe et décongèle en quelques minutes.',
                ['Capacité' => '20 litres', 'Puissance' => '700 W', 'Fonctions' => 'Réchauffage, décongélation'], 1000, 12, false],
            ['Cuisinière 4 feux avec four', 'Nasco', 135000, 'Quatre feux gaz et un four pour toute la famille.',
                ['Feux' => '4 feux gaz', 'Four' => 'Gaz, 50 litres', 'Dimensions' => '50 × 60 cm'], null, 12, false],
            ['Machine à laver 7 kg', 'Hisense', 195000, 'Chargement par le dessus, programmes rapides, économe en eau.',
                ['Capacité' => '7 kg', 'Chargement' => 'Par le dessus', 'Programmes' => '8'], 2500, 24, true],
        ],
    ],
];
