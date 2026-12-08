# Rencana Implementasi Redesign UI/UX Publik KostKita

Status: **selesai — S01–S07 tuntas dan terverifikasi; menunggu keputusan commit/PR**. Disusun 8 Desember 2026 dari analisis read-only terhadap kode, dokumen SSOT, dan 10 gambar referensi di [docs/ux/ui-desain/](../../ux/ui-desain/). Bukti akhir: [UIUX-S07](sprints/UIUX-S07-integration-audit.md) dan [laporan akhir](../../reports/ui-ux-redesign-final-report.md).

Dokumen ini adalah SSOT pelaksanaan redesign UI/UX publik. Dokumen ini **tidak menggantikan** aturan bisnis, keamanan, ketersediaan, keuangan, atau arsitektur yang sudah ada. Jika terjadi pertentangan, dokumen pemilik topik di [docs/README.md](../../README.md) yang berlaku.

## 1. Latar belakang dan tujuan

Katalog publik KostKita sudah berjalan dengan data nyata: properti aktif milik pemilik aktif, kamar tersedia hari ini, pencarian, filter harga, pagination, foto WebP, dan WhatsApp pemilik. Tampilan saat ini sudah memakai palet biru/krem/oranye, tetapi belum mengikuti struktur, hierarki, dan state yang ada pada referensi desain baru.

Tujuan redesign:

- Menyelaraskan katalog, pencarian, detail kost, layout publik, dan menu mobile dengan referensi desain.
- Menjadikan state loading, validasi, error, kosong, tanpa foto, tanpa kontak, dan tanpa kamar sebagai bagian dari desain, bukan kasus tercecer.
- Menyempurnakan UX upload foto properti/kamar tanpa mengubah aturan bisnis atau skema database.
- Menjaga aksesibilitas, performa, dan konsistensi visual di desktop, tablet, dan ponsel.
- Tidak mengubah tema owner/platform pada tahap ini.

## 2. Keputusan yang sudah disetujui

| Keputusan               | Nilai                                                                                            |
| ----------------------- | ------------------------------------------------------------------------------------------------ |
| Cakupan                 | Publik (katalog, pencarian, detail, layout, menu mobile) + polish UX upload                      |
| Owner/platform          | Tidak di-rebrand; tetap memakai tema emerald/netral yang ada                                     |
| Landing `/homepage`     | Diselaraskan minimal: header/footer/token publik, konten tetap                                   |
| State pencarian         | Satu route `/`, dua state visual berdasarkan filter                                              |
| Kartu per halaman       | 8                                                                                                |
| Harga di kartu          | Harga minimum dengan label “Mulai dari”; rentang tetap di detail                                 |
| Upload gambar           | Polish UX (preview, drag/drop, progress, error per file, modal konfirmasi) tanpa perubahan skema |
| Deskripsi properti      | Copy statis netral; tidak menambah field/migrasi                                                 |
| Teks pada tombol oranye | Navy `#0D2B45`, bukan putih, demi kontras WCAG                                                   |
| Migrasi/deployment      | Tidak ada pada redesign ini; tetap menunggu persetujuan terpisah                                 |

## 3. Analisis kondisi saat ini

Kekuatan yang dipertahankan:

- Backend adalah sumber kebenaran untuk ketersediaan, harga efektif, filter, dan WhatsApp.
- `PublicLayout`, `Catalog.svelte`, dan `Property.svelte` sudah responsif dan memakai token `brand-*`.
- Foto memakai WebP, sampul, galeri, dan route media dengan cache immutable.
- State tanpa foto, tanpa WhatsApp, dan tanpa kamar sudah ada dalam bentuk dasar.
- Test katalog dan foto sudah mencakup aturan kritis.

Gap utama:

