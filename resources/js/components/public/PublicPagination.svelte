<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ChevronLeft from '@lucide/svelte/icons/chevron-left';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import { publicFocusRing } from '@/lib/public-ui';
    import { cn } from '@/lib/utils';
    import type {
        PaginatedProperties,
        PaginationLink,
    } from '@/types/catalog';

    let {
        paginator,
        class: className = '',
    }: {
        paginator: PaginatedProperties;
        class?: string;
    } = $props();

    type DisplayLink = PaginationLink & {
        kind: 'previous' | 'next' | 'page' | 'ellipsis';
        text: string;
    };

    const rawLinks = $derived<PaginationLink[]>(
        paginator.links?.length
            ? paginator.links
            : [
                  {
                      url: paginator.prev_page_url,
                      label: '&laquo; Previous',
                      active: false,
                  },
                  {
                      url: null,
                      label: String(paginator.current_page),
                      active: true,
                  },
                  {
                      url: paginator.next_page_url,
                      label: 'Next &raquo;',
                      active: false,
                  },
              ],
    );

    const displayLinks = $derived<DisplayLink[]>(
        rawLinks.map((link) => {
            const decoded = link.label
                .replace(/&laquo;/gi, '«')
                .replace(/&raquo;/gi, '»')
                .trim();

            if (/previous|«/i.test(decoded)) {
                return { ...link, kind: 'previous', text: 'Sebelumnya' };
            }

            if (/next|»/i.test(decoded)) {
                return { ...link, kind: 'next', text: 'Berikutnya' };
            }

            if (decoded === '...' || decoded === '…') {
                return { ...link, kind: 'ellipsis', text: '…' };
            }

            return {
                ...link,
                kind: 'page',
                text: decoded,
            };
        }),
    );

    function pageLabel(link: DisplayLink): string {
        if (link.kind === 'previous') {
            return 'Halaman sebelumnya';
        }

        if (link.kind === 'next') {
            return 'Halaman berikutnya';
        }

        return `Halaman ${link.text}`;
    }
</script>

{#if paginator.last_page > 1}
    <nav
        aria-label="Navigasi halaman katalog"
        class={cn('flex justify-center', className)}
    >
        <ul class="flex flex-wrap items-center justify-center gap-2">
            {#each displayLinks as link, index (`${link.kind}-${link.url ?? link.label}-${index}`)}
                <li>
                    {#if link.kind === 'ellipsis'}
                        <span
                            class="flex size-11 items-center justify-center text-sm font-bold text-brand-slate"
                            aria-hidden="true"
                        >
                            {link.text}
                        </span>
                    {:else if link.active}
                        <span
                            class="flex size-11 items-center justify-center rounded-full bg-brand-navy text-sm font-extrabold text-white"
                            aria-current="page"
                            aria-label={pageLabel(link)}
                        >
                            {link.text}
                        </span>
                    {:else if link.url === null}
                        <span
                            class="flex size-11 items-center justify-center rounded-full border border-brand-input bg-white text-brand-slate opacity-50"
                            aria-disabled="true"
                            aria-label={pageLabel(link)}
                        >
                            {#if link.kind === 'previous'}
                                <ChevronLeft class="size-4" aria-hidden="true" />
                            {:else if link.kind === 'next'}
                                <ChevronRight class="size-4" aria-hidden="true" />
                            {:else}
                                {link.text}
                            {/if}
                        </span>
                    {:else}
                        <Link
                            href={link.url}
                            class={cn(
                                'flex size-11 items-center justify-center rounded-full border border-brand-input bg-white text-sm font-bold text-brand-navy transition hover:border-brand-navy hover:bg-brand-sky',
                                publicFocusRing,
                            )}
                            aria-label={pageLabel(link)}
                        >
                            {#if link.kind === 'previous'}
                                <ChevronLeft class="size-4" aria-hidden="true" />
                            {:else if link.kind === 'next'}
                                <ChevronRight class="size-4" aria-hidden="true" />
                            {:else}
                                {link.text}
                            {/if}
                        </Link>
                    {/if}
                </li>
            {/each}
        </ul>
    </nav>
{/if}
