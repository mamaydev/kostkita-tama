<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import BadgeCheck from '@lucide/svelte/icons/badge-check';
    import Building2 from '@lucide/svelte/icons/building-2';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import Search from '@lucide/svelte/icons/search';
    import Wallet from '@lucide/svelte/icons/wallet';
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
    const heroProperty = $derived(properties.data[0] ?? null);

    const budgets: {
        label: string;
        min: number | null;
        max: number | null;
    }[] = [
        { label: 'Semua Harga', min: null, max: null },
        { label: '< Rp 1 jt', min: null, max: 1_000_000 },
        { label: 'Rp 1–2 jt', min: 1_000_000, max: 2_000_000 },
        { label: 'Rp 2–3 jt', min: 2_000_000, max: 3_000_000 },
        { label: '> Rp 3 jt', min: 3_000_000, max: null },
    ];

    function budgetHref(min: number | null, max: number | null): string {
        const params = new URLSearchParams();

        if (filters.q !== '') {
            params.set('q', filters.q);
        }

        if (min !== null) {
            params.set('min_price', String(min));
        }

        if (max !== null) {
            params.set('max_price', String(max));
        }

        const query = params.toString();

        return query === '' ? '/#hasil' : `/?${query}#hasil`;
    }

    function budgetActive(min: number | null, max: number | null): boolean {
        return filters.min_price === min && filters.max_price === max;
    }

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

