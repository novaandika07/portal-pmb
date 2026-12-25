@extends('layouts.public')

@section('title', 'Jalur Seleksi & Pendaftaran Minat — Nova Institut Technology')

@section('content')
    @php
        $initialSelectedId = old('admission_path_id');
        if (! $initialSelectedId || ! $admissionPaths->contains('id', (int) $initialSelectedId)) {
            $initialSelectedId = $openAdmissionPaths->first()?->id ?? $admissionPaths->first()?->id ?? 0;
        } else {
            $initialSelectedId = (int) $initialSelectedId;
        }

        $initialFormPathId = old('admission_path_id');
        if ($initialFormPathId === null) {
            $firstOpenId = $openAdmissionPaths->first()?->id;
            $initialFormPathId = $firstOpenId ? (string) $firstOpenId : '';
        } else {
            $initialFormPathId = (string) $initialFormPathId;
        }

        $selectedProgram = old('study_program', request()->query('program', ''));
        $validProgramNames = array_column($studyPrograms, 'name');
        if (! in_array($selectedProgram, $validProgramNames, true)) {
            $selectedProgram = '';
        }

        $formatDate = fn (\Illuminate\Support\Carbon $date): string => $date->copy()->locale('id')->translatedFormat('j M Y');
    @endphp

    <div
        x-data="{
            selectedPathId: {{ $initialSelectedId }},
            formPathId: '{{ $initialFormPathId }}',
            openPathIds: [{{ $openAdmissionPaths->pluck('id')->implode(',') }}],
            selectPath(id) {
                this.selectedPathId = id;
            },
            registerWithPath(id) {
                if (this.openPathIds.includes(id)) {
                    this.formPathId = String(id);
                }
                const target = document.getElementById('form-minat');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        }"
    >
        <!-- Page Header & Daftar Jalur Seleksi -->
        <section id="daftar-jalur" class="bg-dark-ground border-b border-dark-outline">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
                <div class="flex flex-col gap-gutter-md max-w-3xl mb-gutter-xl">
                    <div class="flex items-center gap-gutter-sm">
                        <span role="status" class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-dark-elevated text-dark-accent border border-dark-outline">
                            <span class="font-label text-label-sm">Penerimaan Mahasiswa Baru 2026/2027</span>
                        </span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-dark-on-surface text-balance">
                        Jalur Seleksi Masuk Nova Institut Technology
                    </h1>
                    <p class="font-body text-body-lg text-dark-on-surface-muted text-pretty">
                        Pilih jalur seleksi yang paling sesuai dengan rekam jejak akademik dan prestasi Anda untuk melihat persyaratan, periode, serta kuota penerimaan.
                    </p>
                </div>

                @if ($admissionPaths->isEmpty())
                    <div class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
                        <div class="w-12 h-12 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                        </div>
                        <h2 class="font-headline text-headline-sm text-dark-on-surface">Belum ada jalur seleksi</h2>
                        <p class="font-body text-body-md text-dark-on-surface-muted max-w-md">
                            Saat ini belum ada jalur seleksi aktif yang dibuka. Silakan periksa kembali halaman ini dalam waktu dekat.
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                        @foreach ($admissionPaths as $path)
                            @php
                                $status = $path->status;
                                $badgeClass = match ($status) {
                                    \App\Models\AdmissionPath::STATUS_OPEN => 'bg-status-success-bg text-status-success-text border-status-success-border',
                                    \App\Models\AdmissionPath::STATUS_UPCOMING => 'bg-dark-elevated text-dark-accent border-dark-accent',
                                    default => 'bg-status-error-bg text-status-error-text border-status-error-border',
                                };
                            @endphp
                            <button
                                type="button"
                                @click="selectPath({{ $path->id }})"
                                :aria-pressed="(selectedPathId === {{ $path->id }}).toString()"
                                :class="selectedPathId === {{ $path->id }}
                                    ? 'border-2 border-dark-accent bg-dark-elevated'
                                    : 'border border-dark-outline bg-dark-surface hover:border-dark-accent'"
                                class="text-left h-full flex flex-col justify-between p-gutter-lg rounded-md gap-gutter-md transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                            >
                                <div class="flex flex-col gap-gutter-md w-full">
                                    <div class="flex items-center justify-between gap-gutter-sm">
                                        <div
                                            :class="selectedPathId === {{ $path->id }}
                                                ? 'bg-dark-accent text-on-dark-accent'
                                                : 'bg-dark-elevated text-dark-accent'"
                                            class="w-11 h-11 rounded-control flex items-center justify-center shrink-0 transition-colors"
                                        >
                                            @if ($loop->index % 3 === 0)
                                                <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                                                </svg>
                                            @elseif ($loop->index % 3 === 1)
                                                <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z" />
                                                </svg>
                                            @else
                                                <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M22 10v6M2 10l10-5 10 5-10 5-10-5Z" />
                                                    <path d="M6 12v5c0 1.66 2.69 3 6 3s6-1.34 6-3v-5" />
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>
                                    </div>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <h2 class="font-title text-title-lg text-dark-on-surface">{{ $path->name }}</h2>
                                        <p class="font-body text-body-sm text-dark-on-surface-muted line-clamp-3">{{ $path->description }}</p>
                                    </div>
                                </div>

                                <div
                                    :class="selectedPathId === {{ $path->id }} ? 'border-dark-surface' : 'border-dark-outline'"
                                    class="w-full pt-gutter-md border-t flex flex-col gap-gutter-xs"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                                        <span class="font-body text-body-sm text-dark-on-surface-muted">Periode</span>
                                        <span class="font-mono text-mono-sm text-dark-accent tabular-nums">
                                            {{ $formatDate($path->start_date) }} – {{ $formatDate($path->end_date) }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between gap-gutter-sm">
                                        <span class="font-body text-body-sm text-dark-on-surface-muted">Kuota</span>
                                        <span class="font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $path->quota }} Kursi</span>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- Detail Jalur Seleksi Terpilih -->
        @if ($admissionPaths->isNotEmpty())
            <section id="detail-jalur" class="bg-dark-surface border-b border-dark-outline">
                <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
                    @foreach ($admissionPaths as $path)
                        @php
                            $status = $path->status;
                            $isClosed = $status === \App\Models\AdmissionPath::STATUS_CLOSED;
                            $badgeClass = match ($status) {
                                \App\Models\AdmissionPath::STATUS_OPEN => 'bg-status-success-bg text-status-success-text border-status-success-border',
                                \App\Models\AdmissionPath::STATUS_UPCOMING => 'bg-dark-elevated text-dark-accent border-dark-accent',
                                default => 'bg-status-error-bg text-status-error-text border-status-error-border',
                            };
                            $requirementsList = array_values(array_filter(
                                array_map('trim', preg_split('/\r\n|\r|\n/', $path->requirements) ?: []),
                                fn (string $item): bool => $item !== '',
                            ));
                        @endphp
                        <div
                            x-show="selectedPathId === {{ $path->id }}"
                            @if ($path->id !== $initialSelectedId) x-cloak @endif
                            class="rounded-lg bg-dark-ground border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-xl"
                        >
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg pb-gutter-lg border-b border-dark-outline">
                                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                                    <div class="flex flex-wrap items-center gap-gutter-sm">
                                        <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Detail Jalur Terpilih</span>
                                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>
                                    </div>
                                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-dark-on-surface">
                                        {{ $path->name }}
                                    </h2>
                                    <p class="font-body text-body-md text-dark-on-surface-muted text-pretty">
                                        {{ $path->description }}
                                    </p>
                                </div>

                                <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
                                    <div class="px-gutter-lg py-gutter-md rounded-md bg-dark-surface border border-dark-outline flex flex-col">
                                        <span class="font-label text-label-sm text-dark-on-surface-muted">Kuota Penerimaan</span>
                                        <span class="font-headline text-headline-sm text-dark-accent tabular-nums">{{ $path->quota }} Kursi</span>
                                    </div>
                                    @if (! $isClosed)
                                        <button
                                            type="button"
                                            @click="registerWithPath({{ $path->id }})"
                                            class="min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-lg shadow-dark-accent/20 whitespace-nowrap shrink-0 transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                                        >
                                            <span>Daftar Minat</span>
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 5v14m6-6-6 6-6-6" />
                                            </svg>
                                        </button>
                                    @else
                                        <span class="min-h-[48px] inline-flex items-center justify-center px-gutter-lg py-gutter-md rounded-control border border-status-error-border bg-status-error-bg text-status-error-text font-label text-label-md whitespace-nowrap">
                                            Pendaftaran Ditutup
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                                    <h3 class="font-title text-title-lg text-dark-on-surface flex items-center gap-gutter-sm">
                                        <svg class="w-5 h-5 text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m3 17 2 2 4-4M3 7l2 2 4-4M13 6h8M13 12h8M13 18h8" />
                                        </svg>
                                        <span>Syarat Pendaftaran</span>
                                    </h3>
                                    <ul class="flex flex-col gap-gutter-sm">
                                        @foreach ($requirementsList as $requirement)
                                            <li class="p-gutter-md rounded-control bg-dark-surface border border-dark-outline font-body text-body-md text-dark-on-surface-muted flex items-start gap-gutter-sm">
                                                <svg class="w-5 h-5 text-dark-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9" />
                                                    <path d="m9 12 2 2 4-4" />
                                                </svg>
                                                <span>{{ $requirement }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                                    <h3 class="font-title text-title-lg text-dark-on-surface flex items-center gap-gutter-sm">
                                        <svg class="w-5 h-5 text-dark-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <path d="M16 2v4M8 2v4M3 10h18" />
                                        </svg>
                                        <span>Periode Pendaftaran</span>
                                    </h3>
                                    <div class="flex flex-col gap-gutter-sm">
                                        <div class="p-gutter-md rounded-control bg-dark-surface border border-dark-outline flex flex-wrap items-center justify-between gap-gutter-sm">
                                            <span class="font-body text-body-sm text-dark-on-surface">Tanggal Mulai</span>
                                            <span class="font-mono text-mono-sm text-dark-accent tabular-nums">{{ $formatDate($path->start_date) }}</span>
                                        </div>
                                        <div class="p-gutter-md rounded-control bg-dark-surface border border-dark-outline flex flex-wrap items-center justify-between gap-gutter-sm">
                                            <span class="font-body text-body-sm text-dark-on-surface">Tanggal Selesai</span>
                                            <span class="font-mono text-mono-sm text-dark-accent tabular-nums">{{ $formatDate($path->end_date) }}</span>
                                        </div>
                                        <div class="p-gutter-md rounded-control bg-dark-surface border border-dark-outline flex flex-wrap items-center justify-between gap-gutter-sm">
                                            <span class="font-body text-body-sm text-dark-on-surface">Status Saat Ini</span>
                                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $badgeClass }}">
                                                {{ $status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Form Daftar Minat -->
        <section id="form-minat" class="bg-dark-ground">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-xl py-section-sm lg:py-section">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                        <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Formulir Pendaftaran Minat</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface text-balance">
                            Mulai Langkah Pertama Anda di Nova Institut Technology
                        </h2>
                        <p class="font-body text-body-md text-dark-on-surface-muted text-pretty">
                            Lengkapi data diri Anda untuk mendapatkan panduan pendaftaran jalur seleksi, jadwal seleksi, dan informasi beasiswa langsung dari tim admisi kami.
                        </p>
                        <div class="p-gutter-md rounded-md bg-dark-surface border border-dark-outline flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Catatan Pengisian</span>
                            <p class="font-body text-body-sm text-dark-on-surface-muted">
                                Hanya jalur seleksi aktif yang belum ditutup yang dapat dipilih. Pengiriman dibatasi maksimal 5 kali per menit.
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
                            @if ($errors->any())
                                <div role="alert" class="p-gutter-md rounded-md bg-status-error-bg border border-status-error-border text-status-error-text flex items-start gap-gutter-sm">
                                    <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 8v4m0 4h.01" />
                                    </svg>
                                    <div class="flex flex-col gap-gutter-xs">
                                        <span class="font-title text-title-md">Periksa Kembali Data Formulir Anda</span>
                                        <p class="font-body text-body-sm">Mohon perbaiki kolom yang ditandai merah di bawah ini sebelum mengirim ulang pendaftaran minat.</p>
                                    </div>
                                </div>
                            @endif

                            @if (session('success'))
                                <div role="status" class="p-gutter-lg rounded-md bg-status-success-bg border border-status-success-border text-status-success-text flex flex-col gap-gutter-sm">
                                    <div class="flex items-center gap-gutter-sm">
                                        <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                        <span class="font-headline text-title-lg">Pendaftaran Minat Berhasil Dikirim!</span>
                                    </div>
                                    <p class="font-body text-body-md">{{ session('success') }}</p>
                                </div>
                            @endif

                            @if ($openAdmissionPaths->isEmpty())
                                <div class="p-gutter-lg rounded-md bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs text-center">
                                    <span class="font-title text-title-md text-dark-on-surface">Formulir Minat Belum Tersedia</span>
                                    <p class="font-body text-body-sm text-dark-on-surface-muted">
                                        Belum ada jalur seleksi aktif yang sedang dibuka atau akan datang saat ini.
                                    </p>
                                </div>
                            @else
                                <p class="font-body text-body-sm text-dark-on-surface-muted">
                                    Kolom bertanda <span class="text-status-error-text font-bold" aria-hidden="true">*</span> wajib diisi.
                                </p>

                                <form method="POST" action="{{ route('inquiries.store') }}" novalidate class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                                    @csrf

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-name" class="font-label text-label-md text-dark-on-surface">
                                            Nama Lengkap <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <input
                                            id="input-name"
                                            name="name"
                                            type="text"
                                            value="{{ old('name') }}"
                                            required
                                            maxlength="100"
                                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                            aria-describedby="err-name"
                                            placeholder="Contoh: Raka Pratama Putra"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('name') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                        @error('name')
                                            <span id="err-name" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-email" class="font-label text-label-md text-dark-on-surface">
                                            Alamat Email <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <input
                                            id="input-email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email') }}"
                                            required
                                            maxlength="150"
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            aria-describedby="err-email"
                                            placeholder="Contoh: raka.pratama@email.com"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('email') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                        @error('email')
                                            <span id="err-email" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-phone" class="font-label text-label-md text-dark-on-surface">
                                            Nomor HP / WhatsApp <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <input
                                            id="input-phone"
                                            name="phone"
                                            type="tel"
                                            value="{{ old('phone') }}"
                                            required
                                            maxlength="20"
                                            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                                            aria-describedby="err-phone"
                                            placeholder="Contoh: 081234567890"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('phone') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                        @error('phone')
                                            <span id="err-phone" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-school-origin" class="font-label text-label-md text-dark-on-surface">
                                            Asal Sekolah <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <input
                                            id="input-school-origin"
                                            name="school_origin"
                                            type="text"
                                            value="{{ old('school_origin') }}"
                                            required
                                            maxlength="150"
                                            aria-invalid="{{ $errors->has('school_origin') ? 'true' : 'false' }}"
                                            aria-describedby="err-school-origin"
                                            placeholder="Contoh: SMAN 1 Tangerang Selatan"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('school_origin') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                        @error('school_origin')
                                            <span id="err-school-origin" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-study-program" class="font-label text-label-md text-dark-on-surface">
                                            Program Studi <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <select
                                            id="input-study-program"
                                            name="study_program"
                                            required
                                            aria-invalid="{{ $errors->has('study_program') ? 'true' : 'false' }}"
                                            aria-describedby="err-study-program"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('study_program') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                            <option value="">Pilih program studi</option>
                                            @foreach ($studyPrograms as $program)
                                                <option value="{{ $program['name'] }}" @selected($selectedProgram === $program['name'])>
                                                    {{ $program['level'] }} {{ $program['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('study_program')
                                            <span id="err-study-program" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-gutter-xs">
                                        <label for="input-admission-path" class="font-label text-label-md text-dark-on-surface">
                                            Jalur Seleksi <span class="text-status-error-text" aria-hidden="true">*</span>
                                        </label>
                                        <select
                                            id="input-admission-path"
                                            name="admission_path_id"
                                            x-model="formPathId"
                                            required
                                            aria-invalid="{{ $errors->has('admission_path_id') ? 'true' : 'false' }}"
                                            aria-describedby="err-admission-path"
                                            class="min-h-[44px] w-full rounded-control border {{ $errors->has('admission_path_id') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >
                                            <option value="">Pilih jalur seleksi</option>
                                            @foreach ($openAdmissionPaths as $path)
                                                <option value="{{ $path->id }}" @selected((string) $initialFormPathId === (string) $path->id)>
                                                    {{ $path->name }} ({{ $path->status }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('admission_path_id')
                                            <span id="err-admission-path" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                                        <label for="input-message" class="font-label text-label-md text-dark-on-surface">
                                            Pesan atau Pertanyaan (Opsional)
                                        </label>
                                        <textarea
                                            id="input-message"
                                            name="message"
                                            rows="3"
                                            maxlength="500"
                                            aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                            aria-describedby="err-message"
                                            placeholder="Contoh: Saya ingin menanyakan jadwal seleksi dan syarat beasiswa."
                                            class="w-full rounded-control border {{ $errors->has('message') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                                        >{{ old('message') }}</textarea>
                                        @error('message')
                                            <span id="err-message" class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2 pt-gutter-xs">
                                        <button
                                            type="submit"
                                            class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-lg font-bold shadow-lg shadow-dark-accent/20 transition-colors hover:bg-dark-accent-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
                                        >
                                            <span>Kirim Pendaftaran Minat</span>
                                            <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m22 2-7 20-4-9-9-4 20-7Z" />
                                                <path d="M22 2 11 13" />
                                            </svg>
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
