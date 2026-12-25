@php
    $facilities = [
        [
            'category' => 'Literasi & Riset',
            'title' => 'Perpustakaan Pusat & Ruang Kolaborasi',
            'description' => 'Dilengkapi akses basis data jurnal IEEE dan ACM, ruang diskusi kelompok kedap suara, serta area baca berkapasitas 450 mahasiswa.',
            'image' => 'images/facility-library.png',
            'alt' => 'Perpustakaan Pusat dan Ruang Belajar Kolaboratif Nova Institut Technology',
        ],
        [
            'category' => 'Konferensi & Kuliah Umum',
            'title' => 'Auditorium Utama Nova',
            'description' => 'Ruang konferensi berakustik presisi berkapasitas 600 kursi untuk seminar internasional, sidang terbuka, dan pameran inovasi.',
            'image' => 'images/facility-auditorium.png',
            'alt' => 'Auditorium Utama Nova Institut Technology',
        ],
        [
            'category' => 'Rekayasa & Purwarupa',
            'title' => 'Lab Robotika & Sistem Tertanam',
            'description' => 'Fasilitas pengujian rangkaian elektronika daya, lengan robotik industri, osiloskop digital, dan studio fabrikasi PCB mandiri.',
            'image' => 'images/facility-robotics.png',
            'alt' => 'Laboratorium Robotika dan Teknik Elektro Nova Institut Technology',
        ],
    ];
@endphp

<section id="fasilitas" class="bg-dark-surface border-b border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Infrastruktur Akademik</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">Fasilitas Unggulan Kampus</h2>
            </div>
            <p class="font-body text-body-md text-dark-on-surface-muted max-w-md">
                Lingkungan belajar modern yang dirancang untuk mendukung eksperimen teknik, studi literatur, dan kolaborasi lintas disiplin.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($facilities as $facility)
                <article class="h-full flex flex-col rounded-md border border-dark-outline bg-dark-ground overflow-hidden transition-colors hover:border-dark-accent">
                    <div class="aspect-video w-full bg-dark-elevated overflow-hidden">
                        <img
                            src="{{ asset($facility['image']) }}"
                            alt="{{ $facility['alt'] }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                        <header class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">{{ $facility['category'] }}</span>
                            <h3 class="font-title text-title-lg text-dark-on-surface">{{ $facility['title'] }}</h3>
                        </header>
                        <div>
                            <p class="font-body text-body-md text-dark-on-surface-muted">{{ $facility['description'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
