@extends('layouts.admin')

@section('title', 'Detail Jalur Seleksi — Admin Nova Institut Technology')

@section('content')
    @php
        $formatDate = fn (\Illuminate\Support\Carbon $date): string => $date->copy()->locale('id')->translatedFormat('j F Y');
        $requirementsList = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $admissionPath->requirements) ?: []),
            fn (string $item): bool => $item !== '',
        ));
        $periodBadge = match ($admissionPath->status) {
            \App\Models\AdmissionPath::STATUS_OPEN => 'bg-status-success-bg text-status-success-text border-status-success-border',
            \App\Models\AdmissionPath::STATUS_UPCOMING => 'bg-status-warning-bg text-status-warning-text border-status-warning-border',
            default => 'bg-status-error-bg text-status-error-text border-status-error-border',
        };
    @endphp

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <a href="{{ route('admin.admission-paths.index') }}" class="w-fit min-h-[40px] inline-flex items-center gap-gutter-xs font-label text-label-md text-dark-accent hover:underline">
                ← Kembali ke Daftar Jalur
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <h1 class="font-display text-headline-lg-mobile lg:text-headline-md text-dark-on-surface">
                    {{ $admissionPath->name }}
                </h1>
                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $periodBadge }}">
                    {{ $admissionPath->status }}
                </span>
                @if ($admissionPath->is_active)
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border border-status-success-border bg-status-success-bg text-status-success-text font-label text-label-sm">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border border-dark-outline bg-dark-surface text-dark-on-surface-muted font-label text-label-sm">
                        Nonaktif
                    </span>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <a
                href="{{ route('admin.admission-paths.edit', $admissionPath) }}"
                class="min-h-[44px] px-gutter-lg inline-flex items-center justify-center rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold hover:bg-dark-accent-hover transition-colors"
            >
                Ubah Jalur
            </a>
            <button
                type="button"
                data-delete-action="{{ route('admin.admission-paths.destroy', $admissionPath) }}"
                data-delete-name="{{ $admissionPath->name }}"
                data-delete-extra="{{ $admissionPath->inquiries_count > 0 ? 'Jalur ini memiliki '.$admissionPath->inquiries_count.' peminat sehingga penghapusan akan ditolak.' : '' }}"
                @click="openDeleteFromEl($el)"
                class="min-h-[44px] px-gutter-lg inline-flex items-center justify-center rounded-control border border-status-error-border bg-status-error-bg text-status-error-text font-label text-label-md font-bold hover:opacity-90 transition-opacity"
            >
                Hapus
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
        <section class="lg:col-span-8 rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-title text-title-md text-dark-accent">Deskripsi</h2>
                <p class="font-body text-body-md text-dark-on-surface-muted whitespace-pre-line">{{ $admissionPath->description }}</p>
            </div>

            <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-dark-outline">
                <h2 class="font-title text-title-md text-dark-accent">Syarat Pendaftaran</h2>
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($requirementsList as $requirement)
                        <li class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline font-body text-body-md text-dark-on-surface-muted flex items-start gap-gutter-sm">
                            <svg class="w-5 h-5 text-dark-accent shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <span>{{ $requirement }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <aside class="lg:col-span-4 rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg flex flex-col gap-gutter-md h-fit">
            <h2 class="font-title text-title-md text-dark-accent">Ringkasan Jalur</h2>
            <dl class="flex flex-col gap-gutter-sm">
                <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                    <dt class="font-label text-label-sm text-dark-on-surface-muted">Tanggal Mulai</dt>
                    <dd class="font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $formatDate($admissionPath->start_date) }}</dd>
                </div>
                <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                    <dt class="font-label text-label-sm text-dark-on-surface-muted">Tanggal Selesai</dt>
                    <dd class="font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $formatDate($admissionPath->end_date) }}</dd>
                </div>
                <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                    <dt class="font-label text-label-sm text-dark-on-surface-muted">Kuota Penerimaan</dt>
                    <dd class="font-headline text-headline-sm text-dark-accent tabular-nums">{{ $admissionPath->quota }} Kursi</dd>
                </div>
                <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                    <dt class="font-label text-label-sm text-dark-on-surface-muted">Jumlah Peminat</dt>
                    <dd class="font-headline text-headline-sm text-dark-on-surface tabular-nums">{{ $admissionPath->inquiries_count }} Peminat</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
