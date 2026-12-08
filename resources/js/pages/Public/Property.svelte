<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import BadgeCheck from '@lucide/svelte/icons/badge-check';
    import Building2 from '@lucide/svelte/icons/building-2';
    import Check from '@lucide/svelte/icons/check';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import { formatRupiah, whatsappUrl } from '@/lib/format';

    type Photo = {
        id: number;
        url: string;
        is_cover: boolean;
    };

    type Property = {
        id: number;
        name: string;
        address: string | null;
        whatsapp_number: string | null;
        available_rooms_count: number;
        photos: Photo[];
    };

    type Room = {
        id: number;
        code: string;
        name: string;
        description: string | null;
        monthly_rent_rupiah: number | null;
        facilities: string[];
        photos: Photo[];
        cover_photo_url: string | null;
    };

    let {
        property,
        rooms,
    }: {
        property: Property;
        rooms: Room[];
    } = $props();

    const propertyCover = $derived(
        property.photos.find((photo) => photo.is_cover) ??
            property.photos[0] ??
            null,
    );

    const minimumRent = $derived(
        rooms.reduce<number | null>((minimum, room) => {
            const price = room.monthly_rent_rupiah;

            if (price === null) {
                return minimum;
            }

            return minimum === null || price < minimum ? price : minimum;
        }, null),
    );

    const whatsappHref = $derived(
        property.whatsapp_number
            ? `${whatsappUrl(property.whatsapp_number)}?text=${encodeURIComponent(
                  `Halo, saya tertarik dengan ${property.name} di KostKita. Apakah masih ada kamar tersedia?`,
              )}`
            : null,
    );

    function roomWhatsappHref(room: Room): string | null {
        if (!property.whatsapp_number) {
            return null;
        }

        const message = `Halo, saya tertarik dengan ${room.name} (kode ${room.code}) di ${property.name} melalui KostKita. Apakah kamar ini masih tersedia?`;

        return `${whatsappUrl(property.whatsapp_number)}?text=${encodeURIComponent(message)}`;
    }
</script>

<AppHead title={property.name} />

<section class="border-b border-brand-border/70 bg-brand-cream">
    <div class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6">
        <nav class="text-sm font-semibold text-brand-slate" aria-label="Breadcrumb">
            <Link href="/" class="transition hover:text-brand-orange">Katalog</Link>
            <span class="mx-2 text-brand-border" aria-hidden="true">/</span>
            <span class="text-brand-navy">{property.name}</span>
        </nav>
    </div>
</section>

