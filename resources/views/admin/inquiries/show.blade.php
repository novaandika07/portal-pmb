@extends('layouts.admin')

@section('title', 'Detail Data Peminat — Admin Nova Institut Technology')

@section('content')
    @php
        $statusLabels = [
            \App\Models\Inquiry::STATUS_NEW => ['label' => 'Baru', 'class' => 'bg-status-info-bg text-status-info-text border-status-info-border'],
            \App\Models\Inquiry::STATUS_CONTACTED => ['label' => 'Dihubungi', 'class' => 'bg-status-warning-bg text-status-warning-text border-status-warning-border'],
            \App\Models\Inquiry::STATUS_DONE => ['label' => 'Selesai', 'class' => 'bg-status-success-bg text-status-success-text border-status-success-border'],
        ];
        $badge = $statusLabels[$inquiry->status] ?? ['label' => ucfirst($inquiry->status), 'class' => 'bg-dark-ground text-dark-on-surface-muted border-dark-outline'];
        $submittedAt = $inquiry->created_at
            ? $inquiry->created_at->copy()->timezone(config('app.timezone'))->locale('id')->translatedFormat('j F Y, H:i').' WITA'
            : '-';
    @endphp

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <a href="{{ route('admin.inquiries.index') }}" class="w-fit min-h-[40px] inline-flex items-center gap-gutter-xs font-label text-label-md text-dark-accent hover:underline">
                ← Kembali ke Data Peminat
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <h1 class="font-display text-headline-lg-mobile lg:text-headline-md text-dark-on-surface">
                    {{ $inquiry->name }}
                </h1>
                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full border font-label text-label-sm {{ $badge['class'] }}">
                    {{ $badge['label'] }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <a
                href="{{ route('admin.inquiries.edit', $inquiry) }}"
                class="min-h-[44px] px-gutter-lg inline-flex items-center justify-center rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold hover:bg-dark-accent-hover transition-colors"
            >
                Ubah Data
            </a>
            <button
                type="button"
                data-delete-action="{{ route('admin.inquiries.destroy', $inquiry) }}"
                data-delete-name="{{ $inquiry->name }}"
                @click="openDeleteFromEl($el)"
                class="min-h-[44px] px-gutter-lg inline-flex items-center justify-center rounded-control border border-status-error-border bg-status-error-bg text-status-error-text font-label text-label-md font-bold hover:opacity-90 transition-opacity"
            >
                Hapus
            </button>
        </div>
    </div>

    <section class="max-w-3xl rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Alamat Email</dt>
                <dd class="font-body text-body-md text-dark-on-surface break-all">{{ $inquiry->email }}</dd>
            </div>
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Nomor HP / WhatsApp</dt>
                <dd class="font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $inquiry->phone }}</dd>
            </div>
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Asal Sekolah</dt>
                <dd class="font-body text-body-md text-dark-on-surface">{{ $inquiry->school_origin }}</dd>
            </div>
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Program Studi</dt>
                <dd class="font-body text-body-md text-dark-on-surface">{{ $inquiry->study_program }}</dd>
            </div>
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Jalur Seleksi</dt>
                <dd class="font-label text-label-md text-dark-accent">{{ $inquiry->admissionPath?->name ?? '-' }}</dd>
            </div>
            <div class="p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Tanggal Kirim</dt>
                <dd class="font-mono text-mono-sm text-dark-on-surface tabular-nums">{{ $submittedAt }}</dd>
            </div>
            <div class="md:col-span-2 p-gutter-md rounded-control bg-dark-ground border border-dark-outline flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm text-dark-on-surface-muted">Pesan atau Pertanyaan</dt>
                <dd class="font-body text-body-md text-dark-on-surface-muted whitespace-pre-line">
                    {{ $inquiry->message ?: 'Tidak ada pesan tambahan.' }}
                </dd>
            </div>
        </dl>
    </section>
@endsection
