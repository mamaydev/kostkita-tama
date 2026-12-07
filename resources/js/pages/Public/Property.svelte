<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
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

    const whatsappHref = $derived(
        property.whatsapp_number
            ? `${whatsappUrl(property.whatsapp_number)}?text=${encodeURIComponent(
                  `Halo, saya tertarik dengan ${property.name} di KostKita. Apakah masih ada kamar tersedia?`,
              )}`
            : null,
    );
</script>

<AppHead title={property.name} />

<section class="relative overflow-hidden border-b border-border/60">
    <div
        class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(52rem_28rem_at_85%_-10%,rgba(16,185,129,0.12),transparent)]"
        aria-hidden="true"
    ></div>

    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:py-14">
        <Link
            href="/"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-muted-foreground hover:text-foreground"
        >
            <ArrowLeft class="size-4" />
            Kembali ke katalog
        </Link>

        {#if propertyCover}
            <figure class="mt-6 space-y-3">
                <a
                    href={propertyCover.url}
                    target="_blank"
                    rel="noopener noreferrer"
                    class="block overflow-hidden rounded-2xl border border-border/60 bg-muted/30"
                >
                    <img
                        src={propertyCover.url}
                        alt={`Foto utama ${property.name}`}
                        class="max-h-[26rem] w-full object-cover"
                        decoding="async"
                    />
                </a>

                {#if property.photos.length > 1}
                    <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                        {#each property.photos as photo (photo.id)}
                            <a
                                href={photo.url}
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group/photo overflow-hidden rounded-xl border border-border/60 bg-muted/30"
                                aria-label={`Buka foto ${property.name}`}
                            >
                                <img
                                    src={photo.url}
                                    alt={`Foto ${property.name}`}
                                    class="aspect-[4/3] w-full object-cover transition duration-200 group-hover/photo:scale-[1.04]"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </a>
                        {/each}
                    </div>
                {/if}
            </figure>
        {/if}

        <div
            class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_0.6fr] lg:items-end"
        >
            <div class="space-y-4">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-emerald-600/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-700 dark:text-emerald-300"
                >
                    <span class="size-1.5 rounded-full bg-emerald-600"></span>
                    {property.available_rooms_count} kamar tersedia hari ini
                </p>
                <h1
                    class="text-balance text-3xl font-extrabold tracking-tight sm:text-4xl sm:leading-[1.1]"
                >
                    {property.name}
                </h1>
                <p
                    class="flex items-start gap-2 text-base leading-7 text-muted-foreground"
                >
                    <MapPin class="mt-1 size-4 shrink-0" />
                    <span>{property.address ?? 'Alamat belum diisi'}</span>
                </p>
            </div>

            <div class="surface p-5">
                <p class="text-sm font-semibold text-foreground">
                    Tertarik dengan kost ini?
                </p>
                <p class="mt-1 text-sm leading-6 text-muted-foreground">
                    Hubungi pemilik untuk menanyakan kamar, harga, dan jadwal
                    masuk.
                </p>

                {#if whatsappHref}
                    <a
                        href={whatsappHref}
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                    >
                        <MessageCircle class="size-4" />
                        Hubungi via WhatsApp
                    </a>
                {:else}
                    <p
                        class="mt-4 rounded-lg border border-amber-600/20 bg-amber-500/8 px-3.5 py-2.5 text-sm text-amber-800 dark:text-amber-300"
                    >
                        Pemilik belum menambahkan nomor WhatsApp. Silakan cek
                        kembali nanti.
                    </p>
                {/if}
            </div>
        </div>
    </div>
</section>

<section class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:py-14">
    <div class="mb-6">
        <h2 class="text-xl font-extrabold tracking-tight">
            Kamar yang tersedia
        </h2>
        <p class="mt-1 text-sm text-muted-foreground">
            Hanya kamar yang tidak terblokir masa sewa, booking, atau
            maintenance pada hari ini.
        </p>
    </div>

    {#if rooms.length > 0}
        <div class="grid gap-5 md:grid-cols-2">
            {#each rooms as room (room.id)}
                <article class="surface flex flex-col overflow-hidden">
                    {#if room.cover_photo_url}
                        <div class="relative">
                            <a
                                href={room.cover_photo_url}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label={`Buka foto ${room.name}`}
                            >
                                <img
                                    src={room.cover_photo_url}
                                    alt={`Foto ${room.name}`}
                                    class="h-44 w-full object-cover"
                                    loading="lazy"
                                    decoding="async"
                                />
                            </a>
                            {#if room.photos.length > 1}
                                <span
                                    class="absolute top-3 right-3 rounded-full bg-background/90 px-2.5 py-1 text-[0.6875rem] font-semibold text-foreground shadow-sm"
                                >
                                    +{room.photos.length - 1} foto
                                </span>
                            {/if}
                        </div>
                        {#if room.photos.length > 1}
                            <div
                                class="flex gap-2 border-b border-border/60 bg-muted/20 px-3 py-2.5"
                            >
                                {#each room.photos as photo, index (photo.id)}
                                    {#if index > 0}
                                        <a
                                            href={photo.url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="overflow-hidden rounded-lg border border-border/60"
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
                                    {/if}
                                {/each}
                            </div>
                        {/if}
                    {/if}

                    <div class="flex flex-1 flex-col gap-5 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 space-y-1.5">
                            <span
                                class="inline-flex items-center gap-1 rounded-full border border-emerald-600/20 bg-emerald-500/10 px-2.5 py-0.5 text-[0.6875rem] font-semibold text-emerald-700 dark:text-emerald-300"
                            >
                                <Check class="size-3" />
                                Tersedia
                            </span>
                            <h3 class="truncate text-lg font-extrabold tracking-tight">
                                {room.name}
                            </h3>
                            <p class="text-sm text-muted-foreground">
                                Kode kamar {room.code}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            {#if room.monthly_rent_rupiah !== null}
                                <p class="text-base font-extrabold">
                                    {formatRupiah(room.monthly_rent_rupiah)}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    per bulan
                                </p>
                            {:else}
                                <p class="text-sm font-semibold text-muted-foreground">
                                    Harga belum tersedia
                                </p>
                            {/if}
                        </div>
                    </div>

                    {#if room.description}
                        <p class="text-sm leading-6 text-muted-foreground">
                            {room.description}
                        </p>
                    {/if}

                    {#if room.facilities.length > 0}
                        <ul class="flex flex-wrap gap-2">
                            {#each room.facilities as facility (facility)}
                                <li
                                    class="rounded-full border border-border/60 bg-muted/40 px-2.5 py-1 text-xs font-medium text-muted-foreground"
                                >
                                    {facility}
                                </li>
                            {/each}
                        </ul>
                    {/if}

                    <div
                        class="mt-auto flex items-center gap-2 border-t border-border/60 pt-4 text-xs text-muted-foreground"
                    >
                        <Wallet class="size-4" />
                        <span>Sewa bulanan, harga dapat berubah.</span>
                    </div>
                    </div>
                </article>
            {/each}
        </div>
    {:else}
        <div class="surface flex flex-col items-center gap-4 px-6 py-14 text-center">
            <span
                class="flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary"
            >
                <Building2 class="size-7" />
            </span>
            <div class="space-y-1.5">
                <h2 class="text-lg font-extrabold tracking-tight">
                    Belum ada kamar tersedia hari ini
                </h2>
                <p class="max-w-md text-sm text-muted-foreground">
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
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
                >
                    <MessageCircle class="size-4" />
                    Tanya ketersediaan
                </a>
            {/if}
        </div>
    {/if}
</section>
