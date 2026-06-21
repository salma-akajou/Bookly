@if ($paginator->hasPages())
    <nav class="flex items-center gap-x-1 justify-end" aria-label="Pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <button type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-400 bg-white border border-gray-200 cursor-not-allowed opacity-50" disabled>
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span>Précédent</span>
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-bookly-black bg-white border border-gray-200 hover:bg-gray-50 focus:outline-none focus:bg-gray-100 transition-colors">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                <span>Précédent</span>
            </a>
        @endif

        <div class="flex items-center gap-x-1">
            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="min-h-[38px] min-w-[38px] flex justify-center items-center text-gray-400 py-2 px-3 text-sm rounded-lg">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="min-h-[38px] min-w-[38px] flex justify-center items-center bg-bookly-olive text-white py-2 px-3 text-sm rounded-lg font-black shadow-sm" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="min-h-[38px] min-w-[38px] flex justify-center items-center text-bookly-black bg-white border border-gray-200 hover:bg-gray-50 py-2 px-3 text-sm rounded-lg focus:outline-none focus:bg-gray-100 transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-bookly-black bg-white border border-gray-200 hover:bg-gray-50 focus:outline-none focus:bg-gray-100 transition-colors">
                <span>Suivant</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        @else
            <button type="button" class="min-h-[38px] min-w-[38px] py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-400 bg-white border border-gray-200 cursor-not-allowed opacity-50" disabled>
                <span>Suivant</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        @endif
    </nav>
@endif
