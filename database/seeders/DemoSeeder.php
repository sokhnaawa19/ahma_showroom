<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\VoiceNote;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Remplit le site avec du contenu de DÉMONSTRATION : images dessinées pour les 25 produits de test,
 * image d'accueil, affiches, promotions, codes promo et articles de blog.
 *
 *   php artisan db:seed --class=DemoSeeder      pour l'installer (peut être relancé sans doublon)
 *   php artisan ahma:demo-retirer               pour tout enlever avant la mise en ligne
 */
class DemoSeeder extends Seeder
{
    /** Image de chaque produit du catalogue de test, dans l'ordre du fichier database/data/catalogue.php. */
    private const IMAGES = [
        'smartphones' => ['itel-a70', 'tecno-spark-20', 'infinix-hot-40i', 'galaxy-a15', 'galaxy-a55'],
        'tv-audio' => ['tv-32', 'tv-43', 'tv-50', 'tv-55', 'barre-de-son'],
        'froid' => ['frigo-90', 'frigo-210', 'frigo-320', 'congelateur-200', 'congelateur-400'],
        'clim-ventilation' => ['ventilateur', 'ventilateur-rechargeable', 'clim-1cv', 'clim-15cv', 'clim-2cv'],
        'cuisine-lavage' => ['regulateur', 'mixeur', 'micro-ondes', 'cuisiniere', 'machine-a-laver'],
    ];

    public function run(): void
    {
        // 1. Copie des images dans public/uploads/demo
        File::ensureDirectoryExists(public_path('uploads/demo'));
        foreach (File::files(database_path('demo')) as $file) { // fichiers du dossier seulement (pas les sous-dossiers)
            File::copy($file->getPathname(), public_path('uploads/demo/'.$file->getFilename()));
        }

        // Notes vocales en français (voix de synthèse, à remplacer par de vrais enregistrements)
        File::ensureDirectoryExists(public_path('uploads/demo/voix'));
        foreach (require database_path('data/voix.php') as $placement => $texte) {
            $source = database_path("demo/voix/{$placement}.mp3");
            if (is_file($source)) {
                File::copy($source, public_path("uploads/demo/voix/{$placement}.mp3"));
                VoiceNote::firstOrCreate(['placement' => $placement, 'lang' => 'fr'], ['path' => "demo/voix/{$placement}.mp3", 'transcript' => $texte]);
            }
        }

        // 2. Photos des produits de test (trois par produit)
        $images = 0;
        foreach (require database_path('data/catalogue.php') as $category) {
            foreach ($category['products'] as $index => $data) {
                $product = Product::where('slug', Str::slug($data[0]))->first();
                $base = self::IMAGES[$category['slug']][$index] ?? null;

                if (! $product || ! $base || ($product->image && ! str_starts_with($product->image, 'demo/'))) {
                    continue; // produit absent, ou qui a déjà une vraie photo : on n'y touche pas
                }

                $product->update(['image' => "demo/{$base}-1.jpg"]);
                ProductImage::where('product_id', $product->id)->where('path', 'like', 'demo/%')->delete();
                $product->images()->create(['path' => "demo/{$base}-2.jpg"]);
                $product->images()->create(['path' => "demo/{$base}-3.jpg"]);
                $images++;
            }
        }

        // 3. Trois promotions
        foreach ([
            'TCL Smart TV 43" Full HD' => [139000, now()->addDays(21)->toDateString()],
            'Réfrigérateur 2 portes — 210 L' => [195000, now()->addDays(10)->toDateString()],
            'Samsung Galaxy A15 — 128 Go' => [115000, null],
        ] as $name => [$price, $end]) {
            Product::where('slug', Str::slug($name))->whereNull('promo_price')->update(['promo_price' => $price, 'promo_ends_at' => $end]);
        }

        // 4. Image d'accueil et affiches
        foreach ([
            ['accueil-photo', 'accueil.jpg', 'Électroménager et téléphones livrés au Sénégal', null],
            ['accueil-milieu', 'affiche-froid.jpg', 'Le froid à votre rythme : frigos et congélateurs', '/produits?categorie=froid'],
            ['accueil-milieu', 'affiche-tv.jpg', 'Smart TV du 32 au 55 pouces', '/produits?categorie=tv-audio'],
            ['catalogue', 'affiche-epargne.jpg', 'Épargne-achat : versez petit à petit, livré à 60 %', '/epargne-achat'],
        ] as $position => [$placement, $file, $title, $link]) {
            Banner::firstOrCreate(['image' => 'demo/'.$file], ['placement' => $placement, 'title' => $title, 'link' => $link, 'active' => true, 'position' => $position]);
        }

        // 5. Deux codes promo
        Coupon::firstOrCreate(['code' => 'BIENVENUE'], ['type' => 'montant', 'value' => 5000, 'min_amount' => 50000, 'active' => true]);
        Coupon::firstOrCreate(['code' => 'TABASKI10'], ['type' => 'pourcentage', 'value' => 10, 'min_amount' => 100000, 'ends_at' => now()->addMonths(2)->toDateString(), 'active' => true]);

        // 6. Articles du blog
        foreach (require database_path('data/articles.php') as $index => [$title, $excerpt, $image, $categorySlug, $body]) {
            Post::firstOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $body,
                'image' => 'demo/'.$image,
                'category_id' => $categorySlug ? Category::where('slug', $categorySlug)->value('id') : null,
                'published_at' => now()->subDays(($index + 1) * 6),
            ]);
        }

        $this->command?->info("Contenu de démonstration installé : {$images} produits illustrés, 4 affiches, 3 promotions, 2 codes promo, 4 articles, 4 notes vocales.");
        $this->command?->line('Pour tout retirer avant la mise en ligne : php artisan ahma:demo-retirer');
    }
}
