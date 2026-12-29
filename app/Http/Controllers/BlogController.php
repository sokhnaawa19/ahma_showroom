<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', ['posts' => Post::published()->latest('published_at')->paginate(12)]);
    }

    public function show(Post $post)
    {
        // Un brouillon n'est visible que par l'administrateur (pour le relire avant publication).
        abort_unless($post->isPublished() || request()->user()?->is_admin, 404);

        return view('blog.show', [
            'post' => $post,
            'html' => $post->html(),
            'minutes' => $post->readingMinutes(),
            'products' => $post->category_id
                ? Product::active()->with('category')->where('category_id', $post->category_id)->orderByDesc('featured')->orderBy('price_cash')->take(4)->get()
                : collect(),
            'others' => Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get(),
            'donnees' => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $post->title,
                'description' => $post->excerpt,
                'image' => $post->imageUrl(),
                'datePublished' => $post->published_at?->toIso8601String(),
                'dateModified' => $post->updated_at?->toIso8601String(),
                'author' => ['@type' => 'Organization', 'name' => 'Ahma Showroom'],
                'publisher' => ['@type' => 'Organization', 'name' => 'Ahma Showroom', 'logo' => ['@type' => 'ImageObject', 'url' => asset('img/icone-180.png')]],
                'mainEntityOfPage' => route('blog.show', $post),
            ]),
        ]);
    }
}
