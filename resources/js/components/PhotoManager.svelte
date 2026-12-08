<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import CircleAlert from '@lucide/svelte/icons/circle-alert';
    import ImagePlus from '@lucide/svelte/icons/image-plus';
    import Star from '@lucide/svelte/icons/star';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import X from '@lucide/svelte/icons/x';
    import { onDestroy, tick } from 'svelte';
    import { Button } from '@/components/ui/button';
    import Panel from '@/components/Panel.svelte';
    import { cn } from '@/lib/utils';

    type Photo = {
        id: number;
        url: string;
        is_cover: boolean;
        original_filename: string;
        size_bytes: number;
        width: number;
        height: number;
    };

    type SelectedFile = {
        id: number;
        file: File;
        previewUrl: string;
        error: string | null;
        status: 'pending' | 'uploading' | 'error';
    };

    const MAX_FILE_SIZE = 5 * 1024 * 1024;
    const ACCEPTED_TYPES = new Set(['image/jpeg', 'image/png', 'image/webp']);
    const ACCEPT_ATTRIBUTE = 'image/jpeg,image/png,image/webp';

    let {
        photos,
        limit,
        uploadAction,
        disabled = false,
        title = 'Foto',
        description = '',
    }: {
        photos: Photo[];
        limit: number;
        uploadAction: string;
        disabled?: boolean;
        title?: string;
        description?: string;
    } = $props();

    let selectedFiles = $state<SelectedFile[]>([]);
    let uploading = $state(false);
    let uploadProgress = $state(0);
    let generalError = $state<string | null>(null);
    let dragActive = $state(false);
    let fileInput = $state<HTMLInputElement | null>(null);
    let deleteDialog = $state<HTMLDialogElement | null>(null);
    let cancelDeleteButton = $state<HTMLButtonElement | null>(null);
    let pendingDelete = $state<Photo | null>(null);
    let deleting = $state(false);
    let deleteTrigger: HTMLElement | null = null;
    let coverProcessing = $state<number | null>(null);
    let nextSelectedId = 0;

    const remaining = $derived(Math.max(0, limit - photos.length));
    const canUpload = $derived(!disabled && remaining > 0);
    const validFiles = $derived(
        selectedFiles.filter((item) => item.error === null),
    );
    const canSubmit = $derived(
        canUpload && !uploading && validFiles.length > 0,
    );
    const hasInvalidFiles = $derived(
        selectedFiles.length > 0 && validFiles.length === 0,
    );

    onDestroy(() => {
        selectedFiles.forEach((item) =>
            URL.revokeObjectURL(item.previewUrl),
        );
    });

    function formatSize(bytes: number): string {
        if (bytes >= 1024 * 1024) {
            return `${(bytes / (1024 * 1024)).toFixed(1).replace('.', ',')} MB`;
        }

        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }

    function validateFile(
        file: File,
        validCount: number,
        slotsAvailable: number,
    ): string | null {
        if (!ACCEPTED_TYPES.has(file.type)) {
            return 'Format tidak didukung. Gunakan JPG, PNG, atau WEBP.';
        }

        if (file.size > MAX_FILE_SIZE) {
            return 'Ukuran file melebihi 5 MB.';
        }

        if (validCount >= slotsAvailable) {
            return slotsAvailable === 0
                ? 'Sisa slot foto sudah habis.'
                : `Melebihi sisa ${slotsAvailable} slot foto.`;
        }

        return null;
    }

    function addFiles(files: FileList | null): void {
        if (!files || !canUpload || uploading) {
            return;
        }

        const incoming = Array.from(files);

        if (incoming.length === 0) {
            return;
        }

        generalError = null;

        const slotsAvailable = Math.max(
            0,
            remaining - selectedFiles.filter((item) => item.error === null).length,
        );
        let validCount = 0;

        const additions: SelectedFile[] = incoming.map((file) => {
            const error = validateFile(file, validCount, slotsAvailable);

            if (error === null) {
                validCount++;
            }

            return {
                id: ++nextSelectedId,
                file,
                previewUrl: URL.createObjectURL(file),
                error,
                status: error === null ? 'pending' : 'error',
            };
        });

        selectedFiles = [...selectedFiles, ...additions];
    }

    function handleFileInput(event: Event): void {
        const input = event.currentTarget as HTMLInputElement;
        addFiles(input.files);
        input.value = '';
    }

    function removeSelected(id: number): void {
        if (uploading) {
            return;
        }

        const item = selectedFiles.find((file) => file.id === id);

        if (item) {
            URL.revokeObjectURL(item.previewUrl);
        }

        selectedFiles = selectedFiles.filter((file) => file.id !== id);
    }

    function clearSelectedFiles(): void {
        selectedFiles.forEach((item) =>
            URL.revokeObjectURL(item.previewUrl),
        );
        selectedFiles = [];
    }

    function applyServerErrors(
        errors: Record<string, string>,
        sentFiles: SelectedFile[],
    ): void {
        const generalMessage = errors.photos;
        const fileMessages = new Map<number, string>();

        for (const [key, message] of Object.entries(errors)) {
            const match = /^photos\.(\d+)$/.exec(key);

            if (!match) {
                continue;
            }

            const target = sentFiles[Number(match[1])];

            if (target) {
                fileMessages.set(target.id, message);
            }
        }

        if (fileMessages.size > 0) {
            selectedFiles = selectedFiles.map((item) => {
                const message = fileMessages.get(item.id);

                return message
                    ? { ...item, error: message, status: 'error' }
                    : item;
            });
        }

        if (generalMessage) {
            generalError = generalMessage;
        } else if (fileMessages.size === 0) {
            generalError =
                Object.values(errors)[0] ??
                'Foto belum bisa diunggah. Periksa kembali file pilihanmu.';
        }
    }

    function upload(): void {
        if (!canSubmit) {
            return;
        }

        const sentFiles = validFiles;

        if (sentFiles.length === 0) {
            return;
        }

        const formData = new FormData();
        sentFiles.forEach((item) =>
            formData.append('photos[]', item.file, item.file.name),
        );

        const sentIds = new Set(sentFiles.map((item) => item.id));

        uploading = true;
        uploadProgress = 0;
        generalError = null;
        selectedFiles = selectedFiles.map((item) =>
            sentIds.has(item.id)
                ? { ...item, error: null, status: 'uploading' }
                : item,
        );

        router.post(uploadAction, formData, {
            forceFormData: true,
            preserveScroll: true,
            onProgress: (event) => {
                if (typeof event?.percentage === 'number') {
                    uploadProgress = Math.max(
                        0,
                        Math.min(100, Math.round(event.percentage)),
                    );

                    return;
                }

                if (typeof event?.progress === 'number') {
                    uploadProgress = Math.max(
                        0,
                        Math.min(100, Math.round(event.progress * 100)),
                    );
                }
            },
            onError: (errors) => {
                applyServerErrors(
                    errors as Record<string, string>,
                    sentFiles,
                );
            },
            onHttpException: () => {
                generalError =
                    'Foto belum bisa diunggah karena kesalahan server. Coba lagi.';
            },
            onNetworkError: () => {
                generalError =
                    'Koneksi terputus saat mengunggah. Periksa jaringan lalu coba lagi.';
            },
            onSuccess: () => {
                clearSelectedFiles();
                uploadProgress = 0;
            },
            onFinish: () => {
                uploading = false;
                selectedFiles = selectedFiles.map((item) =>
                    item.status === 'uploading'
                        ? { ...item, status: 'pending' }
                        : item,
                );
            },
        });
    }

    function handleDragOver(event: DragEvent): void {
        if (!canUpload || uploading) {
            return;
        }

        event.preventDefault();
        dragActive = true;
    }

    function handleDragLeave(event: DragEvent): void {
        if (
            event.relatedTarget instanceof Node &&
            event.currentTarget instanceof Node &&
            event.currentTarget.contains(event.relatedTarget)
        ) {
            return;
        }

        dragActive = false;
    }

    function handleDrop(event: DragEvent): void {
        event.preventDefault();
        dragActive = false;
        addFiles(event.dataTransfer?.files ?? null);
    }

    function handleDropzoneKeydown(event: KeyboardEvent): void {
        if (uploading) {
            return;
        }

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            fileInput?.click();
        }
    }

    function setCover(id: number): void {
        if (coverProcessing !== null || uploading || deleting) {
            return;
        }

        coverProcessing = id;

        router.post(`/owner/photos/${id}/cover`, {}, {
            preserveScroll: true,
            onFinish: () => {
                coverProcessing = null;
            },
        });
    }

    async function askDelete(photo: Photo, event: MouseEvent): Promise<void> {
        if (disabled || uploading || deleting) {
            return;
        }

        pendingDelete = photo;
        deleteTrigger = event.currentTarget as HTMLElement;
        await tick();

        if (!deleteDialog?.open) {
            deleteDialog?.showModal();
        }

        cancelDeleteButton?.focus();
    }

    function closeDelete(): void {
        if (deleteDialog?.open) {
            deleteDialog.close();
        }
    }

    function handleDeleteClose(): void {
        pendingDelete = null;

        const trigger = deleteTrigger;
        deleteTrigger = null;

        if (trigger?.isConnected) {
            trigger.focus();
        }
    }

    function confirmDelete(): void {
        if (!pendingDelete || deleting) {
            return;
        }

        const photo = pendingDelete;
        deleting = true;

        router.delete(`/owner/photos/${photo.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                closeDelete();
            },
            onHttpException: () => {
                generalError = 'Foto belum bisa dihapus. Coba lagi.';
                closeDelete();
            },
            onNetworkError: () => {
                generalError =
                    'Koneksi terputus saat menghapus foto. Coba lagi.';
                closeDelete();
            },
            onFinish: () => {
                deleting = false;
            },
        });
    }
</script>

<Panel {title} {description}>
    <div class="space-y-5">
        {#if generalError}
            <div
                id="photo-upload-general-error"
                class="flex items-start gap-2 rounded-lg border border-destructive/30 bg-destructive/5 px-3.5 py-3 text-sm text-destructive"
                role="alert"
            >
                <CircleAlert
                    class="mt-0.5 size-4 shrink-0"
                    aria-hidden="true"
                />
                <p>{generalError}</p>
            </div>
        {/if}

        {#if canUpload}
            <div class="space-y-3">
                <div
                    role="button"
                    tabindex="0"
                    aria-disabled={uploading ? 'true' : undefined}
                    aria-labelledby="photo-dropzone-label"
                    aria-describedby={generalError
                        ? 'photo-upload-help photo-upload-general-error'
                        : 'photo-upload-help'}
                    class={cn(
                        'flex min-h-36 cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border border-dashed px-4 py-6 text-center transition-colors focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none',
                        uploading && 'cursor-not-allowed opacity-60',
                        dragActive
                            ? 'border-primary bg-primary/10'
                            : 'border-border/80 bg-muted/20 hover:border-primary/60 hover:bg-muted/30',
                    )}
                    onclick={() => {
                        if (!uploading) {
                            fileInput?.click();
                        }
                    }}
                    onkeydown={handleDropzoneKeydown}
                    ondragover={handleDragOver}
                    ondragenter={handleDragOver}
                    ondragleave={handleDragLeave}
                    ondrop={handleDrop}
                >
                    <span
                        class="flex size-11 items-center justify-center rounded-full bg-primary/10 text-primary"
                    >
                        <ImagePlus class="size-5" aria-hidden="true" />
                    </span>
                    <p
                        id="photo-dropzone-label"
                        class="text-sm font-semibold text-foreground"
                    >
                        Tarik foto ke sini atau klik untuk memilih
                    </p>
                    <p
                        id="photo-upload-help"
                        class="max-w-md text-xs leading-5 text-muted-foreground"
                    >
                        JPG, PNG, atau WEBP. Maksimal 5 MB per foto, otomatis
                        dikompres ke WebP. Sisa {remaining} dari {limit} slot.
                    </p>
                </div>

                <input
                    bind:this={fileInput}
                    type="file"
                    accept={ACCEPT_ATTRIBUTE}
                    multiple
                    class="hidden"
                    onchange={handleFileInput}
                />
            </div>
        {:else if disabled}
            <p
                class="rounded-lg border border-border/60 bg-muted/30 px-3.5 py-2.5 text-sm text-muted-foreground"
            >
                Foto tidak dapat diubah saat properti atau kamar diarsipkan.
            </p>
        {:else}
            <p
                class="rounded-lg border border-border/60 bg-muted/30 px-3.5 py-2.5 text-sm text-muted-foreground"
            >
                Batas {limit} foto sudah tercapai. Hapus salah satu foto untuk
                mengunggah yang baru.
            </p>
        {/if}

        {#if selectedFiles.length > 0}
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-foreground">
                        {selectedFiles.length} foto dipilih
                    </p>
                    {#if !uploading}
                        <button
                            type="button"
                            class="inline-flex min-h-11 items-center rounded-lg px-2 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none"
                            onclick={clearSelectedFiles}
                        >
                            Bersihkan pilihan
                        </button>
                    {/if}
                </div>

                <ul class="grid gap-3 sm:grid-cols-2">
                    {#each selectedFiles as item (item.id)}
                        <li
                            class="overflow-hidden rounded-xl border border-border/60 bg-card"
                        >
                            <div class="relative">
                                {#if item.file.type.startsWith('image/')}
                                    <img
                                        src={item.previewUrl}
                                        alt={`Pratinjau ${item.file.name}`}
                                        class="aspect-[4/3] w-full object-cover"
                                        decoding="async"
                                    />
                                {:else}
                                    <div
                                        class="flex aspect-[4/3] w-full items-center justify-center bg-muted/30 text-muted-foreground"
                                    >
                                        <ImagePlus
                                            class="size-8"
                                            aria-hidden="true"
                                        />
                                    </div>
                                {/if}

                                {#if item.status === 'uploading'}
                                    <span
                                        class="absolute top-2 left-2 inline-flex items-center rounded-full bg-primary px-2.5 py-1 text-[0.6875rem] font-semibold text-primary-foreground shadow-sm"
                                    >
                                        Mengunggah…
                                    </span>
                                {:else if item.error}
                                    <span
                                        class="absolute top-2 left-2 inline-flex items-center rounded-full bg-destructive px-2.5 py-1 text-[0.6875rem] font-semibold text-destructive-foreground shadow-sm"
                                    >
                                        Perlu diperbaiki
                                    </span>
                                {/if}
                            </div>

                            <div class="space-y-2 p-3">
                                <p
                                    class="truncate text-sm font-medium text-foreground"
                                    title={item.file.name}
                                >
                                    {item.file.name}
                                </p>

                                <div
                                    class="flex flex-wrap items-center justify-between gap-2"
                                >
                                    <p class="text-xs text-muted-foreground">
                                        {formatSize(item.file.size)}
                                    </p>

                                    {#if !uploading}
                                        <button
                                            type="button"
                                            class="inline-flex min-h-11 items-center gap-1 rounded-lg px-2 text-xs font-semibold text-destructive transition-colors hover:underline focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none"
                                            aria-label={`Hapus ${item.file.name} dari pilihan`}
                                            onclick={() =>
                                                removeSelected(item.id)}
                                        >
                                            <X
                                                class="size-3.5"
                                                aria-hidden="true"
                                            />
                                            Hapus
                                        </button>
                                    {/if}
                                </div>

                                {#if item.error}
                                    <p
                                        class="text-xs font-medium text-destructive"
                                        role="alert"
                                    >
                                        {item.error}
                                    </p>
                                {/if}
                            </div>
                        </li>
                    {/each}
                </ul>
            </div>

            <div
                class="flex flex-col gap-3 rounded-xl border border-border/60 bg-muted/20 p-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div class="min-w-0 flex-1 space-y-2">
                    {#if uploading}
                        <div
                            class="flex items-center justify-between gap-3 text-xs font-semibold text-foreground"
                        >
                            <span>Mengunggah…</span>
                            <span>{uploadProgress}%</span>
                        </div>
                        <div
                            class="h-2 overflow-hidden rounded-full bg-border"
                            role="progressbar"
                            aria-label="Progres unggah foto"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow={uploadProgress}
                            aria-valuetext={`${uploadProgress}%`}
                        >
                            <div
                                class="h-full rounded-full bg-primary transition-[width] duration-200"
                                style={`width: ${uploadProgress}%`}
                            ></div>
                        </div>
                    {:else}
                        <p class="text-xs text-muted-foreground">
                            {validFiles.length} dari {selectedFiles.length} foto
                            siap diunggah.
                        </p>
                        {#if hasInvalidFiles}
                            <p class="text-xs font-medium text-destructive">
                                Hapus atau ganti file yang bermasalah sebelum
                                mengunggah.
                            </p>
                        {/if}
                    {/if}
                </div>

                <Button
                    type="button"
                    size="lg"
                    disabled={!canSubmit}
                    onclick={upload}
                >
                    <ImagePlus class="size-4" />
                    {uploading ? 'Mengunggah…' : 'Unggah foto'}
                </Button>
            </div>
        {/if}

        {#if photos.length > 0}
            <div class="grid gap-4 sm:grid-cols-2">
                {#each photos as photo (photo.id)}
                    <article
                        class="overflow-hidden rounded-xl border border-border/60 bg-card"
                    >
                        <div class="relative">
                            {#if disabled}
                                <div
                                    class="flex aspect-[4/3] w-full items-center justify-center bg-muted/30 px-4 text-center text-xs font-medium text-muted-foreground"
                                >
                                    Pratinjau disembunyikan karena properti atau
                                    kamar diarsipkan.
                                </div>
                            {:else}
                                <img
                                    src={photo.url}
                                    alt={`Foto ${title.toLowerCase()}`}
                                    class="aspect-[4/3] w-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                />
                            {/if}
                            {#if photo.is_cover}
                                <span
                                    class="absolute top-2 left-2 inline-flex items-center gap-1 rounded-full bg-primary px-2.5 py-1 text-[0.6875rem] font-semibold text-primary-foreground shadow-sm"
                                >
                                    <Star class="size-3 fill-current" />
                                    Sampul
                                </span>
                            {/if}
                        </div>

                        <div
                            class="flex flex-wrap items-center justify-between gap-2 p-3"
                        >
                            <p class="text-xs text-muted-foreground">
                                {photo.width} × {photo.height} · {formatSize(
                                    photo.size_bytes,
                                )}
                            </p>
                            {#if !disabled}
                                <div class="flex items-center gap-1">
                                    {#if !photo.is_cover}
                                        <button
                                            type="button"
                                            class="inline-flex min-h-11 items-center rounded-lg px-2 text-xs font-semibold text-primary transition-colors hover:underline focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                            disabled={coverProcessing !==
                                                null ||
                                                uploading ||
                                                deleting}
                                            onclick={() => setCover(photo.id)}
                                        >
                                            {coverProcessing === photo.id
                                                ? 'Menyimpan…'
                                                : 'Jadikan sampul'}
                                        </button>
                                    {/if}
                                    <button
                                        type="button"
                                        class="inline-flex min-h-11 items-center gap-1 rounded-lg px-2 text-xs font-semibold text-destructive transition-colors hover:underline focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                        disabled={uploading ||
                                            deleting ||
                                            coverProcessing !== null}
                                        onclick={(event) =>
                                            askDelete(photo, event)}
                                    >
                                        <Trash2
                                            class="size-3.5"
                                            aria-hidden="true"
                                        />
                                        Hapus
                                    </button>
                                </div>
                            {/if}
                        </div>
                    </article>
                {/each}
            </div>
        {:else}
            <p
                class="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground"
            >
                Belum ada foto. Unggah foto agar katalog lebih menarik.
            </p>
        {/if}
    </div>
</Panel>

<dialog
    bind:this={deleteDialog}
    aria-labelledby="delete-photo-title"
    aria-describedby="delete-photo-description"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-border bg-background p-0 text-foreground shadow-xl backdrop:bg-black/50"
    onclose={handleDeleteClose}
>
    {#if pendingDelete}
        <div class="space-y-4 p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <span
                    class="flex size-10 shrink-0 items-center justify-center rounded-full bg-destructive/10 text-destructive"
                >
                    <Trash2 class="size-5" aria-hidden="true" />
                </span>
                <div class="min-w-0">
                    <h2
                        id="delete-photo-title"
                        class="text-base font-semibold text-foreground"
                    >
                        Hapus foto?
                    </h2>
                    <p
                        id="delete-photo-description"
                        class="mt-1 text-sm leading-6 text-muted-foreground"
                    >
                        Foto
                        <span class="font-medium break-all text-foreground"
                            >{pendingDelete.original_filename}</span
                        >
                        akan dihapus permanen. Jika foto ini sampul, foto
                        berikutnya akan dipromosikan otomatis.
                    </p>
                </div>
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button
                    bind:this={cancelDeleteButton}
                    type="button"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-input bg-background px-4 text-sm font-semibold text-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                    disabled={deleting}
                    onclick={closeDelete}
                >
                    Batal
                </button>
                <Button
                    type="button"
                    variant="destructive"
                    size="lg"
                    disabled={deleting}
                    onclick={confirmDelete}
                >
                    {deleting ? 'Menghapus…' : 'Hapus'}
                </Button>
            </div>
        </div>
    {/if}
</dialog>
