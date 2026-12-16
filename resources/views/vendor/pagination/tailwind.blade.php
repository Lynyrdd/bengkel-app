@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="w-full">
        <!-- Mobile: Satu baris rapi -->
        <div class="flex sm:hidden items-center justify-between gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed whitespace-nowrap">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center whitespace-nowrap transition-colors">
                    Sebelumnya
                </a>
            @endif

            <span class="font-mono text-xs text-slate-600 dark:text-slate-300 whitespace-nowrap">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center whitespace-nowrap transition-colors">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed whitespace-nowrap">
                    Berikutnya
                </span>
            @endif
        </div>

        <!-- Desktop -->
        <div class="hidden sm:flex flex-row items-center justify-between gap-3">
            <div class="text-xs text-slate-600 dark:text-slate-400">
                Menampilkan
                <span class="font-mono font-semibold text-slate-900 dark:text-white">{{ $paginator->firstItem() ?? 0 }}</span>
                &ndash;
                <span class="font-mono font-semibold text-slate-900 dark:text-white">{{ $paginator->lastItem() ?? 0 }}</span>
                dari
                <span class="font-mono font-semibold text-slate-900 dark:text-white">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
                data
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center transition-colors">
                        Sebelumnya
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="min-h-[40px] px-2.5 text-xs text-slate-400 dark:text-slate-500 inline-flex items-center">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-w-[40px] min-h-[40px] px-3 rounded-xl bg-blue-800 text-white font-mono text-xs font-semibold inline-flex items-center justify-center">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="min-w-[40px] min-h-[40px] px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 font-mono text-xs font-medium inline-flex items-center justify-center transition-colors">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center transition-colors">
                        Berikutnya
                    </a>
                @else
                    <span aria-disabled="true" class="min-h-[40px] px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed">
                        Berikutnya
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