<section class="relative overflow-hidden bg-brand-blue">
    <div
        class="pointer-events-none absolute inset-0 opacity-40 [background-image:radial-gradient(rgba(255,255,255,0.55)_1px,transparent_1px)] [background-size:22px_22px]"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute -top-32 -right-24 size-96 rounded-full bg-white/20 blur-3xl"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute -bottom-40 -left-24 size-96 rounded-full bg-brand-cream/30 blur-3xl"
        aria-hidden="true"
    ></div>

    <div
        class="relative mx-auto grid w-full max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.25fr_0.75fr] lg:items-center lg:py-20"
    >
        <div>
            <p
                class="inline-flex items-center gap-2 rounded-full border border-brand-navy/15 bg-white/40 px-3.5 py-1.5 text-xs font-extrabold tracking-wide text-brand-navy uppercase"
            >
                <span class="size-1.5 rounded-full bg-brand-orange"></span>
                Katalog kost publik
            </p>
            <h1
                class="mt-5 max-w-2xl text-balance text-4xl leading-[1.05] font-extrabold tracking-tight text-brand-navy sm:text-5xl lg:text-6xl"
            >
                Temukan kost nyaman,
                <span class="relative inline-block">
                    <span
                        class="absolute inset-x-0 bottom-0 z-0 h-1.5 rounded-full bg-brand-orange sm:h-2"
                        aria-hidden="true"
                    ></span>
                    <span class="relative z-10">mulai cerita baru</span>
                </span>.
            </h1>
            <p
                class="mt-5 max-w-xl text-base leading-7 font-medium text-brand-navy/80 sm:text-lg"
            >
                Lihat kost dengan kamar yang benar-benar tersedia hari ini,
                bandingkan harga, lalu hubungi pemilik langsung lewat WhatsApp.
            </p>

            <div class="mt-6 flex flex-wrap gap-2.5 text-xs font-bold">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/55 px-3 py-1.5 text-brand-navy"
                >
                    <BadgeCheck class="size-3.5 text-brand-navy" />
                    Update ketersediaan harian
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/55 px-3 py-1.5 text-brand-navy"
                >
                    <Wallet class="size-3.5 text-brand-navy" />
                    Harga bulanan transparan
                </span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-white/55 px-3 py-1.5 text-brand-navy"
                >
                    <MessageCircle class="size-3.5 text-brand-navy" />
                    Hubungi pemilik langsung
                </span>
            </div>
        </div>

        <div class="relative hidden lg:block">
            {#if heroProperty?.cover_photo_url}
                <Link
                    href={`/kost/${heroProperty.id}`}
                    class="group relative block overflow-hidden rounded-[2rem] border-4 border-white/60 shadow-2xl shadow-brand-navy/25"
                >
                    <img
                        src={heroProperty.cover_photo_url}
                        alt={`Foto ${heroProperty.name}`}
                        class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                        decoding="async"
                    />
                    <span
                        class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-navy/90 via-brand-navy/40 to-transparent p-5 pt-16 text-white"
                    >
                        <span class="block text-lg font-extrabold">{heroProperty.name}</span>
                        <span class="mt-0.5 flex items-center gap-1.5 text-sm text-white/85">
                            <MapPin class="size-3.5 shrink-0" />
                            <span class="line-clamp-1"
                                >{heroProperty.address ?? 'Alamat belum diisi'}</span
                            >
                        </span>
                    </span>
                </Link>
                <span
                    class="absolute -top-4 -left-4 rotate-[-4deg] rounded-2xl bg-brand-orange px-4 py-2.5 text-sm font-extrabold text-brand-navy shadow-lg shadow-brand-navy/20"
                >
                    {heroProperty.available_rooms_count} kamar tersedia
                </span>
            {:else}
                <div
                    class="flex aspect-[4/3] flex-col items-center justify-center gap-3 rounded-[2rem] border-4 border-white/60 bg-brand-cream text-brand-navy shadow-2xl shadow-brand-navy/20"
                >
                    <Building2 class="size-16 text-brand-blue" />
                    <p class="text-sm font-bold">Kost pilihan menantimu</p>
                </div>
            {/if}
        </div>
    </div>

    <div id="cari-kost" class="relative mx-auto w-full max-w-7xl scroll-mt-28 px-4 pb-14 sm:px-6">
        <form
            method="get"
            action="/#cari-kost"
            class="rounded-3xl border border-white/70 bg-white p-4 shadow-2xl shadow-brand-navy/15 sm:p-6"
        >
            <div
                class="grid gap-4 lg:grid-cols-[1.6fr_0.8fr_0.8fr_auto] lg:items-end"
            >
                <label class="space-y-1.5 text-sm font-bold text-brand-navy">
                    <span>Cari nama atau alamat</span>
                    <span class="relative block">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-brand-slate"
                        />
                        <input
                            type="search"
                            name="q"
                            value={filters.q}
                            maxlength="100"
                            placeholder="Contoh: Melati atau Jakarta"
                            class="h-12 w-full rounded-xl border border-brand-border bg-brand-cream-soft/60 py-2 pr-3 pl-10 text-sm font-medium text-brand-navy placeholder:text-brand-slate/70 focus-visible:border-brand-blue focus-visible:ring-2 focus-visible:ring-brand-blue/40 focus-visible:outline-none"
                        />
                    </span>
                </label>

                <label class="space-y-1.5 text-sm font-bold text-brand-navy">
                    <span>Harga minimum</span>
                    <input
                        type="number"
                        name="min_price"
                        min="0"
                        step="100000"
                        value={filters.min_price ?? ''}
                        placeholder="Rp 0"
                        class="h-12 w-full rounded-xl border border-brand-border bg-brand-cream-soft/60 px-3.5 py-2 text-sm font-medium text-brand-navy placeholder:text-brand-slate/70 focus-visible:border-brand-blue focus-visible:ring-2 focus-visible:ring-brand-blue/40 focus-visible:outline-none"
                    />
                </label>

                <label class="space-y-1.5 text-sm font-bold text-brand-navy">
                    <span>Harga maksimum</span>
                    <input
                        type="number"
                        name="max_price"
                        min="0"
                        step="100000"
                        value={filters.max_price ?? ''}
                        placeholder="Tanpa batas"
                        class="h-12 w-full rounded-xl border border-brand-border bg-brand-cream-soft/60 px-3.5 py-2 text-sm font-medium text-brand-navy placeholder:text-brand-slate/70 focus-visible:border-brand-blue focus-visible:ring-2 focus-visible:ring-brand-blue/40 focus-visible:outline-none"
                    />
                </label>

                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-orange px-6 text-sm font-extrabold text-brand-navy shadow-lg shadow-brand-orange/30 transition hover:bg-[#f25a0e] lg:flex-none"
                    >
                        <Search class="size-4" />
                        Cari Kost
                    </button>
                    {#if hasFilters}
                        <a
                            href="/#cari-kost"
                            class="inline-flex h-12 items-center justify-center rounded-xl border border-brand-border bg-brand-cream-soft px-4 text-sm font-bold text-brand-slate transition hover:bg-brand-cream hover:text-brand-navy"
                        >
                            Reset
                        </a>
                    {/if}
                </div>
            </div>

            {#if errors.max_price}
                <p
                    class="mt-3 rounded-xl bg-red-50 px-3.5 py-2.5 text-sm font-semibold text-red-700"
                    role="alert"
                >
                    {errors.max_price}
                </p>
            {/if}
        </form>
    </div>
</section>

<section class="border-b border-brand-border/70 bg-brand-cream">
    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6">
        <div
            class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between"
        >
            <div>
                <h2 class="text-lg font-extrabold tracking-tight text-brand-navy">
                    Pilih sesuai budget
                </h2>
                <p class="mt-0.5 text-sm font-medium text-brand-slate">
                    Rentang harga bulanan dari kamar yang tersedia hari ini.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                {#each budgets as budget (budget.label)}
                    {@const active = budgetActive(budget.min, budget.max)}
                    <a
                        href={budgetHref(budget.min, budget.max)}
                        class={`inline-flex items-center rounded-full border px-4 py-2 text-sm font-bold transition ${active
                            ? 'border-brand-orange bg-brand-orange text-brand-navy shadow-sm shadow-brand-orange/30'
                            : 'border-brand-border bg-white/70 text-brand-slate hover:border-brand-blue hover:bg-white hover:text-brand-navy'}`}
                        aria-current={active ? 'true' : undefined}
                    >
                        {budget.label}
                    </a>
                {/each}
            </div>
        </div>
    </div>
</section>

<section
    id="hasil"
    class="mx-auto w-full max-w-7xl scroll-mt-24 px-4 py-12 sm:px-6 lg:py-16"
>
    <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p
                class="text-xs font-extrabold tracking-[0.18em] text-brand-deep uppercase"
            >
                {hasFilters ? 'Hasil pencarian' : 'Pilihan untukmu'}
            </p>
            <h2
                class="mt-1.5 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
            >
                {hasFilters ? 'Kost yang cocok' : 'Rekomendasi Kost'}
            </h2>
            <p class="mt-1.5 text-sm font-medium text-brand-slate">
                {properties.total} kost ditemukan
                {#if properties.from !== null && properties.to !== null}
                    · menampilkan {properties.from}–{properties.to}
                {/if}
            </p>
        </div>
        <p
            class="rounded-full bg-brand-blue-soft px-3.5 py-1.5 text-xs font-bold text-brand-deep"
        >
            Ketersediaan dihitung per hari ini, Asia/Jakarta
        </p>
    </div>

    {#if properties.data.length > 0}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {#each properties.data as property (property.id)}
                <Link
                    href={`/kost/${property.id}`}
                    class="group flex flex-col overflow-hidden rounded-3xl border border-brand-border/70 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-brand-blue/60 hover:shadow-xl hover:shadow-brand-navy/10"
                >
                    <div class="relative h-48 overflow-hidden bg-brand-blue-soft">
                        {#if property.cover_photo_url}
                            <img
                                src={property.cover_photo_url}
                                alt={`Foto ${property.name}`}
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.04]"
                                loading="lazy"
                                decoding="async"
                            />
                        {:else}
                            <div class="flex h-full items-center justify-center">
                                <Building2 class="size-14 text-brand-blue" />
                            </div>
                        {/if}
                        <span
                            class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-brand-blue px-3 py-1 text-[0.6875rem] font-extrabold text-brand-navy shadow-md shadow-brand-navy/15"
                        >
                            <span class="size-1.5 rounded-full bg-brand-navy"></span>
                            {property.available_rooms_count} kamar tersedia
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col gap-4 p-5">
                        <div class="space-y-1.5">
                            <h3
                                class="text-lg leading-snug font-extrabold tracking-tight text-brand-navy"
                            >
                                {property.name}
                            </h3>
                            <p
                                class="flex items-start gap-1.5 text-sm font-medium text-brand-slate"
                            >
                                <MapPin class="mt-0.5 size-4 shrink-0 text-brand-orange" />
                                <span class="line-clamp-2"
                                    >{property.address ?? 'Alamat belum diisi'}</span
                                >
                            </p>
                        </div>

                        <div
                            class="mt-auto flex items-end justify-between gap-3 border-t border-brand-border/70 pt-4"
                        >
                            <div>
                                <p
                                    class="text-[0.6875rem] font-extrabold tracking-wide text-brand-slate uppercase"
                                >
                                    Mulai dari
                                </p>
                                <p class="mt-0.5 text-sm font-extrabold text-brand-navy">
                                    {priceLabel(property)}
                                </p>
                            </div>
                            <span
                                class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-brand-cream text-brand-navy transition group-hover:bg-brand-orange"
                            >
                                <ArrowRight class="size-4" />
                                <span class="sr-only">Lihat detail {property.name}</span>
                            </span>
                        </div>
                    </div>
                </Link>
            {/each}
        </div>

        {#if properties.last_page > 1}
            <nav
                class="mt-9 flex flex-wrap items-center justify-between gap-3 border-t border-brand-border/70 pt-6"
                aria-label="Navigasi halaman katalog"
            >
                <div class="text-sm font-semibold text-brand-slate">
                    Halaman {properties.current_page} dari {properties.last_page}
                </div>
                <div class="flex items-center gap-2">
                    {#if properties.prev_page_url}
                        <Link
                            href={properties.prev_page_url}
                            class="inline-flex h-10 items-center rounded-full border border-brand-border bg-white px-5 text-sm font-bold text-brand-navy transition hover:border-brand-blue hover:bg-brand-cream-soft"
                        >
                            Sebelumnya
                        </Link>
                    {/if}
                    {#if properties.next_page_url}
                        <Link
                            href={properties.next_page_url}
                            class="inline-flex h-10 items-center gap-1.5 rounded-full bg-brand-blue px-5 text-sm font-extrabold text-brand-navy shadow-sm shadow-brand-blue/40 transition hover:bg-[#49ace4]"
                        >
                            Berikutnya
                            <ArrowRight class="size-4" />
                        </Link>
                    {/if}
                </div>
            </nav>
        {/if}
    {:else}
        <div
            class="flex flex-col items-center gap-4 rounded-3xl border border-brand-border bg-brand-cream px-6 py-16 text-center"
        >
            <span
                class="flex size-16 items-center justify-center rounded-2xl bg-white text-brand-blue shadow-sm"
            >
                <Building2 class="size-8" />
            </span>
            <div class="space-y-1.5">
                <h2 class="text-xl font-extrabold tracking-tight text-brand-navy">
                    Belum ada kost yang cocok
                </h2>
                <p class="max-w-md text-sm font-medium text-brand-slate">
                    Coba ubah kata kunci atau rentang harga. Katalog hanya
                    menampilkan kost yang memiliki kamar tersedia hari ini.
                </p>
            </div>
            {#if hasFilters}
                <a
                    href="/#cari-kost"
                    class="inline-flex h-11 items-center rounded-full bg-brand-orange px-6 text-sm font-extrabold text-brand-navy shadow-sm shadow-brand-orange/30 transition hover:bg-[#f25a0e]"
                >
                    Lihat semua kost
                </a>
            {/if}
        </div>
    {/if}
</section>

<section id="tentang" class="relative scroll-mt-24 overflow-hidden bg-brand-blue">
    <div
        class="pointer-events-none absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,0.55)_1px,transparent_1px)] [background-size:22px_22px]"
        aria-hidden="true"
    ></div>
    <div class="relative mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:py-16">
        <div class="max-w-2xl">
            <p
                class="text-xs font-extrabold tracking-[0.18em] text-brand-navy/70 uppercase"
            >
                Mengapa memilih kami
            </p>
            <h2
                class="mt-1.5 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
            >
                Mencari kost jadi lebih tenang
            </h2>
            <p class="mt-2 text-sm leading-6 font-medium text-brand-navy/75">
                Informasi yang ditampilkan berasal dari data properti dan kamar
                yang dikelola langsung oleh pemilik.
            </p>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-3">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <span
                    class="flex size-12 items-center justify-center rounded-2xl bg-brand-blue-soft text-brand-deep"
                >
                    <BadgeCheck class="size-6" />
                </span>
                <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                    Ketersediaan nyata
                </h3>
                <p class="mt-1.5 text-sm leading-6 font-medium text-brand-slate">
                    Hanya kost dengan kamar yang tidak terblokir sewa, booking,
                    atau maintenance hari ini yang tampil.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <span
                    class="flex size-12 items-center justify-center rounded-2xl bg-brand-orange-soft text-brand-orange"
                >
                    <Wallet class="size-6" />
                </span>
                <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                    Harga transparan
                </h3>
                <p class="mt-1.5 text-sm leading-6 font-medium text-brand-slate">
                    Lihat rentang harga bulanan setiap kost sebelum memutuskan
                    untuk menghubungi pemilik.
                </p>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <span
                    class="flex size-12 items-center justify-center rounded-2xl bg-brand-blue-soft text-brand-deep"
                >
                    <MessageCircle class="size-6" />
                </span>
                <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                    Hubungi langsung
                </h3>
                <p class="mt-1.5 text-sm leading-6 font-medium text-brand-slate">
                    Tanya kamar, harga, dan jadwal masuk lewat WhatsApp pemilik
                    tanpa perantara.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:py-14">
    <div
        class="relative overflow-hidden rounded-[2rem] bg-brand-blue px-6 py-12 sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-10"
    >
        <div
            class="pointer-events-none absolute -top-16 -right-10 size-64 rounded-full bg-white/25 blur-2xl"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute -bottom-24 left-1/3 size-64 rounded-full bg-brand-cream/40 blur-2xl"
            aria-hidden="true"
        ></div>

        <div class="relative max-w-2xl">
            <h2
                class="text-balance text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
            >
                Siap menemukan kost impianmu?
            </h2>
            <p class="mt-2 text-sm leading-6 font-medium text-brand-navy/80 sm:text-base">
                Jelajahi pilihan kost dengan kamar yang tersedia hari ini,
                fasilitas yang jelas, dan harga bulanan transparan.
            </p>
        </div>

        <div class="relative mt-6 flex flex-wrap gap-3 lg:mt-0">
            <a
                href="#cari-kost"
                class="inline-flex h-12 items-center gap-2 rounded-full bg-brand-orange px-6 text-sm font-extrabold text-brand-navy shadow-lg shadow-brand-navy/15 transition hover:bg-[#f25a0e]"
            >
                <Search class="size-4" />
                Mulai Cari Kost
            </a>
            <a
                href="/homepage"
                class="inline-flex h-12 items-center rounded-full border-2 border-brand-navy/25 bg-white/30 px-6 text-sm font-extrabold text-brand-navy transition hover:bg-white/60"
            >
                Untuk Pemilik Kost
            </a>
        </div>
    </div>
</section>
