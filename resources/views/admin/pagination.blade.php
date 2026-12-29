@if($paginator->hasPages())
    <nav class="pagination" aria-label="Pages">
        @if($paginator->onFirstPage())
            <span></span>
        @else
            <a class="btn btn-clair btn-petit" href="{{ $paginator->previousPageUrl() }}">← Plus récentes</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())
            <a class="btn btn-clair btn-petit" href="{{ $paginator->nextPageUrl() }}">Plus anciennes →</a>
        @else
            <span></span>
        @endif
    </nav>
@endif
