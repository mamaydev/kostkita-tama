# Laporan Akhir Redesign UI/UX Publik KostKita

> **Snapshot 8 Desember 2026:** laporan ini mencatat hasil eksekusi dan verifikasi pada tanggal tersebut. Perlakukan sebagai bukti sprint, bukan jaminan status deployment. Tidak ada migrasi produksi, deployment, atau merge PR yang dilakukan.

Status: **S01–S07 selesai dan terverifikasi secara lokal; perubahan belum di-commit.**
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../plan/ui-ux-redesign/implementation-plan.md).
Bukti sprint terakhir: [UIUX-S07](../plan/ui-ux-redesign/sprints/UIUX-S07-integration-audit.md).

## 1. Ringkasan

Redesign memakai 10 gambar referensi di [docs/ux/ui-desain/](../ux/ui-desain/) dan [prompt v1](../prompt/v1.md). Cakupan publik: layout, beranda katalog, state pencarian, detail kost, menu mobile, `/homepage` minimal, dan polish upload foto owner. Area owner/platform tidak di-rebrand; tema, aturan bisnis, availability, harga, WhatsApp, media, dan tenant isolation tidak berubah.

Keputusan produk yang disetujui:

- `/` tetap satu route dengan dua state visual: beranda katalog dan hasil pencarian.
- Beranda memakai grid 4/3/2/1 kolom; hasil pencarian maksimum 2 kolom; 8 kartu per halaman.
- Kartu menampilkan harga minimum berlabel “Mulai dari”; detail menampilkan “Rentang harga” bila ada beberapa harga.
- Deskripsi properti memakai copy statis netral; tidak ada field atau migrasi baru.
- Tombol oranye memakai teks navy `#0D2B45` demi kontras; putih tidak dipakai untuk teks kecil di atas oranye/biru.
- Pagination mempertahankan query dan kembali ke `#hasil`; bukan ke hero.
- Menu mobile memakai panel `<dialog>` dengan focus trap, Escape, dan pemulihan fokus.
- Upload memakai preview, validasi klien, progress, error per file, dan dialog konfirmasi hapus native.

## 2. Perubahan per area

### Design system dan layout

- Token publik di `resources/css/app.css`: biru `#5DBBF0`, krem `#FFEFD2`, oranye `#FF671A`, navy `#0D2B45`, blue-gray `#4F6D82`, plus `brand-input` untuk border non-teks yang lolos 3:1.
- `PublicLayout.svelte` menangani header/footer publik, skip link 44×44, `main tabindex="-1"`, focus ring navy + offset putih, dan penguncian tema terang selama halaman publik aktif. Tema owner dipulihkan saat unmount.
- `MobileMenu.svelte` memakai `<dialog aria-modal="true">`, focus trap, Escape, scroll lock, dan mengembalikan fokus ke pemicu.
- `prefers-reduced-motion` mematikan scroll halus dan transisi non-esensial.

### Beranda dan katalog

- `Catalog.svelte` memisahkan state beranda dan pencarian. Beranda mempertahankan hero, trust, dan CTA; state pencarian memakai band biru muda, judul “Kost yang pas di kantong.”, subtitle dinamis, `SearchForm`, `BudgetFilter`, grid maksimum 2 kolom, serta empty/error/loading state.
- `PropertyCard.svelte` menampilkan sampul/placeholder, nama, alamat, jumlah kamar tersedia, dan “Mulai dari”.
- `PropertyController` memakai `PER_PAGE = 8`, `fragment('hasil')`, dan `Inertia::preserveFragment()`; filter dan availability tetap di backend.
- `PublicPagination.svelte` memakai `aria-current="page"`, label “Halaman …”, dan target 44×44.

### Detail kost

- `Property.svelte` memakai band biru muda, breadcrumb, galeri + pill “N foto properti”, panel informasi transparan, trust box krem, deskripsi statis netral, `RoomRow`, dan callout pengingat.
- Harga properti menampilkan rentang bila kamar tersedia punya beberapa harga; jika tidak, “Mulai dari”.
- WhatsApp properti dan kamar memakai nomor tenant yang sudah dinormalisasi; state tanpa nomor menjelaskan bahwa kontak belum tersedia.
- Room row menampilkan foto/placeholder, kode/tipe, harga, fasilitas, dan CTA “Melalui WhatsApp pemilik”.

