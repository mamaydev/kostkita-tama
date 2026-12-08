<script lang="ts">
    import Building2 from '@lucide/svelte/icons/building-2';
    import { formatRupiah } from '@/lib/format';
    import { publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type { CatalogPhoto, CatalogRoom } from '@/types/catalog';

    let {
        room,
        whatsappHref = null,
    }: {
        room: CatalogRoom;
        whatsappHref?: string | null;
    } = $props();

    const cover = $derived<CatalogPhoto | null>(
        room.photos.find((photo) => photo.is_cover) ??
            room.photos[0] ??
            null,
    );
</script>

<article
    class="overflow-hidden rounded-2xl border border-brand-line bg-white shadow-sm sm:flex"
>
    <div class="relative shrink-0 bg-brand-sky sm:w-60">
        {#if cover}
            <a
                href={cover.url}
                target="_blank"
                rel="noopener noreferrer"
                class={cn(
                    'group/photo block h-48 w-full sm:h-full',
                    publicFocusRing,
                )}
                aria-label={`Buka foto ${room.name}`}
            >
                <img
                    src={cover.url}
                    alt={`Foto ${room.name}`}
                    class="size-full object-cover transition duration-300 group-hover/photo:scale-[1.03] motion-reduce:transform-none"
                    loading="lazy"
                    decoding="async"
                />
            </a>
        {:else}
            <div
                class="flex h-44 flex-col items-center justify-center gap-2 px-4 text-center sm:h-full"
            >
                <Building2
                    class="size-10 text-brand-slate"
                    aria-hidden="true"
                />
                <span class="text-xs font-bold text-brand-slate">
                    Foto kamar belum tersedia
                </span>
            </div>
        {/if}

        <span
            class="absolute top-3 left-3 inline-flex min-h-7 items-center rounded-full bg-brand-blue px-2.5 text-[11px] font-extrabold text-brand-navy shadow-sm"
        >
            Tersedia
        </span>
    </div>

    <div
        class="flex flex-1 flex-col gap-4 p-5 sm:flex-row sm:items-center sm:gap-6"
    >
        <div class="min-w-0 flex-1">
            <h3
                class="text-lg leading-snug font-extrabold tracking-tight text-brand-navy"
            >
                {room.name}
                <span class="font-bold text-brand-slate">· {room.code}</span>
            </h3>

            {#if room.description}
                <p class="mt-1.5 text-sm leading-6 font-medium text-brand-slate">
                    {room.description}
                </p>
            {/if}

            {#if room.facilities.length > 0}
                <ul class="mt-3 flex flex-wrap gap-1.5">
                    {#each room.facilities as facility (facility)}
                        <li
                            class="rounded-full bg-brand-sky px-2.5 py-1 text-[11px] font-bold text-brand-navy"
                        >
                            {facility}
                        </li>
                    {/each}
                </ul>
            {/if}
        </div>

        <div
            class="shrink-0 border-t border-brand-line pt-4 sm:w-56 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-6 sm:text-right"
        >
            {#if room.monthly_rent_rupiah !== null}
                <p class="text-xl font-extrabold tracking-tight text-brand-navy">
                    {formatRupiah(room.monthly_rent_rupiah)}
                </p>
                <p class="text-xs font-semibold text-brand-slate">per bulan</p>
            {:else}
                <p class="text-sm font-bold text-brand-slate">
                    Harga belum tersedia
                </p>
            {/if}

            {#if whatsappHref}
                <a
                    href={whatsappHref}
                    target="_blank"
                    rel="noopener noreferrer"
                    class={cn(
                        'mt-3 inline-flex min-h-11 w-full items-center justify-center rounded-full bg-brand-cream px-4 text-sm font-extrabold text-brand-navy transition-colors hover:bg-brand-cream-soft',
                        publicFocusRing,
                    )}
                >
                    Tanya kamar {room.code}
                </a>
                <p class="mt-1.5 text-[11px] font-semibold text-brand-slate">
                    Melalui WhatsApp pemilik
                </p>
            {:else}
                <p class="mt-3 text-xs font-semibold text-brand-slate">
                    Kontak pemilik belum tersedia
                </p>
            {/if}
        </div>
    </div>
</article>
