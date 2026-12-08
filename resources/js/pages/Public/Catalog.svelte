<script lang="ts">
    import { Link, page, router } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import BadgeCheck from '@lucide/svelte/icons/badge-check';
    import Building2 from '@lucide/svelte/icons/building-2';
    import Check from '@lucide/svelte/icons/check';
    import MapPin from '@lucide/svelte/icons/map-pin';
    import MessageCircle from '@lucide/svelte/icons/message-circle';
    import Wallet from '@lucide/svelte/icons/wallet';
    import { onMount } from 'svelte';
    import AppHead from '@/components/AppHead.svelte';
    import BudgetFilter from '@/components/public/BudgetFilter.svelte';
    import CatalogState from '@/components/public/CatalogState.svelte';
    import PropertyCard from '@/components/public/PropertyCard.svelte';
    import PublicPagination from '@/components/public/PublicPagination.svelte';
    import SearchForm from '@/components/public/SearchForm.svelte';
    import { hasCatalogFilters, publicButtonClass, publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import { homepage } from '@/routes';
    import type {
        CatalogFilters,
        PaginatedProperties,
    } from '@/types/catalog';

    let {
        properties,
        filters,
    }: {
        properties: PaginatedProperties;
        filters: CatalogFilters;
    } = $props();

    let refreshing = $state(false);
    let loadError = $state(false);
    let lastRequest = $state<CatalogFilters | null>(null);
    let isDesktop = $state(false);

    onMount(() => {
        const media = window.matchMedia('(min-width: 1024px)');
        isDesktop = media.matches;

        const handleChange = (event: MediaQueryListEvent) => {
            isDesktop = event.matches;
        };

        media.addEventListener('change', handleChange);

        return () => media.removeEventListener('change', handleChange);
    });

    const errors = $derived(
        (page.props.errors ?? {}) as Record<string, string>,
    );
    const hasFilters = $derived(hasCatalogFilters(filters));
    const heroProperty = $derived(properties.data[0] ?? null);

    const resultRange = $derived(
        properties.from !== null && properties.to !== null
            ? `Menampilkan ${properties.from}–${properties.to} dari ${properties.total} kost`
            : `${properties.total} kost ditemukan`,
    );

    const gridClass = $derived(
        hasFilters
            ? 'grid grid-cols-1 gap-5 md:grid-cols-2'
            : 'grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4',
    );

    const sectionClass = $derived(hasFilters ? 'bg-white' : 'bg-brand-cream');

    function millionLabel(value: number): string {
        const millions = value / 1_000_000;

        return Number.isInteger(millions)
            ? String(millions)
            : millions.toLocaleString('id-ID', { maximumFractionDigits: 2 });
    }

    const searchSubtitle = $derived.by(() => {
        const query = filters.q.trim();
        const min = filters.min_price;
        const max = filters.max_price;
        let budget = '';

        if (min !== null && max !== null) {
            budget = `Rp${millionLabel(min)}–${millionLabel(max)} juta per bulan`;
        } else if (min !== null) {
            budget = `di atas Rp${millionLabel(min)} juta per bulan`;
        } else if (max !== null) {
            budget = `di bawah Rp${millionLabel(max)} juta per bulan`;
        }

        if (query !== '' && budget !== '') {
            return `Hasil pencarian “${query}” dengan budget ${budget}.`;
        }

        if (query !== '') {
            return `Hasil pencarian untuk “${query}”.`;
        }

        return `Hasil dengan budget ${budget}.`;
    });

    const resultsHeading = $derived.by(() => {
        if (filters.min_price !== null || filters.max_price !== null) {
            return `${properties.total} kost sesuai budgetmu`;
        }

        const query = filters.q.trim();

        return query !== ''
            ? `${properties.total} kost untuk “${query}”`
            : 'Kost yang cocok';
    });

    const showBudgetBand = $derived(
        !hasFilters || (!loadError && properties.data.length > 0),
    );

    function submitSearch(next: CatalogFilters): void {
        lastRequest = next;
        loadError = false;

        const params: Record<string, string> = {};
        const query = next.q.trim();

        if (query !== '') {
            params.q = query;
        }

        if (next.min_price !== null) {
            params.min_price = String(next.min_price);
        }

        if (next.max_price !== null) {
            params.max_price = String(next.max_price);
        }

        router.get('/', params, {
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                refreshing = true;
            },
            onFinish: () => {
                refreshing = false;
            },
            onHttpException: () => {
                loadError = true;
            },
            onNetworkError: () => {
                loadError = true;
            },
        });
    }

    function retrySearch(): void {
        submitSearch(lastRequest ?? filters);
    }

    $effect(() => {
        // Navigasi berhasil mengubah URL; bersihkan error dari percobaan sebelumnya.
        void page.url;
        loadError = false;
    });
