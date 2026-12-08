<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import Search from '@lucide/svelte/icons/search';
    import { formatRupiah } from '@/lib/format';
    import {
        publicButtonClass,
        publicFocusRing,
        publicInputClass,
    } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type { CatalogFilters } from '@/types/catalog';

    let {
        filters,
        errors = {},
        processing = false,
        onSearch,
        class: className = '',
    }: {
        filters: CatalogFilters;
        errors?: Record<string, string>;
        processing?: boolean;
        onSearch?: (filters: CatalogFilters) => void;
        class?: string;
    } = $props();

    // Nilai awal disalin dari props agar filter langsung terlihat; $effect
    // menyinkronkan ulang saat halaman berpindah atau filter berubah.
    // svelte-ignore state_referenced_locally
    let query = $state(filters.q);
    // svelte-ignore state_referenced_locally
    let minPrice = $state(filters.min_price?.toString() ?? '');
    // svelte-ignore state_referenced_locally
    let maxPrice = $state(filters.max_price?.toString() ?? '');

    $effect(() => {
        query = filters.q;
        minPrice = filters.min_price?.toString() ?? '';
        maxPrice = filters.max_price?.toString() ?? '';
    });

    function handlePriceInput(event: Event, field: 'min' | 'max'): void {
        const input = event.currentTarget as HTMLInputElement;

        if (field === 'min') {
            minPrice = input.value;
        } else {
            maxPrice = input.value;
        }
    }

    function parsePrice(value: string): number | null {
        if (value.trim() === '') {
            return null;
        }

        const parsed = Number(value);

        return Number.isFinite(parsed) && parsed >= 0 ? parsed : null;
    }

    const minValue = $derived(parsePrice(minPrice));
    const maxValue = $derived(parsePrice(maxPrice));
    const hasFilters = $derived(
        query.trim() !== '' || minValue !== null || maxValue !== null,
    );

    const rangeError = $derived(
        minValue !== null && maxValue !== null && maxValue < minValue
            ? 'Harga maksimum harus sama dengan atau lebih besar dari harga minimum.'
            : '',
    );

    const maxError = $derived(rangeError || errors.max_price || '');
    const queryError = $derived(errors.q || '');
    const minError = $derived(errors.min_price || '');

    function handleSubmit(event: SubmitEvent): void {
        if (rangeError !== '') {
            event.preventDefault();
            document.getElementById('catalog-search-max')?.focus();

            return;
        }

        if (!onSearch) {
            return;
        }

        event.preventDefault();
        onSearch({
            q: query.trim(),
            min_price: minValue,
            max_price: maxValue,
        });
    }
</script>

<form
    action="/"
    method="get"
    role="search"
    aria-label="Cari kost"
    class={cn(
        'rounded-2xl border border-brand-line bg-white p-4 shadow-sm sm:p-5',
        className,
    )}
    onsubmit={handleSubmit}
>
    <div class="grid gap-4 lg:grid-cols-[1.4fr_1fr_1fr_auto] lg:items-end">
        <div>
            <label
                for="catalog-search-q"
                class="mb-1.5 block text-xs font-extrabold tracking-wide text-brand-navy uppercase"
            >
                Cari kost
            </label>
            <input
                id="catalog-search-q"
                name="q"
                type="search"
                bind:value={query}
                placeholder="Nama atau alamat kost"
                class={publicInputClass}
                aria-invalid={queryError ? 'true' : undefined}
                aria-describedby={queryError
                    ? 'catalog-search-q-error'
                    : 'catalog-search-q-help'}
            />
            {#if queryError}
                <p
                    id="catalog-search-q-error"
                    class="mt-1.5 text-xs font-semibold text-brand-danger"
                    role="alert"
                >
                    {queryError}
                </p>
            {:else}
                <p
                    id="catalog-search-q-help"
                    class="mt-1.5 text-xs text-brand-slate"
                >
                    Masukkan nama atau alamat properti.
                </p>
            {/if}
        </div>

        <div>
            <label
                for="catalog-search-min"
                class="mb-1.5 block text-xs font-extrabold tracking-wide text-brand-navy uppercase"
            >
                Harga minimum
            </label>
            <div class="relative">
                <span
                    class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-semibold text-brand-slate"
                >
                    Rp
                </span>
                <input
                    id="catalog-search-min"
                    name="min_price"
                    type="number"
                    min="0"
                    step="1"
                    inputmode="numeric"
                    value={minPrice}
                    oninput={(event) => handlePriceInput(event, 'min')}
                    placeholder="1.000.000"
                    class={cn(publicInputClass, 'pl-10')}
                    aria-invalid={minError ? 'true' : undefined}
                    aria-describedby={minError
                        ? 'catalog-search-min-error'
                        : 'catalog-search-min-help'}
                />
            </div>
            {#if minError}
                <p
                    id="catalog-search-min-error"
                    class="mt-1.5 text-xs font-semibold text-brand-danger"
                    role="alert"
                >
                    {minError}
                </p>
            {:else}
                <p
                    id="catalog-search-min-help"
                    class="mt-1.5 text-xs text-brand-slate"
                >
                    {minValue === null
                        ? 'Kosongkan untuk tanpa batas minimum.'
                        : `Terpasang ${formatRupiah(minValue)}`}
                </p>
            {/if}
        </div>

        <div>
            <label
                for="catalog-search-max"
                class="mb-1.5 block text-xs font-extrabold tracking-wide text-brand-navy uppercase"
            >
                Harga maksimum
            </label>
            <div class="relative">
                <span
                    class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm font-semibold text-brand-slate"
                >
                    Rp
                </span>
                <input
                    id="catalog-search-max"
                    name="max_price"
                    type="number"
                    min="0"
                    step="1"
                    inputmode="numeric"
                    value={maxPrice}
                    oninput={(event) => handlePriceInput(event, 'max')}
                    placeholder="3.000.000"
                    class={cn(publicInputClass, 'pl-10')}
                    aria-invalid={maxError ? 'true' : undefined}
                    aria-describedby={maxError
                        ? 'catalog-search-max-error'
                        : 'catalog-search-max-help'}
                />
            </div>
            {#if maxError}
                <p
                    id="catalog-search-max-error"
                    class="mt-1.5 text-xs font-semibold text-brand-danger"
                    role="alert"
                >
                    {maxError}
                    {#if rangeError && minValue !== null}
                        <span
                            class="mt-0.5 block font-medium text-brand-slate"
                        >
                            Harga minimum: {formatRupiah(minValue)}
                        </span>
                    {/if}
                </p>
            {:else}
                <p
                    id="catalog-search-max-help"
                    class="mt-1.5 text-xs text-brand-slate"
                >
                    {maxValue === null
                        ? 'Kosongkan untuk semua harga.'
                        : `Maksimal ${formatRupiah(maxValue)}`}
                </p>
            {/if}
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <button
                type="submit"
                class={publicButtonClass('primary', 'w-full sm:w-auto')}
                disabled={processing}
            >
                <Search class="size-4" aria-hidden="true" />
                {processing ? 'Mencari…' : 'Cari Kost'}
            </button>

            {#if hasFilters}
                <Link
                    href="/"
                    class={cn(
                        'inline-flex min-h-11 items-center justify-center px-2 text-sm font-bold text-brand-navy underline-offset-4 hover:underline',
                        publicFocusRing,
                    )}
                >
                    Reset
                </Link>
            {/if}
        </div>
    </div>
</form>
