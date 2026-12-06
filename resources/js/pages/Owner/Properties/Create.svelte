<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Properti', href: '/owner/properties' },
            { title: 'Tambah properti', href: '/owner/properties/create' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Building2 from '@lucide/svelte/icons/building-2';
    import AppHead from '@/components/AppHead.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
</script>

<AppHead title="Tambah Properti" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow="Properti"
        title="Tambah properti"
        description="Masukkan informasi dasar. Kepemilikan tenant ditetapkan otomatis oleh server."
    />

    <Form
        action="/owner/properties"
        method="post"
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
                    required
                    maxlength={160}
                    autocomplete="organization"
                    placeholder="Contoh: Kost Melati"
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
                    placeholder="Alamat lengkap atau patokan lokasi"
                ></textarea>
                {#if errors.address}
                    <p class="text-xs font-medium text-destructive">
                        {errors.address}
                    </p>
                {/if}
            </div>

            <div
                class="flex items-start gap-2.5 rounded-xl border bg-muted/30 p-3 text-xs leading-5 text-muted-foreground"
            >
                <Building2 class="mt-0.5 size-4 shrink-0 text-primary" />
                <p>
                    Setelah properti dibuat, tambahkan tipe kamar, kamar, lalu
                    tarif sebelum mencatat booking.
                </p>
            </div>

            <div
                class="flex flex-wrap justify-end gap-3 border-t border-border/60 pt-4"
            >
                <Link
                    href="/owner/properties"
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Simpan properti'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>
