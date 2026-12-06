<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            {
                title: 'Pengaturan',
                href: '/settings/profile',
            },
            {
                title: 'Keamanan',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, page } from '@inertiajs/svelte';
    import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
    import AppHead from '@/components/AppHead.svelte';
    import Field from '@/components/Field.svelte';
    import ManageTwoFactor from '@/components/ManageTwoFactor.svelte';
    import Panel from '@/components/Panel.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';

    const canManageTwoFactor = $derived(Boolean(page.props.canManageTwoFactor));
    const requiresConfirmation = $derived(
        Boolean(page.props.requiresConfirmation),
    );
    const twoFactorEnabled = $derived(Boolean(page.props.twoFactorEnabled));

    let { passwordRules }: { passwordRules: string } = $props();
</script>

<AppHead title="Pengaturan keamanan" />

<div class="space-y-5">
    <Panel
        title="Ubah kata sandi"
        description="Gunakan kata sandi yang panjang dan acak agar akun tetap aman."
    >
        <Form
            {...SecurityController.update.form()}
            class="space-y-4"
            options={{ preserveScroll: true }}
            resetOnSuccess
            resetOnError={['password', 'password_confirmation', 'current_password']}
        >
            {#snippet children({ errors, processing })}
                <Field
                    label="Kata sandi saat ini"
                    htmlFor="current_password"
                    error={errors.current_password}
                >
                    <PasswordInput
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        placeholder="Kata sandi saat ini"
                    />
                </Field>

                <Field
                    label="Kata sandi baru"
                    htmlFor="password"
                    error={errors.password}
                >
                    <PasswordInput
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        placeholder="Kata sandi baru"
                        passwordrules={passwordRules}
                    />
                </Field>

                <Field
                    label="Ulangi kata sandi baru"
                    htmlFor="password_confirmation"
                    error={errors.password_confirmation}
                >
                    <PasswordInput
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi baru"
                        passwordrules={passwordRules}
                    />
                </Field>

                <div class="flex justify-end border-t border-border/60 pt-4">
                    <Button
                        type="submit"
                        disabled={processing}
                        data-test="update-password-button"
                    >
                        {processing ? 'Menyimpan…' : 'Simpan kata sandi'}
                    </Button>
                </div>
            {/snippet}
        </Form>
    </Panel>

    <ManageTwoFactor
        {canManageTwoFactor}
        {requiresConfirmation}
        {twoFactorEnabled}
    />
</div>
