# Ahma Showroom — site e-commerce (Laravel 12)

Boutique en ligne : catalogue, recherche par budget, achat comptant, épargne-achat
ou paiement progressif, panier, commande, suivi, administration.

## Ce qu'il faut sur le serveur

- PHP 8.2 ou plus récent (extensions habituelles de Laravel : pdo, mbstring, openssl, fileinfo, gd)
- Composer
- SQLite (par défaut) ou MySQL

## Installation (4 commandes)

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env          # puis ouvrez .env et remplissez vos coordonnées
composer run installer        # clé, base de données, 25 produits de test, compte admin
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

La commande `installer` affiche l'e-mail et le mot de passe du compte
administrateur : notez-les. Pour choisir le vôtre avant, remplissez
`ADMIN_PASSWORD` dans `.env`. Pour le changer après : `php artisan ahma:admin`.

Essai sur votre ordinateur : `php artisan serve`, puis http://localhost:8000
(mettez alors `APP_ENV=local` et `APP_URL=http://localhost:8000` dans `.env`).

## Mise en ligne

- **Serveur ou VPS** : faites pointer le domaine sur le dossier `public/`.
- **Hébergement mutualisé (cPanel)** : envoyez tout le projet ; le fichier
  `.htaccess` à la racine redirige vers `public/`. Sans accès SSH, lancez
  `composer install` sur votre ordinateur puis envoyez aussi le dossier `vendor/`.
- Les dossiers `storage/`, `bootstrap/cache/`, `database/` et `public/uploads/`
  doivent être accessibles en écriture.
- Activez HTTPS, gardez `APP_DEBUG=false`.
- Pour MySQL : dans `.env`, `DB_CONNECTION=mysql` et les lignes `DB_…`, avant `composer run installer`.

## Contenu de démonstration (images et articles de test)

```bash
php artisan db:seed --class=DemoSeeder    # images des 25 produits, image d'accueil, affiches, promotions, 4 articles
php artisan ahma:demo-retirer             # enlève tout avant la mise en ligne
```

Les images sont des dessins fournis dans `database/demo/`, pas des photos : elles servent à juger la mise en page.

## Où régler quoi

| Besoin | Où |
|---|---|
| WhatsApp, téléphone, adresse, horaires | `.env` (lignes `AHMA_…`) |
| Majorations du crédit, apports, durées, montant minimum | `config/ahma.php` → `credit` |
| Seuil de livraison de l'épargne-achat (60 %) | `config/ahma.php` → `epargne` |
| Frais de livraison par zone, moyens de paiement | `config/ahma.php` |
| Produits, photos, prix, stock | Administration → Produits |
| Articles du blog (conseils, guides d'achat) | Administration → Blog |
| Notes vocales (Wolof / Français) | Administration → Notes vocales |
| Textes de l'accueil, bandeau, WhatsApp, téléphone, adresse | Administration → Textes |
| Photo d'accueil, affiches et promotions | Administration → Affiches |
| Commandes, statut, montants encaissés | Administration → Commandes |
| Promotions (prix barré, date de fin), photos supplémentaires | Administration → Produits → un produit |
| Codes promo | Administration → Codes promo |
| Ventes, retards de paiement, stock bas | Administration → Tableau de bord |
| Avis des clients (validation avant publication) | Administration → Avis |
| Codes « Vérifier mon vendeur » | Administration → Vendeurs |
| Couleurs | `public/css/ahma.css` (bloc `:root`) |
| Produits de test | `database/data/catalogue.php` |

Après une modification de `.env` ou de `config/` : `php artisan config:cache`.

Administration : `/admin/connexion`.

## Fonctions à activer dans `.env`

| Fonction | Réglage | Sans réglage |
|---|---|---|
| Paiement en ligne | `AHMA_PAIEMENT=wave` (+ `WAVE_API_KEY`) ou `paytech` (+ `PAYTECH_API_KEY`, `PAYTECH_API_SECRET`) | paiement avec un conseiller |
| SMS aux clients | `AHMA_SMS=twilio` + `TWILIO_SID`, `TWILIO_TOKEN` | les SMS sont écrits dans `storage/logs/laravel.log` |
| E-mail à chaque commande | `AHMA_EMAIL_COMMANDES` + lignes `MAIL_…` | aucun e-mail |
| Google Analytics | `AHMA_GA_ID=G-XXXXXXX` | aucune mesure |
| Mentions légales | lignes `AHMA_RAISON_SOCIALE`, `AHMA_NINEA`, `AHMA_RCCM`… | texte « à compléter » |

Paiement en ligne : adresses à déclarer chez le prestataire —
Wave : `https://ahmashowroom.com/paiement/notification/wave` ;
PayTech : l'adresse est envoyée automatiquement à chaque paiement.
**Ces connexions n'ont pas été essayées avec de vrais identifiants : testez-les en mode essai d'abord.**

Comptes : les clients se connectent avec leur téléphone sur `/compte/connexion`,
l'administrateur avec son e-mail sur `/admin/connexion`.

Pages légales (`resources/views/pages/cgv.blade.php`, `mentions`, `confidentialite`) :
ce sont des modèles, avec des passages « [À compléter] » à faire rédiger par un juriste.

## Rappels automatiques par SMS (paniers oubliés, échéances en retard)

La commande `php artisan ahma:relances` envoie les rappels. Pour qu'elle parte seule chaque jour à 10 h,
ajoutez cette tâche planifiée (cron) sur le serveur, en adaptant le chemin :

```
* * * * * cd /chemin/vers/ahma-showroom && php artisan schedule:run >> /dev/null 2>&1
```

Sans cette tâche, rien n'est envoyé automatiquement ; le tableau de bord garde le bouton « Relancer sur WhatsApp ».
Les paniers oubliés ne concernent que les clients connectés à leur compte (il faut leur numéro).

## E-mail de confirmation et facture PDF

- L'e-mail part si le client a donné son adresse à la commande **et** si l'envoi d'e-mails est réglé
  (lignes `MAIL_…` de `.env` : `MAIL_MAILER=smtp`, serveur, identifiant, mot de passe de votre hébergeur).
  Le modèle est dans `resources/views/emails/commande.blade.php`.
- La facture PDF utilise la bibliothèque `dompdf`, installée par `composer install`.
  Tant que la commande n'est pas entièrement payée, le document s'intitule « Bon de commande ».

## Comment les prix sont calculés

- **Comptant** et **épargne-achat** : le prix comptant du produit.
- **Paiement progressif** : prix comptant + majoration selon la durée
  (exemples fournis : 3 mois +4 %, 6 mois +8 %, 9 mois +12 %, 12 mois +16 %),
  arrondi aux 500 FCFA. L'apport (30, 40 ou 50 %) est payé au départ, le reste
  par jour, par semaine ou par mois.
- Tout le calcul est dans `app/Support/Pricing.php`.

## À faire avant l'ouverture

1. Remplacer les produits, prix et consommations Woyofal de test.
2. Faire valider les majorations et les conditions de crédit par un juriste (réglementation UEMOA).
3. Relire les engagements affichés (garantie, ouverture du colis, délais) : ils doivent correspondre à ce que vous faites vraiment.
4. Créer le compte Google Search Console, y déclarer `https://ahmashowroom.com/sitemap.xml`, et coller le code de validation dans `AHMA_GOOGLE_VERIFICATION`.
5. Le site enregistre les commandes mais n'encaisse pas en ligne : le paiement Wave / Orange Money se fait avec un conseiller.
