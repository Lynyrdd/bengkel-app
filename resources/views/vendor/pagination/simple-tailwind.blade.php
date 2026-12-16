@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-between gap-3">
        <div class="text-xs text-slate-600 dark:text-slate-400">
            Halaman <span class="font-mono font-semibold text-slate-900 dark:text-white">{{ $paginator->currentPage() }}</span>
        </div>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="min-h-[40px] px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="min-h-[40px] px-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center transition-colors">
                    Sebelumnya
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="min-h-[40px] px-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-medium inline-flex items-center transition-colors">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true" class="min-h-[40px] px-4 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-400 dark:text-slate-600 text-xs font-medium inline-flex items-center cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
