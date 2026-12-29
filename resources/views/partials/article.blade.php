{{-- Carte d'un article du blog. Variable : $post. --}}
<article class="carte article-carte">
    <div class="visuel p1">
        @if($post->imageUrl())
            <img src="{{ $post->imageUrl() }}" alt="" loading="lazy">
        @else
            {!! icone('bulle', 96) !!}
        @endif
    </div>
    <div class="corps">
        <span class="categorie">{{ $post->published_at?->format('d/m/Y') ?? 'Brouillon' }}</span>
        <h3><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
        <p class="petit">{{ $post->excerpt }}</p>
    </div>
</article>
