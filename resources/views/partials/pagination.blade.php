{{-- Pagination numérotée, utilisée sur le site et dans l'administration. --}}
@if($paginator->hasPages())
    @php
        $actuelle = $paginator->currentPage();
        $derniere = $paginator->lastPage();
        // Pages affichées : la première, la dernière et celles autour de la page en cours.
        $pages = array_values(array_unique(array_filter(
            [1, $actuelle - 1, $actuelle, $actuelle + 1, $derniere],
            fn ($n) => $n >= 1 && $n <= $derniere
        )));
        sort($pages);
        $precedente = 0;
    @endphp
    <nav class="pagination" aria-label="Pagination">
        @if($paginator->onFirstPage())
            <span class="pg inactif" aria-hidden="true">←</span>
        @else
            <a class="pg" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente">←</a>
        @endif

        @foreach($pages as $numero)
            @if($numero - $precedente > 1)<span class="pg points" aria-hidden="true">…</span>@endif
            @if($numero === $actuelle)
                <span class="pg actuelle" aria-current="page">{{ $numero }}</span>
            @else
                <a class="pg" href="{{ $paginator->url($numero) }}" aria-label="Page {{ $numero }}">{{ $numero }}</a>
            @endif
            @php $precedente = $numero; @endphp
        @endforeach

        @if($paginator->hasMorePages())
            <a class="pg" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante">→</a>
        @else
            <span class="pg inactif" aria-hidden="true">→</span>
        @endif
    </nav>
@endif
