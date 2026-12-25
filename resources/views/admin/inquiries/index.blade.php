@extends('layouts.admin')

@section('title', 'Data Peminat — Admin Nova Institut Technology')

@section('content')
    @php
        $formatDate = fn (\Illuminate\Support\Carbon $date): string => $date->copy()->timezone(config('app.timezone'))->locale('id')->translatedFormat('j M Y');
        $statusLabels = [
            \App\Models\Inquiry::STATUS_NEW => ['label' => 'Baru', 'class' => 'bg-status-info-bg text-status-info-text border-status-info-border'],
            \App\Models\Inquiry::STATUS_CONTACTED => ['label' => 'Dihubungi', 'class' => 'bg-status-warning-bg text-status-warning-text border-status-warning-border'],
            \App\Models\Inquiry::STATUS_DONE => ['label' => 'Selesai', 'class' => 'bg-status-success-bg text-status-success-text border-status-success-border'],
        ];
    @endphp

    <!-- Page Title & Action -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-dark-accent uppercase tracking-wider">Monitoring Calon Mahasiswa</span>
            <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-dark-on-surface">
                Data Peminat &amp; Tindak Lanjut
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-muted max-w-2xl">
                Cari calon mahasiswa berdasarkan nama atau email, filter berdasarkan status, dan kelola data peminat yang masuk.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
            <span class="font-mono text-mono-sm text-dark-on-surface-muted px-gutter-md py-gutter-sm rounded-control border border-dark-outline bg-dark-surface tabular-nums">
                Menampilkan {{ $inquiries->count() }} dari {{ $totalAll }}
            </span>
            <a
                href="{{ route('admin.inquiries.create') }}"
                class="min-h-[44px] w-full sm:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold shadow-md shadow-dark-accent/20 hover:bg-dark-accent-hover transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-accent"
            >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Peminat</span>
            </a>
        </div>
    </div>

    <!-- Search & Status Filter Bar -->
    <section class="rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <div class="md:col-span-6 flex flex-col gap-gutter-xs">
                <label for="search-inquiry" class="font-label text-label-md text-dark-on-surface">Pencarian Peminat</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-dark-on-surface-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-3.5-3.5" />
                    </svg>
                    <input
                        id="search-inquiry"
                        name="search"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau email..."
                        class="min-h-[44px] w-full pl-10 pr-gutter-md rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-body text-body-md placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                    >
                </div>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                <label for="filter-status" class="font-label text-label-md text-dark-on-surface">Filter Status</label>
                <select
                    id="filter-status"
                    name="status"
                    class="min-h-[44px] w-full rounded-control border border-dark-outline bg-dark-ground px-gutter-md text-dark-on-surface font-body text-body-md focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
                >
                    <option value="">Semua Status</option>
                    <option value="{{ \App\Models\Inquiry::STATUS_NEW }}" @selected($status === \App\Models\Inquiry::STATUS_NEW)>Baru</option>
                    <option value="{{ \App\Models\Inquiry::STATUS_CONTACTED }}" @selected($status === \App\Models\Inquiry::STATUS_CONTACTED)>Dihubungi</option>
                    <option value="{{ \App\Models\Inquiry::STATUS_DONE }}" @selected($status === \App\Models\Inquiry::STATUS_DONE)>Selesai</option>
                </select>
            </div>

            <div class="md:col-span-3 flex items-center gap-gutter-sm">
                <button
                    type="submit"
                    class="flex-1 min-h-[44px] px-gutter-md rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold hover:bg-dark-accent-hover transition-colors"
                >
                    Terapkan
                </button>
                <a
                    href="{{ route('admin.inquiries.index') }}"
                    title="Reset filter"
                    aria-label="Reset filter"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface hover:border-dark-accent hover:text-dark-accent transition-colors"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                </a>
            </div>
        </form>
    </section>

    <!-- Inquiries Table -->
    <section class="rounded-lg bg-dark-surface border border-dark-outline overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left border-collapse">
                <thead class="bg-dark-ground border-b border-dark-outline">
                    <tr>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Pendaftar</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Asal Sekolah</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Program Studi</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Jalur</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Tanggal</th>
                        <th class="px-gutter-md py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted">Status</th>
                        <th class="px-gutter-lg py-gutter-md font-label text-label-sm uppercase tracking-wider text-dark-on-surface-muted text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline">
                    @forelse ($inquiries as $inquiry)
                        @php
                            $badge = $statusLabels[$inquiry->status] ?? ['label' => ucfirst($inquiry->status), 'class' => 'bg-dark-ground text-dark-on-surface-muted border-dark-outline'];
                        @endphp
                        <tr class="hover:bg-dark-elevated/30 transition-colors">
                            <td class="px-gutter-lg py-gutter-md align-top">
                                <div class="flex flex-col gap-gutter-xs">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-title text-title-md text-dark-on-surface hover:text-dark-accent transition-colors">
                                        {{ $inquiry->name }}
                                    </a>
                                    <span class="font-body text-body-sm text-dark-on-surface-muted">
                                        {{ $inquiry->email }} · {{ $inquiry->phone }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm text-dark-on-surface">
                                {{ $inquiry->school_origin }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-body text-body-sm text-dark-on-surface">
                                {{ $inquiry->study_program }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-label text-label-sm text-dark-accent">
                                {{ $inquiry->admissionPath?->name ?? '-' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top font-mono text-mono-sm text-dark-on-surface-muted tabular-nums whitespace-nowrap">
                                {{ $inquiry->created_at ? $formatDate($inquiry->created_at) : '-' }}
                            </td>
                            <td class="px-gutter-md py-gutter-md align-top whitespace-nowrap">
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                            <td class="px-gutter-lg py-gutter-md align-top text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-gutter-xs">
                                    <a
                                        href="{{ route('admin.inquiries.show', $inquiry) }}"
                                        title="Detail"
                                        aria-label="Detail {{ $inquiry->name }}"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface hover:border-dark-accent hover:text-dark-accent transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                    <a
                                        href="{{ route('admin.inquiries.edit', $inquiry) }}"
                                        title="Ubah"
                                        aria-label="Ubah {{ $inquiry->name }}"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface hover:border-dark-accent hover:text-dark-accent transition-colors"
                                    >
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5Z" />
                                        </svg>
                                    </a>
                                    <button
                                        type="button"
                                        title="Hapus"
                                        aria-label="Hapus {{ $inquiry->name }}"
                                        data-delete-action="{{ route('admin.inquiries.destroy', $inquiry) }}"
                                        data-delete-name="{{ $inquiry->name }}"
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
                            <td colspan="7" class="px-gutter-lg py-section-sm text-center">
                                <div class="flex flex-col items-center gap-gutter-sm">
                                    <p class="font-title text-title-md text-dark-on-surface">Data peminat tidak ditemukan</p>
                                    <p class="font-body text-body-sm text-dark-on-surface-muted">
                                        @if ($search !== '' || $status !== '')
                                            Coba ubah kata kunci pencarian atau filter status Anda.
                                        @else
                                            Belum ada data peminat yang tercatat saat ini.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $inquiries->links('components.pagination') }}
    </section>
@endsection
