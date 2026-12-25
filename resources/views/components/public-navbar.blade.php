@php
    $isHome = request()->routeIs('home');
    $isAdmissionPaths = request()->routeIs('admission-paths.index');

    $navItems = [
        ['label' => 'Beranda', 'href' => route('home').'#beranda', 'active' => $isHome],
        ['label' => 'Sambutan Rektor', 'href' => route('home').'#sambutan-rektor', 'active' => false],
        ['label' => 'Visi & Misi', 'href' => route('home').'#visi-misi', 'active' => false],
        ['label' => 'Program Studi', 'href' => route('home').'#program-studi', 'active' => false],
        ['label' => 'Jalur Seleksi', 'href' => route('admission-paths.index'), 'active' => $isAdmissionPaths],
        ['label' => 'Fasilitas', 'href' => route('home').'#fasilitas', 'active' => false],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 bg-dark-ground border-b border-dark-outline"
>
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a
            href="{{ route('home') }}#beranda"
            @click="open = false"
            class="flex items-center gap-gutter-sm min-w-0 shrink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent rounded-control"
        >
            <div class="p-gutter-xs rounded-control bg-light-surface shrink-0">
                <img
                    src="{{ asset('images/logo-nova.png') }}"
                    alt="Logo Nova Institut Technology"
                    class="h-9 w-9 sm:h-10 sm:w-10 object-contain"
                >
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-body-md sm:text-title-md text-dark-on-surface leading-tight truncate">
                    Nova Institut Technology
                </span>
                <span class="font-label text-[11px] sm:text-label-sm text-dark-accent truncate">
                    Inovasi · Riset · Integritas
                </span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg shrink-0">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="{{ $item['active']
                        ? 'font-label text-label-lg text-dark-accent font-bold border-b-2 border-dark-accent py-1 transition-colors whitespace-nowrap'
                        : 'font-label text-label-lg text-dark-on-surface-muted hover:text-dark-accent py-1 transition-colors whitespace-nowrap' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a
                href="{{ route('admission-paths.index') }}#form-minat"
                class="hidden sm:inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-lg py-gutter-sm rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-md shadow-dark-accent/20 transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent focus-visible:ring-offset-2 focus-visible:ring-offset-dark-ground active:scale-95 whitespace-nowrap"
            >
                <span>Daftar Minat</span>
            </a>

            <button
                type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Buka menu navigasi"
                aria-controls="mobile-nav-drawer"
                class="lg:hidden inline-flex items-center justify-center w-11 h-11 min-w-[44px] min-h-[44px] rounded-control border border-dark-outline bg-dark-surface text-dark-on-surface transition-colors hover:bg-dark-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
            >
                <svg x-show="!open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6l-12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div
        id="mobile-nav-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="lg:hidden border-t border-dark-outline bg-dark-surface px-gutter-md py-gutter-md"
    >
        <nav aria-label="Navigasi seluler" class="flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @click="open = false"
                    @if ($item['active']) aria-current="page" @endif
                    class="{{ $item['active']
                        ? 'min-h-[44px] px-gutter-md flex items-center rounded-control bg-dark-elevated font-label text-label-lg font-bold text-dark-accent'
                        : 'min-h-[44px] px-gutter-md flex items-center rounded-control font-label text-label-lg text-dark-on-surface-muted hover:bg-dark-elevated/50 hover:text-dark-on-surface transition-colors' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a
                href="{{ route('admission-paths.index') }}#form-minat"
                @click="open = false"
                class="mt-gutter-sm w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-md shadow-dark-accent/20 hover:bg-dark-accent-hover transition-colors"
            >
                <span>Daftar Minat</span>
            </a>
        </nav>
    </div>
</header>
