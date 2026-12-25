<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin Admisi — Nova Institut Technology')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-ground text-dark-on-surface font-body antialiased selection:bg-dark-accent selection:text-on-dark-accent">
    @php
        $isPaths = request()->routeIs('admin.admission-paths.*');
        $isInquiries = request()->routeIs('admin.inquiries.*');
    @endphp

    <div
        class="min-h-screen flex flex-col"
        x-data="{
            navOpen: false,
            deleteModal: {
                open: false,
                action: '',
                title: 'Konfirmasi Hapus Data',
                message: '',
            },
            openDelete(action, itemName, extra = '') {
                this.deleteModal.action = action;
                this.deleteModal.message = extra
                    ? `Apakah Anda yakin ingin menghapus "${itemName}"? ${extra}`
                    : `Apakah Anda yakin ingin menghapus "${itemName}"? Tindakan ini tidak dapat dibatalkan.`;
                this.deleteModal.open = true;
            },
            openDeleteFromEl(el) {
                this.openDelete(el.dataset.deleteAction || '', el.dataset.deleteName || '', el.dataset.deleteExtra || '');
            },
            closeDelete() {
                this.deleteModal.open = false;
                this.deleteModal.action = '';
            }
        }"
        @keydown.escape.window="navOpen = false; closeDelete()"
    >
        <!-- Admin Shell Header -->
        <header class="sticky top-0 z-40 bg-dark-ground border-b border-dark-outline">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
                <a
                    href="{{ route('admin.admission-paths.index') }}"
                    class="flex items-center gap-gutter-sm min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent rounded-control"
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
                            Panel Admin Admisi
                        </span>
                    </div>
                </a>

                <nav aria-label="Navigasi Admin" class="hidden lg:flex items-center gap-gutter-lg shrink-0">
                    <a
                        href="{{ route('admin.admission-paths.index') }}"
                        @if ($isPaths) aria-current="page" @endif
                        class="{{ $isPaths
                            ? 'font-label text-label-lg font-bold text-dark-accent border-b-2 border-dark-accent py-1 transition-colors whitespace-nowrap'
                            : 'font-label text-label-lg text-dark-on-surface-muted hover:text-dark-accent py-1 transition-colors whitespace-nowrap' }}"
                    >
                        Jalur Seleksi
                    </a>
                    <a
                        href="{{ route('admin.inquiries.index') }}"
                        @if ($isInquiries) aria-current="page" @endif
                        class="{{ $isInquiries
                            ? 'font-label text-label-lg font-bold text-dark-accent border-b-2 border-dark-accent py-1 transition-colors whitespace-nowrap'
                            : 'font-label text-label-lg text-dark-on-surface-muted hover:text-dark-accent py-1 transition-colors whitespace-nowrap' }}"
                    >
                        Data Peminat
                    </a>
                    <a
                        href="{{ route('admission-paths.index') }}"
                        class="font-label text-label-lg text-dark-on-surface-muted hover:text-dark-accent py-1 transition-colors whitespace-nowrap"
                    >
                        Lihat Halaman Publik
                    </a>
                </nav>

                <div class="flex items-center gap-gutter-sm shrink-0">
                    <span class="hidden md:inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-dark-surface border border-dark-outline font-label text-label-sm text-dark-on-surface max-w-[200px]">
                        <svg class="w-4 h-4 text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 20a7 7 0 0 1 14 0" />
                        </svg>
                        <span class="truncate">{{ auth()->user()->name }}</span>
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button
                            type="submit"
                            class="min-h-[44px] inline-flex items-center justify-center gap-gutter-xs px-gutter-md rounded-control border border-dark-outline bg-dark-surface text-dark-on-surface font-label text-label-md hover:bg-dark-elevated transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent whitespace-nowrap"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>

                    <button
                        type="button"
                        @click="navOpen = !navOpen"
                        :aria-expanded="navOpen.toString()"
                        aria-label="Buka menu navigasi admin"
                        aria-controls="admin-mobile-drawer"
                        class="lg:hidden inline-flex items-center justify-center w-11 h-11 min-w-[44px] min-h-[44px] rounded-control border border-dark-outline bg-dark-surface text-dark-on-surface hover:bg-dark-elevated transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                    >
                        <svg x-show="!navOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="navOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6l-12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Admin Drawer -->
            <div
                id="admin-mobile-drawer"
                x-show="navOpen"
                x-cloak
                x-transition
                class="lg:hidden border-t border-dark-outline bg-dark-surface px-gutter-md py-gutter-md"
            >
                <nav aria-label="Navigasi seluler admin" class="flex flex-col gap-gutter-xs">
                    <a
                        href="{{ route('admin.admission-paths.index') }}"
                        @click="navOpen = false"
                        class="{{ $isPaths
                            ? 'min-h-[44px] px-gutter-md flex items-center rounded-control bg-dark-elevated font-label text-label-lg font-bold text-dark-accent'
                            : 'min-h-[44px] px-gutter-md flex items-center rounded-control font-label text-label-lg text-dark-on-surface-muted hover:bg-dark-elevated/50 hover:text-dark-on-surface transition-colors' }}"
                    >
                        Jalur Seleksi
                    </a>
                    <a
                        href="{{ route('admin.inquiries.index') }}"
                        @click="navOpen = false"
                        class="{{ $isInquiries
                            ? 'min-h-[44px] px-gutter-md flex items-center rounded-control bg-dark-elevated font-label text-label-lg font-bold text-dark-accent'
                            : 'min-h-[44px] px-gutter-md flex items-center rounded-control font-label text-label-lg text-dark-on-surface-muted hover:bg-dark-elevated/50 hover:text-dark-on-surface transition-colors' }}"
                    >
                        Data Peminat
                    </a>
                    <a
                        href="{{ route('admission-paths.index') }}"
                        @click="navOpen = false"
                        class="min-h-[44px] px-gutter-md flex items-center rounded-control font-label text-label-lg text-dark-on-surface-muted hover:bg-dark-elevated/50 hover:text-dark-on-surface transition-colors"
                    >
                        Lihat Halaman Publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-gutter-xs pt-gutter-sm border-t border-dark-outline">
                        @csrf
                        <button
                            type="submit"
                            class="w-full min-h-[44px] px-gutter-md inline-flex items-center justify-center gap-gutter-xs rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-md hover:bg-dark-elevated transition-colors"
                        >
                            <span>Keluar ({{ auth()->user()->name }})</span>
                        </button>
                    </form>
                </nav>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-gutter-md lg:px-gutter-xl py-gutter-xl flex flex-col gap-gutter-lg">
            @if (session('success'))
                <div role="status" class="p-gutter-md rounded-md bg-status-success-bg border border-status-success-border text-status-success-text flex items-start gap-gutter-sm">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <p class="font-body text-body-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="p-gutter-md rounded-md bg-status-error-bg border border-status-error-border text-status-error-text flex items-start gap-gutter-sm">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v4m0 4h.01" />
                    </svg>
                    <p class="font-body text-body-sm">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-dark-outline bg-dark-ground">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-xs font-body text-body-sm text-dark-on-surface-muted">
                <span>© 2026 Nova Institut Technology · Panel Admin Admisi.</span>
                <span>Bahasa Indonesia · Tahun Akademik 2026/2027</span>
            </div>
        </footer>

        <x-confirm-delete-modal />
    </div>
</body>
</html>
