@php
    $secondaryNews = [
        [
            'date' => '12 Mei 2026',
            'title' => 'Simposium Nasional Energi Cerdas Digelar di Auditorium Utama',
            'summary' => 'Menghadirkan 14 peneliti dan praktisi kelistrikan dari berbagai perguruan tinggi.',
        ],
        [
            'date' => '04 Mei 2026',
            'title' => 'Kolaborasi Kurikulum Analitika Data Bersama Mitra FinTech',
            'summary' => 'Mahasiswa Sistem Informasi berkesempatan mengikuti studi kasus industri nyata.',
        ],
    ];

    $announcements = [
        [
            'category' => 'PENERIMAAN',
            'date' => '20 Mei 2026',
            'title' => 'Pembukaan Seleksi Jalur Prestasi Gelombang II',
            'summary' => 'Pendaftaran minat dan unggah portofolio dibuka hingga 30 Juni 2026.',
            'href' => route('admission-paths.index').'#form-minat',
        ],
        [
            'category' => 'BEASISWA',
            'date' => '15 Mei 2026',
            'title' => 'Beasiswa Penuh Talenta Sains & Olimpiade 2026',
            'summary' => 'Potongan UKT hingga 100% bagi peraih medali kompetisi sains tingkat provinsi dan nasional.',
            'href' => route('admission-paths.index').'#form-minat',
        ],
        [
            'category' => 'KEGIATAN KAMPUS',
            'date' => '09 Mei 2026',
            'title' => 'Jadwal Tur Kampus Terbuka & Konsultasi Prodi',
            'summary' => 'Kunjungan laboratorium terbuka setiap Sabtu pukul 09.00 – 12.00 WIB.',
            'href' => '#fasilitas',
        ],
        [
            'category' => 'AKADEMIK',
            'date' => '02 Mei 2026',
            'title' => 'Kalender Akademik Semester Gasal 2026/2027',
            'summary' => 'Perkuliahan perdana mahasiswa baru dimulai pada 7 September 2026.',
            'href' => '#program-studi',
        ],
    ];
@endphp

<section id="berita-pengumuman" class="bg-dark-ground border-b border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">Berita Terbaru</h2>
                    </div>
                    <a href="#berita-pengumuman" class="font-label text-label-md text-dark-accent hover:text-dark-on-surface transition-colors shrink-0">
                        Arsip Berita
                    </a>
                </div>

                <article class="flex flex-col rounded-md border border-dark-outline bg-dark-surface overflow-hidden transition-colors hover:border-dark-accent">
                    <div class="aspect-video w-full bg-dark-elevated overflow-hidden">
                        <img
                            src="{{ asset('images/news-ai-champion.png') }}"
                            alt="Tim mahasiswa Nova Institut Technology memenangkan kompetisi inovasi kecerdasan buatan"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <header class="flex flex-wrap items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Prestasi Mahasiswa</span>
                            <span class="font-mono text-mono-sm text-dark-on-surface-muted tabular-nums">18 Mei 2026</span>
                        </header>
                        <h3 class="font-title text-title-lg text-dark-on-surface">
                            Tim Riset Teknik Informatika Raih Juara I Kompetisi AI Nasional 2026
                        </h3>
                        <p class="font-body text-body-md text-dark-on-surface-muted text-pretty">
                            Tiga mahasiswa semester enam mengembangkan sistem deteksi dini anomali jaringan listrik berbasis edge computing yang diuji langsung bersama mitra industri.
                        </p>
                    </div>
                </article>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($secondaryNews as $news)
                        <article class="p-gutter-lg rounded-md border border-dark-outline bg-dark-surface flex flex-col gap-gutter-xs transition-colors hover:border-dark-accent">
                            <span class="font-mono text-mono-sm text-dark-accent tabular-nums">{{ $news['date'] }}</span>
                            <h3 class="font-title text-title-md text-dark-on-surface">{{ $news['title'] }}</h3>
                            <p class="font-body text-body-sm text-dark-on-surface-muted">{{ $news['summary'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div id="pengumuman" class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Informasi Resmi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">Pengumuman</h2>
                    </div>
                    <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-dark-accent shrink-0">
                        <span class="w-2 h-2 rounded-full bg-dark-accent" aria-hidden="true"></span>
                        Terbaru
                    </span>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($announcements as $announcement)
                        <a
                            href="{{ $announcement['href'] }}"
                            class="flex flex-col gap-gutter-xs p-gutter-lg rounded-md border border-dark-outline bg-dark-surface transition-colors hover:bg-dark-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                        >
                            <header class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm text-dark-accent">{{ $announcement['category'] }}</span>
                                <span class="font-mono text-mono-sm text-dark-on-surface-muted tabular-nums">{{ $announcement['date'] }}</span>
                            </header>
                            <h3 class="font-title text-title-md text-dark-on-surface">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-body-sm text-dark-on-surface-muted">{{ $announcement['summary'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
