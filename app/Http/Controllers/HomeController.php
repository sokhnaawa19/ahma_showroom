<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'categories' => Category::withCount(['products' => fn ($q) => $q->where('active', true)])->orderBy('position')->get(),
            'featured' => Product::active()->with('category')->where('featured', true)->orderBy('price_cash')->take(4)->get(),
            'posts' => Post::published()->latest('published_at')->take(3)->get(),
            'photo' => Banner::pour('accueil-photo')->first(),
            'donnees' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'OnlineStore',
                        '@id' => url('/').'#boutique',
                        'name' => 'Ahma Showroom',
                        'url' => url('/'),
                        'logo' => asset('img/icone-180.png'),
                        'image' => asset('img/partage.png'),
                        'slogan' => 'Achetez en confiance.',
                        'email' => config('ahma.contact.email'),
                        'telephone' => config('ahma.contact.telephone'),
                        'areaServed' => ['@type' => 'Country', 'name' => 'Sénégal'],
                    ],
                    [
                        '@type' => 'WebSite',
                        'name' => 'Ahma Showroom',
                        'url' => url('/'),
                        'inLanguage' => 'fr',
                        'potentialAction' => [
                            '@type' => 'SearchAction',
                            'target' => route('products.index').'?q={search_term_string}',
                            'query-input' => 'required name=search_term_string',
                        ],
                    ],
                ],
            ],
            'budget' => BudgetController::RYTHMES['mois'],
        ]);
    }
}
