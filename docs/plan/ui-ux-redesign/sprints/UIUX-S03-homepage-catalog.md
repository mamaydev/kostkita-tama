# Sprint UIUX-S03 — Beranda Katalog dan `/homepage` Minimal

Status: **selesai** — 10/10 task; menunggu review sebelum S04.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S02](UIUX-S02-layout-navigation.md).

## 1. Tujuan

Membangun state beranda pada route `/` sesuai referensi: hero biru dengan foto, headline, trust chip, search card, budget band krem, hasil empat kolom, pagination bernomor, section trust, dan CTA navy. Sprint ini juga menyelaraskan `/homepage` secara minimal agar memakai header/footer/token publik tanpa mengubah kontennya.

## 2. Scope

### In scope

- `Catalog.svelte`: state beranda (tanpa filter).
- Hero, search card, budget band, grid hasil, pagination, trust section, CTA.
- `PropertyController::PER_PAGE` 9 → 8 dan fragment pagination `#hasil`.
- `Welcome.svelte`: konten lama dipertahankan, header/footer lokal dihapus, memakai `PublicLayout`.
- `app.ts`: `Welcome` memakai `PublicLayout`.
- Test backend yang mengunci `per_page`/pagination.

### Out of scope

- State pencarian dengan filter (S04).
- Detail kost (S04).
- Upload (S05).
- Redesign penuh `/homepage`; konten dan section lama tidak boleh hilang.
- Fitur baru (rating, favorit, peta, fasilitas di kartu).
- Perubahan skema atau migrasi.

## 3. Kebutuhan teknis

1. **State beranda** ditentukan `hasFilters === false`. State pencarian tetap memakai kerangka halaman yang sama dan diselesaikan di S04; jangan membuat route baru.
2. **Hero**
    - Latar biru publik, foto sampul properti pertama bila ada; jika tidak ada, gradient/placeholder dekoratif tanpa mengarang foto.
    - Headline dua kalimat dan subtitle yang menjelaskan manfaat nyata: ketersediaan hari ini, harga dari pemilik, kontak langsung.
    - Tiga trust chip dengan ikon centang: kamar tersedia hari ini, harga dari pemilik, dan kontak via WhatsApp. Jangan menambah klaim yang tidak dapat dibuktikan.
    - Foto memakai `fetchpriority="high"`, rasio tetap, `object-cover`, dan overlay/gradient biru (duotone) agar teks terbaca.
    - Di mobile, foto tidak boleh mendorong konten utama terlalu jauh atau menyebabkan overflow.
3. **Search card** memakai `SearchForm` dari S01; posisi sesuai referensi dan tetap menjadi anchor `#cari-kost`.
4. **Budget band** memakai `BudgetFilter`; label “Sesuaikan dengan budgetmu”; aktif navy; latar krem.
5. **Hasil beranda**
    - Grid 1 kolom di mobile, 2 di tablet, 3 pada 1024–1279 px, dan 4 pada ≥1280 px.
    - 8 kartu per halaman; tidak ada kartu yatim pada grid 4 kolom.
    - Header hasil memuat eyebrow, jumlah hasil, dan konteks “Pilihan untukmu”.
    - `PropertyCard` menampilkan harga minimum dengan label “Mulai dari”.
6. **Pagination** memakai `PublicPagination`; backend menambahkan `->fragment('hasil')` pada `LengthAwarePaginator` dan `Inertia::preserveFragment()` agar tautan kembali ke bagian hasil meskipun Symfony menormalkan urutan query.
7. **Section trust** berlatar biru dengan judul “Cari kost, tanpa tebak-tabakan.” dan tiga kartu yang menjelaskan ketersediaan hari ini, harga dari data pemilik, serta kontak pemilik lewat WhatsApp bila nomornya diisi. Tidak ada rating/testimoni karangan.
8. **CTA navy** dengan tombol oranye “Mulai cari kost” menuju `#cari-kost` dan tautan sekunder “Untuk pemilik kost” menuju `/homepage`. Teks tombol oranye memakai navy, bukan putih.
9. **`/homepage` minimal**
    - Hapus `<header>` dan `<footer>` lokal dari `Welcome.svelte`; jangan menghapus section/konten.
    - Ganti `<main>` lokal menjadi wrapper konten agar tidak ada `<main>` ganda di dalam `PublicLayout`.
    - Pertahankan semua tautan, copy, dan section lama; sesuaikan padding atas untuk header sticky.
    - Ganti warna lokal ke token publik hanya bila tidak mengubah makna visual; jangan redesign penuh.
    - `app.ts`: hapus cabang `Welcome → null`, arahkan ke `PublicLayout`.
