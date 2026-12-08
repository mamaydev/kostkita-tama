# Sprint UIUX-S01 — Design System dan Primitif Publik

Status: **selesai** — 10/10 task; menunggu review sebelum S02.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: tidak ada (sprint pertama).

## 1. Tujuan

Menyediakan fondasi visual dan primitif publik yang dipakai sprint berikutnya: token, class bersama, tipe katalog, kartu properti, form pencarian, filter budget, dan pagination. Sprint ini belum mengubah komposisi halaman; hasilnya diverifikasi lewat kompilasi, tipe, dan uji kontras, lalu dipakai di S02–S04.

## 2. Scope

### In scope

- Token publik di `resources/css/app.css`.
- Modul class dan helper publik di `resources/js/lib/public-ui.ts`.
- Tipe katalog di `resources/js/types/catalog.ts`.
- Komponen `resources/js/components/public/`:
    - `PropertyCard.svelte`
    - `SearchForm.svelte`
    - `BudgetFilter.svelte`
    - `PublicPagination.svelte`
- Uji kontras token dan class yang dipakai teks/tombol.
- Verifikasi kompilasi dan tipe.

### Out of scope

- Header, footer, dan menu mobile (S02).
- Komposisi beranda, pencarian, dan detail (S03–S04).
- Upload foto (S05).
- Tema owner/platform.
- Dependency JavaScript baru.
- Perubahan backend, route, atau skema.

## 3. Kebutuhan teknis

1. **Token publik bersifat aditif.** Tambahkan `--color-brand-line` (border dekoratif biru-abu dingin), `--color-brand-input` (batas input yang memenuhi 3:1), `--color-brand-sky` (tint biru muda), `--color-brand-focus` (ring fokus), serta token turunan untuk hover oranye dan error bila diperlukan. Jangan mengubah token `brand-*` yang masih dipakai halaman lama sampai halaman itu dimigrasikan.
2. **Kontras harus dibuktikan, bukan diasumsikan.** Navy `#0D2B45` di atas oranye `#FF671A` = 4.98:1; putih di atas oranye = 2.91:1 dan tidak boleh dipakai. Ring fokus minimal 3:1 terhadap putih dan krem. Catat nilai akhir token di progress sprint.
3. **`public-ui.ts`** mengekspor class map untuk tombol (`primary`, `secondary`, `ghost`, `link`), input, card, focus ring, eyebrow, dan badge. Pindahkan preset budget dari `Catalog.svelte` ke modul ini agar `BudgetFilter` dan halaman memakai sumber yang sama. Tidak memakai `any`.
4. **`types/catalog.ts`** memuat `CatalogProperty`, `CatalogFilters`, `PaginatedProperties`, dan `PaginationLink`. Tipe mengikuti payload `PropertyController@index` saat ini; jangan menambah field yang tidak dikirim backend.
5. **`PropertyCard.svelte`**
    - Props: `property: CatalogProperty` dan `priority?: boolean` untuk foto pertama di atas fold.
    - Menampilkan sampul atau placeholder, badge ketersediaan, nama, alamat, label “Mulai dari”, harga minimum, dan panah.
    - Harga `null` ditampilkan sebagai “Harga belum tersedia”; jangan mengarang angka.
    - Nama panjang boleh wrap; harga tidak boleh terpotong.
    - Satu tautan utama ke `/kost/{id}`; tidak ada kontrol interaktif bertumpuk di dalam tautan.
    - Alt text menyebut nama properti; placeholder ditandai dekoratif.
6. **`SearchForm.svelte`**
    - Props: `filters`, `errors`, `processing?`, dan callback `submit`.
    - Field `q`, `min_price`, `max_price`; label terlihat; tinggi input 48 px.
    - Form tetap memakai `method="get"` dan `action="/"` sebagai fallback tanpa JavaScript.
    - Input harga memakai `type="number"`, `inputmode="numeric"`, prefix visual “Rp”, placeholder contoh, dan helper format. Nilai yang dikirim tetap angka; jangan memakai nilai berformat yang merusak fallback native.
    - Validasi klien `max_price < min_price`: tampilkan error di bawah field maksimum, set `aria-invalid` dan `aria-describedby`, dan jangan memanggil callback submit.
    - Reset mengarah ke `/` dan menghapus semua filter.