- Hero masih berupa kartu foto mengambang; referensi memakai foto duotone menyatu.
- Hasil selalu grid 3 kolom; referensi memakai 4 kolom di beranda dan 2 kolom di pencarian.
- State pencarian belum terpisah dari hero beranda.
- Pagination hanya prev/next, belum bernomor, dan belum menjaga posisi hasil.
- Detail memakai hero biru + card putih; referensi memakai band biru muda + panel transparan + baris kamar horizontal.
- Menu mobile masih dropdown; referensi memakai panel penuh.
- Footer 4 kolom; referensi 3 kolom.
- Loading skeleton, error server, dan validasi inline belum lengkap.
- Beberapa target sentuh 36–40 px dan nama kamar memakai `truncate`.
- Upload sudah end-to-end, tetapi belum punya preview, progress, error per file, dan konfirmasi yang layak.

Rincian gap dan audit upload ada di [design brief](../../ux/design-brief.md) dan [requirements](../../ux/requirements.md).

## 4. Target state dan hasil yang diharapkan

1. **Beranda `/`** — hero biru dengan foto atmosferik, headline dua kalimat, tiga trust chip, search card, budget pills di bidang krem, hasil 4 kolom, pagination bernomor, catatan ketersediaan, section trust biru, CTA navy, footer krem.
2. **Pencarian `/?q=...`** — band biru muda dengan breadcrumb “KATALOG KOST”, judul “Kost yang pas di kantong.”, subtitle budget, search card, budget pills, hasil 2 kolom, empty state khusus, pagination, catatan.
3. **Detail `/kost/{id}`** — band biru muda, breadcrumb + kembali, foto besar dengan pill jumlah foto, panel info transparan, CTA WhatsApp, kotak trust krem, daftar kamar berbentuk baris, callout sebelum menghubungi pemilik, state tanpa foto/kontak/kamar.
4. **Layout publik** — header putih 80 px, nav tengah, “Untuk pemilik” sebelum Login/Daftar, menu mobile panel penuh, footer 3 kolom.
5. **`/homepage`** — memakai header/footer/token publik; konten lama dipertahankan dengan penyesuaian visual minimal.
6. **Upload** — dropzone, preview, progress, validasi per file, modal konfirmasi, state arsip/limit yang jelas, end-to-end tetap berjalan.

## 5. Scope dan out of scope

### In scope

- `resources/css/app.css` — token publik (tint, border, focus, contrast).
- `resources/js/layouts/PublicLayout.svelte` — header, footer, wrapper.
- `resources/js/components/public/*` — komponen publik baru.
- `resources/js/pages/Public/Catalog.svelte` — beranda + state pencarian.
- `resources/js/pages/Public/Property.svelte` — detail kost.
- `resources/js/pages/Welcome.svelte` + `resources/js/app.ts` — `/homepage` minimal.
- `resources/js/components/PhotoManager.svelte` (+ komponen upload turunan).
- `app/Http/Controllers/Catalog/PropertyController.php` — `PER_PAGE` 8 dan fragment pagination.
- Test katalog yang terdampak, dokumentasi UX, LOG, dan laporan akhir.

### Out of scope

- Rebrand owner/platform; tema emerald/netral tetap.
- Fitur baru: rating, ulasan, favorit, peta, tipe/gender kost, booking/pembayaran online, akun penyewa, chat internal, notifikasi otomatis.
- Menampilkan fasilitas di kartu katalog tanpa perubahan payload backend.
- Menambah field deskripsi properti, caption foto, alt text terkelola, atau urutan foto.
- Migrasi database, deployment produksi, dan merge PR.
- Redesign penuh `/homepage`.
- Thumbnail/responsive image variants; dicatat sebagai follow-up performa.
- Framework test JavaScript baru.

## 6. Functional requirements

