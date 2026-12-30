@if ($paginator->hasPages())
<nav class="pager-wrap" aria-label="Pagination">
    <div class="pager-inner">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="pager-btn pager-disabled" aria-disabled="true">&lsaquo; Prev</span>
        @else
            <a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pager-btn pager-dots">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pager-btn pager-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pager-btn" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rsaquo;</a>
        @else
            <span class="pager-btn pager-disabled" aria-disabled="true">Next &rsaquo;</span>
        @endif

    </div>
    <div class="pager-info">
        Showing {{ $paginator->firstItem() }} &ndash; {{ $paginator->lastItem() }} of {{ $paginator->total() }} bookings
    </div>
</nav>
@endif