<section class="relative overflow-hidden bg-brand-blue">
    <div
        class="pointer-events-none absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,0.55)_1px,transparent_1px)] [background-size:22px_22px]"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute -top-24 -right-16 size-80 rounded-full bg-brand-cream/30 blur-3xl"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute -bottom-28 -left-16 size-80 rounded-full bg-white/25 blur-3xl"
        aria-hidden="true"
    ></div>

    <div
        class="relative mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:py-14"
    >
        <Link
            href="/"
            class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-navy/80 transition hover:text-brand-navy"
        >
            <ArrowLeft class="size-4" />
            Kembali ke katalog
        </Link>

        <div class="mt-6 grid gap-8 lg:grid-cols-[1.35fr_0.65fr] lg:items-start">
            <div>
                {#if propertyCover}
                    <figure class="space-y-3">
                        <a
                            href={propertyCover.url}
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group relative block overflow-hidden rounded-3xl border border-white/70 bg-white shadow-xl shadow-brand-navy/15"
                            aria-label={`Buka foto utama ${property.name}`}
                        >
                            <img
                                src={propertyCover.url}
                                alt={`Foto utama ${property.name}`}
                                class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                decoding="async"
                            />
                            {#if property.photos.length > 1}
                                <span
                                    class="absolute top-3 right-3 rounded-full bg-brand-navy/85 px-3 py-1 text-xs font-extrabold text-white"
                                >
                                    {property.photos.length} foto
                                </span>
                            {/if}
                        </a>

                        {#if property.photos.length > 1}
                            <div class="grid grid-cols-4 gap-3">
                                {#each property.photos as photo (photo.id)}
                                    <a
                                        href={photo.url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="group/photo overflow-hidden rounded-2xl border border-white/70 bg-white"
                                        aria-label={`Buka foto ${property.name}`}
                                    >
                                        <img
                                            src={photo.url}
                                            alt={`Foto ${property.name}`}
                                            class="aspect-[4/3] w-full object-cover transition duration-200 group-hover/photo:scale-[1.05]"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    </a>
                                {/each}
                            </div>
                        {/if}
                    </figure>
                {:else}
                    <div
                        class="flex aspect-[16/10] flex-col items-center justify-center gap-3 rounded-3xl border border-white/60 bg-brand-cream text-brand-navy shadow-xl shadow-brand-navy/10"
                    >
                        <Building2 class="size-16 text-brand-blue" />
                        <p class="text-sm font-bold">Pemilik belum menambahkan foto</p>
                    </div>
                {/if}
            </div>

            <aside class="lg:sticky lg:top-24">
                <div
                    class="rounded-3xl border border-brand-border/70 bg-white p-6 shadow-xl shadow-brand-navy/5"
                >
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-blue px-3 py-1 text-xs font-extrabold text-brand-navy"
                    >
                        <BadgeCheck class="size-3.5" />
                        {property.available_rooms_count} kamar tersedia hari ini
                    </span>

                    <h1
                        class="mt-4 text-balance text-3xl leading-tight font-extrabold tracking-tight text-brand-navy"
                    >
                        {property.name}
                    </h1>

                    <p
                        class="mt-2 flex items-start gap-1.5 text-sm leading-6 font-medium text-brand-slate"
                    >
                        <MapPin class="mt-1 size-4 shrink-0 text-brand-orange" />
                        <span>{property.address ?? 'Alamat belum diisi'}</span>
                    </p>

                    <div class="mt-5 rounded-2xl bg-brand-blue-soft px-4 py-3.5">
                        <p
                            class="text-[0.6875rem] font-extrabold tracking-wide text-brand-deep uppercase"
                        >
                            Mulai dari
                        </p>
                        {#if minimumRent !== null}
                            <p class="mt-0.5 text-xl font-extrabold text-brand-navy">
                                {formatRupiah(minimumRent)}
                                <span class="text-sm font-bold text-brand-slate">/bulan</span>
                            </p>
                        {:else}
                            <p class="mt-0.5 text-sm font-bold text-brand-slate">
                                Harga kamar belum tersedia
                            </p>
                        {/if}
                    </div>

                    <div class="mt-5 border-t border-brand-border/70 pt-5">
                        <p class="text-sm font-extrabold text-brand-navy">
                            Tertarik dengan kost ini?
                        </p>
                        <p class="mt-1 text-sm leading-6 font-medium text-brand-slate">
                            Hubungi pemilik untuk menanyakan kamar, harga, dan
                            jadwal masuk.
                        </p>

                        {#if whatsappHref}
                            <a
                                href={whatsappHref}
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-orange px-5 text-sm font-extrabold text-brand-navy shadow-lg shadow-brand-orange/30 transition hover:bg-[#f25a0e]"
                            >
                                <MessageCircle class="size-4" />
                                Hubungi via WhatsApp
                            </a>
                        {:else}
                            <p
                                class="mt-4 rounded-xl border border-brand-orange/30 bg-brand-orange-soft px-3.5 py-2.5 text-sm font-semibold text-brand-navy"
                            >
                                Pemilik belum menambahkan nomor WhatsApp.
                                Silakan cek kembali nanti.
                            </p>
                        {/if}
                    </div>

                    <ul class="mt-5 space-y-2.5 border-t border-brand-border/70 pt-5">
                        <li
                            class="flex items-start gap-2 text-xs font-semibold text-brand-slate"
                        >
                            <Check class="mt-0.5 size-4 shrink-0 text-brand-deep" />
                            Ketersediaan dihitung per hari ini, Asia/Jakarta.
                        </li>
                        <li
                            class="flex items-start gap-2 text-xs font-semibold text-brand-slate"
                        >
                            <Check class="mt-0.5 size-4 shrink-0 text-brand-deep" />
                            Harga sewa bulanan, dapat berubah sesuai kamar.
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="bg-white">
    <div class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:py-16">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p
                    class="text-xs font-extrabold tracking-[0.18em] text-brand-deep uppercase"
                >
                    Pilihan kamar
                </p>
                <h2
                    class="mt-1.5 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
                >
                    Kamar yang tersedia
                </h2>
                <p class="mt-1.5 text-sm font-medium text-brand-slate">
                    Hanya kamar yang tidak terblokir masa sewa, booking, atau
                    maintenance pada hari ini.
                </p>
            </div>
            <span
                class="rounded-full bg-brand-cream px-3.5 py-1.5 text-xs font-extrabold text-brand-navy"
            >
                {rooms.length} kamar siap dihuni
            </span>
        </div>

        {#if rooms.length > 0}
            <div class="grid gap-6 md:grid-cols-2">
                {#each rooms as room (room.id)}
                    {@const roomWhatsapp = roomWhatsappHref(room)}
                    <article
                        class="flex flex-col overflow-hidden rounded-3xl border border-brand-border/70 bg-white shadow-sm transition hover:shadow-lg hover:shadow-brand-navy/10"
                    >
                        {#if room.cover_photo_url}
                            <div class="relative">
                                <a
                                    href={room.cover_photo_url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group/room block overflow-hidden bg-brand-blue-soft"
                                    aria-label={`Buka foto ${room.name}`}
                                >
                                    <img
                                        src={room.cover_photo_url}
                                        alt={`Foto ${room.name}`}
                                        class="h-48 w-full object-cover transition duration-300 group-hover/room:scale-[1.03]"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </a>
                                <span
                                    class="absolute top-3 left-3 inline-flex items-center gap-1 rounded-full bg-brand-blue px-3 py-1 text-[0.6875rem] font-extrabold text-brand-navy shadow-sm"
                                >
                                    <Check class="size-3" />
                                    Tersedia
                                </span>
                                {#if room.photos.length > 1}
                                    <span
                                        class="absolute top-3 right-3 rounded-full bg-brand-navy/85 px-2.5 py-1 text-[0.6875rem] font-bold text-white"
                                    >
                                        {room.photos.length} foto
                                    </span>
                                {/if}
                            </div>

                            {#if room.photos.length > 1}
                                <div
                                    class="flex gap-2 border-b border-brand-border/70 bg-brand-cream-soft px-3 py-2.5"
                                >
                                    {#each room.photos as photo (photo.id)}
                                        <a
                                            href={photo.url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="overflow-hidden rounded-lg border border-brand-border/70"
                                            aria-label={`Buka foto ${room.name}`}
                                        >
                                            <img
                                                src={photo.url}
                                                alt={`Foto ${room.name}`}
                                                class="size-14 object-cover"
                                                loading="lazy"
                                                decoding="async"
                                            />
                                        </a>
                                    {/each}
                                </div>
                            {/if}
                        {:else}
                            <div
                                class="flex h-40 items-center justify-center bg-brand-blue-soft"
                            >
                                <Building2 class="size-12 text-brand-blue" />
                            </div>
                        {/if}

                        <div class="flex flex-1 flex-col gap-4 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0 space-y-1">
                                    <h3
                                        class="truncate text-lg font-extrabold tracking-tight text-brand-navy"
                                    >
                                        {room.name}
                                    </h3>
                                    <p class="text-sm font-medium text-brand-slate">
                                        Kode kamar {room.code}
                                    </p>
                                </div>

                                <div class="shrink-0 text-right">
                                    {#if room.monthly_rent_rupiah !== null}
                                        <p class="text-base font-extrabold text-brand-navy">
                                            {formatRupiah(room.monthly_rent_rupiah)}
                                        </p>
                                        <p class="text-xs font-semibold text-brand-slate">
                                            per bulan
                                        </p>
                                    {:else}
                                        <p class="text-sm font-semibold text-brand-slate">
                                            Harga belum tersedia
                                        </p>
                                    {/if}
                                </div>
                            </div>

                            {#if room.description}
                                <p class="text-sm leading-6 font-medium text-brand-slate">
                                    {room.description}
                                </p>
                            {/if}

                            {#if room.facilities.length > 0}
                                <ul class="flex flex-wrap gap-2">
                                    {#each room.facilities as facility (facility)}
                                        <li
                                            class="rounded-full bg-brand-cream px-2.5 py-1 text-xs font-bold text-brand-navy"
                                        >
                                            {facility}
                                        </li>
                                    {/each}
                                </ul>
                            {/if}

                            <div
                                class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-brand-border/70 pt-4"
                            >
                                <p
                                    class="flex items-center gap-1.5 text-xs font-semibold text-brand-slate"
                                >
                                    <Wallet class="size-4 text-brand-deep" />
                                    Sewa bulanan
                                </p>

                                {#if roomWhatsapp}
                                    <a
                                        href={roomWhatsapp}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex h-9 items-center gap-1.5 rounded-full border border-brand-blue bg-white px-4 text-xs font-extrabold text-brand-navy transition hover:bg-brand-blue-soft"
                                    >
                                        Tanya kamar ini
                                        <ArrowRight class="size-3.5" />
                                    </a>
                                {/if}
                            </div>
                        </div>
                    </article>
                {/each}
            </div>
        {:else}
            <div
                class="flex flex-col items-center gap-4 rounded-3xl border border-brand-border bg-brand-cream px-6 py-14 text-center"
            >
                <span
                    class="flex size-16 items-center justify-center rounded-2xl bg-white text-brand-blue shadow-sm"
                >
                    <Building2 class="size-8" />
                </span>
                <div class="space-y-1.5">
                    <h2 class="text-xl font-extrabold tracking-tight text-brand-navy">
                        Belum ada kamar tersedia hari ini
                    </h2>
                    <p class="max-w-md text-sm font-medium text-brand-slate">
                        Kamar mungkin sedang dihuni, dibooking, atau dalam
                        maintenance. Hubungi pemilik untuk menanyakan jadwal
                        berikutnya.
                    </p>
                </div>
                {#if whatsappHref}
                    <a
                        href={whatsappHref}
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex h-11 items-center gap-2 rounded-full bg-brand-orange px-6 text-sm font-extrabold text-brand-navy shadow-sm shadow-brand-orange/30 transition hover:bg-[#f25a0e]"
                    >
                        <MessageCircle class="size-4" />
                        Tanya ketersediaan
                    </a>
                {/if}
            </div>
        {/if}
    </div>
</section>
