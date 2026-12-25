@extends('layouts.admin')

@section('title', 'Kelola Jalur Seleksi — Admin Nova Institut Technology')

@section('content')
    @php
        $formatDate = fn (\Illuminate\Support\Carbon $date): string => $date->copy()->locale('id')->translatedFormat('j M Y');
    @endphp

    <!-- Page Title & Action -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Manajemen Admisi 2026/2027</span>
            <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">
                Kelola Jalur Seleksi Masuk
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-muted max-w-2xl">
                Atur periode pendaftaran, kuota kursi, persyaratan, dan status aktif setiap jalur seleksi mahasiswa baru Nova Institut Technology.
            </p>
        </div>

        <a
            href="{{ route('admin.admission-paths.create') }}"
            class="min-h-[44px] w-full sm:w-auto shrink-0 inline-flex items-center justify-center gap-gutter-xs px-gutter-lg rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold shadow-md shadow-dark-accent/20 hover:bg-dark-accent-hover transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
        >
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            <span>Tambah Jalur Baru</span>
        </a>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
        <div class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-dark-on-surface-muted">Total Jalur Terdaftar</span>
                <span class="font-headline text-headline-sm text-dark-on-surface tabular-nums">{{ $summary['total'] }} Jalur</span>
            </div>
            <div class="w-11 h-11 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                </svg>
            </div>
        </div>

        <div class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-dark-on-surface-muted">Jalur Aktif Dibuka</span>
                <span class="font-headline text-headline-sm text-dark-accent tabular-nums">{{ $summary['open'] }} Dibuka</span>
            </div>
            <div class="w-11 h-11 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
            </div>
        </div>

        <div class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-dark-on-surface-muted">Total Kuota Aktif</span>
                <span class="font-headline text-headline-sm text-dark-on-surface tabular-nums">{{ $summary['quota'] }} Kursi</span>
            </div>
            <div class="w-11 h-11 rounded-control bg-dark-elevated text-dark-accent flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Admission Paths Table -->
    <section class="rounded-lg bg-dark-surface border border-dark-outline overflow-hidden">
        <div class="px-gutter-lg py-gutter-md border-b border-dark-outline flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-lg text-dark-on-surface">Daftar Jalur Seleksi</h2>
                <p class="font-body text-body-sm text-dark-on-surface-muted">
                    Jalur yang sudah memiliki peminat tidak dapat dihapus, hanya dapat dinonaktifkan.
                </p>
            </div>
            <span class="font-mono text-mono-sm text-dark-accent px-gutter-sm py-gutter-xs rounded-control border border-dark-outline bg-dark-ground">
                TA 2026/2027
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead class="bg-dark-ground border-b border-dark-outline">
                    <tr>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Nama Jalur</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Periode</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Kuota</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Peminat</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Status Aktif</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline">
                    @forelse ($admissionPaths as $path)
                        @php
                            $periodStatus = $path->status;
                            $periodBadge = match ($periodStatus) {
                                \App\Models\AdmissionPath::STATUS_OPEN => 'bg-status-success-bg text-status-success-text border-status-success-border',
                                \App\Models\AdmissionPath::STATUS_UPCOMING => 'bg-status-warning-bg text-status-warning-text border-status-warning-border',
                                default => 'bg-status-error-bg text-status-error-text border-status-error-border',
                            };
                        @endphp
                        <tr class="hover:bg-dark-elevated/30 transition-colors">
                            <td class="px-gutter-lg py-gutter-md align-top">
                                <div class="flex flex-col gap-gutter-xs">
                                    <a href="{{ route('admin.admission-paths.show', $path) }}" class="font-title text-title-md text-dark-on-surface hover:text-dark-accent transition-colors">
                                        {{ $path->name }}
                                    </a>
                                    <span class="inline-flex w-fit items-center px-gutter-sm py-0.5 rounded-full border font-label text-[11px] {{ $periodBadge }}">
                                        {{ $periodStatus }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-mono text-mono-sm text-dark-on-surface-muted tabular-nums whitespace-nowrap">
                                {{ $formatDate($path->start_date) }}<br>s/d {{ $formatDate($path->end_date) }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-mono text-mono-sm text-dark-on-surface tabular-nums whitespace-nowrap">
                                {{ $path->quota }} Kursi
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-mono text-mono-sm text-dark-accent tabular-nums whitespace-nowrap">
                                {{ $path->inquiries_count }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top whitespace-nowrap">
                                @if ($path->is_active)
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border border-status-success-border bg-status-success-bg text-status-success-text font-label text-label-sm">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border border-dark-outline bg-dark-ground text-dark-on-surface-muted font-label text-label-sm">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md align-top text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-gutter-xs">
                                    <a
                                        href="{{ route('admin.admission-paths.show', $path) }}"
                                        title="Detail"
                                        aria-label="Detail {{ $path->name }}"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface hover:border-dark-accent hover:text-dark-accent transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                    <a
                                        href="{{ route('admin.admission-paths.edit', $path) }}"
                                        title="Ubah"
                                        aria-label="Ubah {{ $path->name }}"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface hover:border-dark-accent hover:text-dark-accent transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z" />
                                        </svg>
                                    </a>
                                    <button
                                        type="button"
                                        title="Hapus"
                                        aria-label="Hapus {{ $path->name }}"
                                        data-delete-action="{{ route('admin.admission-paths.destroy', $path) }}"
                                        data-delete-name="{{ $path->name }}"
                                        data-delete-extra="{{ $path->inquiries_count > 0 ? 'Jalur ini memiliki '.$path->inquiries_count.' peminat sehingga penghapusan akan ditolak.' : '' }}"
                                        @click="openDeleteFromEl($el)"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-status-error-text hover:border-status-error-border hover:bg-status-error-bg transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-section-sm text-center">
                                <div class="flex flex-col items-center gap-gutter-sm">
                                    <p class="font-title text-title-md text-dark-on-surface">Belum ada jalur seleksi</p>
                                    <p class="font-body text-body-sm text-dark-on-surface-muted">
                                        Tambahkan jalur seleksi pertama untuk mulai menampilkannya pada halaman publik.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $admissionPaths->links('components.pagination') }}
    </section>
@endsection
