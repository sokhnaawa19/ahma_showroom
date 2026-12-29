<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest()->paginate(30)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post, 'categories' => Category::orderBy('position')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $slug = Str::slug($data['title']) ?: 'article';
        $data['slug'] = Post::where('slug', $slug)->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;

        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post)->with('succes', $post->isPublished() ? 'Article publié.' : 'Brouillon enregistré.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', ['post' => $post, 'categories' => Category::orderBy('position')->get()]);
    }

    public function update(Request $request, Post $post)
    {
        // L'adresse de l'article ne change pas quand on modifie le titre : Google garde ainsi son classement.
        $post->update($this->validated($request, $post));

        return redirect()->route('admin.posts.edit', $post)->with('succes', $post->isPublished() ? 'Article enregistré et en ligne.' : 'Brouillon enregistré.');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('uploads')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('succes', 'Article supprimé.');
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => ['required', 'string', 'max:60000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1536'],
        ]);

        // On garde la première date de publication ; décocher la case remet l'article en brouillon.
        $data['published_at'] = $request->boolean('published') ? ($post?->published_at ?? now()) : null;

        if ($request->hasFile('photo')) {
            if ($post?->image) {
                Storage::disk('uploads')->delete($post->image);
            }
            $data['image'] = $request->file('photo')->store('blog', 'uploads');
        }

        unset($data['photo']);

        return $data;
    }
}
