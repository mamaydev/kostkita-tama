<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Tarif', href: '#' },
            { title: 'Tambah tarif', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { formatRupiah } from '@/lib/format';

    let {
        target,
        storeUrl,
        suggestedPrice,
        today,
    }: {
        target: { type: 'room' | 'room_type'; id: number; label: string };
        storeUrl: string;
        suggestedPrice: { monthly_rent_rupiah: number; source: string } | null;
        today: string;
    } = $props();

    const backUrl = $derived(
        target.type === 'room'
            ? `/owner/rooms/${target.id}/prices`
            : `/owner/room-types/${target.id}/prices`,
    );
</script>

<AppHead title="Tambah tarif bulanan" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow={target.label}
        title="Tambah tarif bulanan"
        description="Tanggal akhir bersifat inklusif. Kosongkan untuk tarif tanpa tanggal akhir."
    >
        <LinkButton href={backUrl} variant="outline">Kembali</LinkButton>
    </PageHeader>

    {#if suggestedPrice}
        <div
            class="flex items-center justify-between gap-3 rounded-xl border border-border/60 bg-muted/30 px-4 py-3 text-sm"
        >
            <span class="text-muted-foreground">Tarif yang berlaku saat ini</span>
            <span class="tabular font-bold">{formatRupiah(
                suggestedPrice.monthly_rent_rupiah,
            )}</span>
        </div>
    {/if}

    <Form action={storeUrl} method="post" class="space-y-5">
        {#snippet children({ errors, processing })}
            <Panel title="Periode tarif">
                <div class="space-y-4">
                    <Field
                        label="Tarif per bulan (Rp)"
                        htmlFor="monthly_rent_rupiah"
                        required
                        error={errors.monthly_rent_rupiah}
                    >
                        <Input
                            id="monthly_rent_rupiah"
                            name="monthly_rent_rupiah"
                            type="number"
                            min="1"
                            step="1"
                            required
                            placeholder="Contoh: 1500000"
                        />
                    </Field>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field
                            label="Mulai berlaku"
                            htmlFor="effective_from"
                            required
                            error={errors.effective_from}
                        >
                            <Input
                                id="effective_from"
                                name="effective_from"
                                type="date"
                                min={today}
                                required
                            />
                        </Field>
                        <Field
                            label="Berlaku sampai"
                            htmlFor="effective_until_date"
                            error={errors.effective_until_date}
                            hint="Opsional. Tanggal akhir dihitung sampai penghujung hari tersebut."
                        >
                            <Input
                                id="effective_until_date"
                                name="effective_until_date"
                                type="date"
                            />
                        </Field>
                    </div>
                    {#if errors.price}
                        <p class="text-xs font-medium text-destructive"
                            >{errors.price}</p
                        >
                    {/if}
                </div>
            </Panel>

            <div class="flex justify-end gap-2">
                <Link
                    href={backUrl}
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Simpan tarif'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>
