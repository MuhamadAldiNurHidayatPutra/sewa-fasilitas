@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="mt-6">
        {{-- Mobile (simple prev/next) --}}
        <div class="flex justify-between sm:hidden">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default rounded-md leading-5">
                    {!! __('Previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-black bg-white border border-gray-300 rounded-md leading-5 hover:bg-gray-100">
                    {!! __('Previous') !!}
                </a>
            @endif

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-black bg-white border border-gray-300 rounded-md leading-5 hover:bg-gray-100">
                    {!! __('Next') !!}
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default rounded-md leading-5">
                    {!! __('Next') !!}
                </span>
            @endif
        </div>

        {{-- Desktop (showing + full pagination) --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between">
            {{-- Kiri: Showing --}}
            <div>
                <p class="text-sm text-gray-700 leading-5">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            {{-- Kanan: Pagination --}}
            <div>
                <span class="relative z-0 inline-flex shadow-sm rounded-md">
                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default rounded-l-md leading-5">
                            ‹
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                           class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 rounded-l-md leading-5 hover:bg-gray-100">
                            ‹
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @php
                        $lastPage = $paginator->lastPage();
                        $currentPage = $paginator->currentPage();
                        $start = max(4, $currentPage - 2); 
                        $end = min($lastPage - 3, $currentPage + 2);
                    @endphp

                    {{-- Always show first 3 pages --}}
                    @for ($i = 1; $i <= min(3, $lastPage); $i++)
                        @if ($i == $currentPage)
                            <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 cursor-default">{{ $i }}</span>
                        @else
                            <a href="{{ $paginator->url($i) }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 hover:bg-gray-100">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Ellipsis before middle --}}
                    @if ($start > 4)
                        <span class="px-3 py-2 text-sm text-gray-500">...</span>
                    @endif

                    {{-- Pages around current --}}
                    @for ($i = $start; $i <= $end; $i++)
                        @if ($i == $currentPage)
                            <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 cursor-default">{{ $i }}</span>
                        @else
                            <a href="{{ $paginator->url($i) }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 hover:bg-gray-100">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Ellipsis before last --}}
                    @if ($end < $lastPage - 3)
                        <span class="px-3 py-2 text-sm text-gray-500">...</span>
                    @endif

                    {{-- Last 2 pages --}}
                    @for ($i = max($lastPage-1, 4); $i <= $lastPage; $i++)
                        @if ($i == $currentPage)
                            <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 cursor-default">{{ $i }}</span>
                        @else
                            <a href="{{ $paginator->url($i) }}" class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 hover:bg-gray-100">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                           class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-black bg-white border border-gray-300 rounded-r-md leading-5 hover:bg-gray-100">
                            ›
                        </a>
                    @else
                        <span class="relative inline-flex items-center px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 cursor-default rounded-r-md leading-5">
                            ›
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif