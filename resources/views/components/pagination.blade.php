@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md px-gutter-lg py-gutter-md border-t border-dark-outline">
        <p class="font-body text-body-sm text-dark-on-surface-muted tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>

        <div class="flex flex-wrap items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <span class="min-h-[40px] px-gutter-md inline-flex items-center rounded-control border border-dark-outline-soft text-dark-on-surface-muted/50 font-label text-label-sm">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="min-h-[40px] px-gutter-md inline-flex items-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-sm hover:border-dark-accent hover:text-dark-accent transition-colors">
                    Sebelumnya
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-gutter-sm font-mono text-mono-sm text-dark-on-surface-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="min-w-[40px] min-h-[40px] px-gutter-sm inline-flex items-center justify-center rounded-control bg-dark-accent text-on-dark-accent font-label text-label-sm font-bold tabular-nums">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="min-w-[40px] min-h-[40px] px-gutter-sm inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-sm hover:border-dark-accent hover:text-dark-accent transition-colors tabular-nums">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="min-h-[40px] px-gutter-md inline-flex items-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-sm hover:border-dark-accent hover:text-dark-accent transition-colors">
                    Berikutnya
                </a>
            @else
                <span class="min-h-[40px] px-gutter-md inline-flex items-center rounded-control border border-dark-outline-soft text-dark-on-surface-muted/50 font-label text-label-sm">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