10. **Backend** hanya `PER_PAGE` dan fragment; tidak ada perubahan query, availability, harga, WhatsApp, atau media.

## 4. File terdampak

| Path                                                  | Jenis | Perubahan                                    |
| ----------------------------------------------------- | ----- | -------------------------------------------- |
| `resources/js/pages/Public/Catalog.svelte`            | ubah  | State beranda, hero, hasil, trust, CTA       |
| `resources/js/pages/Welcome.svelte`                   | ubah  | Konten tetap; header/footer lokal dihapus    |
| `resources/js/app.ts`                                 | ubah  | `Welcome` memakai `PublicLayout`             |
| `app/Http/Controllers/Catalog/PropertyController.php` | ubah  | `PER_PAGE = 8`, fragment, `preserveFragment` |
| `tests/Feature/Catalog/PublicCatalogTest.php`         | ubah  | Assertion `per_page`/pagination bila perlu   |

## 5. Task checklist

| ID      | Task                                                           | Bukti selesai                        |
| ------- | -------------------------------------------------------------- | ------------------------------------ |
| S03-T01 | Susun state beranda dan hero dengan data nyata                 | Diff; uji 1440 px                    |
| S03-T02 | Pasang `SearchForm` dan `BudgetFilter` di beranda              | Uji submit dan reset                 |
| S03-T03 | Terapkan grid 4/3/2/1 kolom dan `PropertyCard`                 | Uji 390/768/1024/1440 px             |
| S03-T04 | Ubah `PER_PAGE` menjadi 8 dan tambahkan fragment `#hasil`      | Diff controller; test pagination     |
| S03-T05 | Pasang `PublicPagination` dan catatan ketersediaan             | Uji halaman 1/2 dan kembali ke hasil |
| S03-T06 | Bangun section trust dan CTA navy                              | Diff; cek kontras tombol oranye      |
| S03-T07 | Ubah `Welcome.svelte` menjadi konten tanpa header/footer lokal | Diff; pastikan semua section tetap   |
| S03-T08 | Arahkan `Welcome` ke `PublicLayout` di `app.ts`                | Uji `/homepage` tamu dan login       |
| S03-T09 | Tambahkan/ubah test katalog dan selaraskan dengan CATALOG-04   | PHPUnit lulus; CATALOG-04 terpenuhi  |
| S03-T10 | Jalankan gate backend/frontend dan uji visual                  | Output di progress sprint            |

## 6. Acceptance criteria

| ID        | Kriteria                                                                                           |
| --------- | -------------------------------------------------------------------------------------------------- |
| AC-S03-01 | Beranda mengikuti struktur hero → search → budget → hasil → trust → CTA.                           |
| AC-S03-02 | Hasil beranda 4 kolom pada ≥1280 px, 3 pada 1024–1279 px, 2 di tablet, 1 di mobile; 8 per halaman. |
| AC-S03-03 | Kartu menampilkan sampul/placeholder, ketersediaan, dan harga minimum sesuai CATALOG-04.           |
| AC-S03-04 | Pagination bernomor dan kembali ke `#hasil`, bukan hero.                                           |
| AC-S03-05 | Section trust dan CTA hanya memuat klaim/tautan yang tersedia.                                     |
| AC-S03-06 | `/homepage` memakai header/footer publik; seluruh konten lama tetap ada.                           |
| AC-S03-07 | Tidak ada route baru, fitur karangan, atau perubahan availability/harga.                           |
| AC-S03-08 | Test katalog, `composer test`, dan gate frontend lulus.                                            |

## 7. Testing checklist

- [x] `/` tanpa filter menampilkan beranda, bukan state pencarian.
- [x] Hero memakai foto properti pertama atau placeholder; tidak ada gambar karangan.
- [x] Search `q`/harga mengarah ke state pencarian dan tetap membawa query.
- [x] Grid 4/3/2/1 kolom pada 1440/1024/768/390 px tanpa overflow.
- [x] Pagination halaman 1→2 mempertahankan filter dan kembali ke `#hasil`.
- [x] `per_page` = 8 dan tidak ada kartu yatim di grid 4 kolom.
- [x] `/homepage`: header/footer publik, tidak ada header/footer ganda, semua section dan tautan lama bekerja.
- [x] Tombol oranye memakai teks navy dan lolos kontras.
- [x] `composer test`, `npm run check`, `npm run types:check`, `npm run build` lulus.
- [x] `git diff --check` bersih.

