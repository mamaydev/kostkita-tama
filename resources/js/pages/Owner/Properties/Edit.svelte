<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
            { title: 'Ubah properti', href: '#' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';

    let {
        property,
    }: {
        property: { id: number; name: string; address: string | null };
    } = $props();
</script>

<AppHead title="Ubah Properti" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow="Properti"
        title="Ubah properti"
        description="Perbarui nama atau alamat properti. Perubahan dicatat pada audit tenant."
    />

    <Form
        action={`/owner/properties/${property.id}`}
        method="put"
        class="surface space-y-5 p-5 md:p-6"
    >
        {#snippet children({ errors, processing })}
            <div class="space-y-1.5">
                <label for="name" class="field-label"
                    >Nama properti
                    <span class="text-destructive">*</span></label
                >
                <Input
                    id="name"
                    name="name"
                    value={property.name}
                    required
                    maxlength={160}
                    autocomplete="organization"
                />
                {#if errors.name}
                    <p class="text-xs font-medium text-destructive">
                        {errors.name}
                    </p>
                {/if}
            </div>
            <div class="space-y-1.5">
                <label for="address" class="field-label"
                    >Alamat atau lokasi</label
                >
                <textarea
                    id="address"
                    name="address"
                    rows={4}
                    maxlength="1000"
                    class="w-full"
                >{property.address ?? ''}</textarea>
                {#if errors.address}
                    <p class="text-xs font-medium text-destructive">
                        {errors.address}
                    </p>
                {/if}
            </div>
            <div
                class="flex flex-wrap justify-end gap-3 border-t border-border/60 pt-4"
            >
                <Link
                    href={`/owner/properties/${property.id}`}
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Simpan perubahan'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>
