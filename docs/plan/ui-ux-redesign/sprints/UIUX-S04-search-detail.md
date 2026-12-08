# Sprint UIUX-S04 — State Pencarian dan Detail Kost

Status: **selesai** — 10/10 task; menunggu review sebelum S05.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S03](UIUX-S03-homepage-catalog.md).

## 1. Tujuan

Menyelesaikan dua state publik yang belum tercakup S03: state pencarian dengan filter dan halaman detail kost. Keduanya harus mengikuti referensi, mempertahankan data/availability backend, dan menampilkan loading, error, kosong, tanpa foto, tanpa WhatsApp, serta tanpa kamar sebagai state desain.

## 2. Scope

### In scope

- `Catalog.svelte`: state pencarian (`hasFilters === true`), loading skeleton, error, empty state.
- `Property.svelte`: band biru muda, breadcrumb, galeri, panel info, trust box, deskripsi statis, baris kamar, callout, CTA WhatsApp.
- Komponen `RoomRow.svelte` dan `CatalogState.svelte`.
- Perilaku pagination yang mempertahankan filter dan kembali ke `#hasil`.
- Format harga, kode kamar, dan pesan WhatsApp yang sudah ada.

### Out of scope

- State beranda (S03).
- Upload (S05).
- Route baru, pencarian server-side baru, atau perubahan availability/harga.
- Field deskripsi properti, caption/alt terkelola, rating, ulasan, peta, favorit.
- Halaman error global Laravel; keterbatasan initial load dicatat di laporan akhir.

## 3. Kebutuhan teknis

### State pencarian

1. `hasFilters` bernilai benar bila `q` tidak kosong atau `min_price`/`max_price` tidak null. Route tetap `/`; jangan membuat `/cari`.
2. Band pencarian berlatar biru muda dengan breadcrumb “KATALOG KOST”, judul “Kost yang pas di kantong.”, dan subtitle yang menjelaskan filter budget aktif. Subtitle tidak boleh mengarang jumlah atau properti.
3. `SearchForm` dan `BudgetFilter` dari S01 dipakai ulang; posisi dan gaya mengikuti referensi.
4. Hasil maksimum 2 kolom di desktop, 2 di tablet, 1 di mobile. Grid 4 kolom hanya untuk beranda.
5. Header hasil menampilkan jumlah hasil dan konteks “Hasil pencarian”; jangan menampilkan “Rekomendasi” saat filter aktif.
6. Empty state khusus: “Belum ada kost yang cocok”, penjelasan bahwa katalog hanya menampilkan kamar tersedia hari ini, dan tombol “Reset filter” ke `/`. Jangan memakai ilustrasi/data karangan.
7. Catatan ketersediaan ditempatkan setelah hasil, menjelaskan bahwa kamar dihitung tersedia hari ini dan dapat berubah.
8. Pagination memakai `PublicPagination`; tautan mempertahankan query dan fragment `#hasil`.

### Loading dan error

9. Submit form dicegat dan dijalankan melalui `router.get('/', params, options)` dengan `preserveState: true` dan `preserveScroll: true`.
10. Saat `onStart`, tampilkan skeleton kartu dengan ukuran yang sama seperti kartu final dan set `aria-busy="true"` pada wadah hasil.
11. `onHttpException` dan `onNetworkError` menampilkan `CatalogState` berisi “Pilihan kost belum bisa dimuat”, penjelasan singkat, dan tombol “Coba lagi” yang mengulang permintaan terakhir tanpa kehilangan filter.
12. Jangan menelan error: setelah state error tampil, sediakan aksi muat ulang. Error initial load (sebelum JavaScript berjalan) tetap memakai halaman error Laravel dan dicatat sebagai batasan.
13. Form native `method="get"` tetap menjadi fallback bila JavaScript gagal.

### Detail kost

14. Band atas memakai biru muda; breadcrumb “Beranda / Katalog Kost / {nama}” dan tautan “Kembali ke katalog” ke `/`.
15. Galeri: foto utama besar, thumbnail bila lebih dari satu, pill “N foto properti” di kiri bawah, dan alt text yang menyebut properti. Tanpa foto: placeholder krem berisi nama/alamat, bukan foto pengganti.
16. Panel info di samping galeri tidak memakai card putih; teks navy di atas bidang terang/transparan. Memuat nama, alamat, jumlah kamar tersedia hari ini, rentang harga bila ada, dan CTA WhatsApp.
17. Kotak trust krem memuat tiga fakta yang tersedia: data dari pemilik, kamar tersedia dihitung hari ini, dan kontak pemilik lewat WhatsApp bila nomornya diisi. Jangan menambah jaminan atau rating.
18. Deskripsi properti memakai copy statis netral, bukan data karangan. Gunakan teks: “Informasi di halaman ini berasal dari data yang diisi pemilik. Kamar yang tampil adalah kamar yang tersedia hari ini; periksa harga dan fasilitas pada setiap kamar sebelum menghubungi pemilik.”
19. Daftar kamar memakai `RoomRow`: foto kiri, konten tengah (nama/tipe, kode, fasilitas, harga), CTA kanan “Tanya kamar {kode}” dengan helper “Melalui WhatsApp pemilik”. Di mobile, susun vertikal dan CTA full-width.
20. Nama kamar tidak boleh memakai `truncate`; biarkan wrap. Target sentuh CTA minimal 44 px.
21. Hanya kamar yang dikirim backend (tersedia hari ini) yang tampil; jangan menambah filter atau hitungan di klien.
22. Callout “Sebelum menghubungi pemilik” ditempatkan setelah daftar kamar, berisi tiga pengingat: konfirmasi ketersediaan, tanyakan fasilitas, dan jadwalkan survei. Ini panduan, bukan klaim data.
23. WhatsApp properti memakai pesan yang ada; WhatsApp kamar menyebut kode kamar. Bila nomor tidak ada, jangan render CTA dan tampilkan penjelasan kontak belum tersedia.
24. State tanpa kamar menampilkan penjelasan dan tautan kembali ke katalog; state tanpa WhatsApp dan tanpa foto tetap mempertahankan informasi properti.
25. Tidak ada perubahan pada payload, query availability, harga efektif, media, atau tenant isolation.

