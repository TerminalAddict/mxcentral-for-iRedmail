@if ($paginator->hasPages())
    <nav class="pagination-nav" aria-label="{{ __('Pagination Navigation') }}">
        @if ($paginator->onFirstPage())
            <span class="pagination-nav__control" aria-disabled="true">{{ __('Previous') }}</span>
        @else
            <a class="pagination-nav__control" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('Previous') }}</a>
        @endif

        @foreach ($elements ?? [] as $element)
            @if (is_string($element))
                <span class="pagination-nav__ellipsis">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination-nav__control" aria-current="page" aria-label="{{ __('Page :page', ['page' => $page]) }}">{{ $page }}</span>
                    @else
                        <a class="pagination-nav__control" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination-nav__control" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('Next') }}</a>
        @else
            <span class="pagination-nav__control" aria-disabled="true">{{ __('Next') }}</span>
        @endif
    </nav>
@endif
