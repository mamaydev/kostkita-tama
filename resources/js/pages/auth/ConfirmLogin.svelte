<script module lang="ts">
    export const layout = {
        title: 'Konfirmasi masuk',
        description:
            'Klik tombol di bawah untuk menyelesaikan proses masuk ke KostKita.',
    };
</script>

<script lang="ts">
    import { Form, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { login } from '@/routes';
    import { consume } from '@/routes/login/challenge';

    let {
        valid = false,
        email = null,
        token = '',
        message = null,
    }: {
        valid?: boolean;
        email?: string | null;
        token?: string;
        message?: string | null;
    } = $props();

    const tokenError = $derived(
        (page.props.errors as Record<string, string> | undefined)?.token ?? '',
    );
</script>

<AppHead title="Konfirmasi masuk" />

{#if valid}
    <div class="mb-5 space-y-3 text-sm text-muted-foreground">
        <p>
            Halo,
            <span class="font-medium text-foreground">{email}</span>.
        </p>
        <p>
            Klik tombol di bawah untuk menyelesaikan proses masuk. Tautan ini
            hanya berlaku di browser tempat Anda memulai login.
        </p>
    </div>

    <Form {...consume.form({ token })} class="space-y-5">
        {#snippet children({ processing })}
            <InputError message={tokenError} />

            <Button type="submit" class="w-full" disabled={processing}>
                {#if processing}<Spinner />{/if}
                Masuk sekarang
            </Button>

            <TextLink
                href={login()}
                class="mx-auto block text-center text-sm"
            >
                Batal dan kembali ke halaman masuk
            </TextLink>
        {/snippet}
    </Form>
{:else}
    <div
        class="mb-5 rounded-lg border border-amber-600/25 bg-amber-500/10 px-4 py-3 text-sm font-medium text-amber-800 dark:text-amber-200"
        role="alert"
    >
        {message ??
            'Tautan masuk tidak valid atau sudah kedaluwarsa. Kembali ke halaman masuk untuk memulai lagi.'}
    </div>

    <TextLink href={login()} class="block text-center text-sm">
        Kembali ke halaman masuk
    </TextLink>
{/if}
