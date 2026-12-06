<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penyewa', href: '/owner/residents' },
            { title: 'Ubah kontak', href: '#' },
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

    type Resident = {
        id: number;
        full_name: string;
        whatsapp_number: string;
        contact_info: string | null;
        notes: string | null;
        archived_at: string | null;
    };

    let { resident }: { resident: Resident } = $props();
</script>

<AppHead title={`Ubah ${resident.full_name}`} />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow="Kontak penyewa"
        title={`Ubah ${resident.full_name}`}
        description="Perubahan kontak tidak mengubah histori booking atau masa sewa."
    >
        <LinkButton
            href={`/owner/residents/${resident.id}`}
            variant="outline"
        >
            Kembali
        </LinkButton>
    </PageHeader>

    <Form
        action={`/owner/residents/${resident.id}`}
        method="put"
        class="space-y-5"
    >
        {#snippet children({ errors, processing })}
            <Panel title="Kontak penyewa">
                <div class="space-y-4">
                    <Field
                        label="Nama lengkap"
                        htmlFor="full_name"
                        required
                        error={errors.full_name}
                    >
                        <Input
                            id="full_name"
                            name="full_name"
                            value={resident.full_name}
                            required
                            maxlength={160}
                            autocomplete="name"
                        />
                    </Field>
                    <Field
                        label="Nomor WhatsApp"
                        htmlFor="whatsapp_number"
                        required
                        error={errors.whatsapp_number}
                    >
                        <Input
                            id="whatsapp_number"
                            name="whatsapp_number"
                            type="tel"
                            value={resident.whatsapp_number}
                            required
                            maxlength={40}
                            autocomplete="tel"
                        />
                    </Field>
                    <Field
                        label="Kontak tambahan"
                        htmlFor="contact_info"
                        error={errors.contact_info}
                    >
                        <Input
                            id="contact_info"
                            name="contact_info"
                            value={resident.contact_info ?? ''}
                            maxlength={255}
                        />
                    </Field>
                    <Field
                        label="Catatan"
                        htmlFor="notes"
                        error={errors.notes}
                    >
                        <textarea
                            id="notes"
                            name="notes"
                            rows={4}
                            maxlength="2000"
                            placeholder="Informasi tambahan tentang penyewa"
                            >{resident.notes ?? ''}</textarea
                        >
                    </Field>
                </div>
            </Panel>

            <div class="flex justify-end gap-2">
                <Link
                    href={`/owner/residents/${resident.id}`}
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
