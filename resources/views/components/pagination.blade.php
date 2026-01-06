@if ($paginator->hasPages())
<nav class="flex items-center justify-center gap-2 mt-20">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="px-4 py-2 rounded-xl border border-gray-200
                     text-gray-400 cursor-not-allowed bg-white">
            ←
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="px-4 py-2 rounded-xl border border-gray-300 bg-white
                  text-gray-700 font-semibold
                  hover:bg-pink-50 hover:text-pink-600
                  hover:border-pink-300 transition">
            ←
        </a>
    @endif

    {{-- Pages --}}
    @foreach ($elements as $element)
        {{-- Dots --}}
        @if (is_string($element))
            <span class="px-4 py-2 text-gray-400">
                {{ $element }}
            </span>
        @endif

        {{-- Page Links --}}
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="px-4 py-2 rounded-xl
                                 bg-pink-600 text-white font-bold shadow-md">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}"
                       class="px-4 py-2 rounded-xl border border-gray-300
                              bg-white text-gray-700 font-semibold
                              hover:bg-pink-50 hover:text-pink-600
                              hover:border-pink-300 transition">
                        {{ $page }}
                    </a>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="px-4 py-2 rounded-xl border border-gray-300 bg-white
                  text-gray-700 font-semibold
                  hover:bg-pink-50 hover:text-pink-600
                  hover:border-pink-300 transition">
            →
        </a>
    @else
        <span class="px-4 py-2 rounded-xl border border-gray-200
                     text-gray-400 cursor-not-allowed bg-white">
            →
        </span>
    @endif

</nav>
@endif
