<script module lang="ts">
    export const layout = {
        title: 'Masuk ke KostKita',
        description: 'Masukkan email dan kata sandi untuk melanjutkan.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Checkbox } from '@/components/ui/checkbox';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { register } from '@/routes';
    import { store } from '@/routes/login';
    import { request } from '@/routes/password';

    let {
        status = '',
        canResetPassword,
        rememberedEmail = '',
    }: {
        status?: string;
        canResetPassword: boolean;
        rememberedEmail?: string;
    } = $props();
</script>

<AppHead title="Masuk" />

{#if status}
    <div
        class="mb-5 rounded-lg border border-emerald-600/20 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
        role="status"
    >
        {status}
    </div>
{/if}

<Form
    {...store.form()}
    resetOnSuccess={['password']}
    class="flex flex-col gap-6"
>
    {#snippet children({ errors, processing })}
        <div class="grid gap-5">
            <div class="grid gap-1.5">
                <Label for="email">Alamat email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@email.com"
                    value={rememberedEmail}
                />
                <InputError message={errors.email} />
            </div>

            <div class="grid gap-1.5">
                <div class="flex items-center justify-between gap-3">
                    <Label for="password">Kata sandi</Label>
                    {#if canResetPassword}
                        <TextLink href={request()} class="text-xs">
                            Lupa kata sandi?
                        </TextLink>
                    {/if}
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Kata sandi"
                />
                <InputError message={errors.password} />
            </div>

            <div class="grid gap-1.5">
                <Label
                    for="remember"
                    class="flex items-center gap-2.5 text-sm font-normal text-muted-foreground"
                >
                    <Checkbox
                        id="remember"
                        name="remember"
                        checked={rememberedEmail !== ''}
                    />
                    <span>Ingat saya di perangkat ini</span>
                </Label>
                <p class="text-xs text-muted-foreground">
                    Kami hanya menyimpan email di perangkat ini. Kata sandi
                    dikelola browser atau password manager Anda.
                </p>
            </div>

            <Button
                type="submit"
                class="mt-1 w-full"
                disabled={processing}
                data-test="login-button"
            >
                {#if processing}<Spinner />{/if}
                Masuk
            </Button>
        </div>

        <p class="text-center text-xs leading-relaxed text-muted-foreground">
            Setelah email dan kata sandi benar, kami mengirim tautan masuk ke
            email Anda. Tautan hanya berlaku di browser ini.
        </p>

        <div
            class="border-t border-border/60 pt-5 text-center text-sm text-muted-foreground"
        >
            Belum punya akun?
            <TextLink href={register()}>Daftar sebagai pemilik</TextLink>
        </div>
    {/snippet}
</Form>