### `/homepage`

- `Welcome.svelte` memakai `PublicLayout` dan token publik, tetapi seluruh section lama (`#fitur`, `#alur`, `#keamanan`), CTA, dan tautan login/daftar/dasbor dipertahankan.
- Tautan “Kenal KostKita untuk pemilik” di footer publik menuju `/homepage`.

### Upload foto

- `PhotoManager.svelte` menambahkan preview via object URL (dibersihkan saat batal/sukses), validasi tipe/ukuran/slot, badge “Perlu diperbaiki”, progress, error per file, dan state batas.
- Dropzone mendukung klik, Enter/Space, dan drag/drop. Modal hapus memakai `<dialog>` native dengan Escape, Batal, dan fokus awal “Batal”.
- Backend, route, skema, policy, dan props halaman pemanggil tidak berubah.

## 3. Bukti regresi S07

Regresi memakai database dev dengan data uji sementara yang kemudian dibersihkan. Chrome dijalankan lewat CDP pada 1440 dan 390 px; Safari 27.2 diuji visual pada 1440/390 dengan foto non-UI, dan WebKit 26 (Playwright) mengukur layout 390–1440.

| Area                       | Hasil                                                                                                                                                                                                                                   |
| -------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Beranda + pagination       | 9 properti uji: halaman 1 = 8 kartu, halaman 2 = 1 kartu; grid 4 kolom di 1440 dan 1 kolom di 390. Klik halaman 2 → `/?page=2#hasil`; back → 8 kartu; forward → 1 kartu.                                                                |
| Pencarian                  | `?q=Kost` = 8+1 kartu, maksimum 2 kolom di 1440 dan 1 kolom di 390; query dipertahankan di halaman 2; subtitle dan empty state benar.                                                                                                   |
| Filter                     | `Rp 1–2 jt` → `?min_price=1000000&max_price=2000000#hasil`, 8 kartu, filter aktif. Kombinasi query + halaman + filter tetap memakai state pencarian.                                                                                    |
| Empty/error                | `?q=zzzz-tidak-ada` menampilkan empty state dan reset ke `/`. `max < min` via URL menampilkan alert “Harga maksimum harus lebih besar atau sama dengan harga minimum.”.                                                                 |
| Detail lengkap             | Properti 1: 3 foto JPG/PNG/WEBP, pill “3 foto properti”, rentang Rp 1.500.000–Rp 3.500.000, 5 kamar, fasilitas WiFi/AC/kamar mandi dalam, foto kamar, dan tautan `wa.me`. Tanpa gambar rusak, overflow, atau console error di 1440/390. |
| Detail tanpa foto/WhatsApp | Properti 2: placeholder “Foto properti belum tersedia” dan “Mulai dari”. Properti 3: “Nomor WhatsApp belum tersedia”, CTA WhatsApp tidak dirender.                                                                                      |
| Media                      | `GET /media/photos/37` = 200 `image/jpeg`, `Cache-Control: public, max-age=31536000, immutable`; ID tidak dikenal = 404. Test arsip/suspended/kamar arsip/file hilang + ID tidak dikenal lulus (2 test, 7 assertion).                   |
| `/homepage`                | Section `#fitur`, `#alur`, `#keamanan`, header/footer publik, skip link, dan tautan owner tampil di 1440/390; anchor “Tentang Kami” menggulir ke `#tentang`; menu mobile menutup saat anchor dipilih.                                   |
| Tema                       | Owner gelap → publik dipaksa terang → kembali owner gelap. Tidak ada kebocoran tema ke area owner.                                                                                                                                      |
| Owner pages                | `/owner`, `/owner/properties`, `/owner/properties/1`, `/owner/rooms/4` tanpa skip link/menu publik, tanpa overflow/console error; upload properti 1 = 3 foto/sisa 1 slot, kamar 4 = 2 foto/sisa 1 slot.                                 |
| Upload end-to-end          | Properti 2: 0 → 3 foto (progress 13%, tombol nonaktif), ganti sampul (1 sampul), dialog Escape/Batal/hapus (3 → 2), tambah 2 → 4, state batas tanpa input. Kamar 5: upload WEBP → 1 foto. `/kost/2` menampilkan 4 foto + WA.            |
| Validasi upload            | 5 file untuk 4 slot: 4 siap + 1 “Perlu diperbaiki”, tanpa POST; “Bersihkan pilihan” mencabut 5 object URL. PDF dan >5 MB ditolak dengan pesan jelas, tombol nonaktif, tanpa POST. Enter/Space memicu picker; drag/drop PNG valid.       |
| Data bersih                | Baseline akhir: 3 properti, 20 kamar, 0 foto, 0 fasilitas, tanpa WhatsApp; `storage/app/public` hanya `.gitignore`.                                                                                                                     |

