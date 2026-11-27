@if ($paginator->hasPages())
    <nav class="mp-pagination" role="navigation" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="mp-pagination-btn is-disabled" aria-disabled="true">Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="mp-pagination-btn" rel="prev">Prev</a>
        @endif

        <div class="mp-pagination-pages">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="mp-pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="mp-pagination-page is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="mp-pagination-page">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="mp-pagination-btn" rel="next">Next</a>
        @else
            <span class="mp-pagination-btn is-disabled" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif