<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;

/**
 * Fichiers lus par les moteurs de recherche : plan du site et consignes aux robots.
 */
class SeoController extends Controller
{
    public function sitemap()
    {
        $pages = [
            [route('home'), null, '1.0'],
            [route('products.index'), null, '0.9'],
            [route('budget'), null, '0.7'],
            [route('epargne'), null, '0.7'],
            [route('aide'), null, '0.5'],
            [route('contact'), null, '0.4'],
            [route('cgv'), null, '0.3'],
            [route('mentions'), null, '0.2'],
            [route('confidentialite'), null, '0.2'],
        ];

        foreach (Category::orderBy('position')->get() as $category) {
            $pages[] = [route('products.index', ['categorie' => $category->slug]), null, '0.8'];
        }

        foreach (Product::active()->orderBy('id')->get() as $product) {
            $pages[] = [route('products.show', $product), $product->updated_at?->toDateString(), '0.8'];
        }

        $articles = Post::published()->latest('published_at')->get();

        if ($articles->isNotEmpty()) {
            $pages[] = [route('blog.index'), $articles->first()->published_at->toDateString(), '0.6'];
        }

        foreach ($articles as $post) {
            $pages[] = [route('blog.show', $post), $post->updated_at?->toDateString(), '0.6'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($pages as [$url, $date, $priority]) {
            $xml .= '  <url><loc>'.e($url).'</loc>'.($date ? '<lastmod>'.$date.'</lastmod>' : '').'<priority>'.$priority.'</priority></url>'."\n";
        }

        return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /panier',
            'Disallow: /commande',
            'Disallow: /suivi',
            'Disallow: /compte',
            'Disallow: /paiement',
            'Disallow: /verifier-vendeur',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