| ID    | Requirement                                                                       | Acceptance                                                       |
| ----- | --------------------------------------------------------------------------------- | ---------------------------------------------------------------- |
| FR-01 | Beranda menampilkan hero, search, budget, hasil 4 kolom pada ≥1280 px, trust, CTA | Struktur dan copy sesuai referensi; data nyata                   |
| FR-02 | Pencarian menampilkan state ringkas dengan hasil 2 kolom                          | State ditentukan filter; URL dan back/forward bekerja            |
| FR-03 | Filter `q`, `min_price`, `max_price` dan pagination tetap backend-driven          | Query dipertahankan; `max < min` ditolak dengan pesan inline     |
| FR-04 | Kartu menampilkan sampul/placeholder, ketersediaan, nama, alamat, harga minimum   | Tidak ada data karangan; nama panjang tidak memotong harga       |
| FR-05 | Detail menampilkan galeri, info, deskripsi statis, kamar tersedia, WhatsApp       | Hanya kamar tersedia hari ini; CTA per kamar memakai kode        |
| FR-06 | State tanpa foto, tanpa WhatsApp, tanpa kamar, kosong, loading, error             | Semua state punya copy dan aksi yang jelas                       |
| FR-07 | Menu mobile panel penuh                                                           | Fokus terperangkap, Escape menutup, fokus kembali ke trigger     |
| FR-08 | `/homepage` memakai header/footer/token publik                                    | Konten lama tetap; tidak ada broken link                         |
| FR-09 | Upload menampilkan preview, progress, error per file, konfirmasi                  | Batas 4/3, 5 MB, JPG/PNG/WEBP, sampul, hapus tetap benar         |
| FR-10 | Copy dan format konsisten                                                         | Rupiah `Rp1.200.000`; tanggal Indonesia; status berlabel teks    |
| FR-11 | Business logic tidak berubah                                                      | Availability, harga, WhatsApp, media, dan tenant isolation tetap |

## 7. Non-functional requirements

| ID     | Requirement                                                                                          |
| ------ | ---------------------------------------------------------------------------------------------------- |
| NFR-01 | Responsif 390, 768, 1024, dan 1440 px tanpa overflow horizontal                                      |
| NFR-02 | WCAG 2.1 AA: kontras teks, focus terlihat, keyboard, label form, target sentuh ≥44 px                |
| NFR-03 | Hero LCP dioptimalkan (`fetchpriority`, aspect ratio); gambar bawah fold lazy; tidak ada CLS berarti |
| NFR-04 | Token dan komponen publik terisolasi; tidak mengubah tema owner/platform                             |
| NFR-05 | Tidak menambah dependency JS baru; gunakan Svelte 5, Inertia, Tailwind, dan komponen yang ada        |
| NFR-06 | Tidak membocorkan data internal; semua data tetap dari payload backend                               |
| NFR-07 | `prefers-reduced-motion` dihormati untuk animasi hover/transisi                                      |
| NFR-08 | Tidak ada regresi pada test katalog, foto, dan gate kualitas                                         |

## 8. Design system dan UI guidelines

### Palet

| Peran     | Hex       | Penggunaan                                       |
| --------- | --------- | ------------------------------------------------ |
| Biru      | `#5DBBF0` | Hero, section trust, badge, aksen besar          |
| Krem      | `#FFEFD2` | Bidang budget/hasil beranda, footer, kotak trust |
| Oranye    | `#FF671A` | CTA utama, aksen perhatian                       |
| Navy      | `#0D2B45` | Heading, teks utama, teks di atas oranye         |
| Blue-gray | `#4F6D82` | Deskripsi, teks sekunder                         |
| Putih     | `#FFFFFF` | Permukaan kartu/search, teks di atas navy        |

Aturan teks:

- Navy untuk heading dan teks utama.
- Blue-gray untuk deskripsi.
- Putih hanya pada latar navy atau biru gelap yang cukup kontras.
- **Jangan memakai putih pada oranye** (`2.91:1`). Gunakan navy (`4.98:1`) atau gelapkan oranye.
- Jangan memakai putih pada biru `#5DBBF0` untuk teks kecil (`2.14:1`).
- Batas/ikon oranye di atas putih harus mencapai 3:1 untuk kontras non-teks; tambahkan border navy tipis atau varian oranye lebih gelap bila perlu. Teks kecil oranye di atas krem tidak dipakai; gunakan navy.

### Tipografi dan spacing

- Plus Jakarta Sans, weight 400–800.
- Heading extrabold, tracking rapat; body 14–16 px; label kecil 11–12 px uppercase.
- Spacing mengikuti skala 8/12/16/24/32/48.
- Konten maksimum 1280 px pada viewport 1440 px.
- Radius: kartu 12–16 px, panel 16–24 px, tombol pill.
- Border publik memakai tint biru-abu dingin, bukan beige hangat.
- Shadow lembut, opacity rendah.

