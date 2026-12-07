<script lang="ts">
    import { Form, router } from '@inertiajs/svelte';
    import ImagePlus from '@lucide/svelte/icons/image-plus';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import Star from '@lucide/svelte/icons/star';
    import { Button } from '@/components/ui/button';
    import Panel from '@/components/Panel.svelte';

    type Photo = {
        id: number;
        url: string;
        is_cover: boolean;
        original_filename: string;
        size_bytes: number;
        width: number;
        height: number;
    };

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

    const remaining = $derived(limit - photos.length);
    const canUpload = $derived(!disabled && remaining > 0);

    function formatSize(bytes: number): string {
        if (bytes >= 1024 * 1024) {
            return `${(bytes / (1024 * 1024)).toFixed(1).replace('.', ',')} MB`;
        }

        return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }

    function firstPhotoError(errors: Record<string, string>): string | undefined {
        return Object.entries(errors).find(
            ([key]) => key === 'photos' || key.startsWith('photos.'),
        )?.[1];
    }

    function setCover(id: number): void {
        router.post(`/owner/photos/${id}/cover`, {}, { preserveScroll: true });
    }

    function remove(photo: Photo): void {
        if (!confirm(`Hapus foto ${photo.original_filename}?`)) {
            return;
        }

        router.delete(`/owner/photos/${photo.id}`, { preserveScroll: true });
    }
</script>

<Panel {title} {description}>
    <div class="space-y-5">
        {#if canUpload}
            <Form
                action={uploadAction}
                method="post"
                enctype="multipart/form-data"
                class="space-y-3 rounded-xl border border-dashed border-border/80 bg-muted/20 p-4"
            >
                {#snippet children({ errors, processing })}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <label
                            class="flex-1 space-y-1.5 text-sm font-medium text-foreground"
                        >
                            <span>Pilih foto</span>
                            <input
                                type="file"
                                name="photos[]"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                required
                                class="block w-full rounded-lg border border-input bg-background p-2 text-sm"
                            />
                            <span class="block text-xs font-normal text-muted-foreground">
                                JPG, PNG, atau WEBP. Maksimal 5 MB per foto,
                                otomatis dikompres ke WebP. Sisa {remaining}
                                slot.
                            </span>
                        </label>
                        <Button type="submit" disabled={processing}>
                            <ImagePlus class="size-4" />
                            {processing ? 'Mengunggah…' : 'Unggah foto'}
                        </Button>
                    </div>

                    {#if firstPhotoError(errors)}
                        <p
                            class="text-xs font-medium text-destructive"
                            role="alert"
                        >
                            {firstPhotoError(errors)}
                        </p>
                    {/if}
                {/snippet}
            </Form>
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
                                <div class="flex items-center gap-2">
                                    {#if !photo.is_cover}
                                        <button
                                            type="button"
                                            class="text-xs font-semibold text-primary hover:underline"
                                            onclick={() => setCover(photo.id)}
                                        >
                                            Jadikan sampul
                                        </button>
                                    {/if}
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-destructive hover:underline"
                                        onclick={() => remove(photo)}
                                    >
                                        <Trash2 class="size-3.5" />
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
