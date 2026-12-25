<section id="beranda" class="bg-dark-ground border-b border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex items-center gap-gutter-sm">
                    <span role="status" class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-dark-elevated text-dark-accent border border-dark-outline">
                        <span class="font-label text-label-sm">Penerimaan Mahasiswa Baru 2026/2027</span>
                    </span>
                </div>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-dark-on-surface text-balance">
                    Mencetak Inovator Teknologi Masa Depan Indonesia
                </h1>

                <p class="font-body text-body-lg text-dark-on-surface-muted text-pretty max-w-prose">
                    Nova Institut Technology memadukan kurikulum berbasis riset terapan, laboratorium berstandar industri, dan kolaborasi teknologi nasional untuk melahirkan talenta rekayasa unggul.
                </p>

                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a
                        href="{{ route('admission-paths.index') }}#form-minat"
                        class="min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-lg shadow-dark-accent/20 transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent focus-visible:ring-offset-2 focus-visible:ring-offset-dark-ground active:scale-95"
                    >
                        <span>Daftar Minat</span>
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>

                    <a
                        href="#program-studi"
                        class="min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-control border border-dark-outline bg-dark-surface text-dark-on-surface font-label text-label-lg transition-colors hover:bg-dark-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent focus-visible:ring-offset-2 focus-visible:ring-offset-dark-ground"
                    >
                        <span>Jelajahi Program</span>
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-gutter-sm sm:gap-gutter-md pt-gutter-lg border-t border-dark-outline">
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <span class="font-headline text-title-lg sm:text-headline-sm text-dark-accent tabular-nums">12.400+</span>
                        <span class="font-body text-body-sm text-dark-on-surface-muted">Mahasiswa Aktif</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <span class="font-headline text-title-lg sm:text-headline-sm text-dark-accent tabular-nums">94%</span>
                        <span class="font-body text-body-sm text-dark-on-surface-muted">Serapan Industri</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs min-w-0">
                        <span class="font-headline text-title-lg sm:text-headline-sm text-dark-accent tabular-nums">18</span>
                        <span class="font-body text-body-sm text-dark-on-surface-muted">Lab Riset Terpadu</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-dark-outline bg-dark-surface">
                    <img
                        src="{{ asset('images/campus-hero.png') }}"
                        alt="Gedung utama kampus Nova Institut Technology dengan mahasiswa berdiskusi di halaman"
                        class="w-full aspect-video object-cover"
                    >
                    <div class="px-gutter-md sm:px-gutter-lg py-gutter-md bg-dark-elevated text-dark-on-surface flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-xs sm:gap-gutter-md">
                        <span class="font-label text-label-md text-dark-on-surface">
                            Kampus Terpadu Sains &amp; Teknologi — Tangerang Selatan
                        </span>
                        <span class="font-mono text-mono-sm text-dark-accent shrink-0">
                            AKREDITASI UNGGUL
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