## 8. Definition of Done

- Semua task S03 selesai dan acceptance criteria terpenuhi.
- Beranda dan `/homepage` memakai kerangka publik yang sama.
- Perubahan backend terbatas pada `PER_PAGE` dan fragment.
- Test katalog dan gate kualitas lulus; hasil dicatat.
- Tidak ada pekerjaan S04–S07 yang dikerjakan di sprint ini.

## 9. Progress tracking

Status sprint: **selesai** — 10/10 task.

### Catatan eksekusi

- `Catalog.svelte` memakai primitif S01: hero biru dengan foto properti pertama atau placeholder, tiga trust chip, `SearchForm` di `#cari-kost`, `BudgetFilter`, grid 1/2/3/4 kolom, `PropertyCard` harga minimum, `PublicPagination`, section trust biru, dan CTA navy.
- `PropertyController::PER_PAGE` menjadi 8 dan paginator memakai `fragment('hasil')`. `Inertia::preserveFragment()` menjaga `#hasil` saat pagination/filter berubah; tanpa itu Symfony menormalkan urutan query sehingga Inertia membuang hash dan kembali ke atas halaman. Test baru mengunci 8 kartu halaman 1, 1 kartu halaman 2, URL `?page=2#hasil`, dan flag `preserveFragment`.
- Pagination sempat gagal hidrasi karena tombol “Berikutnya” dan nomor halaman memakai URL yang sama sehingga key `{#each}` duplikat. Key kini memakai kombinasi `kind`, URL/label, dan indeks.
- `/homepage` memakai `PublicLayout`; header/footer lokal dan `<main>` kedua dihapus, wrapper konten dipertahankan, dan seluruh section `#fitur`, `#alur`, `#keamanan` tetap ada.
- `PublicLayout` mengunci tema publik ke terang selama aktif dan memulihkan kelas `dark` saat unmount. Tanpa ini, konten `/homepage` yang memakai token tema tampil gelap di perangkat bermode gelap, sementara publik dirancang terang ([design brief §11.6](../../../ux/design-brief.md)).
- Verifikasi CDP 390/768/1024/1440 px: grid 1/2/3/4 kolom, tanpa overflow, `#hasil` menjadi target pagination (`top` 96 px di bawah header 81 px). Dengan 9 properti sementara, halaman 1 memuat 8 kartu dan halaman 2 memuat 1 kartu; data uji dihapus setelah pengujian.
- `/homepage` diuji pada 1440 px: satu `header`, satu `main`, satu `footer`, section lama lengkap, tanpa overflow, dan tanpa error console. Tema publik terang meski sistem memakai `prefers-color-scheme: dark`.
- Gate: `composer test` 188 test/1539 assertion, `npm run check` 79 file format/126 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus.

### Tabel task

| Task    | Status  | Bukti / catatan                                                               |
| ------- | ------- | ----------------------------------------------------------------------------- |
| S03-T01 | Selesai | Hero, chip, dan CTA memakai data/klaim yang tersedia; diuji 1440 px.          |
| S03-T02 | Selesai | `SearchForm` dan `BudgetFilter` terpasang; fallback GET dan anchor aktif.     |
| S03-T03 | Selesai | Grid 1/2/3/4 kolom pada 390/768/1024/1440 px tanpa overflow.                  |
| S03-T04 | Selesai | `PER_PAGE = 8`, `fragment('hasil')`, `preserveFragment`, dan test lulus.      |
| S03-T05 | Selesai | Halaman 1→2 mempertahankan query dan kembali ke `#hasil`; catatan tersedia.   |
| S03-T06 | Selesai | Section trust dan CTA navy; tombol oranye memakai teks navy.                  |
| S03-T07 | Selesai | Header/footer lokal dan `<main>` kedua dihapus; section lama dipertahankan.   |
| S03-T08 | Selesai | `app.ts` mengarahkan `Welcome` ke `PublicLayout`; tema publik dikunci terang. |
| S03-T09 | Selesai | Test pagination 8 kartu dan regresi katalog lulus.                            |
| S03-T10 | Selesai | Gate backend/frontend, uji visual, dan `git diff --check` lulus.              |
