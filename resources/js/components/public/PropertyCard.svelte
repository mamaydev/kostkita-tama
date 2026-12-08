<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Building2 from '@lucide/svelte/icons/building-2';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import { formatRupiah } from '@/lib/format';
    import { publicCardClass, publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type { CatalogProperty } from '@/types/catalog';

    let {
        property,
        priority = false,
    }: {
        property: CatalogProperty;
        priority?: boolean;
    } = $props();

    const availabilityLabel = $derived(
        property.available_rooms_count === 1
            ? '1 kamar tersedia'
            : `${property.available_rooms_count} kamar tersedia`,
    );

    const priceLabel = $derived(
        property.min_monthly_rent_rupiah === null
            ? 'Harga belum tersedia'
            : formatRupiah(property.min_monthly_rent_rupiah),
    );
</script>

<Link
    href={`/kost/${property.id}`}
    class={cn(
        publicCardClass,
        publicFocusRing,
        'group flex h-full flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-lg motion-reduce:transform-none motion-reduce:transition-none',
    )}
>
    <div class="relative aspect-video overflow-hidden bg-brand-sky">
        {#if property.cover_photo_url}
            <img
                src={property.cover_photo_url}
                alt={`Foto properti ${property.name}`}
                class="size-full object-cover transition duration-300 group-hover:scale-[1.02] motion-reduce:transform-none"
                loading={priority ? 'eager' : 'lazy'}
                fetchpriority={priority ? 'high' : undefined}
                decoding="async"
            />
        {:else}
            <div
                class="flex size-full flex-col items-center justify-center gap-2 bg-brand-cream/70 px-4 text-center"
            >
                <Building2
                    class="size-8 text-brand-slate"
                    aria-hidden="true"
                />
                <span class="text-xs font-bold text-brand-slate">
                    Foto belum tersedia
                </span>
            </div>
        {/if}

        <span
            class="absolute top-3 left-3 inline-flex min-h-8 items-center rounded-full bg-brand-sky px-3 text-xs font-extrabold text-brand-navy shadow-sm"
        >
            {availabilityLabel}
        </span>
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3
                    class="text-base leading-snug font-extrabold tracking-tight text-brand-navy sm:text-lg"
                >
                    {property.name}
                </h3>
                <p
                    class="mt-1 flex items-start gap-1.5 text-sm leading-5 text-brand-slate"
                >
                    <MapPin
                        class="mt-0.5 size-4 shrink-0 text-brand-deep"
                        aria-hidden="true"
                    />
                    <span>{property.address ?? 'Alamat belum diisi'}</span>
                </p>
            </div>

            <span
                class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-sky text-brand-navy transition group-hover:bg-brand-blue"
                aria-hidden="true"
            >
                <ArrowRight class="size-4" />
            </span>
        </div>

        <div
            class="mt-auto flex flex-wrap items-end justify-between gap-2 border-t border-brand-line pt-3"
        >
            <div>
                {#if property.min_monthly_rent_rupiah !== null}
                    <p
                        class="text-[11px] font-extrabold tracking-[0.14em] text-brand-slate uppercase"
                    >
                        Mulai dari
                    </p>
                {/if}
                <p
                    class="text-lg font-extrabold tracking-tight text-brand-navy"
                >
                    {priceLabel}
                    {#if property.min_monthly_rent_rupiah !== null}
                        <span class="text-xs font-semibold text-brand-slate">
                            /bulan
                        </span>
                    {/if}
                </p>
            </div>
        </div>
    </div>
</Link>