### Komponen dan pola

- Tombol primer oranye + teks navy; sekunder outline biru; ghost slate; state loading dengan teks.
- Input 48 px, permukaan putih, border dingin, label di atas, error inline.
- Badge ketersediaan biru + teks navy; badge jumlah foto navy + teks putih.
- Kartu properti: foto 16:9, badge, nama, alamat, “Mulai dari”, panah.
- Baris kamar: foto kiri, konten tengah, harga/CTA kanan; stack di mobile.
- Pagination: prev, nomor halaman, next; `aria-current`; fokus terlihat.
- Callout informasi: latar biru muda, judul + paragraf.
- Skeleton: blok abu-abu dengan ukuran yang sama seperti konten final.

### Copy dan format

- Rupiah tanpa desimal: `Rp1.200.000`.
- Tanggal: `8 Des 2026`; waktu Asia/Jakarta.
- Status memakai label teks, bukan warna saja.
- Copy publik hangat dan jelas; copy error menjelaskan apa yang gagal dan langkah berikutnya.
- Jangan menampilkan “Pratinjau desain dengan data contoh” di produksi.

### Gambar dan gerak

- Foto properti/kamar: `object-cover`, rasio konsisten, `decoding="async"`.
- Hero: `fetchpriority="high"`; gambar bawah fold: `loading="lazy"`.
- Hover scale halus; hormati `prefers-reduced-motion`.
- Placeholder tanpa foto: kotak krem berisi identitas properti, bukan foto pengganti.

### Breakpoint

- Mobile: <640 px, satu kolom, menu panel.
- Tablet: 640–1023 px, dua kolom, menu panel.
- Desktop: ≥1024 px, nav penuh; beranda 4 kolom pada ≥1280 px.
- Hasil pencarian: maksimum 2 kolom.

## 9. Halaman dan komponen terdampak

| Path                                                            | Perubahan                                                                                           |
| --------------------------------------------------------------- | --------------------------------------------------------------------------------------------------- |
| `resources/css/app.css`                                         | Token `brand-line`, `brand-input`, `brand-sky`, `brand-focus`, `brand-orange-hover`, `brand-danger` |
| `resources/js/lib/public-ui.ts` (baru)                          | Class map tombol/input/card/focus, helper budget                                                    |
| `resources/js/types/catalog.ts` (baru)                          | Tipe properti, filter, paginator, link                                                              |
| `resources/js/layouts/PublicLayout.svelte`                      | Header, wrapper, footer                                                                             |
| `resources/js/components/public/MobileMenu.svelte` (baru)       | Panel menu penuh                                                                                    |
| `resources/js/components/public/PropertyCard.svelte` (baru)     | Kartu beranda/pencarian                                                                             |
| `resources/js/components/public/SearchForm.svelte` (baru)       | Form pencarian + validasi                                                                           |
| `resources/js/components/public/BudgetFilter.svelte` (baru)     | Pill budget                                                                                         |
| `resources/js/components/public/PublicPagination.svelte` (baru) | Pagination publik                                                                                   |
| `resources/js/components/public/RoomRow.svelte` (baru)          | Baris kamar detail                                                                                  |
| `resources/js/components/public/CatalogState.svelte` (baru)     | Empty/error/loading                                                                                 |
| `resources/js/pages/Public/Catalog.svelte`                      | Beranda + state pencarian                                                                           |
| `resources/js/pages/Public/Property.svelte`                     | Detail kost                                                                                         |
| `resources/js/pages/Welcome.svelte`                             | `/homepage` minimal                                                                                 |
| `resources/js/app.ts`                                           | Layout `Welcome` memakai `PublicLayout`                                                             |
| `resources/js/components/PhotoManager.svelte` + turunan         | Upload UX polish                                                                                    |
| `app/Http/Controllers/Catalog/PropertyController.php`           | `PER_PAGE` 8, fragment `#hasil`                                                                     |
| `tests/Feature/Catalog/PublicCatalogTest.php`                   | Assertion pagination/per_page bila perlu                                                            |
| `docs/ux/requirements.md`                                       | Aturan UI final                                                                                     |
| `docs/quality/testing.md`                                       | CATALOG-04 disesuaikan dengan harga minimum                                                         |
| `docs/ux/design-brief.md`                                       | Deskripsi kartu disinkronkan ke harga mulai                                                         |
| `LOG.md`                                                        | Catatan perubahan per sprint                                                                        |
| `docs/reports/ui-ux-redesign-final-report.md` (baru)            | Laporan akhir                                                                                       |

