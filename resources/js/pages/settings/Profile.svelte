<script module lang="ts">
    import { edit } from '@/routes/profile';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Pengaturan',
                href: edit(),
            },
            {
                title: 'Profil',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, page } from '@inertiajs/svelte';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import Panel from '@/components/Panel.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { send } from '@/routes/verification';

    const user = $derived(page.props.auth.user);
    const isOwner = $derived(user.role === 'owner');
    const whatsappNumber = $derived(
        (page.props.whatsappNumber ?? '') as string,
    );
</script>

<AppHead title="Pengaturan profil" />

<div class="space-y-5">
    <Panel
        title="Profil"
        description="Perbarui nama dan alamat email yang digunakan untuk masuk."
    >
        <Form
            {...ProfileController.update.form()}
            class="space-y-4"
            options={{ preserveScroll: true }}
        >
            {#snippet children({ errors, processing })}
                <Field
                    label="Nama"
                    htmlFor="name"
                    required
                    error={errors.name}
                >
                    <Input
                        id="name"
                        name="name"
                        value={user.name}
                        required
                        autocomplete="name"
                        placeholder="Nama lengkap"
                    />
                </Field>

                <Field
                    label="Alamat email"
                    htmlFor="email"
                    required
                    error={errors.email}
                >
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        value={user.email}
                        required
                        autocomplete="username"
                        placeholder="nama@email.com"
                    />
                </Field>

                {#if isOwner}
                    <Field
                        label="Nomor WhatsApp"
                        htmlFor="whatsapp_number"
                        hint="Nomor ini tampil di halaman publik agar calon penyewa dapat menghubungi Anda. Gunakan format 08xx atau 62xx."
                        error={errors.whatsapp_number}
                    >
                        <Input
                            id="whatsapp_number"
                            type="tel"
                            name="whatsapp_number"
                            value={whatsappNumber}
                            autocomplete="tel"
                            placeholder="081234567890"
                        />
                    </Field>
                {/if}

                {#if Boolean(page.props.mustVerifyEmail) && !user.email_verified_at}
                    <div
                        class="rounded-lg border border-amber-600/20 bg-amber-500/8 px-3.5 py-2.5 text-sm text-amber-800 dark:text-amber-300"
                    >
                        Alamat email belum diverifikasi.
                        <TextLink href={send()} as="button">
                            Kirim ulang email verifikasi.
                        </TextLink>
                    </div>

                    {#if page.props.status === 'verification-link-sent'}
                        <p
                            class="text-sm font-medium text-emerald-700 dark:text-emerald-300"
                        >
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    {/if}
                {/if}

                <div class="flex justify-end border-t border-border/60 pt-4">
                    <Button
                        type="submit"
                        disabled={processing}
                        data-test="update-profile-button"
                    >
                        {processing ? 'Menyimpan…' : 'Simpan profil'}
                    </Button>
                </div>
            {/snippet}
        </Form>
    </Panel>
</div>
