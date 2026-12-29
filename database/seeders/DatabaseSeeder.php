<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->admin();
        $this->catalogue();

        // Vendeurs de démonstration pour la page « Vérifier mon vendeur ».
        Seller::firstOrCreate(['code' => 'AH-1024'], ['name' => 'Vendeur de démonstration', 'role' => 'Conseiller showroom']);
        Seller::firstOrCreate(['code' => 'AH-2048'], ['name' => 'Livreur de démonstration', 'role' => 'Livreur']);
    }

    private function admin(): void
    {
        $email = config('ahma.admin.email');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = config('ahma.admin.password') ?: Str::password(14, symbols: false);

        User::create(['name' => 'Administrateur', 'email' => $email, 'password' => Hash::make($password)])
            ->forceFill(['is_admin' => true])->save();

        $this->command?->warn('Compte administrateur créé');
        $this->command?->line("  E-mail       : {$email}");
        $this->command?->line("  Mot de passe : {$password}");
        $this->command?->line('  Notez-le. Pour le changer : php artisan ahma:admin');
    }

    private function catalogue(): void
    {
        $categories = require database_path('data/catalogue.php');

        foreach ($categories as $position => $data) {
            $category = Category::updateOrCreate(['slug' => $data['slug']], [
                'name' => $data['name'],
                'icon' => $data['icon'],
                'tint' => $data['tint'],
                'tagline' => $data['tagline'],
                'position' => $position,
            ]);

            foreach ($data['products'] as [$name, $brand, $price, $summary, $specs, $woyofal, $warranty, $featured]) {
                Product::firstOrCreate(['slug' => Str::slug($name)], [
                    'category_id' => $category->id,
                    'name' => $name,
                    'brand' => $brand,
                    'summary' => $summary,
                    'specs' => $specs,
                    'price_cash' => $price,
                    'credit_available' => true,
                    'woyofal_month' => $woyofal,
                    'warranty_months' => $warranty,
                    'stock' => 10,
                    'featured' => $featured,
                    'active' => true,
                ]);
            }
        }
    }
}
