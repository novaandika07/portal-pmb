@props(['programs' => []])

<section id="program-studi" class="bg-dark-surface border-b border-dark-outline">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div class="flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Fakultas Teknologi &amp; Rekayasa</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">Program Studi Sarjana</h2>
            </div>
            <p class="font-body text-body-md text-dark-on-surface-muted max-w-md">
                Tiga program studi unggulan yang dirancang untuk membekali mahasiswa dengan kompetensi teknis mendalam dan pengalaman praktik langsung.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($programs as $program)
                @php
                    $isHighlighted = $program['highlighted'] ?? false;
                    $icon = $program['icon'] ?? 'terminal';
                @endphp
                <article class="h-full flex flex-col justify-between p-gutter-lg rounded-md border border-dark-outline bg-dark-ground gap-gutter-md transition-colors hover:border-dark-accent">
                    <div class="flex flex-col gap-gutter-md">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <div class="{{ $isHighlighted
                                ? 'w-11 h-11 rounded-control bg-dark-accent text-on-dark-accent flex items-center justify-center shrink-0'
                                : 'w-11 h-11 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center shrink-0' }}">
                                @if ($icon === 'analytics')
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <path d="M8 16v-5M12 16V8M16 16v-3" />
                                    </svg>
                                @elseif ($icon === 'memory')
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="7" y="7" width="10" height="10" rx="1" />
                                        <path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4" />
                                    </svg>
                                @else
                                    <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="16" rx="2" />
                                        <path d="m7 9 3 3-3 3M13 15h4" />
                                    </svg>
                                @endif
                            </div>
                            <span class="font-mono text-mono-sm text-dark-accent">
                                {{ $program['level'] }}@if (! empty($program['accreditation'])) · {{ $program['accreditation'] }}@endif
                            </span>
                        </div>

                        <header class="flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-title-lg text-dark-on-surface">{{ $program['name'] }}</h3>
                            @if (! empty($program['degree']))
                                <p class="font-body text-body-sm text-dark-on-surface-muted">{{ $program['degree'] }}</p>
                            @endif
                        </header>

                        <div>
                            <p class="font-body text-body-md text-dark-on-surface-muted text-pretty">
                                {{ $program['description'] }}
                            </p>
                        </div>
                    </div>

                    <footer class="pt-gutter-md border-t border-dark-outline flex items-center justify-between">
                        <a
                            href="{{ route('admission-paths.index', ['program' => $program['name']]) }}#form-minat"
                            class="min-h-[44px] inline-flex items-center gap-gutter-xs font-label text-label-md text-dark-accent hover:text-dark-on-surface transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent rounded-control"
                        >
                            <span>Daftar Minat Prodi</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </footer>
                </article>
            @endforeach
        </div>
    </div>
</section>
