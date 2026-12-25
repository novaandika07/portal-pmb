@php
    $isEdit = isset($inquiry);
    $selectedProgram = old('study_program', $isEdit ? $inquiry->study_program : '');
    $selectedPathId = (string) old('admission_path_id', $isEdit ? $inquiry->admission_path_id : '');
    $selectedStatus = old('status', $isEdit ? $inquiry->status : \App\Models\Inquiry::STATUS_NEW);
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
    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-name" class="font-label text-label-md text-dark-on-surface">
            Nama Lengkap <span class="text-status-error-text">*</span>
        </label>
        <input
            id="inq-name"
            name="name"
            type="text"
            value="{{ old('name', $isEdit ? $inquiry->name : '') }}"
            required
            maxlength="100"
            placeholder="Contoh: Raka Pratama Putra"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('name') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('name')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-email" class="font-label text-label-md text-dark-on-surface">
            Alamat Email <span class="text-status-error-text">*</span>
        </label>
        <input
            id="inq-email"
            name="email"
            type="email"
            value="{{ old('email', $isEdit ? $inquiry->email : '') }}"
            required
            maxlength="150"
            placeholder="Contoh: raka@email.com"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('email') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('email')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-phone" class="font-label text-label-md text-dark-on-surface">
            Nomor HP / WhatsApp <span class="text-status-error-text">*</span>
        </label>
        <input
            id="inq-phone"
            name="phone"
            type="tel"
            value="{{ old('phone', $isEdit ? $inquiry->phone : '') }}"
            required
            maxlength="20"
            placeholder="Contoh: 081234567890"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('phone') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('phone')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-school-origin" class="font-label text-label-md text-dark-on-surface">
            Asal Sekolah <span class="text-status-error-text">*</span>
        </label>
        <input
            id="inq-school-origin"
            name="school_origin"
            type="text"
            value="{{ old('school_origin', $isEdit ? $inquiry->school_origin : '') }}"
            required
            maxlength="150"
            placeholder="Contoh: SMAN 1 Tangerang Selatan"
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('school_origin') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
        @error('school_origin')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-study-program" class="font-label text-label-md text-dark-on-surface">
            Program Studi <span class="text-status-error-text">*</span>
        </label>
        <select
            id="inq-study-program"
            name="study_program"
            required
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
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="inq-admission-path" class="font-label text-label-md text-dark-on-surface">
            Jalur Seleksi <span class="text-status-error-text">*</span>
        </label>
        <select
            id="inq-admission-path"
            name="admission_path_id"
            required
            class="min-h-[44px] w-full rounded-control border {{ $errors->has('admission_path_id') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
            <option value="">Pilih jalur seleksi</option>
            @foreach ($admissionPaths as $path)
                <option value="{{ $path->id }}" @selected($selectedPathId === (string) $path->id)>
                    {{ $path->name }}{{ $path->is_active ? '' : ' (Nonaktif)' }}
                </option>
            @endforeach
        </select>
        @error('admission_path_id')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="inq-status" class="font-label text-label-md text-dark-on-surface">
            Status Tindak Lanjut <span class="text-status-error-text">*</span>
        </label>
        <select
            id="inq-status"
            name="status"
            required
            class="min-h-[44px] w-full md:w-1/2 rounded-control border {{ $errors->has('status') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >
            <option value="{{ \App\Models\Inquiry::STATUS_NEW }}" @selected($selectedStatus === \App\Models\Inquiry::STATUS_NEW)>Baru</option>
            <option value="{{ \App\Models\Inquiry::STATUS_CONTACTED }}" @selected($selectedStatus === \App\Models\Inquiry::STATUS_CONTACTED)>Dihubungi</option>
            <option value="{{ \App\Models\Inquiry::STATUS_DONE }}" @selected($selectedStatus === \App\Models\Inquiry::STATUS_DONE)>Selesai</option>
        </select>
        @error('status')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-gutter-xs">
        <label for="inq-message" class="font-label text-label-md text-dark-on-surface">
            Pesan atau Pertanyaan (Opsional)
        </label>
        <textarea
            id="inq-message"
            name="message"
            rows="3"
            maxlength="500"
            placeholder="Catatan atau pertanyaan dari calon mahasiswa..."
            class="w-full rounded-control border {{ $errors->has('message') ? 'border-status-error-border' : 'border-dark-outline' }} bg-dark-ground px-gutter-md py-gutter-sm font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-muted/60 focus:border-dark-accent focus:outline-none focus:ring-2 focus:ring-dark-accent/40"
        >{{ old('message', $isEdit ? $inquiry->message : '') }}</textarea>
        @error('message')
            <span class="font-body text-body-sm text-status-error-text">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-md border-t border-dark-outline">
    <a
        href="{{ route('admin.inquiries.index') }}"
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
