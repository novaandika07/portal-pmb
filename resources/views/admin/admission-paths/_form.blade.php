@php
    $isEdit = isset($admissionPath);
    $startDate = old('start_date', $isEdit ? $admissionPath->start_date->toDateString() : '');
    $endDate = old('end_date', $isEdit ? $admissionPath->end_date->toDateString() : '');
    $isActive = (bool) old('is_active', $isEdit ? $admissionPath->is_active : true);
@endphp

@if ($errors->any())
    <div role="alert" class="p-gutter-md rounded-md bg-status-error-bg border border-status-error-border text-status-error-text flex items-start gap-gutter-sm">
        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4m0 4h.01" />
        </svg>
        <p class="font-body text-body-sm">Mohon periksa kembali kolom yang ditandai merah di bawah ini.</p>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="path-name" class="font-label text-label-md text-dark-on-surface">
            Nama Jalur Seleksi <span class="text-status-error-text">*</span>
        </label>
        <input
            id="path-name"
            name="name"
            type="text"
            value="{{ old('name', $isEdit ? $admissionPath->name : '') }}"
            required
            maxlength="100"
            placeholder="Contoh: Jalur Prestasi"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('name') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('name')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="path-start-date" class="font-label text-label-md text-dark-on-surface">
            Tanggal Mulai <span class="text-status-error-text">*</span>
        </label>
        <input
            id="path-start-date"
            name="start_date"
            type="date"
            value="{{ $startDate }}"
            required
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('start_date') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('start_date')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="path-end-date" class="font-label text-label-md text-dark-on-surface">
            Tanggal Selesai <span class="text-status-error-text">*</span>
        </label>
        <input
            id="path-end-date"
            name="end_date"
            type="date"
            value="{{ $endDate }}"
            required
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('end_date') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('end_date')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="path-quota" class="font-label text-label-md text-dark-on-surface">
            Kuota Kursi <span class="text-status-error-text">*</span>
        </label>
        <input
            id="path-quota"
            name="quota"
            type="number"
            min="1"
            max="10000"
            value="{{ old('quota', $isEdit ? $admissionPath->quota : '') }}"
            required
            placeholder="Contoh: 180"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('quota') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('quota')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col justify-end">
        <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked($isActive)
                class="w-4 h-4 rounded-sm bg-dark-ground border border-dark-outline text-dark-accent accent-dark-accent focus:ring-2 focus:ring-dark-accent"
            >
            <span class="font-label text-label-md text-dark-on-surface">Aktif (tampil di halaman publik)</span>
        </label>
        @error('is_active')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="path-description" class="font-label text-label-md text-dark-on-surface">
            Deskripsi <span class="text-status-error-text">*</span>
        </label>
        <textarea
            id="path-description"
            name="description"
            rows="3"
            required
            placeholder="Jelaskan gambaran singkat jalur seleksi ini..."
            class="w-full rounded-control border {{ $errors->has('description') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >{{ old('description', $isEdit ? $admissionPath->description : '') }}</textarea>
        @error('description')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="path-requirements" class="font-label text-label-md text-dark-on-surface">
            Syarat Pendaftaran <span class="text-status-error-text">*</span>
        </label>
        <textarea
            id="path-requirements"
            name="requirements"
            rows="4"
            required
            placeholder="Tulis satu syarat per baris..."
            class="w-full rounded-control border {{ $errors->has('requirements') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >{{ old('requirements', $isEdit ? $admissionPath->requirements : '') }}</textarea>
        <span class="font-body text-body-sm text-dark-on-surface-muted">Pisahkan setiap poin syarat dengan baris baru.</span>
        @error('requirements')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-md border-t border-dark-outline">
    <a
        href="{{ route('admin.admission-paths.index') }}"
        class="min-h-[44px] px-gutter-lg inline-flex items-center justify-center rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-md hover:bg-dark-elevated transition-colors"
    >
        Batal
    </a>
    <button
        type="submit"
        class="min-h-[44px] px-gutter-xl inline-flex items-center justify-center gap-gutter-xs rounded-control bg-dark-accent text-on-dark-accent font-label text-label-md font-bold hover:bg-dark-accent-hover transition-colors"
    >
        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</span>
    </button>
</div>