## 4. Audit diff

- Tidak ada perubahan `database/migrations`, `routes/`, `composer.json`, `composer.lock`, `package.json`, atau `package-lock.json`.
- Tidak ada import komponen owner/platform di komponen publik atau sebaliknya.
- Tidak ada teks mockup, data karangan, atau penanda uji (`Kost Uji`, `s04-`…`s07-`, `TODO`, `FIXME`) di sumber.
- File berubah: controller katalog, komponen/layout/halaman publik, `Welcome.svelte`, test katalog, token CSS, `app.ts`, `PhotoManager`, serta dokumen. File baru: komponen publik, helper `public-ui.ts`, tipe `catalog.ts`, dokumen plan/prompt/referensi desain.

## 5. Gate akhir

| Pemeriksaan           | Hasil                                              |
| --------------------- | -------------------------------------------------- |
| `composer test`       | 188 test / 1540 assertion; Pint dan PHPStan lulus. |
| `npm run check`       | 80 file format; 128 file lint tanpa warning/error. |
| `npm run types:check` | 0 error / 0 warning.                               |
| `npm run build`       | Lulus.                                             |
| Tautan Markdown       | 57 file Markdown; semua tautan relatif resolve.    |
| `git diff --check`    | Bersih.                                            |

## 6. Penyimpangan yang disengaja

1. **Teks navy pada tombol oranye.** Mockup memakai putih, tetapi putih di atas `#FF671A` tidak lolos AA untuk teks kecil; navy `#0D2B45` mencapai 4,98:1.
2. **Deskripsi properti statis.** Tidak ada field deskripsi properti; copy netral dipakai agar tidak mengarang fasilitas/lokasi.
3. **Kompromi input harga.** Form tetap memakai input angka native dengan validasi backend; tidak ada dependency baru untuk stepper/masker.
4. **Initial-load error.** Error saat initial load masih memakai halaman Laravel bawaan; state error client-side ditangani untuk kunjungan Inertia.
5. **Hero mobile tidak dirender.** Mobile memakai placeholder rasio tetap agar tidak mengunduh gambar yang tidak terlihat; hero tetap ada di desktop.
6. **Galeri Safari.** “Defect” awal terbukti artefak foto uji berupa screenshot halaman itu sendiri; setelah foto diganti, layout Safari 1440/390 normal. Tidak ada perubahan kode untuk kasus ini.

## 7. Remaining issues dan follow-up

- **Migrasi produksi belum dijalankan:** `add_whatsapp_number_to_tenants_table` dan `create_photos_table` menunggu persetujuan terpisah. Database dev sudah memiliki kolom/tabel tersebut; produksi belum.
- **PR bertumpuk:** PR #11 masih stacked di atas `feat/public-kost-catalog`; PR #10 belum merge. Jangan mencampur migrasi/deploy dengan PR redesign.
- **Thumbnail responsif:** galeri belum memakai `srcset`; ukuran saat ini memadai, tetapi dapat dioptimalkan bila volume foto bertambah.
- **Error page publik:** halaman 404/500 masih memakai tampilan Laravel; halaman error khusus dapat ditambahkan bila disetujui.
- **Safari automation:** “Allow remote automation” belum aktif; pengukuran Safari memakai screenshot manual + WebKit 26. Ini batasan lingkungan pengujian.

## 8. Pernyataan penutup

Tidak ada migrasi database, deployment produksi, atau merge PR yang dilakukan pada sprint ini. Semua perubahan berada di working tree dan menunggu keputusan pengguna untuk commit/PR. Migrasi produksi, deployment, dan merge tetap memerlukan persetujuan eksplisit.
