<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Tipe kamar', href: '#' },
            { title: 'Tambah tipe', href: '#' },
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

    let { property }: { property: { id: number; name: string } } = $props();
</script>

<AppHead title="Tambah tipe kamar" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow={property.name}
        title="Tambah tipe kamar"
        description="Nama tipe dapat digunakan ulang pada kamar di properti ini."
    >
        <LinkButton
            href={`/owner/properties/${property.id}/room-types`}
            variant="outline"
        >
            Kembali
        </LinkButton>
    </PageHeader>

    <Form
        action={`/owner/properties/${property.id}/room-types`}
        method="post"
        class="space-y-5"
    >
        {#snippet children({ errors, processing })}
            <Panel title="Detail tipe">
                <div class="space-y-4">
                    <Field
                        label="Nama tipe"
                        htmlFor="name"
                        required
                        error={errors.name}
                    >
                        <Input
                            id="name"
                            name="name"
                            required
                            maxlength={120}
                            placeholder="Contoh: Kamar mandi dalam"
                        />
                    </Field>
                    <Field
                        label="Keterangan"
                        htmlFor="description"
                        error={errors.description}
                    >
                        <textarea
                            id="description"
                            name="description"
                            rows={4}
                            maxlength="2000"
                            placeholder="Fitur utama tipe kamar"
                        ></textarea>
                    </Field>
                </div>
            </Panel>

            <div class="flex justify-end gap-2">
                <Link
                    href={`/owner/properties/${property.id}/room-types`}
                    class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                    >Batal</Link
                >
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan…' : 'Simpan tipe'}
                </Button>
            </div>
        {/snippet}
    </Form>
</main>