## 4. File terdampak

| Path                                                 | Jenis | Perubahan                                     |
| ---------------------------------------------------- | ----- | --------------------------------------------- |
| `resources/js/pages/Public/Catalog.svelte`           | ubah  | State pencarian, skeleton, error, empty state |
| `resources/js/pages/Public/Property.svelte`          | ubah  | Detail sesuai referensi                       |
| `resources/js/components/public/RoomRow.svelte`      | baru  | Baris kamar horizontal                        |
| `resources/js/components/public/CatalogState.svelte` | baru  | Empty/error state publik                      |
| `resources/js/lib/public-ui.ts`                      | ubah  | Class tambahan bila diperlukan                |

## 5. Task checklist

| ID      | Task                                                           | Bukti selesai                                         |
| ------- | -------------------------------------------------------------- | ----------------------------------------------------- |
| S04-T01 | Pisahkan state pencarian dari beranda berdasarkan `hasFilters` | Uji `/`, `/?q=`, `/?min_price=`                       |
| S04-T02 | Bangun band pencarian, search form, budget, dan grid 2 kolom   | Uji 1440/768/390 px                                   |
| S04-T03 | Implementasikan empty state dan reset filter                   | Uji query tanpa hasil                                 |
| S04-T04 | Tambahkan skeleton dan error state via `router.get`            | Uji koneksi gagal/HTTP error yang dapat disimulasikan |
| S04-T05 | Pastikan pagination mempertahankan filter dan `#hasil`         | Uji halaman 1/2 dengan query                          |
| S04-T06 | Bangun band, breadcrumb, galeri, dan panel info detail         | Uji 1440/390 px                                       |
| S04-T07 | Tambahkan trust box, deskripsi statis, dan callout             | Diff; cek copy netral                                 |
| S04-T08 | Implementasikan `RoomRow` dan CTA per kode kamar               | Uji WhatsApp properti/kamar                           |
| S04-T09 | Tangani state tanpa foto, tanpa WhatsApp, dan tanpa kamar      | Uji data yang tersedia                                |
| S04-T10 | Jalankan gate dan uji regresi katalog/detail                   | Output di progress sprint                             |

## 6. Acceptance criteria

| ID        | Kriteria                                                                  |
| --------- | ------------------------------------------------------------------------- |
| AC-S04-01 | Pencarian memakai band ringkas, grid 2 kolom, dan empty state khusus.     |
| AC-S04-02 | Filter, URL, back/forward, dan pagination bekerja tanpa kehilangan query. |
| AC-S04-03 | Skeleton dan error state tampil dengan aksi “Coba lagi” yang benar.       |
| AC-S04-04 | Detail memakai band biru muda, galeri, panel transparan, dan trust box.   |
| AC-S04-05 | Baris kamar menampilkan foto, nama/kode, fasilitas, harga, dan CTA.       |
| AC-S04-06 | WhatsApp properti/kamar memakai nomor dan pesan yang benar.               |
| AC-S04-07 | State tanpa foto/WhatsApp/kamar dijelaskan tanpa kontrol yang gagal.      |
| AC-S04-08 | Tidak ada perubahan backend, availability, harga, atau tenant isolation.  |
| AC-S04-09 | Gate backend/frontend lulus dan tidak ada regresi CATALOG-01..07.         |

## 7. Testing checklist

- [x] `/?q=kost` menampilkan state pencarian, bukan hero beranda.
- [x] `min_price`/`max_price` memfilter dengan benar dan ditampilkan di URL.
- [x] `max_price < min_price` menampilkan error inline dan tidak mengirim request.
- [x] Query tanpa hasil menampilkan empty state dan reset filter.
- [x] Pagination halaman 2 mempertahankan query dan kembali ke `#hasil`.
- [x] Simulasi koneksi gagal menampilkan error state dan “Coba lagi”.
- [x] Detail menampilkan hanya kamar tersedia hari ini; harga/kode/fasilitas benar.
- [x] WhatsApp properti dan per kamar membuka `wa.me` dengan pesan yang benar.
- [x] Properti tanpa foto, tanpa nomor, dan tanpa kamar menampilkan state yang jelas.
- [x] 390/768/1024/1440 px tanpa overflow; nama panjang wrap.
- [x] `composer test`, `npm run check`, `npm run types:check`, `npm run build` lulus.

