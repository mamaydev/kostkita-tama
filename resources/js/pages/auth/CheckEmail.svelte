<script module lang="ts">
    export const layout = {
        title: 'Cek email Anda',
        description:
            'Kami mengirim tautan masuk ke email Anda. Tautan hanya berlaku di browser ini.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { login } from '@/routes';
    import { resend } from '@/routes/login/challenge';

    let {
        email = '',
        expiresAt = '',
        deliveryFailed = false,
        status = '',
    }: {
        email?: string;
        expiresAt?: string;
        deliveryFailed?: boolean;
        status?: string;
    } = $props();

    const expiryLabel = $derived(
        expiresAt
            ? new Intl.DateTimeFormat('id-ID', {
                  hour: '2-digit',
                  minute: '2-digit',
              }).format(new Date(expiresAt))
            : '',
    );
</script>

<AppHead title="Cek email" />

{#if status}
    <div
        class="mb-5 rounded-lg border border-emerald-600/20 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300"
        role="status"
    >
        {status}
    </div>
{/if}

{#if deliveryFailed}
    <div
        class="mb-5 rounded-lg border border-amber-600/25 bg-amber-500/10 px-4 py-3 text-sm font-medium text-amber-800 dark:text-amber-200"
        role="alert"
    >
        Email tautan masuk belum berhasil dikirim. Periksa konfigurasi email
        server, lalu kirim ulang dari halaman ini.
    </div>
{/if}

<div class="mb-5 space-y-3 text-sm text-muted-foreground">
    <p>
        Kami mengirim tautan masuk ke
        <span class="font-medium text-foreground">{email}</span>.
    </p>
    <p>
        Buka email tersebut di browser ini, lalu klik tautan yang kami kirim.
        Tautan hanya berlaku di browser tempat Anda memulai login.
    </p>
    {#if expiryLabel}
        <p>Tautan berlaku sampai pukul {expiryLabel}.</p>
    {/if}
</div>

<Form {...resend.form()} class="space-y-5">
    {#snippet children({ errors, processing })}
        <InputError message={errors.email} />

        <Button
            type="submit"
            variant="secondary"
            class="w-full"
            disabled={processing}
        >
            {#if processing}<Spinner />{/if}
            Kirim ulang tautan masuk
        </Button>

        <p class="text-center text-xs text-muted-foreground">
            Tunggu 60 detik setelah pengiriman terakhir sebelum mengirim ulang.
        </p>

        <TextLink href={login()} class="mx-auto block text-center text-sm">
            Kembali ke halaman masuk
        </TextLink>
    {/snippet}
</Form>
