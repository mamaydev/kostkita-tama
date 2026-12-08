<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import BadgeCheck from '@lucide/svelte/icons/badge-check';
    import Check from '@lucide/svelte/icons/check';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import AppHead from '@/components/AppHead.svelte';
    import CatalogState from '@/components/public/CatalogState.svelte';
    import RoomRow from '@/components/public/RoomRow.svelte';
    import { formatRupiah, whatsappUrl } from '@/lib/format';
    import { publicButtonClass, publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type { CatalogPhoto, CatalogRoom } from '@/types/catalog';

    type Property = {
        id: number;
        name: string;
        address: string | null;
        whatsapp_number: string | null;
        available_rooms_count: number;
        photos: CatalogPhoto[];
    };

    let {
        property,
        rooms,
    }: {
        property: Property;
        rooms: CatalogRoom[];
    } = $props();

    const propertyCover = $derived(
        property.photos.find((photo) => photo.is_cover) ??
            property.photos[0] ??
            null,
    );

    const priceRange = $derived.by(() => {
        const prices = rooms
            .map((room) => room.monthly_rent_rupiah)
            .filter((price): price is number => price !== null);

        if (prices.length === 0) {
            return null;
        }

        const min = Math.min(...prices);
        const max = Math.max(...prices);

        return { min, max, isRange: min !== max };
    });

    const whatsappHref = $derived(
        property.whatsapp_number
            ? `${whatsappUrl(property.whatsapp_number)}?text=${encodeURIComponent(
                  `Halo, saya tertarik dengan ${property.name} di KostKita. Apakah masih ada kamar tersedia?`,
              )}`
            : null,
    );

    function roomWhatsappHref(room: CatalogRoom): string | null {
        if (!property.whatsapp_number) {
            return null;
        }

        const message = `Halo, saya tertarik dengan ${room.name} (kode ${room.code}) di ${property.name} melalui KostKita. Apakah kamar ini masih tersedia?`;

        return `${whatsappUrl(property.whatsapp_number)}?text=${encodeURIComponent(message)}`;
    }
</script>

<AppHead title={property.name} />

<section class="bg-brand-blue-soft">
    <div class="mx-auto w-full max-w-7xl px-4 pt-6 pb-12 sm:px-6 lg:pt-8 lg:pb-16">
        <nav
            aria-label="Breadcrumb"
            class="text-xs font-semibold text-brand-slate"
        >
            <ol class="flex flex-wrap items-center gap-1.5">
                <li>
                    <Link
                        href="/"
                        class={cn(
                            'inline-flex min-h-11 items-center rounded-sm transition hover:text-brand-navy',
                            publicFocusRing,
                        )}
                    >
                        Beranda
                    </Link>
                </li>
                <li aria-hidden="true">/</li>
                <li>
                    <Link
                        href="/#hasil"
                        class={cn(
                            'inline-flex min-h-11 items-center rounded-sm transition hover:text-brand-navy',
                            publicFocusRing,
                        )}
                    >
                        Katalog Kost
                    </Link>
                </li>
                <li aria-hidden="true">/</li>
                <li class="text-brand-navy" aria-current="page">
                    {property.name}
                </li>
            </ol>
        </nav>

        <Link
            href="/"
            class={cn(
                'mt-4 inline-flex min-h-11 items-center gap-1.5 rounded-full text-sm font-bold text-brand-navy transition-colors hover:text-brand-slate',
                publicFocusRing,
            )}
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Kembali ke katalog
        </Link>

        <div
            class="mt-6 grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-start"
        >
            <figure>
                {#if propertyCover}
                    <a
                        href={propertyCover.url}
                        target="_blank"
                        rel="noopener noreferrer"
                        class={cn(
                            'group relative block overflow-hidden rounded-[1.75rem] bg-white shadow-xl shadow-brand-navy/10',
                            publicFocusRing,
                        )}
                        aria-label={`Buka foto utama ${property.name}`}
                    >
                        <img
                            src={propertyCover.url}
                            alt={`Foto properti ${property.name}`}
                            class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02] motion-reduce:transform-none"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                        />
                        <span
                            class="absolute bottom-3 left-3 inline-flex min-h-8 items-center rounded-full bg-white/90 px-3 text-xs font-extrabold text-brand-navy shadow-sm"
                        >
                            {property.photos.length} foto properti
                        </span>
                    </a>

                    {#if property.photos.length > 1}
                        <div class="mt-3 grid grid-cols-4 gap-2 sm:gap-3">
                            {#each property.photos as photo, index (photo.id)}
                                <a
                                    href={photo.url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class={cn(
                                        'group/photo overflow-hidden rounded-xl border border-white/70 bg-white',
                                        publicFocusRing,
                                    )}
                                    aria-label={`Buka foto ${index + 1} ${property.name}`}
                                >
                                    <img
                                        src={photo.url}
                                        alt={`Foto ${index + 1} ${property.name}`}
                                        class="aspect-[4/3] w-full object-cover transition duration-200 group-hover/photo:scale-[1.05] motion-reduce:transform-none"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </a>
                            {/each}
                        </div>
                    {/if}

                    <figcaption class="mt-3 text-xs text-brand-slate">
                        {propertyCover.is_cover ? 'Foto sampul' : 'Foto properti'} · {property.name}
                    </figcaption>
                {:else}
                    <div
                        class="flex aspect-[16/10] flex-col justify-center gap-2 rounded-[1.75rem] bg-brand-cream p-8"
                    >
                        <p
                            class="text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
                        >
                            Foto properti belum tersedia
                        </p>
                        <p class="text-sm font-semibold text-brand-navy/70">
                            {property.name}
                        </p>
                        <p class="text-sm font-medium text-brand-slate">
                            {property.address ?? 'Alamat belum diisi'}
                        </p>
                    </div>
                    <p class="mt-3 text-xs text-brand-slate">
                        Tampilan identitas properti, bukan foto pengganti yang
                        dibuat-buat.
                    </p>
                {/if}
            </figure>

            <aside class="lg:sticky lg:top-24">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-brand-blue px-3 py-1 text-xs font-extrabold text-brand-navy"
                >
                    <BadgeCheck class="size-3.5" aria-hidden="true" />
                    {property.available_rooms_count} kamar tersedia hari ini
                </span>

                <h1
                    class="mt-4 text-balance text-3xl leading-tight font-extrabold tracking-tight break-words text-brand-navy sm:text-4xl lg:text-5xl"
                >
                    {property.name}
                </h1>

                <p
                    class="mt-2 flex items-start gap-1.5 text-sm leading-6 font-medium text-brand-slate"
                >
                    <MapPin
                        class="mt-1 size-4 shrink-0 text-brand-deep"
                        aria-hidden="true"
                    />
                    <span>{property.address ?? 'Alamat belum diisi'}</span>
                </p>

                <p class="mt-4 text-sm leading-6 font-medium text-brand-slate">
                    Informasi di halaman ini berasal dari data yang diisi
                    pemilik. Kamar yang tampil adalah kamar yang tersedia hari
                    ini; periksa harga dan fasilitas pada setiap kamar sebelum
                    menghubungi pemilik.
                </p>

                <div class="mt-5">
                    <p
                        class="text-[11px] font-extrabold tracking-[0.18em] text-brand-slate uppercase"
                    >
                        {priceRange?.isRange ? 'Rentang harga' : 'Mulai dari'}
                    </p>
                    {#if priceRange}
                        <p
                            class="mt-1 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
                        >
                            {priceRange.isRange
                                ? `${formatRupiah(priceRange.min)} – ${formatRupiah(priceRange.max)}`
                                : formatRupiah(priceRange.min)}
                            <span class="text-sm font-bold text-brand-slate">
                                /bulan
                            </span>
                        </p>
                    {:else}
                        <p class="mt-1 text-sm font-bold text-brand-slate">
                            Harga kamar belum tersedia
                        </p>
                    {/if}
                </div>

                {#if whatsappHref}
                    <a
                        href={whatsappHref}
                        target="_blank"
                        rel="noopener noreferrer"
                        class={publicButtonClass('primary', 'mt-5 w-full')}
                    >
                        <MessageCircle class="size-4" aria-hidden="true" />
                        Hubungi via WhatsApp
                    </a>
                    <p class="mt-2 text-xs leading-5 font-medium text-brand-slate">
                        Tanyakan ketersediaan dan jadwalkan kunjungan langsung
                        dengan pemilik.
                    </p>
                {:else}
                    <div
                        class="mt-5 rounded-2xl border border-brand-orange/30 bg-brand-orange-soft px-4 py-3.5"
                    >
                        <p class="text-sm font-extrabold text-brand-navy">
                            Nomor WhatsApp belum tersedia
                        </p>
                        <p class="mt-1 text-sm leading-6 font-medium text-brand-slate">
                            Pemilik belum menambahkan nomor WhatsApp. Kontak
                            akan tampil di sini setelah tersedia.
                        </p>
                    </div>
                {/if}

                <div class="mt-5 rounded-2xl bg-brand-cream p-4">
                    <ul
                        class="space-y-2 text-xs leading-5 font-semibold text-brand-navy sm:text-sm"
                    >
                        <li class="flex items-start gap-2">
                            <Check
                                class="mt-0.5 size-4 shrink-0 text-brand-deep"
                                aria-hidden="true"
                            />
                            Data properti dan kamar diisi oleh pemilik.
                        </li>
                        <li class="flex items-start gap-2">
                            <Check
                                class="mt-0.5 size-4 shrink-0 text-brand-deep"
                                aria-hidden="true"
                            />
                            Ketersediaan dihitung per hari ini, Asia/Jakarta.
                        </li>
                        {#if property.whatsapp_number}
                            <li class="flex items-start gap-2">
                                <Check
                                    class="mt-0.5 size-4 shrink-0 text-brand-deep"
                                    aria-hidden="true"
                                />
                                Kontak langsung ke WhatsApp pemilik, tanpa
                                perantara.
                            </li>
                        {/if}
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="bg-white">
    <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:py-16">
        <div class="mb-7">
            <h2
                class="text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
            >
                Temukan ruang yang pas.
            </h2>
            <p class="mt-1.5 text-sm font-medium text-brand-slate">
                {rooms.length > 0
                    ? `${rooms.length} kamar tersedia hari ini · Harga per bulan`
                    : 'Tidak ada kamar tersedia hari ini'}
            </p>
        </div>

        {#if rooms.length > 0}
            <div class="space-y-4">
                {#each rooms as room (room.id)}
                    <RoomRow {room} whatsappHref={roomWhatsappHref(room)} />
                {/each}
            </div>

            <div class="mt-6 rounded-2xl bg-brand-blue-soft p-5 sm:p-6">
                <h3 class="text-base font-extrabold text-brand-navy">
                    Sebelum menghubungi pemilik
                </h3>
                <p class="mt-1.5 max-w-3xl text-sm leading-6 font-medium text-brand-slate">
                    Katalog hanya menampilkan kamar yang tersedia hari ini.
                    Ketersediaan untuk tanggal lain perlu dikonfirmasi langsung
                    kepada pemilik. Tanyakan fasilitas dan jadwalkan survei
                    sebelum memutuskan. KostKita tidak melayani booking atau
                    pembayaran online oleh penyewa.
                </p>
            </div>
        {:else}
            <CatalogState
                class="mt-2"
                title="Belum ada kamar tersedia hari ini."
                description="Ketersediaan bisa berubah. Tanyakan kepada pemilik untuk tanggal lain."
                actionLabel={whatsappHref
                    ? 'Tanya ketersediaan'
                    : 'Kembali ke katalog'}
                actionHref={whatsappHref ?? '/'}
                actionExternal={whatsappHref !== null}
                secondaryLabel={whatsappHref ? 'Kembali ke katalog' : undefined}
                secondaryHref={whatsappHref ? '/' : undefined}
            />
        {/if}
    </div>
</section>