</script>

<AppHead title="Cari kost tersedia" />

{#if !hasFilters}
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
            class="relative mx-auto grid w-full max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:py-20"
        >
            <div>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-brand-navy/15 bg-white/40 px-3.5 py-1.5 text-xs font-extrabold tracking-wide text-brand-navy uppercase"
                >
                    <span class="size-1.5 rounded-full bg-brand-orange"></span>
                    Kost tersedia hari ini
                </p>
                <h1
                    class="mt-5 max-w-2xl text-balance text-4xl leading-[1.05] font-extrabold tracking-tight text-brand-navy sm:text-5xl lg:text-6xl"
                >
                    Temukan kost nyaman.<br />
                    <span class="relative inline-block">
                        <span
                            class="absolute inset-x-0 bottom-0 z-0 h-1.5 rounded-full bg-brand-orange sm:h-2"
                            aria-hidden="true"
                        ></span>
                        <span class="relative z-10">Mulai cerita baru.</span>
                    </span>
                </h1>
                <p
                    class="mt-5 max-w-xl text-base leading-7 font-medium text-brand-navy/80 sm:text-lg"
                >
                    Cari tempat untuk pulang, tumbuh, dan memulai hal baru.
                    Temukan kamar yang tersedia hari ini, sesuai budgetmu.
                </p>

                <ul class="mt-6 flex flex-wrap gap-2.5 text-xs font-bold">
                    {#each ['Ketersediaan hari ini', 'Harga transparan', 'Kontak via WhatsApp'] as item (item)}
                        <li
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/55 px-3 py-1.5 text-brand-navy"
                        >
                            <Check
                                class="size-3.5 text-brand-navy"
                                aria-hidden="true"
                            />
                            {item}
                        </li>
                    {/each}
                </ul>
            </div>

            <div class="relative hidden lg:block">
                {#if isDesktop}
                    {#if heroProperty?.cover_photo_url}
                        <Link
                            href={`/kost/${heroProperty.id}`}
                            class={cn(
                                'group relative block overflow-hidden rounded-[2rem] border-4 border-white/60 shadow-2xl shadow-brand-navy/25',
                                publicFocusRing,
                            )}
                        >
                            <img
                                src={heroProperty.cover_photo_url}
                                alt={`Foto properti ${heroProperty.name}`}
                                class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                            />
                            <span
                                class="pointer-events-none absolute inset-0 bg-brand-blue/20 mix-blend-multiply"
                                aria-hidden="true"
                            ></span>
                            <span
                                class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-navy/90 via-brand-navy/40 to-transparent p-5 pt-16 text-white"
                            >
                                <span class="block text-lg font-extrabold">
                                    {heroProperty.name}
                                </span>
                                <span
                                    class="mt-0.5 flex items-center gap-1.5 text-sm text-white/85"
                                >
                                    <MapPin
                                        class="size-3.5 shrink-0"
                                        aria-hidden="true"
                                    />
                                    <span class="line-clamp-1">
                                        {heroProperty.address ??
                                            'Alamat belum diisi'}
                                    </span>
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
                            <Building2
                                class="size-16 text-brand-blue"
                                aria-hidden="true"
                            />
                            <p class="text-sm font-bold">
                                Kost pilihan menantimu
                            </p>
                        </div>
                    {/if}
                {:else}
                    <div
                        class="aspect-[4/3] rounded-[2rem] border-4 border-white/60 bg-brand-cream shadow-2xl shadow-brand-navy/20"
                        aria-hidden="true"
                    ></div>
                {/if}
            </div>
        </div>

        <div
            id="cari-kost"
            class="relative mx-auto w-full max-w-7xl scroll-mt-28 px-4 pb-14 sm:px-6"
        >
            <SearchForm
                {filters}
                {errors}
                onSearch={submitSearch}
                processing={refreshing}
                class="rounded-3xl p-4 shadow-2xl shadow-brand-navy/15 sm:p-6"
            />
        </div>
    </section>
{:else}
    <section class="bg-brand-blue-soft">
        <div
            class="mx-auto w-full max-w-7xl px-4 pt-6 pb-10 sm:px-6 lg:pt-8 lg:pb-12"
        >
            <p
                class="text-xs font-extrabold tracking-[0.18em] text-brand-slate uppercase"
            >
                Katalog kost
            </p>
            <h1
                class="mt-2 max-w-3xl text-balance text-3xl leading-tight font-extrabold tracking-tight text-brand-navy sm:text-4xl lg:text-5xl"
            >
                Kost yang pas di kantong.
            </h1>
            <p
                class="mt-2 max-w-2xl text-sm leading-6 font-medium text-brand-slate sm:text-base"
            >
                {searchSubtitle}
            </p>

            <div id="cari-kost" class="mt-6 scroll-mt-28">
                <SearchForm
                    {filters}
                    {errors}
                    onSearch={submitSearch}
                    processing={refreshing}
                    class="rounded-3xl border-brand-line p-4 shadow-xl shadow-brand-navy/5 sm:p-6"
                />
            </div>
        </div>
    </section>
{/if}

{#if showBudgetBand}
    <section class={sectionClass}>
        <div class="mx-auto w-full max-w-7xl px-4 pt-8 sm:px-6">
            <div
                class={hasFilters
                    ? 'flex flex-col gap-4'
                    : 'flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between'}
            >
                <div>
                    <h2
                        class="text-lg font-extrabold tracking-tight text-brand-navy"
                    >
                        Sesuaikan dengan budgetmu
                    </h2>
                    <p class="mt-0.5 text-sm font-medium text-brand-slate">
                        Rentang harga bulanan dari kamar yang tersedia hari
                        ini.
                    </p>
                </div>

                <BudgetFilter {filters} />
            </div>
        </div>
    </section>
{/if}

<section
    id="hasil"
    class="{sectionClass} scroll-mt-24 px-4 pt-8 pb-14 sm:px-6 lg:pt-10 lg:pb-16"
    aria-busy={refreshing ? 'true' : undefined}
>
    <div class="mx-auto w-full max-w-7xl">
        {#if loadError}
            <CatalogState
                variant="error"
                title="Pilihan kost belum bisa dimuat."
                description="Terjadi gangguan saat mengambil data. Filtermu tetap tersimpan. Silakan coba lagi."
                actionLabel="Coba lagi"
                onAction={retrySearch}
            />
        {:else if refreshing}
            <div class={gridClass} role="status">
                <span class="sr-only">Memuat pilihan kost…</span>
                {#each Array.from({ length: hasFilters ? 2 : 4 }) as _, index (index)}
                    <div
                        class="overflow-hidden rounded-2xl border border-brand-line bg-white"
                        aria-hidden="true"
                    >
                        <div
                            class="aspect-video animate-pulse bg-brand-sky motion-reduce:animate-none"
                        ></div>
                        <div class="space-y-3 p-5">
                            <div
                                class="h-4 w-2/3 animate-pulse rounded-full bg-brand-line motion-reduce:animate-none"
                            ></div>
                            <div
                                class="h-3 w-1/2 animate-pulse rounded-full bg-brand-line motion-reduce:animate-none"
                            ></div>
                            <div
                                class="h-7 w-1/3 animate-pulse rounded-full bg-brand-cream motion-reduce:animate-none"
                            ></div>
                        </div>
                    </div>
                {/each}
            </div>
        {:else if properties.data.length > 0}
            <div class="mb-7 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p
                        class="text-xs font-extrabold tracking-[0.18em] text-brand-slate uppercase"
                    >
                        {hasFilters ? 'Hasil pencarian' : 'Pilihan untukmu'}
                    </p>
                    <h2
                        class="mt-1.5 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
                    >
                        {hasFilters
                            ? resultsHeading
                            : 'Pilihan kost untuk cerita barumu'}
                    </h2>
                    <p class="mt-1.5 text-sm font-medium text-brand-slate">
                        {resultRange} · Tersedia hari ini
                    </p>
                </div>
            </div>

            <div class={gridClass}>
                {#each properties.data as property, index (property.id)}
                    <PropertyCard
                        {property}
                        priority={hasFilters && index === 0}
                    />
                {/each}
            </div>

            <PublicPagination
                paginator={properties}
                class="mt-9 border-t border-brand-line pt-6"
            />

            <p class="mt-5 text-xs leading-5 text-brand-slate">
                Ketersediaan dapat berubah. Konfirmasi langsung dengan pemilik
                sebelum berkunjung.
            </p>
        {:else}
            <CatalogState
                variant="empty"
                title={hasFilters
                    ? 'Belum ada kost yang cocok.'
                    : 'Belum ada kost yang tersedia hari ini.'}
                description={hasFilters
                    ? 'Katalog hanya menampilkan kamar yang tersedia hari ini. Coba longgarkan budget atau reset filter untuk melihat pilihan lainnya.'
                    : 'Katalog hanya menampilkan properti dengan kamar yang tersedia hari ini. Coba periksa kembali nanti.'}
                actionLabel={hasFilters ? 'Reset filter' : undefined}
                actionHref={hasFilters ? '/' : undefined}
            />
        {/if}
    </div>
</section>

{#if !hasFilters}
    <section
        id="tentang"
        class="relative scroll-mt-24 overflow-hidden bg-brand-blue"
    >
        <div
            class="pointer-events-none absolute inset-0 opacity-30 [background-image:radial-gradient(rgba(255,255,255,0.55)_1px,transparent_1px)] [background-size:22px_22px]"
            aria-hidden="true"
        ></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:py-16">
            <div class="max-w-2xl">
                <p
                    class="text-xs font-extrabold tracking-[0.18em] text-brand-navy uppercase"
                >
                    Mengapa KostKita
                </p>
                <h2
                    class="mt-1.5 text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl"
                >
                    Cari kost, tanpa tebak-tabakan.
                </h2>
                <p class="mt-2 text-sm leading-6 font-medium text-brand-navy">
                    Informasi yang ditampilkan berasal dari data properti dan
                    kamar yang dikelola langsung oleh pemilik.
                </p>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <span
                        class="flex size-12 items-center justify-center rounded-2xl bg-brand-sky text-brand-deep"
                    >
                        <BadgeCheck class="size-6" aria-hidden="true" />
                    </span>
                    <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                        Tersedia hari ini
                    </h3>
                    <p
                        class="mt-1.5 text-sm leading-6 font-medium text-brand-slate"
                    >
                        Kamar yang tampil sudah dihitung tersedia hari ini,
                        bukan sisa stok lama.
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <span
                        class="flex size-12 items-center justify-center rounded-2xl bg-brand-orange-soft text-brand-orange"
                    >
                        <Wallet class="size-6" aria-hidden="true" />
                    </span>
                    <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                        Harga dari pemilik
                    </h3>
                    <p
                        class="mt-1.5 text-sm leading-6 font-medium text-brand-slate"
                    >
                        Harga bulanan berasal dari data pemilik. Bandingkan
                        sebelum menghubungi.
                    </p>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <span
                        class="flex size-12 items-center justify-center rounded-2xl bg-brand-sky text-brand-deep"
                    >
                        <MessageCircle class="size-6" aria-hidden="true" />
                    </span>
                    <h3 class="mt-4 text-lg font-extrabold text-brand-navy">
                        Langsung ke pemilik
                    </h3>
                    <p
                        class="mt-1.5 text-sm leading-6 font-medium text-brand-slate"
                    >
                        Tanyakan kamar lewat WhatsApp pemilik tanpa chat
                        perantara, bila nomornya diisi.
                    </p>
                </div>
            </div>

            <div
                class="mt-8 overflow-hidden rounded-[2rem] bg-brand-navy px-6 py-8 text-white sm:px-10 lg:flex lg:items-center lg:justify-between lg:gap-10"
            >
                <div class="max-w-2xl">
                    <h2
                        class="text-balance text-2xl font-extrabold tracking-tight text-white sm:text-3xl"
                    >
                        Tempat baru, awal yang baru.
                    </h2>
                    <p class="mt-2 text-sm leading-6 font-medium text-white/70">
                        Mulai dari kost yang cocok dengan kebutuhan dan
                        budgetmu.
                    </p>
                </div>

                <div
                    class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center lg:mt-0"
                >
                    <a
                        href="#cari-kost"
                        class={publicButtonClass('primary', 'w-full sm:w-auto')}
                    >
                        Mulai cari kost
                    </a>
                    <Link
                        href={homepage()}
                        class={cn(
                            'inline-flex min-h-11 items-center justify-center gap-1.5 rounded-full px-4 text-sm font-bold text-white underline-offset-4 hover:underline',
                            publicFocusRing,
                        )}
                    >
                        Untuk pemilik kost
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
{/if}