7. **`BudgetFilter.svelte`**
    - Preset yang sudah ada dipertahankan; tidak menambah kategori tipe/gender.
    - Tautan mempertahankan `q` yang aktif dan mengatur `min_price`/`max_price`.
    - Item aktif memakai navy, bukan oranye; target sentuh minimal 44 px; status aktif tidak hanya dibedakan warna.
8. **`PublicPagination.svelte`**
    - Memakai array `links` dari paginator; prev, nomor halaman, ellipsis, next.
    - `aria-current="page"` untuk halaman aktif; target 44 px; fokus terlihat.
    - Tidak dirender bila `last_page <= 1`.
    - Tautan mempertahankan fragment `#hasil` yang disediakan backend.
9. **Komponen publik tidak boleh mengimpor komponen bertema owner** (`Pagination.svelte`, `EmptyState.svelte`, `Panel.svelte`) kecuali primitif UI netral seperti `Button`/`Input` dan helper `cn`.
10. **Tidak ada perubahan perilaku backend.** Sprint ini hanya menambah file frontend dan token.

## 4. File terdampak

| Path                                                     | Jenis | Perubahan                                      |
| -------------------------------------------------------- | ----- | ---------------------------------------------- |
| `resources/css/app.css`                                  | ubah  | Token `brand-line`, `brand-sky`, `brand-focus` |
| `resources/js/lib/public-ui.ts`                          | baru  | Class map, preset budget, helper URL           |
| `resources/js/types/catalog.ts`                          | baru  | Tipe katalog dan paginator                     |
| `resources/js/components/public/PropertyCard.svelte`     | baru  | Kartu properti publik                          |
| `resources/js/components/public/SearchForm.svelte`       | baru  | Form pencarian + validasi inline               |
| `resources/js/components/public/BudgetFilter.svelte`     | baru  | Pill budget publik                             |
| `resources/js/components/public/PublicPagination.svelte` | baru  | Pagination bernomor                            |

## 5. Task checklist

| ID      | Task                                                              | Bukti selesai                              |
| ------- | ----------------------------------------------------------------- | ------------------------------------------ |
| S01-T01 | Tambahkan token publik dan pastikan build Tailwind mengenalinya   | Diff `app.css`; `npm run build`            |
| S01-T02 | Hitung dan catat kontras pasangan teks/latar yang dipakai         | Tabel kontras di progress sprint           |
| S01-T03 | Buat `types/catalog.ts` sesuai payload backend                    | `npm run types:check`                      |
| S01-T04 | Buat `public-ui.ts` dan pindahkan preset budget                   | `npm run check`; tidak ada `any`           |
| S01-T05 | Implementasikan `PropertyCard` untuk semua state data             | Review komponen; dipakai di S03            |
| S01-T06 | Implementasikan `SearchForm` dengan fallback native dan validasi  | Review komponen; uji keyboard di S03/S04   |
| S01-T07 | Implementasikan `BudgetFilter` dengan URL yang mempertahankan `q` | Review komponen; uji filter di S03/S04     |
| S01-T08 | Implementasikan `PublicPagination` dari `links`                   | Review komponen; uji pagination di S03/S04 |
| S01-T09 | Pastikan tidak ada import owner/platform atau dependency baru     | `git diff`; `package.json` tidak berubah   |
| S01-T10 | Jalankan gate frontend dan catat hasil                            | Output di progress sprint                  |

## 6. Acceptance criteria

| ID        | Kriteria                                                                    |
| --------- | --------------------------------------------------------------------------- |
| AC-S01-01 | Token publik tersedia dan tidak mengubah tema owner/platform.               |
| AC-S01-02 | Kontras teks/tombol/fokus yang dipakai lolos ambang yang dicatat.           |
| AC-S01-03 | `PropertyCard` menangani foto, tanpa foto, harga null, dan nama panjang.    |
| AC-S01-04 | `SearchForm` memvalidasi `max < min` dan tetap bisa bekerja tanpa JS.       |
| AC-S01-05 | `BudgetFilter` mempertahankan `q` dan menandai item aktif secara aksesibel. |
| AC-S01-06 | `PublicPagination` memakai `aria-current`, target 44 px, dan `#hasil`.      |
| AC-S01-07 | Tidak ada dependency baru, import owner, atau perubahan backend.            |
| AC-S01-08 | `npm run check`, `npm run types:check`, dan `npm run build` lulus.          |

## 7. Testing checklist