## 10. Strategi implementasi frontend

1. **Satu route, dua state.** `hasFilters` menentukan beranda atau pencarian. Tidak ada route baru; data dan filter tetap dari `PropertyController@index`.
2. **Form pencarian** tetap memakai `method="get"` sebagai fallback, tetapi submit normal dicegat untuk `router.get` agar skeleton/error state bisa tampil tanpa kehilangan filter.
3. **Validasi inline.** `max_price < min_price` ditampilkan di field, dengan `aria-invalid` dan helper harga minimum. Error server ditampilkan sebagai panel dengan “Coba lagi”.
4. **Pagination** memakai `fragment('hasil')` di backend dan `preserveScroll`/anchor yang sesuai agar pengguna kembali ke hasil, bukan ke hero.
5. **Komposisi komponen.** `Catalog.svelte` mengatur state dan grid; `PropertyCard`, `SearchForm`, `BudgetFilter`, `PublicPagination`, dan `CatalogState` menangani presentasi.
6. **Tipe bersama.** Pindahkan tipe katalog ke `types/catalog.ts` agar tidak duplikat antara halaman dan komponen.
7. **Svelte 5 runes.** Gunakan `$props`, `$derived`, `$state`, dan `$effect` sesuai pola yang ada; tidak menambah state global.
8. **Tanpa dependency baru.** Gunakan Lucide, Tailwind, Inertia, dan komponen UI yang sudah ada.

## 11. Strategi penggunaan ulang komponen

- Reuse: `cn`, `formatRupiah`, `whatsappUrl`, `AppLogoIcon`, `AppHead`, `PhotoManager`, dialog/button/input owner.
- `Pagination.svelte` yang ada terlalu terikat tema owner; buat `PublicPagination.svelte` dengan markup publik, bukan mengubah komponen owner.
- `EmptyState.svelte` dan `Panel.svelte` tidak dipakai langsung karena memakai `primary`/`muted` owner; buat state publik khusus.
- Ekstrak komponen hanya jika dipakai ≥2 tempat. `PropertyCard` dipakai beranda dan pencarian; `RoomRow` hanya detail tetapi cukup kompleks untuk dipisah.
- Jangan membuat wrapper generik baru untuk satu pemakaian.

## 12. Kebutuhan perubahan backend dan database

- `PropertyController::PER_PAGE`: 9 → 8.
- `LengthAwarePaginator::fragment('hasil')` agar link pagination mengarah ke hasil.
- Tidak ada migrasi baru.
- Tidak ada perubahan pada availability, harga, WhatsApp, media, tenant isolation, atau aturan bisnis.
- Deskripsi properti memakai copy statis di frontend; tidak menambah field.
- `/homepage` tetap memakai route dan controller yang ada.

## 13. Strategi implementasi upload gambar

Server tetap sumber kebenaran; tidak ada perubahan skema.

Frontend:

- Dropzone + input file multiple, menerima JPG/PNG/WEBP, maksimal 5 MB per file.
- Preview sebelum upload via `URL.createObjectURL`, dengan cleanup.
- Validasi klien untuk tipe/ukuran/jumlah, tetapi server tetap memvalidasi ulang.
- Progress upload via `router.post` dan `onProgress`; tombol “Mengunggah…” dan status per file.
- Error per file dipetakan dari `photos.0`, `photos.1`, dst.; error umum di atas.
- Modal konfirmasi hapus menggantikan `confirm()` native.
- State arsip, batas tercapai, dan sisa slot dijelaskan tanpa kontrol yang gagal.
- Aksi sampul dan hapus tetap memakai route yang ada.
- Test server yang ada dipertahankan; pengujian manual mencakup JPG/PNG/WEBP, PDF, file besar, dan batas.

