<section id="daftar-minat" class="bg-dark-ground">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="rounded-lg bg-dark-elevated text-dark-on-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl lg:p-section-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-2xl">
                <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Penerimaan Mahasiswa Baru</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-dark-on-surface text-balance">
                    Siap Memulai Perjalanan Akademik di Nova Institut Technology?
                </h2>
                <p class="font-body text-body-md text-dark-on-surface-muted text-pretty">
                    Daftarkan minat Anda sekarang untuk mendapatkan jadwal seleksi, informasi beasiswa, dan undangan Tur Kampus Terbuka.
                </p>
            </div>

            <a
                href="{{ route('admission-paths.index') }}#form-minat"
                class="w-full sm:w-auto shrink-0 min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-on-surface"
            >
                <span>Daftar Minat</span>
                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</section>
