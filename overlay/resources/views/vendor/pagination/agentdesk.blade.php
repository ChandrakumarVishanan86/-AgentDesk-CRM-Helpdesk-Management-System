@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="off">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
        @endif

        <span aria-current="page" class="on">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
        @else
            <span class="off">Next</span>
        @endif
    </nav>
@endif