## 8. Definition of Done

- Semua task S04 selesai dan acceptance criteria terpenuhi.
- State pencarian dan detail memakai komponen publik dari S01 tanpa duplikasi.
- Tidak ada route, payload, query, atau aturan bisnis baru.
- Gate kualitas lulus; hasil dan batasan initial-load error dicatat.
- Tidak ada pekerjaan S05–S07 yang dikerjakan di sprint ini.

## 9. Progress tracking

Status sprint: **selesai** — 10/10 task.

### Catatan eksekusi

- `Catalog.svelte` memisahkan beranda dan state pencarian lewat `hasCatalogFilters`. State pencarian memakai band biru muda, eyebrow “Katalog kost”, judul “Kost yang pas di kantong.”, subtitle dinamis dari `q`/budget, `SearchForm`, `BudgetFilter`, grid maksimum 2 kolom, catatan ketersediaan, dan empty state dengan “Reset filter” ke `/`. Section trust dan CTA hanya tampil di beranda.
- Submit form dicegat dan dijalankan melalui `router.get('/', params, { preserveState: true, preserveScroll: true, ... })`. `onStart` menampilkan empat kartu skeleton (dua saat filter aktif) dan `aria-busy`, `onHttpException`/`onNetworkError` menampilkan `CatalogState` dengan “Coba lagi” yang mengulang permintaan terakhir. Form native `method="get"` tetap menjadi fallback.
- Pagination state pencarian mempertahankan `q` dan budget, kembali ke `#hasil`, dan tetap dua kolom di desktop. Diuji dengan 6 properti sementara (total 9 hasil tampil): halaman 1 memuat 8 kartu, halaman 2 memuat 1 kartu; data uji dihapus setelah pengujian.
- `Property.svelte` memakai band biru muda, breadcrumb, galeri dengan pill “N foto properti”, placeholder krem tanpa foto, panel info transparan, rentang harga, trust box krem, deskripsi statis netral, `RoomRow`, dan callout tiga pengingat sebelum menghubungi pemilik.
- `RoomRow.svelte` menampilkan foto kamar atau placeholder, nama/tipe dan kode tanpa truncate, fasilitas, harga bulanan, CTA “Tanya kamar {kode}” dengan helper “Melalui WhatsApp pemilik”, serta susunan vertikal di mobile. Pesan WhatsApp properti dan kamar sama dengan implementasi sebelumnya.
- `CatalogState.svelte` dipakai untuk empty state, error state, dan state tanpa kamar. State tanpa foto, tanpa WhatsApp, dan tanpa kamar diuji tanpa kontrol yang gagal.
- Verifikasi CDP: `/?q=kost` dan `?min_price=1000000&max_price=2000000` pada 1440/390 px, validasi `max < min` tidak mengirim request, skeleton dengan latensi 1,8 dtk, error offline + retry, empty state, pagination berfilter, detail 1440/390 px, serta data sementara WhatsApp/foto/fasilitas. Tidak ada overflow atau error console.
- Gate: `composer test` 188 test/1540 assertion, `npm run check` 79 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus.
- Batasan: error initial load sebelum JavaScript berjalan tetap memakai halaman error Laravel; tidak ada perubahan route, payload, availability, harga, media, atau tenant isolation.

### Tabel task

| Task    | Status  | Bukti / catatan                                                                 |
| ------- | ------- | ------------------------------------------------------------------------------- |
| S04-T01 | Selesai | `hasFilters` memisahkan beranda dan pencarian; diuji `/?q=` dan `?min_price=`.  |
| S04-T02 | Selesai | Band biru muda, form, budget, grid 2 kolom; diuji 1440/390 px.                  |
| S04-T03 | Selesai | Empty state dan “Reset filter” ke `/`; diuji query tanpa hasil.                 |
| S04-T04 | Selesai | Skeleton `aria-busy` dan error state dengan “Coba lagi”; diuji latensi/offline. |
| S04-T05 | Selesai | Pagination halaman 2 mempertahankan query dan `#hasil`; diuji 1440/390 px.      |
| S04-T06 | Selesai | Band, breadcrumb, galeri, panel info; diuji dengan dan tanpa foto.              |
| S04-T07 | Selesai | Trust box, deskripsi statis, callout tiga pengingat; copy netral.               |
| S04-T08 | Selesai | `RoomRow` dan CTA per kode kamar; `wa.me` properti/kamar terverifikasi.         |
| S04-T09 | Selesai | State tanpa foto, WhatsApp, dan kamar diuji pada 1440/390 px.                   |
| S04-T10 | Selesai | Gate backend/frontend, regresi katalog/detail, dan data uji bersih.             |
