<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Tarif', href: '#' },
            { title: 'Kelola periode', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatDate, formatRupiah } from '@/lib/format';

    type Price = {
        id: number;
        monthly_rent_rupiah: number;
        effective_from: string;
        effective_until_date: string | null;
        can_edit: boolean;
        can_end: boolean;
        today: string;
        editUrl: string;
        endUrl: string;
        targetUrl: string;
    };

    let { price }: { price: Price } = $props();
</script>

<AppHead title="Kelola periode tarif" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow="Tarif bulanan"
        title="Kelola periode tarif"
        description="Riwayat yang sudah berlaku tidak dapat ditulis ulang."
    >
        <LinkButton href={price.targetUrl} variant="outline">
            Riwayat tarif
        </LinkButton>
    </PageHeader>

    <div class="surface flex flex-wrap items-center justify-between gap-4 p-5">
        <div>
            <p class="text-xs font-medium tracking-wide text-muted-foreground uppercase">
                Tarif per bulan
            </p>
            <p class="tabular mt-1 text-2xl font-extrabold tracking-tight">
                {formatRupiah(price.monthly_rent_rupiah)}
            </p>
        </div>
        <p class="text-sm text-muted-foreground">
            Mulai {formatDate(price.effective_from)} · berakhir
            {price.effective_until_date
                ? formatDate(price.effective_until_date)
                : 'tanpa tanggal akhir'}
        </p>
    </div>

    {#if price.can_edit}
        <Panel
            title="Ubah tarif mendatang"
            description="Periode tidak boleh bertumpang tindih dengan tarif lain."
        >
            <Form action={price.editUrl} method="put" class="space-y-4">
                {#snippet children({ errors, processing })}
                    <Field
                        label="Tarif per bulan (Rp)"
                        htmlFor="monthly_rent_rupiah"
                        error={errors.monthly_rent_rupiah}
                    >
                        <Input
                            id="monthly_rent_rupiah"
                            name="monthly_rent_rupiah"
                            type="number"
                            min="1"
                            step="1"
                            value={price.monthly_rent_rupiah}
                            required
                        />
                    </Field>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field
                            label="Mulai berlaku"
                            htmlFor="effective_from"
                            error={errors.effective_from}
                        >
                            <Input
                                id="effective_from"
                                name="effective_from"
                                type="date"
                                min={price.today}
                                value={price.effective_from}
                                required
                            />
                        </Field>
                        <Field
                            label="Berlaku sampai"
                            htmlFor="effective_until_date"
                            error={errors.effective_until_date}
                            hint="Opsional. Tanggal akhir inklusif."
                        >
                            <Input
                                id="effective_until_date"
                                name="effective_until_date"
                                type="date"
                                value={price.effective_until_date ?? ''}
                            />
                        </Field>
                    </div>
                    {#if errors.price}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.price}</p
                        >
                    {/if}
                    <div class="flex justify-end">
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Menyimpan…' : 'Simpan perubahan'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {:else}
        <div
            class="rounded-xl border border-border/60 bg-muted/30 p-4 text-sm leading-6 text-muted-foreground"
        >
            Nilai tarif dan tanggal mulainya dikunci karena periode ini sudah
            berlaku atau dimulai hari ini.
        </div>
    {/if}

    {#if price.can_end}
        <Panel
            title="Akhiri periode tarif"
            description="Tarif berlaku sampai tanggal yang dipilih. Histori tetap tersimpan."
            class="border-amber-600/25"
        >
            <Form action={price.endUrl} method="post" class="space-y-4">
                {#snippet children({ errors, processing })}
                    <Field
                        label="Berlaku sampai, termasuk tanggal ini"
                        htmlFor="end_effective_until_date"
                        required
                        error={errors.effective_until_date}
                    >
                        <Input
                            id="end_effective_until_date"
                            name="effective_until_date"
                            type="date"
                            min={price.effective_from}
                            value={price.effective_until_date ?? ''}
                            required
                        />
                    </Field>
                    <div class="flex justify-end">
                        <Button
                            type="submit"
                            variant="outline"
                            disabled={processing}
                        >
                            {processing ? 'Menyimpan…' : 'Akhiri periode'}
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </Panel>
    {/if}
</main>