- [ ] `npm run check` lulus.
- [ ] `npm run types:check` lulus tanpa error/warning baru.
- [ ] `npm run build` lulus.
- [ ] Pemeriksaan manual kontras dengan nilai token final.
- [ ] Pemeriksaan statis: tidak ada `any`, tidak ada import dari `pages/Owner`, `pages/Platform`, atau komponen owner.
- [ ] `git diff --check` bersih.
- [ ] Uji visual komponen dilakukan saat integrasi di S03/S04; jika ditemukan defect, perbaiki di sprint pemilik halaman atau S06.

## 8. Definition of Done

- Semua task S01 selesai dan acceptance criteria terpenuhi.
- Token, tipe, dan komponen terdokumentasi lewat nama props dan class map yang jelas.
- Tidak ada perubahan halaman yang terlihat, route, backend, skema, atau dependency.
- Gate frontend lulus dan hasilnya dicatat di progress.
- Tidak ada pekerjaan S02–S07 yang dikerjakan di sprint ini.

## 9. Progress tracking

Status sprint: **selesai** — 10/10 task.

### Catatan eksekusi

- Token final: `brand-line #CFE4F0` untuk border dekoratif, `brand-input #6F99B0` untuk batas input, `brand-sky #EAF8FF` untuk tint, `brand-focus #2F86B8` untuk focus ring, `brand-orange-hover #FF7A3D`, dan `brand-danger #B91C1C` untuk error.
- Komponen publik memakai `Link` Inertia untuk navigasi internal; form pencarian tetap memakai `method="get"` sebagai fallback native.
- `SearchForm` menyimpan input harga sebagai string dan memakai handler `oninput`, bukan `bind:value` pada `type="number"`, agar nilai tidak berubah menjadi number dan fallback native tetap mengirim angka mentah.
- Verifikasi visual komponen ditunda ke S03/S04 karena S01 belum mengubah komposisi halaman. `svelte-check` mengompilasi seluruh komponen dan menemukan 0 error/0 warning.

### Kontras yang diverifikasi

| Pasangan                                | Rasio   | Penggunaan               |
| --------------------------------------- | ------- | ------------------------ |
| Navy `#0D2B45` / oranye `#FF671A`       | 4.98:1  | Teks tombol primer       |
| Navy `#0D2B45` / oranye hover `#FF7A3D` | 5.59:1  | Teks tombol saat hover   |
| Putih / navy `#0D2B45`                  | 14.50:1 | Teks pada latar navy     |
| Navy `#0D2B45` / sky `#EAF8FF`          | 13.37:1 | Badge dan tint           |
| Slate `#4F6D82` / sky `#EAF8FF`         | 5.04:1  | Teks sekunder pada tint  |
| Slate `#4F6D82` / putih                 | 5.47:1  | Teks sekunder pada kartu |
| Slate `#4F6D82` / krem `#FFEFD2`        | 4.82:1  | Teks sekunder pada krem  |
| Fokus `#2F86B8` / putih                 | 4.02:1  | Ring fokus               |
| Fokus `#2F86B8` / krem                  | 3.55:1  | Ring fokus pada krem     |
| Input `#6F99B0` / putih                 | 3.06:1  | Batas input              |
| Danger `#B91C1C` / putih                | 6.47:1  | Teks error               |

### Tabel task

| Task    | Status  | Bukti / catatan                                                  |
| ------- | ------- | ---------------------------------------------------------------- |
| S01-T01 | Selesai | Token ditambahkan di `resources/css/app.css`; build lulus.       |
| S01-T02 | Selesai | Tabel kontras di atas; semua pasangan yang dipakai lolos ambang. |
| S01-T03 | Selesai | `resources/js/types/catalog.ts`; svelte-check 0 error/0 warning. |
| S01-T04 | Selesai | `resources/js/lib/public-ui.ts`; lint dan tipe lulus.            |
| S01-T05 | Selesai | `PropertyCard.svelte`; foto/placeholder/harga null/nama panjang. |
| S01-T06 | Selesai | `SearchForm.svelte`; validasi `max < min`, fallback native.      |
| S01-T07 | Selesai | `BudgetFilter.svelte`; mempertahankan `q` dan status aktif.      |
| S01-T08 | Selesai | `PublicPagination.svelte`; `aria-current`, 44 px, `#hasil`.      |
| S01-T09 | Selesai | Tidak ada import owner/platform atau dependency baru.            |
| S01-T10 | Selesai | `npm run check`, `types:check`, dan `build` lulus.               |
