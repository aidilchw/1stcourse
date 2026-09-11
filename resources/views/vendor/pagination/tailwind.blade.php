@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">

        {{-- Mobile --}}
        <div class="flex gap-2 items-center justify-between sm:hidden">

            @if ($paginator->onFirstPage())
                <span
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 cursor-not-allowed rounded-md">
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-800 transition">
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-200 rounded-md hover:bg-blue-800 transition">
                    {!! __('pagination.next') !!}
                </a>
            @else
                <span
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 cursor-not-allowed rounded-md">
                    {!! __('pagination.next') !!}
                </span>
            @endif

        </div>

        {{-- Desktop --}}
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">

            <div>
                <p class="text-sm text-gray-600">
                    {!! __('Menampilkan') !!}

                    @if ($paginator->firstItem())
                        <span class="font-semibold">
                            {{ $paginator->firstItem() }}
                        </span>

                        {!! __('sampai') !!}

                        <span class="font-semibold">
                            {{ $paginator->lastItem() }}
                        </span>
                    @else
                        {{ $paginator->count() }}
                    @endif

                    {!! __('dari') !!}

                    <span class="font-semibold">
                        {{ $paginator->total() }}
                    </span>

                    {!! __('data') !!}
                </p>
            </div>

            <div>
                <div class="flex items-center gap-2">

                                        {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <span
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-200 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}"
                            rel="prev"
                            aria-label="{{ __('pagination.previous') }}"
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-200 text-white hover:bg-blue-800 transition duration-200 shadow-sm">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)

                        {{-- Separator --}}
                        @if (is_string($element))
                            <span class="px-2 text-gray-500">
                                {{ $element }}
                            </span>
                        @endif

                        {{-- Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)

                                {{-- Active Page --}}
                                @if ($page == $paginator->currentPage())

                                    <span
                                        class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-200 text-white font-semibold shadow-md">
                                        {{ $page }}
                                    </span>

                                @else

                                    <a href="{{ $url }}"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                                        class="w-7 h-7 flex items-center justify-center rounded-full border border-blue-600 text-blue-800 hover:bg-blue-800 hover:text-white transition duration-200">
                                        {{ $page }}
                                    </a>

                                @endif

                            @endforeach
                        @endif

                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}"
                            rel="next"
                            aria-label="{{ __('pagination.next') }}"
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-blue-200 text-white hover:bg-blue-800 transition duration-200 shadow-sm">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <span
                            class="w-7 h-7 flex items-center justify-center rounded-full bg-gray-200 text-gray-400 cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    @endif

                </div>
            </div>

        </div>
    </nav>
@endif