## 14. Dependensi dan urutan sprint

| Sprint                                                   | Fokus                                       | Depends on | Output                                                                          |
| -------------------------------------------------------- | ------------------------------------------- | ---------- | ------------------------------------------------------------------------------- |
| [UIUX-S01](sprints/UIUX-S01-design-system.md)            | Design system, token, tipe, primitif publik | —          | Token, helper, `PropertyCard`, `SearchForm`, `BudgetFilter`, `PublicPagination` |
| [UIUX-S02](sprints/UIUX-S02-layout-navigation.md)        | Layout, header, menu mobile, footer         | S01        | `PublicLayout` baru, `MobileMenu`                                               |
| [UIUX-S03](sprints/UIUX-S03-homepage-catalog.md)         | Beranda `/` + `/homepage` minimal           | S02        | Beranda baru, `PER_PAGE` 8                                                      |
| [UIUX-S04](sprints/UIUX-S04-search-detail.md)            | State pencarian + detail kost               | S03        | Pencarian, detail, `RoomRow`, state                                             |
| [UIUX-S05](sprints/UIUX-S05-upload-polish.md)            | Upload UX polish                            | S01        | `PhotoManager` disempurnakan                                                    |
| [UIUX-S06](sprints/UIUX-S06-responsive-accessibility.md) | Responsive, aksesibilitas, hardening        | S04, S05   | Semua state dan breakpoint                                                      |
| [UIUX-S07](sprints/UIUX-S07-integration-audit.md)        | Integration, regression, final audit        | S06        | Laporan akhir                                                                   |

S05 independen dari halaman publik dan boleh berjalan paralel setelah S01, tetapi urutan eksekusi default mengikuti tabel agar review tetap kecil.

## 15. Risiko dan mitigasi

| Risiko                                 | Dampak | Mitigasi                                                        |
| -------------------------------------- | ------ | --------------------------------------------------------------- |
| Putih di atas oranye tidak lolos WCAG  | Tinggi | Gunakan navy di atas oranye; catat penyimpangan dari mockup     |
| Tidak ada field deskripsi properti     | Sedang | Copy statis netral; jangan mengarang fakta                      |
| `per_page` berubah                     | Sedang | Test pagination; cek grid 4/2 kolom                             |
| Pagination scroll ke hero              | Sedang | `fragment('hasil')` + `preserveScroll`; uji back/forward        |
| Skeleton/error butuh client-side visit | Sedang | `router.get` + fallback form native; error initial load dicatat |
| Hero foto besar                        | Sedang | `fetchpriority`, aspect ratio, overlay, lazy untuk bawah fold   |
| Menu mobile tidak accessible           | Tinggi | `<dialog>`/focus trap, Escape, scroll lock, uji keyboard        |
| Scope creep ke owner/platform          | Tinggi | Out-of-scope eksplisit; review per sprint                       |
| PR bertumpuk                           | Sedang | Branch baru setelah PR #11 merge; jangan campur migrasi/deploy  |
| Konversi WebP sinkron                  | Rendah | Batas 4/3 dan 5 MB; tidak mengubah alur                         |

## 16. Testing strategy

- **Backend:** `composer test` (Pint, PHPStan, PHPUnit); test katalog untuk filter, availability, pagination, dan detail; test foto tetap hijau.
- **Frontend:** `npm run check`, `npm run types:check`, `npm run build`.
- **Manual visual:** 390, 768, 1024, 1440 px; Chrome dan Safari.
- **Aksesibilitas:** keyboard, focus, Escape, `aria-*`, kontras, Lighthouse accessibility.
- **Upload:** JPG, PNG, WEBP, PDF, file >5 MB, melebihi batas, cover, hapus, arsip.
- **Regresi:** katalog, pencarian, filter, pagination, detail, WhatsApp, media 404, upload, owner pages.
- **Dokumentasi:** tautan Markdown resolve; `git diff --check`.

