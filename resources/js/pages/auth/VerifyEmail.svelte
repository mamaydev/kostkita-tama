<script module lang="ts">
    export const layout = {
        title: 'Verifikasi email',
        description:
            'Klik tautan verifikasi yang baru kami kirim ke email Anda untuk mengaktifkan akses.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { logout } from '@/routes';
    import { send } from '@/routes/verification';

    let {
        status = '',
    }: {
        status?: string;
    } = $props();
</script>

<AppHead title="Verifikasi email" />

{#if status === 'verification-link-sent'}
    <div
        class="mb-5 rounded-lg border border-emerald-600/20 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
        role="status"
    >
        Tautan verifikasi baru telah dikirim ke alamat email yang Anda
        gunakan saat mendaftar.
    </div>
{:else if status}
    <div
        class="mb-5 rounded-lg border border-amber-600/25 bg-amber-500/10 px-4 py-3 text-sm font-medium text-amber-800 dark:text-amber-200"
        role="alert"
    >
        {status}
    </div>
{/if}

<p class="mb-5 text-sm text-muted-foreground">
    Sudah mengklik tautan verifikasi? Masuk kembali dengan email dan kata sandi
    Anda untuk melanjutkan.
</p>

<Form {...send.form()} class="space-y-5 text-center">
    {#snippet children({ processing })}
        <Button
            type="submit"
            disabled={processing}
            variant="secondary"
            class="w-full"
        >
            {#if processing}<Spinner />{/if}
            Kirim ulang email verifikasi
        </Button>

        <TextLink href={logout()} as="button" class="mx-auto block text-sm">
            Keluar ke halaman masuk
        </TextLink>
    {/snippet}
</Form>
