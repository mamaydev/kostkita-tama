<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Building2 from '@lucide/svelte/icons/building-2';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import Search from '@lucide/svelte/icons/search';
    import AppHead from '@/components/AppHead.svelte';
    import { formatRupiah } from '@/lib/format';

    type CatalogProperty = {
        id: number;
        name: string;
        address: string | null;
        available_rooms_count: number;
        min_monthly_rent_rupiah: number | null;
        max_monthly_rent_rupiah: number | null;
        cover_photo_url: string | null;
    };

    type PaginatedProperties = {
        data: CatalogProperty[];
        current_page: number;
        last_page: number;
        per_page: number;
        from: number | null;
        to: number | null;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };

    type Filters = {
        q: string;
        min_price: number | null;
        max_price: number | null;
    };

    let {
        properties,
        filters,
    }: {
        properties: PaginatedProperties;
        filters: Filters;
    } = $props();

    const errors = $derived(
        (page.props.errors ?? {}) as Record<string, string>,
    );
    const hasFilters = $derived(
        filters.q !== '' ||
            filters.min_price !== null ||
            filters.max_price !== null,
    );

    function priceLabel(property: CatalogProperty): string {
        const minimum = property.min_monthly_rent_rupiah;
        const maximum = property.max_monthly_rent_rupiah;

        if (minimum === null) {
            return 'Harga belum tersedia';
        }

        if (maximum !== null && maximum !== minimum) {
            return `${formatRupiah(minimum)} – ${formatRupiah(maximum)}/bulan`;
        }

        return `${formatRupiah(minimum)}/bulan`;
    }
</script>

<AppHead title="Cari kost tersedia" />

