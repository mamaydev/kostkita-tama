<script module lang="ts">
    export const layout = {
        title: 'Lupa kata sandi',
        description:
            'Masukkan email akun Anda. Kami akan mengirim tautan untuk mengatur ulang kata sandi.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { login } from '@/routes';
    import { email } from '@/routes/password';

    let {
        status = '',
    }: {
        status?: string;
    } = $props();
</script>

<AppHead title="Lupa kata sandi" />

{#if status}
    <div
        class="mb-5 rounded-lg border border-emerald-600/20 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
        role="status"
    >
        {status}
    </div>
{/if}

<div class="space-y-6">
    <Form {...email.form()}>
        {#snippet children({ errors, processing })}
            <div class="grid gap-1.5">
                <Label for="email">Alamat email</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                />
                <InputError message={errors.email} />
            </div>

            <div class="mt-6">
                <Button
                    type="submit"
                    class="w-full"
                    disabled={processing}
                    data-test="email-password-reset-link-button"
                >
                    {#if processing}<Spinner />{/if}
                    Kirim tautan atur ulang
                </Button>
            </div>
        {/snippet}
    </Form>

    <div
        class="border-t border-border/60 pt-5 text-center text-sm text-muted-foreground"
    >
        <span>Ingat kata sandi?</span>
        <TextLink href={login()}>Kembali masuk</TextLink>
    </div>
</div>
