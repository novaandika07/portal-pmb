@php
    $missions = [
        [
            'title' => 'Pendidikan Berbasis Proyek',
            'description' => 'Menyelenggarakan pembelajaran teknik dan komputasi yang selaras dengan tantangan industri mutakhir.',
        ],
        [
            'title' => 'Riset Terapan & Paten',
            'description' => 'Mendorong publikasi ilmiah bereputasi serta hilirisasi purwarupa karya dosen dan mahasiswa.',
        ],
        [
            'title' => 'Kemitraan Industri Global',
            'description' => 'Memperluas jejaring magang terstruktur, laboratorium bersama, dan pertukaran riset internasional.',
        ],
        [
            'title' => 'Pengabdian Teknologi Tepat Guna',
            'description' => 'Menghadirkan solusi digital dan energi terbarukan bagi komunitas serta UMKM di seluruh Indonesia.',
        ],
    ];
@endphp

<section id="visi-misi" class="bg-dark-ground border-b border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="flex flex-col gap-gutter-sm mb-gutter-xl">
            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Arah Institusi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">Visi &amp; Misi</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <article class="lg:col-span-5 rounded-lg bg-dark-elevated text-dark-on-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <div class="w-12 h-12 rounded-control bg-dark-accent text-on-dark-accent flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </div>
                    <h3 class="font-headline text-headline-md text-dark-on-surface">Visi 2035</h3>
                    <p class="font-body text-body-lg text-dark-on-surface-muted text-pretty">
                        Menjadi institut teknologi rujukan di Asia Tenggara yang unggul dalam riset terapan, rekayasa cerdas, dan pengembangan inovasi berkelanjutan untuk kemandirian bangsa.
                    </p>
                </div>
                <div class="pt-gutter-md border-t border-dark-surface">
                    <span class="font-mono text-mono-sm text-dark-accent">UNGGUL · ADAPTIF · BERINTEGRITAS</span>
                </div>
            </article>

            <article class="lg:col-span-7 rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex items-center gap-gutter-md">
                    <div class="w-12 h-12 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1Z" />
                            <path d="M4 22v-7" />
                        </svg>
                    </div>
                    <h3 class="font-headline text-headline-md text-dark-on-surface">Misi Utama</h3>
                </div>

                <ul class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                    @foreach ($missions as $mission)
                        <li class="flex flex-col gap-gutter-xs p-gutter-md rounded-control bg-dark-ground border border-dark-outline">
                            <span class="font-title text-title-md text-dark-accent">{{ $mission['title'] }}</span>
                            <p class="font-body text-body-sm text-dark-on-surface-muted">{{ $mission['description'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </article>
        </div>
    </div>
</section>
