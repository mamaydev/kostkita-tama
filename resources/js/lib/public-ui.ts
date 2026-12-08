import type { CatalogFilters } from '@/types/catalog';
import { cn } from '@/lib/utils';

export const publicFocusRing =
    'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy focus-visible:ring-offset-2 focus-visible:ring-offset-white';

export const publicEyebrow =
    'text-[11px] font-extrabold uppercase tracking-[0.18em] text-brand-slate';

export const publicCardClass =
    'rounded-2xl border border-brand-line bg-white shadow-sm';

const publicButtonBase =
    'inline-flex min-h-11 items-center justify-center gap-2 rounded-full px-5 text-sm font-extrabold transition-colors disabled:pointer-events-none disabled:opacity-50';

const publicButtonVariants = {
    primary:
        'bg-brand-orange text-brand-navy shadow-sm hover:bg-brand-orange-hover hover:shadow-md',
    secondary:
        'border-2 border-brand-deep bg-white text-brand-navy hover:bg-brand-sky',
    ghost: 'text-brand-navy hover:bg-brand-sky',
    link: 'min-h-0 rounded-none px-0 text-brand-navy underline-offset-4 hover:underline',
} as const;

export type PublicButtonVariant = keyof typeof publicButtonVariants;

export function publicButtonClass(
    variant: PublicButtonVariant = 'primary',
    className = '',
): string {
    return cn(
        publicButtonBase,
        publicButtonVariants[variant],
        publicFocusRing,
        className,
    );
}

export const publicInputClass = cn(
    'h-12 w-full rounded-xl border border-brand-input bg-white px-4 text-base text-brand-navy shadow-sm',
    'placeholder:text-brand-slate',
    'focus-visible:border-brand-focus focus-visible:ring-2 focus-visible:ring-brand-focus/30 focus-visible:outline-none',
    'aria-invalid:border-brand-danger aria-invalid:ring-brand-danger/20',
);

export type BudgetPreset = {
    label: string;
    min: number | null;
    max: number | null;
};

export const budgetPresets: BudgetPreset[] = [
    { label: 'Semua Harga', min: null, max: null },
    { label: '< Rp 1 jt', min: null, max: 1_000_000 },
    { label: 'Rp 1–2 jt', min: 1_000_000, max: 2_000_000 },
    { label: 'Rp 2–3 jt', min: 2_000_000, max: 3_000_000 },
    { label: '> Rp 3 jt', min: 3_000_000, max: null },
];

export function hasCatalogFilters(filters: CatalogFilters): boolean {
    return (
        filters.q.trim() !== '' ||
        filters.min_price !== null ||
        filters.max_price !== null
    );
}

export function budgetHref(
    filters: CatalogFilters,
    min: number | null,
    max: number | null,
): string {
    const params = new URLSearchParams();
    const query = filters.q.trim();

    if (query !== '') {
        params.set('q', query);
    }

    if (min !== null) {
        params.set('min_price', String(min));
    }

    if (max !== null) {
        params.set('max_price', String(max));
    }

    const search = params.toString();

    return search === '' ? '/#hasil' : `/?${search}#hasil`;
}

export function isBudgetActive(
    filters: CatalogFilters,
    min: number | null,
    max: number | null,
): boolean {
    return filters.min_price === min && filters.max_price === max;
}