Acceptance test yang sudah ada di [Strategi Kualitas](../../quality/testing.md) (CATALOG-01..07, PHOTO-01..08) tetap berlaku setelah CATALOG-04 disesuaikan dengan keputusan harga minimum di kartu; halaman detail tetap menampilkan rentang. Test UI baru ditambahkan sebagai checklist manual dan, bila perlu, assertion backend untuk `per_page`/fragment.

## 17. Acceptance criteria

| ID    | Kriteria                                                                    |
| ----- | --------------------------------------------------------------------------- |
| UI-01 | Beranda mengikuti struktur referensi; data nyata; tidak ada fitur karangan  |
| UI-02 | Pencarian punya state ringkas, hasil 2 kolom, dan empty state khusus        |
| UI-03 | Filter, URL, back/forward, dan pagination bekerja; `per_page` 8             |
| UI-04 | Kartu menampilkan sampul/placeholder, ketersediaan, dan harga minimum       |
| UI-05 | Pagination bernomor dan kembali ke hasil, bukan hero                        |
| UI-06 | Detail memakai band biru muda, baris kamar, callout, dan CTA per kode kamar |
| UI-07 | WhatsApp properti/kamar bekerja; state tanpa nomor jelas                    |
| UI-08 | Loading, validasi, error, kosong, tanpa foto, tanpa kamar tampil benar      |
| UI-09 | Menu mobile accessible dan menutup dengan Escape/fokus kembali              |
| UI-10 | `/homepage` memakai header/footer/token publik; konten tetap                |
| UI-11 | Upload preview/progress/error/konfirmasi bekerja end-to-end                 |
| UI-12 | Responsif 390–1440 tanpa overflow                                           |
| UI-13 | Kontras AA, focus terlihat, target sentuh ≥44 px                            |
| UI-14 | Hero tidak menyebabkan CLS/LCP buruk; gambar lazy                           |
| UI-15 | Tidak ada regresi katalog, foto, owner, atau gate kualitas                  |
| UI-16 | Dokumentasi dan LOG diperbarui; laporan akhir tersedia                      |

## 18. Definition of Done

- Semua task sprint selesai dan acceptance criteria terpenuhi.
- `composer test`, `npm run check`, `npm run types:check`, dan `npm run build` lulus.
- Uji manual visual, keyboard, upload, dan regresi selesai.
- Dokumentasi UX, plan/sprint progress, dan `LOG.md` diperbarui.
- Tidak ada migrasi/deployment; jika muncul kebutuhan itu, berhenti dan minta persetujuan.
- Laporan akhir di `docs/reports/ui-ux-redesign-final-report.md` memuat hasil, bukti, dan remaining issues.
- Persetujuan eksekusi diberikan sebelum sprint pertama dimulai.

## 19. Referensi

- [Prompt redesign](../../prompt/v1.md)
- [Direktori referensi desain](../../ux/ui-desain/)
- [Design brief](../../ux/design-brief.md)
- [Kebutuhan Antarmuka](../../ux/requirements.md)
- [Cakupan Fitur](../../product/scope.md)
- [Ketersediaan Kamar](../../business/availability.md)
- [Keamanan dan Akses](../../security/access-control.md)
- [ADR-005 Foto Properti/Kamar](../../decisions/ADR-005-property-photo-gallery.md)
- [Strategi Kualitas](../../quality/testing.md)
- [Roadmap](../roadmap.md)

## 20. Approval gate

Eksekusi **selesai untuk S01–S07**. Seluruh acceptance criteria UI-01..UI-16 dan AC-S07 terpenuhi; laporan akhir tersedia di [docs/reports/ui-ux-redesign-final-report.md](../../reports/ui-ux-redesign-final-report.md). Langkah berikutnya memerlukan keputusan pengguna:

1. Tinjau laporan akhir dan diff redesign.
2. Tentukan cakupan commit/PR; jangan mencampur migrasi produksi atau deployment.
3. Migrasi produksi, deployment, dan merge PR tetap memerlukan persetujuan eksplisit.
