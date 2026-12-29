<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Les coordonnées saisies dans Administration → Textes remplacent celles du fichier .env.
        if ($this->app->runningInConsole()) {
            return;
        }

        foreach (Setting::tous() as $cle => $valeur) {
            if (str_starts_with($cle, 'contact_')) {
                config(['ahma.contact.'.substr($cle, 8) => $valeur]);
            }
        }
    }
}
