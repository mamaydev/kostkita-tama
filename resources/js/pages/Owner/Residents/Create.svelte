<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            { title: 'Penyewa', href: '/owner/residents' },
            { title: 'Tambah penyewa', href: '/owner/residents/create' },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import UserRound from '@lucide/svelte/icons/user-round';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import LinkButton from '@/components/LinkButton.svelte';
    import PageHeader from '@/components/PageHeader.svelte';
    import Panel from '@/components/Panel.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
</script>

<AppHead title="Tambah penyewa" />

<main class="page-container max-w-3xl">
    <PageHeader
        eyebrow="Data kost"
        title="Tambah penyewa"
        description="Catat nama dan kontak yang diperlukan untuk mengelola masa sewa. Nomor identitas resmi tidak dikumpulkan."
    >
        <LinkButton href="/owner/residents" variant="outline">
            Kembali
        </LinkButton>
    </PageHeader>

    <Form action="/owner/residents" method="post" class="space-y-5">
        {#snippet children({ errors, processing })}
            <Panel
                title="Kontak penyewa"
                description="Penyewa tidak memerlukan akun aplikasi."
            >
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
                            required
                            maxlength={160}
                            autocomplete="name"
                            placeholder="Nama sesuai kontak"
                        />
                    </Field>
                    <Field
                        label="Nomor WhatsApp"
                        htmlFor="whatsapp_number"
                        required
                        error={errors.whatsapp_number}
                        hint="Digunakan untuk menghubungi penyewa terkait booking dan masa sewa."
                    >
                        <Input
                            id="whatsapp_number"
                            name="whatsapp_number"
                            type="tel"
                            required
                            maxlength={40}
                            autocomplete="tel"
                            placeholder="+62 812 3456 7890"
                        />
                    </Field>
                    <Field
                        label="Kontak tambahan"
                        htmlFor="contact_info"
                        error={errors.contact_info}
                        hint="Email atau kontak darurat bila diperlukan."
                    >
                        <Input
                            id="contact_info"
                            name="contact_info"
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
                        ></textarea>
                    </Field>
                </div>
            </Panel>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-muted-foreground">
                    <UserRound class="mr-1 inline size-3.5" />
                    Data penyewa hanya dapat dilihat oleh pemilik properti.
                </p>
                <div class="flex gap-2">
                    <Link
                        href="/owner/residents"
                        class="inline-flex h-10 items-center rounded-lg border bg-card px-4 text-sm font-semibold hover:bg-accent"
                        >Batal</Link
                    >
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Menyimpan…' : 'Simpan penyewa'}
                    </Button>
                </div>
            </div>
        {/snippet}
    </Form>
</main>
