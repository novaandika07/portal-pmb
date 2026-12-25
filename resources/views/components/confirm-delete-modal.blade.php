<div
    x-show="deleteModal.open"
    x-cloak
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center p-gutter-md bg-dark-ground/80"
    role="dialog"
    aria-modal="true"
    aria-labelledby="confirm-delete-title"
>
    <div
        @click.outside="closeDelete()"
        class="w-full max-w-md rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md shadow-xl"
    >
        <div class="flex items-start gap-gutter-sm">
            <div class="w-10 h-10 rounded-control bg-status-error-bg border border-status-error-border text-status-error-text flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
                </svg>
            </div>
            <div class="flex flex-col gap-gutter-xs min-w-0">
                <h2 id="confirm-delete-title" class="font-headline text-title-lg text-dark-on-surface">
                    Konfirmasi Hapus Data
                </h2>
                <p class="font-body text-body-sm text-dark-on-surface-muted break-words" x-text="deleteModal.message"></p>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-sm border-t border-dark-outline">
            <button
                type="button"
                @click="closeDelete()"
                class="min-h-[44px] px-gutter-lg rounded-control border border-dark-outline bg-dark-ground text-dark-on-surface font-label text-label-md hover:bg-dark-elevated transition-colors"
            >
                Batal
            </button>

            <form method="POST" :action="deleteModal.action" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="w-full sm:w-auto min-h-[44px] px-gutter-lg rounded-control border border-status-error-border bg-status-error-bg text-status-error-text font-label text-label-md font-bold hover:opacity-90 transition-opacity"
                >
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>
