<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Admisi — Nova Institut Technology</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-ground text-dark-on-surface font-body antialiased selection:bg-dark-accent selection:text-on-dark-accent">
    <div class="min-h-screen flex flex-col justify-between px-gutter-md py-gutter-xl">
        <!-- Top Return Bar -->
        <header class="max-w-5xl w-full mx-auto flex flex-wrap items-center justify-between gap-gutter-sm">
            <a
                href="{{ route('home') }}"
                class="min-h-[44px] inline-flex items-center gap-gutter-sm text-dark-on-surface-muted hover:text-dark-accent font-label text-label-md transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent rounded-control px-gutter-sm py-gutter-xs"
            >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5m6 6-6-6 6-6" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>

            <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-dark-surface border border-dark-outline font-label text-label-sm text-dark-accent">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z" />
                    <rect x="9.5" y="11" width="5" height="4" rx="1" />
                    <path d="M10.5 11V9.5a1.5 1.5 0 0 1 3 0V11" />
                </svg>
                <span>Portal Internal Admisi</span>
            </span>
        </header>

        <!-- Centered Auth Card -->
        <main class="flex-1 flex items-center justify-center py-section-sm">
            <section
                aria-labelledby="login-heading"
                x-data="{ showPassword: false, showForgot: false }"
                class="w-full max-w-md bg-dark-surface border border-dark-outline rounded-lg p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg"
            >
                <!-- Brand Header -->
                <div class="flex flex-col items-center text-center gap-gutter-md">
                    <div class="p-gutter-sm rounded-md bg-light-surface inline-flex items-center justify-center">
                        <img
                            src="{{ asset('images/logo-nova.png') }}"
                            alt="Logo Nova Institut Technology"
                            class="h-12 w-12 object-contain"
                        >
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Nova Institut Technology</span>
                        <h1 id="login-heading" class="font-headline text-headline-sm text-dark-on-surface text-balance">
                            Masuk Admin Admisi
                        </h1>
                        <p class="font-body text-body-sm text-dark-on-surface-muted text-pretty">
                            Kelola jalur seleksi masuk, kuota penerimaan, dan data calon mahasiswa baru.
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="p-gutter-md rounded-control bg-status-error-bg border border-status-error-border flex items-start gap-gutter-sm">
                        <svg class="w-4 h-4 text-status-error-text shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4m0 4h.01" />
                        </svg>
                        <p class="font-body text-body-sm text-status-error-text">
                            {{ $errors->first() }}
                        </p>
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="p-gutter-md rounded-control bg-status-success-bg border border-status-success-border flex items-start gap-gutter-sm">
                        <svg class="w-4 h-4 text-status-success-text shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <p class="font-body text-body-sm text-status-success-text">
                            {{ session('status') }}
                        </p>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login.attempt') }}" novalidate class="flex flex-col gap-gutter-md">
                    @csrf

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="admin-email" class="font-label text-label-md text-dark-on-surface">
                            Email Institusi
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-dark-on-surface-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="m3 7 9 6 9-6" />
                            </svg>
                            <input
                                type="email"
                                id="admin-email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@novatech.ac.id"
                                autocomplete="email"
                                required
                                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                class="min-h-[44px] w-full pl-10 pr-gutter-md py-gutter-sm rounded-control bg-dark-ground border {{ $errors->has('email') ? 'border-status-error-border' : 'border-dark-outline' }} text-dark-on-surface font-body text-body-md placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                            >
                        </div>
                        @error('email')
                            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <label for="admin-password" class="font-label text-label-md text-dark-on-surface">
                                Kata Sandi
                            </label>
                            <button
                                type="button"
                                @click="showForgot = !showForgot"
                                class="font-label text-label-sm text-dark-accent hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent rounded-control"
                            >
                                Lupa kata sandi?
                            </button>
                        </div>
                        <div class="relative">
                            <svg class="w-4 h-4 text-dark-on-surface-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="11" width="16" height="10" rx="2" />
                                <path d="M8 11V7a4 4 0 0 1 8 0v4" />
                            </svg>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                id="admin-password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                class="min-h-[44px] w-full pl-10 pr-12 py-gutter-sm rounded-control bg-dark-ground border {{ $errors->has('password') ? 'border-status-error-border' : 'border-dark-outline' }} text-dark-on-surface font-body text-body-md placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-0.5 top-1/2 -translate-y-1/2 w-11 h-11 min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-control text-dark-on-surface-muted hover:text-dark-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                            >
                                <svg x-show="!showPassword" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-6.5 0-10-8-10-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c6.5 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <path d="m1 1 22 22" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
                        <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="w-4 h-4 rounded-sm bg-dark-ground border border-dark-outline text-dark-accent accent-dark-accent focus:ring-2 focus:ring-dark-accent"
                            >
                            <span class="font-body text-body-sm text-dark-on-surface-muted">Ingat sesi pada perangkat ini</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="mt-gutter-xs w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-md shadow-dark-accent/20 transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent active:scale-95"
                    >
                        <span>Masuk ke Dasbor</span>
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                    </button>
                </form>

                <div
                    x-show="showForgot"
                    x-cloak
                    x-transition
                    class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline font-body text-body-sm text-dark-on-surface-muted"
                >
                    Hubungi Tim IT Kampus di <span class="font-mono text-mono-sm text-dark-accent">it-support@novatech.ac.id</span> untuk pengaturan ulang akses admin.
                </div>
            </section>
        </main>

        <!-- Compact Footer -->
        <footer class="max-w-5xl w-full mx-auto text-center pt-gutter-md border-t border-dark-outline-soft">
            <p class="font-body text-body-sm text-dark-on-surface-muted">
                © 2026 Nova Institut Technology · Sistem Informasi Admisi Terpadu.
            </p>
        </footer>
    </div>
</body>
</html>
