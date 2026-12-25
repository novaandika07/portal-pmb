@php
    $footerPrograms = config('pmb.study_programs', []);
@endphp

<footer class="bg-dark-surface text-dark-on-surface border-t border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-dark-outline">
            <div class="md:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <div class="p-gutter-xs rounded-control bg-light-surface shrink-0">
                        <img
                            src="{{ asset('images/logo-nova.png') }}"
                            alt="Logo Nova Institut Technology"
                            class="h-10 w-10 object-contain"
                        >
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-headline text-title-lg text-dark-on-surface leading-tight">Nova Institut Technology</span>
                        <span class="font-body text-body-sm text-dark-on-surface-muted">Kampus Inovasi &amp; Rekayasa Teknologi</span>
                    </div>
                </div>
                <p class="font-body text-body-sm text-dark-on-surface-muted max-w-sm">
                    Jl. Teknologi Raya No. 88, Kawasan Sains Terpadu, Tangerang Selatan, Banten 15314, Indonesia.
                </p>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-dark-accent">Program Studi</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-dark-on-surface-muted">
                    @foreach ($footerPrograms as $program)
                        <li>
                            <a href="{{ route('home') }}#program-studi" class="hover:text-dark-accent transition-colors">
                                {{ $program['level'] }} {{ $program['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-dark-accent">Layanan Admisi</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-dark-on-surface-muted">
                    <li class="flex items-center gap-gutter-sm">
                        <svg class="w-[18px] h-[18px] text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                        <span class="break-all">admisi@novatech.ac.id</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <svg class="w-[18px] h-[18px] text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92Z" />
                        </svg>
                        <span class="tabular-nums">(021) 5088-2400</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <svg class="w-[18px] h-[18px] text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                        <span>Senin – Sabtu, 08.00 – 16.00 WIB</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm font-body text-body-sm text-dark-on-surface-muted">
            <span>© 2026 Nova Institut Technology. Seluruh hak cipta dilindungi.</span>
            <span>Bahasa Indonesia · Kampus Teknologi Indonesia</span>
        </div>
    </div>
</footer>
