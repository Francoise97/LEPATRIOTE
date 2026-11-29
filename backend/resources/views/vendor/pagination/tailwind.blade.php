@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <div>
            @if ($paginator->onFirstPage())
                <span class="pg-item pg-disabled" aria-disabled="true">‹</span>
            @else
                <a class="pg-item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Page précédente">‹</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pg-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"><span class="pg-item pg-current">{{ $page }}</span></span>
                        @else
                            <a class="pg-item" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pg-item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Page suivante">›</a>
            @else
                <span class="pg-item pg-disabled" aria-disabled="true">›</span>
            @endif
        </div>
    </nav>
@endif
