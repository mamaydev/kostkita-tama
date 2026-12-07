<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Building2 from '@lucide/svelte/icons/building-2';
    import CalendarCheck from '@lucide/svelte/icons/calendar-check';
    import Check from '@lucide/svelte/icons/check';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import Wallet from '@lucide/svelte/icons/wallet';
    import AppHead from '@/components/AppHead.svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';
    import { dashboard, login, register } from '@/routes';

    const auth = $derived(page.props.auth);
</script>

<AppHead title="Kelola kost lebih rapi" />

<main class="min-h-screen bg-background">
    <header
        class="sticky top-0 z-40 border-b border-border/60 bg-background/85 backdrop-blur-md"
    >
        <div
            class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between gap-4 px-4 sm:px-6"
        >
            <a href="/" class="flex items-center gap-2.5">
                <span
                    class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-sm"
                >
                    <AppLogoIcon class="size-5 fill-current" />
                </span>
                <span class="text-base font-extrabold tracking-tight"
                    >KostKita</span
                >
            </a>

            <nav
                class="hidden items-center gap-6 text-sm font-medium text-muted-foreground md:flex"
                aria-label="Navigasi utama"
            >
                <a href="/" class="hover:text-foreground">Katalog kost</a>
                <a href="#fitur" class="hover:text-foreground">Fitur</a>
                <a href="#alur" class="hover:text-foreground">Alur kerja</a>
                <a href="#keamanan" class="hover:text-foreground">Keamanan</a>
            </nav>

            <div class="flex items-center gap-2">
                {#if auth.user}
                    <Link
                        href={dashboard()}
                        class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                    >
                        Buka dasbor
                        <ArrowRight class="size-4" />
                    </Link>
                {:else}
                    <Link
                        href={login()}
                        class="inline-flex h-9 items-center rounded-lg px-3 text-sm font-semibold text-muted-foreground hover:bg-accent hover:text-foreground"
                        >Masuk</Link
                    >
                    <Link
                        href={register()}
                        class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                    >
                        Daftar
                        <ArrowRight class="size-4" />
                    </Link>
                {/if}
            </div>
        </div>
    </header>

    <section class="relative overflow-hidden">
        <div
            class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(60rem_32rem_at_85%_-10%,rgba(16,185,129,0.12),transparent),radial-gradient(48rem_24rem_at_0%_20%,rgba(13,148,136,0.08),transparent)]"
            aria-hidden="true"
        ></div>

        <div
            class="mx-auto grid w-full max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:py-24"
        >
            <div class="space-y-7">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/8 px-3 py-1 text-xs font-semibold text-primary"
                >
                    <span class="size-1.5 rounded-full bg-primary"></span>
                    Manajemen kost untuk pemilik
                </p>
                <h1
                    class="text-balance text-4xl font-extrabold tracking-tight sm:text-5xl sm:leading-[1.08]"
                >
                    Kelola properti dan operasional kost dengan lebih
                    <span class="text-primary">rapi.</span>
                </h1>
                <p
                    class="max-w-xl text-base leading-7 text-muted-foreground sm:text-lg"
                >
                    KostKita menyatukan ketersediaan kamar, booking, masa sewa,
                    tagihan, deposit, dan biaya operasional dalam satu alur yang
                    mudah diikuti.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    {#if auth.user}
                        <Link
                            href={dashboard()}
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                        >
                            Buka dasbor
                            <ArrowRight class="size-4" />
                        </Link>
                    {:else}
                        <Link
                            href={register()}
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-primary px-6 text-sm font-semibold text-primary-foreground shadow-sm hover:bg-primary/90"
                        >
                            Daftar sebagai pemilik
                            <ArrowRight class="size-4" />
                        </Link>
                        <Link
                            href={login()}
                            class="inline-flex h-11 items-center rounded-lg border bg-card px-6 text-sm font-semibold shadow-xs hover:bg-accent"
                            >Masuk ke akun</Link
                        >
                    {/if}
                </div>

                <ul
                    class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted-foreground"
                >
                    {#each ['Data terpisah per pemilik', 'Angka mengikuti kas aktual', 'Perubahan penting diaudit'] as item (item)}
                        <li class="flex items-center gap-2">
                            <Check class="size-4 text-primary" />
                            {item}
                        </li>
                    {/each}
                </ul>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div
                    class="absolute -inset-4 -z-10 rounded-[2rem] bg-gradient-to-br from-emerald-500/15 via-teal-500/10 to-transparent blur-2xl"
                    aria-hidden="true"
                ></div>
                <div
                    class="surface overflow-hidden p-5 shadow-xl shadow-emerald-950/5"
                >
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p
                                class="text-[0.6875rem] font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                Ringkasan bulan ini
                            </p>
                            <p class="mt-1 text-lg font-extrabold tracking-tight">
                                Kost Melati
                            </p>
                        </div>
                        <span
                            class="rounded-full border border-emerald-600/20 bg-emerald-500/10 px-2.5 py-0.5 text-[0.6875rem] font-semibold text-emerald-700 dark:text-emerald-300"
                            >Aktif</span
                        >
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-xl bg-muted/50 p-3">
                            <p class="text-[0.6875rem] text-muted-foreground">
                                Okupansi
                            </p>
                            <p class="tabular mt-1 text-lg font-extrabold">
                                92%
                            </p>
                        </div>
                        <div class="rounded-xl bg-muted/50 p-3">
                            <p class="text-[0.6875rem] text-muted-foreground">
                                Tagihan
                            </p>
                            <p class="tabular mt-1 text-lg font-extrabold">
                                18
                            </p>
                        </div>
                        <div class="rounded-xl bg-muted/50 p-3">
                            <p class="text-[0.6875rem] text-muted-foreground">
                                Kas masuk
                            </p>
                            <p class="tabular mt-1 text-lg font-extrabold">
                                Rp 42 jt
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2.5">
                        {#each [
                            { name: 'A-01', status: 'Lunas', amount: 'Rp 1,5 jt', tone: 'success' },
                            { name: 'A-02', status: 'Jatuh tempo', amount: 'Rp 1,5 jt', tone: 'warning' },
                            { name: 'B-03', status: 'Lunas', amount: 'Rp 2 jt', tone: 'success' },
                        ] as row (row.name)}
                            <div
                                class="flex items-center justify-between gap-3 rounded-lg border border-border/60 px-3 py-2.5"
                            >
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="flex size-8 items-center justify-center rounded-lg bg-primary/10 text-primary"
                                    >
                                        <Building2 class="size-4" />
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold">
                                            Kamar {row.name}
                                        </p>
                                        <p
                                            class="text-[0.6875rem] text-muted-foreground"
                                        >
                                            Sewa bulanan
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="tabular text-sm font-bold">
                                        {row.amount}
                                    </p>
                                    <p
                                        class={`text-[0.6875rem] font-semibold ${row.tone === 'success'
                                            ? 'text-emerald-700 dark:text-emerald-300'
                                            : 'text-amber-700 dark:text-amber-300'}`}
                                    >
                                        {row.status}
                                    </p>
                                </div>
                            </div>
                        {/each}
                    </div>

                    <div
                        class="mt-4 flex items-center justify-between rounded-xl bg-[#08251d] px-4 py-3 text-emerald-50"
                    >
                        <div>
                            <p class="text-[0.6875rem] text-emerald-100/70">
                                Arus kas bersih bulan ini
                            </p>
                            <p class="tabular text-base font-extrabold">
                                Rp 31,4 juta
                            </p>
                        </div>
                        <Wallet class="size-5 text-emerald-300" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="border-y border-border/60 bg-muted/20">
        <div class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
            <div class="max-w-2xl">
                <p class="eyebrow">Fitur</p>
                <h2
                    class="mt-2 text-balance text-3xl font-extrabold tracking-tight"
                >
                    Semua yang dibutuhkan untuk menjalankan kost
                </h2>
                <p class="mt-3 text-sm leading-6 text-muted-foreground">
                    Alur operasional dan keuangan mengikuti aturan bisnis yang
                    sama, sehingga laporan selalu konsisten dengan transaksi
                    aktual.
                </p>
            </div>

            <div class="mt-10 grid gap-4 md:grid-cols-3">
                <article class="surface p-6">
                    <span
                        class="flex size-11 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-700 ring-1 ring-emerald-600/15 dark:text-emerald-300"
                    >
                        <Building2 class="size-5" />
                    </span>
                    <h3 class="mt-4 text-base font-bold">
                        Properti dan ketersediaan
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-muted-foreground">
                        Kelola properti, kamar, tipe, tarif, dan status
                        operasional. Ketersediaan dihitung dari booking, masa
                        sewa, dan maintenance.
                    </p>
                </article>
                <article class="surface p-6">
                    <span
                        class="flex size-11 items-center justify-center rounded-xl bg-sky-500/10 text-sky-700 ring-1 ring-sky-600/15 dark:text-sky-300"
                    >
                        <CalendarCheck class="size-5" />
                    </span>
                    <h3 class="mt-4 text-base font-bold">
                        Booking sampai check-out
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-muted-foreground">
                        Catat booking, check-in langsung, perpanjangan, dan
                        check-out dengan validasi bentrok jadwal di backend.
                    </p>
                </article>
                <article class="surface p-6">
                    <span
                        class="flex size-11 items-center justify-center rounded-xl bg-amber-500/10 text-amber-700 ring-1 ring-amber-600/15 dark:text-amber-300"
                    >
                        <Wallet class="size-5" />
                    </span>
                    <h3 class="mt-4 text-base font-bold">
                        Tagihan dan arus kas
                    </h3>
                    <p class="mt-2 text-sm leading-6 text-muted-foreground">
                        Invoice, pembayaran, deposit, biaya, dan refund tercatat
                        terpisah agar laporan kas tetap akurat.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section id="alur" class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
            <div>
                <p class="eyebrow">Alur kerja</p>
                <h2
                    class="mt-2 text-balance text-3xl font-extrabold tracking-tight"
                >
                    Dari kamar kosong sampai laporan bulanan
                </h2>
                <p class="mt-3 text-sm leading-6 text-muted-foreground">
                    Setiap langkah terhubung. Pembayaran yang dicatat langsung
                    memperbarui saldo tagihan dan arus kas.
                </p>
            </div>
            <ol class="space-y-4">
                {#each [
                    { title: 'Siapkan properti', body: 'Tambahkan properti, tipe kamar, kamar, fasilitas, dan tarif berlaku.' },
                    { title: 'Catat penyewa', body: 'Buat booking atau check-in langsung, lalu kelola masa sewa dan perpanjangannya.' },
                    { title: 'Tagih dan terima pembayaran', body: 'Invoice dibuat otomatis per siklus. Pembayaran dialokasikan ke tagihan atau deposit.' },
                    { title: 'Pantau dan ekspor', body: 'Gunakan dasbor dan laporan arus kas untuk memantau kondisi operasional.' },
                ] as step, index (step.title)}
                    <li class="flex gap-4">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold text-primary-foreground"
                            >{index + 1}</span
                        >
                        <div class="pt-1">
                            <h3 class="text-sm font-bold">{step.title}</h3>
                            <p
                                class="mt-1 text-sm leading-6 text-muted-foreground"
                            >
                                {step.body}
                            </p>
                        </div>
                    </li>
                {/each}
            </ol>
        </div>
    </section>

    <section id="keamanan" class="border-y border-border/60 bg-muted/20">
        <div
            class="mx-auto grid w-full max-w-6xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:items-center"
        >
            <div>
                <p class="eyebrow">Keamanan dan kontrol</p>
                <h2
                    class="mt-2 text-balance text-3xl font-extrabold tracking-tight"
                >
                    Data pemilik terpisah, keputusan tetap di tangan Anda
                </h2>
                <p class="mt-3 text-sm leading-6 text-muted-foreground">
                    Backend memvalidasi kepemilikan, ketersediaan, dan nominal.
                    Tindakan finansial dan perubahan status penting memerlukan
                    konfirmasi eksplisit.
                </p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="surface p-5">
                    <ShieldCheck class="size-5 text-primary" />
                    <h3 class="mt-3 text-sm font-bold">Isolasi tenant</h3>
                    <p class="mt-1 text-sm leading-6 text-muted-foreground">
                        Setiap query dibatasi pada tenant pemilik yang sedang
                        masuk.
                    </p>
                </div>
                <div class="surface p-5">
                    <Check class="size-5 text-primary" />
                    <h3 class="mt-3 text-sm font-bold">Audit perubahan</h3>
                    <p class="mt-1 text-sm leading-6 text-muted-foreground">
                        Perubahan penting dicatat dengan aktor dan waktu
                        kejadian.
                    </p>
                </div>
                <div class="surface p-5">
                    <Wallet class="size-5 text-primary" />
                    <h3 class="mt-3 text-sm font-bold">Kas aktual</h3>
                    <p class="mt-1 text-sm leading-6 text-muted-foreground">
                        Kewajiban tidak dihitung sebagai kas keluar sebelum
                        dibayar.
                    </p>
                </div>
                <div class="surface p-5">
                    <CalendarCheck class="size-5 text-primary" />
                    <h3 class="mt-3 text-sm font-bold">Jadwal konsisten</h3>
                    <p class="mt-1 text-sm leading-6 text-muted-foreground">
                        Booking, masa sewa, dan maintenance berbagi aturan
                        ketersediaan yang sama.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-6xl px-4 py-16 sm:px-6">
        <div
            class="relative overflow-hidden rounded-3xl bg-[#08251d] px-6 py-12 text-center text-emerald-50 sm:px-12"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/2 size-96 -translate-x-1/2 rounded-full bg-emerald-500/20 blur-3xl"
                aria-hidden="true"
            ></div>
            <div class="relative mx-auto max-w-2xl space-y-5">
                <h2
                    class="text-balance text-3xl font-extrabold tracking-tight text-white"
                >
                    Mulai rapikan operasional kost Anda
                </h2>
                <p class="text-sm leading-6 text-emerald-100/70">
                    Buat akun pemilik, tambahkan properti pertama, dan catat
                    penyewa tanpa perlu menyiapkan spreadsheet.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    {#if auth.user}
                        <Link
                            href={dashboard()}
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-[#08251d] hover:bg-emerald-50"
                        >
                            Buka dasbor
                            <ArrowRight class="size-4" />
                        </Link>
                    {:else}
                        <Link
                            href={register()}
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-[#08251d] hover:bg-emerald-50"
                        >
                            Daftar sebagai pemilik
                            <ArrowRight class="size-4" />
                        </Link>
                        <Link
                            href={login()}
                            class="inline-flex h-11 items-center rounded-lg border border-white/20 px-6 text-sm font-semibold text-white hover:bg-white/10"
                            >Masuk ke akun</Link
                        >
                    {/if}
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-border/60">
        <div
            class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-8 text-sm text-muted-foreground sm:px-6"
        >
            <div class="flex items-center gap-2">
                <span
                    class="flex size-7 items-center justify-center rounded-lg bg-primary text-primary-foreground"
                >
                    <AppLogoIcon class="size-4 fill-current" />
                </span>
                <span class="font-semibold text-foreground">KostKita</span>
            </div>
            <p>Akses khusus pemilik kost dan Super Admin.</p>
        </div>
    </footer>
</main>
