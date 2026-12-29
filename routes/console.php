<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

/*
| php artisan ahma:admin
| Crée le compte administrateur ou change son mot de passe.
*/
Artisan::command('ahma:admin {email?} {password?}', function (?string $email = null, ?string $password = null) {
    $email = $email ?: $this->ask('E-mail de l\'administrateur', config('ahma.admin.email'));
    $password = $password ?: $this->secret('Nouveau mot de passe (8 caractères minimum)');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
        $this->error('E-mail invalide ou mot de passe trop court (8 caractères minimum).');

        return 1;
    }

    User::updateOrCreate(['email' => $email], ['name' => 'Administrateur', 'password' => Hash::make($password)])
        ->forceFill(['is_admin' => true])->save();
    $this->info("Compte administrateur enregistré : {$email}");

    return 0;
})->purpose('Crée le compte administrateur ou change son mot de passe');

/*
| php artisan ahma:relances
| Envoie les rappels par SMS : paniers oubliés et échéances en retard.
| Lancée chaque jour à 10 h si la tâche planifiée du serveur est en place (voir README).
*/
Artisan::command('ahma:relances', function () {
    $paniers = 0;
    $retards = 0;

    // Paniers de clients connectés, non modifiés depuis 24 h, jamais rappelés.
    \App\Models\SavedCart::with('user')
        ->whereNull('reminded_at')
        ->where('updated_at', '<=', now()->subDay())
        ->where('updated_at', '>=', now()->subDays(7))
        ->get()
        ->each(function ($cart) use (&$paniers) {
            if ($cart->user?->phone) {
                \App\Support\Notifier::panierOublie($cart->user);
                $paniers++;
            }
            $cart->timestamps = false;   // on ne veut pas modifier la date du panier
            $cart->update(['reminded_at' => now()]);
        });

    // Paiements progressifs en retard d'au moins une échéance : un rappel tous les 3 jours au plus.
    \App\Models\Order::where('mode', 'credit')
        ->whereNotIn('status', ['nouvelle', 'annulee'])
        ->whereColumn('amount_paid', '<', 'total')
        ->where(fn ($q) => $q->whereNull('reminded_at')->orWhere('reminded_at', '<=', now()->subDays(3)))
        ->get()
        ->each(function ($order) use (&$retards) {
            if ($order->lateAmount() >= $order->installment) {
                \App\Support\Notifier::echeanceEnRetard($order);
                $order->update(['reminded_at' => now()]);
                $retards++;
            }
        });

    $this->info("Rappels envoyés : {$paniers} panier(s) oublié(s), {$retards} échéance(s) en retard.");
})->purpose('Rappelle par SMS les paniers oubliés et les échéances en retard');

\Illuminate\Support\Facades\Schedule::command('ahma:relances')->dailyAt('10:00');

/*
| php artisan ahma:demo-retirer
| Enlève tout le contenu de démonstration installé par « php artisan db:seed --class=DemoSeeder ».
*/
Artisan::command('ahma:demo-retirer', function () {
    \App\Models\Banner::where('image', 'like', 'demo/%')->delete();
    \App\Models\ProductImage::where('path', 'like', 'demo/%')->delete();
    \App\Models\Product::where('image', 'like', 'demo/%')->update(['image' => null]);
    \App\Models\Post::where('image', 'like', 'demo/%')->delete();
    \App\Models\VoiceNote::where('path', 'like', 'demo/%')->delete();
    \App\Models\Coupon::whereIn('code', ['BIENVENUE', 'TABASKI10'])->where('used', 0)->delete();

    foreach (['TCL Smart TV 43" Full HD' => 139000, 'Réfrigérateur 2 portes — 210 L' => 195000, 'Samsung Galaxy A15 — 128 Go' => 115000] as $name => $price) {
        \App\Models\Product::where('slug', \Illuminate\Support\Str::slug($name))->where('promo_price', $price)
            ->update(['promo_price' => null, 'promo_ends_at' => null]);
    }

    \Illuminate\Support\Facades\File::deleteDirectory(public_path('uploads/demo'));

    $this->info('Contenu de démonstration retiré (images, affiches, promotions, codes promo et articles de test).');
})->purpose('Retire le contenu de démonstration');