<section class="relative overflow-hidden border-b border-border/60">
    <div
        class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(60rem_32rem_at_85%_-10%,rgba(16,185,129,0.14),transparent),radial-gradient(48rem_24rem_at_0%_20%,rgba(13,148,136,0.08),transparent)]"
        aria-hidden="true"
    ></div>

    <div
        class="mx-auto w-full max-w-6xl px-4 py-14 sm:px-6 lg:py-20"
    >
        <div class="max-w-3xl space-y-5">
            <p
                class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/8 px-3 py-1 text-xs font-semibold text-primary"
            >
                <span class="size-1.5 rounded-full bg-primary"></span>
                Katalog kost publik
            </p>
            <h1
                class="text-balance text-4xl font-extrabold tracking-tight sm:text-5xl sm:leading-[1.08]"
            >
                Temukan kost yang siap
                <span class="text-primary">dihuni.</span>
            </h1>
            <p class="max-w-2xl text-base leading-7 text-muted-foreground sm:text-lg">
                Lihat kost dengan kamar yang tersedia hari ini, lalu hubungi
                pemilik langsung melalui WhatsApp.
            </p>
        </div>

        <form
            method="get"
            action="/"
            class="surface mt-8 grid gap-4 p-4 shadow-sm sm:p-5 lg:grid-cols-[1.6fr_0.7fr_0.7fr_auto] lg:items-end"
        >
            <label class="space-y-1.5 text-sm font-medium text-foreground">
                <span>Cari nama atau alamat</span>
                <span class="relative block">
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        type="search"
                        name="q"
                        value={filters.q}
                        maxlength="100"
                        placeholder="Contoh: Melati atau Jakarta"
                        class="h-10 w-full rounded-lg border border-input bg-card py-2 pr-3 pl-9 text-sm shadow-xs placeholder:text-muted-foreground/70 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/25 focus-visible:outline-none"
                    />
                </span>
            </label>

            <label class="space-y-1.5 text-sm font-medium text-foreground">
                <span>Harga minimum</span>
                <input
                    type="number"
                    name="min_price"
                    min="0"
                    step="100000"
                    value={filters.min_price ?? ''}
                    placeholder="Rp 0"
                    class="h-10 w-full rounded-lg border border-input bg-card px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground/70 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/25 focus-visible:outline-none"
                />
            </label>

            <label class="space-y-1.5 text-sm font-medium text-foreground">
                <span>Harga maksimum</span>
                <input
                    type="number"
                    name="max_price"
                    min="0"
                    step="100000"
                    value={filters.max_price ?? ''}
                    placeholder="Tanpa batas"
                    class="h-10 w-full rounded-lg border border-input bg-card px-3 py-2 text-sm shadow-xs placeholder:text-muted-foreground/70 focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/25 focus-visible:outline-none"
                />
            </label>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                >
                    <Search class="size-4" />
                    Cari
                </button>
                {#if hasFilters}
                    <a
                        href="/"
                        class="inline-flex h-10 items-center justify-center rounded-lg border border-border/60 bg-card px-4 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                    >
                        Reset
                    </a>
                {/if}
            </div>

            {#if errors.max_price}
                <p
                    class="text-sm font-medium text-destructive lg:col-span-4"
                    role="alert"
                >
                    {errors.max_price}
                </p>
            {/if}
        </form>
    </div>
</section>

<section class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:py-14">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold tracking-tight">
                Kost yang tersedia
            </h2>
            <p class="mt-1 text-sm text-muted-foreground">
                {properties.total} kost ditemukan
                {#if properties.from !== null && properties.to !== null}
                    · menampilkan {properties.from}–{properties.to}
                {/if}
            </p>
        </div>
        <p class="text-xs text-muted-foreground">
            Ketersediaan dihitung per hari ini, Asia/Jakarta.
        </p>
    </div>

    {#if properties.data.length > 0}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {#each properties.data as property (property.id)}
                <Link
                    href={`/kost/${property.id}`}
                    class="group surface overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-lg"
                >
                    <div
                        class="relative h-40 overflow-hidden bg-gradient-to-br from-emerald-500/15 via-teal-500/10 to-sky-500/10"
                    >
                        {#if property.cover_photo_url}
                            <img
                                src={property.cover_photo_url}
                                alt={`Foto ${property.name}`}
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                loading="lazy"
                                decoding="async"
                            />
                        {:else}
                            <div
                                class="flex h-full items-center justify-center"
                            >
                                <Building2 class="size-12 text-primary/60" />
                            </div>
                        {/if}
                        <span
                            class="absolute top-3 right-3 rounded-full border border-emerald-600/20 bg-background/90 px-2.5 py-1 text-[0.6875rem] font-semibold text-emerald-700 dark:text-emerald-300"
                        >
                            {property.available_rooms_count} kamar tersedia
                        </span>
                    </div>

                    <div class="space-y-4 p-5">
                        <div class="space-y-1.5">
                            <h3 class="text-lg font-extrabold tracking-tight">
                                {property.name}
                            </h3>
                            <p
                                class="flex items-start gap-1.5 text-sm text-muted-foreground"
                            >
                                <MapPin class="mt-0.5 size-4 shrink-0" />
                                <span class="line-clamp-2"
                                    >{property.address ??
                                        'Alamat belum diisi'}</span
                                >
                            </p>
                        </div>

                        <div
                            class="flex items-end justify-between gap-3 border-t border-border/60 pt-4"
                        >
                            <div>
                                <p
                                    class="text-[0.6875rem] font-semibold tracking-wide text-muted-foreground uppercase"
                                >
                                    Mulai dari
                                </p>
                                <p class="mt-0.5 text-sm font-bold">
                                    {priceLabel(property)}
                                </p>
                            </div>
                            <span
                                class="inline-flex items-center gap-1 text-sm font-semibold text-primary"
                            >
                                Lihat detail
                                <ArrowRight
                                    class="size-4 transition-transform group-hover:translate-x-0.5"
                                />
                            </span>
                        </div>
                    </div>
                </Link>
            {/each}
        </div>

        {#if properties.last_page > 1}
            <nav
                class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-border/60 pt-6"
                aria-label="Navigasi halaman katalog"
            >
                <div class="text-sm text-muted-foreground">
                    Halaman {properties.current_page} dari {properties.last_page}
                </div>
                <div class="flex items-center gap-2">
                    {#if properties.prev_page_url}
                        <Link
                            href={properties.prev_page_url}
                            class="inline-flex h-9 items-center rounded-lg border border-border/60 bg-card px-4 text-sm font-semibold hover:bg-accent"
                        >
                            Sebelumnya
                        </Link>
                    {/if}
                    {#if properties.next_page_url}
                        <Link
                            href={properties.next_page_url}
                            class="inline-flex h-9 items-center gap-1 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
                        >
                            Berikutnya
                            <ArrowRight class="size-4" />
                        </Link>
                    {/if}
                </div>
            </nav>
        {/if}
    {:else}
        <div class="surface flex flex-col items-center gap-4 px-6 py-16 text-center">
            <span
                class="flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary"
            >
                <Building2 class="size-7" />
            </span>
            <div class="space-y-1.5">
                <h2 class="text-lg font-extrabold tracking-tight">
                    Belum ada kost yang cocok
                </h2>
                <p class="max-w-md text-sm text-muted-foreground">
                    Coba ubah kata kunci atau rentang harga. Katalog hanya
                    menampilkan kost yang memiliki kamar tersedia hari ini.
                </p>
            </div>
            {#if hasFilters}
                <a
                    href="/"
                    class="inline-flex h-10 items-center rounded-lg bg-primary px-5 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
                >
                    Lihat semua kost
                </a>
            {/if}
        </div>
    {/if}
</section>
