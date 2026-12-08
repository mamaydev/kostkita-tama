# LOG — Catatan Perubahan KostKita

Catatan kronologis perubahan codebase. Entri terbaru di atas. Setiap entri memuat tanggal (Asia/Jakarta), jenis perubahan, ringkasan yang dapat diverifikasi, dan tautan ke dokumen atau PR terkait. Log ini tidak menggantikan dokumen pemilik aturan; untuk aturan produk gunakan [docs/README.md](docs/README.md).

## 2026-12-08 — feat: integrasi, regresi, dan audit akhir redesign publik (UIUX-S07)

- Menutup redesign S01–S06 dengan regresi end-to-end pada database uji sementara: beranda 8+1 kartu (grid 4/1 kolom), pencarian 8+1 kartu (maksimum 2 kolom), pagination `/?page=2#hasil`, back/forward, filter `min_price`/`max_price`, empty state, dan validasi range.
- Detail properti diuji dengan 3 foto JPG/PNG/WEBP, rentang harga, 5 kamar, fasilitas, foto kamar, dan WhatsApp `wa.me`; state tanpa foto dan tanpa nomor juga benar. Media mengembalikan 200 dengan cache immutable, ID tidak dikenal 404, dan test arsip/suspended/kamar arsip/file hilang lulus.
- `/homepage` tetap memuat section `#fitur`/`#alur`/`#keamanan`, header/footer publik, skip link, anchor “Tentang Kami”, dan tautan owner; menu mobile menutup saat anchor dipilih. Tema publik memaksa terang lalu memulihkan tema gelap owner saat unmount.
- Halaman owner `/owner`, `/owner/properties`, `/owner/properties/1`, dan `/owner/rooms/4` tidak berubah tema/perilaku dan tidak memakai elemen layout publik.
- Upload end-to-end properti 2 dan kamar 5: preview, progress 13%, tombol “Mengunggah…”, 3 format, ganti sampul, dialog Escape/Batal/hapus, batas 4/3, dan tampilan publik. Validasi 5 file/4 slot, PDF, >5 MB, Enter/Space, dan drag/drop lulus tanpa POST untuk file invalid.
- Audit diff: tidak ada perubahan migrasi, route, skema, `composer.json/lock`, atau `package.json/lock`; tidak ada import silang owner/public; tidak ada teks mockup/data karangan. Data uji dibersihkan ke baseline 3 properti/20 kamar/0 foto/0 fasilitas/tanpa WhatsApp.
- Memperbarui [requirements](docs/ux/requirements.md) (satu route dua state, 8 per halaman, harga minimum/rentang, menu panel, upload UX), [quality testing](docs/quality/testing.md), [plan induk](docs/plan/ui-ux-redesign/implementation-plan.md), [UIUX-S07](docs/plan/ui-ux-redesign/sprints/UIUX-S07-integration-audit.md), [docs/README.md](docs/README.md), dan [laporan akhir](docs/reports/ui-ux-redesign-final-report.md).
- Gate: `composer test` 188 test/1540 assertion, `npm run check` 80 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus, tautan Markdown 57 file resolve, `git diff --check` bersih.
- Tidak ada migrasi database, deployment, atau merge PR pada sprint ini. Migrasi produksi `add_whatsapp_number_to_tenants_table`/`create_photos_table` dan status PR #10/#11 tetap menunggu keputusan pengguna.

## 2026-12-08 — feat: hardening responsif dan aksesibilitas publik (UIUX-S06)

- Memperbaiki `PublicLayout.svelte`: skip link 44×44 dan fokus `#main`, focus ring navy + offset putih, kontras hover aksi header, dan target breadcrumb 44 px. `main` memakai `tabindex="-1"` agar skip link memindahkan fokus.
- `Catalog.svelte`: hero gambar hanya dirender desktop (mobile memakai placeholder rasio 4/3), kartu pertama pencarian `eager`/`high`, kartu lain `lazy`, focus ring pada hero/CTA, dan teks kontras navy/slate. `Property.svelte`: gambar utama `eager`/`high`, thumbnail `lazy` dengan alt unik, caption dinamis, breadcrumb 44 px, dan focus ring.
- `MobileMenu.svelte` menambahkan focus trap Tab eksplisit; `SearchForm.svelte` memakai `role="search"`, error `role="alert"`, `aria-invalid`/`aria-describedby`; `BudgetFilter`/`PublicPagination` memakai border `brand-input` dan `aria-current`; `RoomRow` memakai focus ring; `PhotoManager` memakai `aria-disabled`/`aria-valuetext` dan guard dropzone saat upload.
- `app.css` menambahkan `prefers-reduced-motion`: scroll otomatis dan transisi 0,01 ms; hover gambar memakai `motion-reduce:transform-none`.
- Audit Chrome CDP 390/768/1024/1440: tanpa overflow; beranda 1/2/3/4 kolom; pencarian 1/2/2/2; navigasi desktop mulai 1024; detail room row vertikal di 390 dan horizontal di 768+. Keyboard: skip link pertama, menu trap/Escape/restore, error range `role="alert"` + fokus. Kontras: pasangan gagal (`deep`/putih 4,02; `deep`/krem 3,55; `navy/70–75`/biru 3,67–4,07; `slate/70`/putih 2,96; putih/`deep` 4,02; `line`/putih 1,31) diganti navy/slate/putih-navy/`brand-input`; pasangan final lulus AA.
- Target sentuh 44 px; pagination 8 kartu halaman 1 dan 1 kartu halaman 2 dengan query + `#hasil`, `aria-current`, dan tautan 44 px. Gambar: detail LCP 68 ms/88 ms dan CLS 0; beranda LCP 440 ms desktop/64 ms mobile dan CLS 0; hero mobile tidak diunduh. Reduced motion terukur `1e-05s` vs normal 0,2 s.
- Safari 27.2 visual 1440/390 dengan foto non-UI normal; “galeri kolaps/overlap” adalah artefak foto uji yang berupa screenshot halaman, bukan defect layout. WebKit 26 mengukur layout yang sama pada 390–1440 px. Safari remote automation belum aktif sehingga pengukuran DOM Safari tidak diotomasi.
- Gate: `composer test` 188 test/1540 assertion, `npm run check` 79 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus, tautan Markdown 56 file resolve, `git diff --check` bersih. Data uji dibersihkan: 3 properti/20 kamar/0 foto/0 fasilitas, tanpa WhatsApp; file uji dihapus.
- Menyelaraskan [design brief](docs/ux/design-brief.md) (target 44 px, focus ring, kontras, reduced motion) dan status [docs/README.md](docs/README.md) agar aturan aksesibilitas punya satu rumah.
- Progress: [UIUX-S06](docs/plan/ui-ux-redesign/sprints/UIUX-S06-responsive-accessibility.md).

## 2026-12-08 — feat: polish UX upload foto owner (UIUX-S05)

- Menulis ulang `resources/js/components/PhotoManager.svelte`: state pemilihan file, validasi klien tipe/ukuran/sisa slot, preview dengan pembersihan object URL, progress upload, error per file, dan modal hapus `<dialog>` native. Backend, route, skema, policy, dan props halaman pemanggil tidak berubah.
- Dropzone mendukung klik, Enter/Space, dan drag/drop; input multiple menerima JPG/PNG/WEBP maksimal 5 MB. File invalid tetap tampil dengan badge “Perlu diperbaiki” dan tidak dikirim.
- Upload memakai `router.post` + `FormData(photos[])` dengan `forceFormData`, `preserveScroll`, dan progress bar; tombol “Mengunggah…” dinonaktifkan selama proses. Error validasi `photos.N` dipetakan ke file yang sesuai; error jaringan/HTTP tampil sebagai pesan umum.
- Modal hapus memakai `<dialog>`: fokus awal “Batal”, Escape menutup dan mengembalikan fokus, “Batal” tidak menghapus, “Hapus” mempertahankan promosi sampul otomatis.
- Verifikasi CDP 1440/390 px: batas slot (4 properti/3 kamar), tipe/ukuran invalid tanpa request, keyboard dan drag/drop, progres upload 3 file, error dimensi 6001 px per file, aksi sampul, hapus sampul + promosi, batas tercapai, serta state arsip properti dan kamar. Tidak ada overflow atau error console.
- Gate: `composer test` 188 test/1540 assertion (termasuk 14 test foto), `npm run check` 79 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus. Data uji dibersihkan; database kembali ke 3 properti/20 kamar/0 foto dan file unggahan uji dihapus.
- Progress: [UIUX-S05](docs/plan/ui-ux-redesign/sprints/UIUX-S05-upload-polish.md).

## 2026-12-08 — feat: state pencarian dan detail kost publik (UIUX-S04)

- Merombak `resources/js/pages/Public/Catalog.svelte`: state pencarian dipisahkan lewat `hasCatalogFilters`, memakai band biru muda, judul “Kost yang pas di kantong.”, subtitle dinamis, `SearchForm`, `BudgetFilter`, grid maksimum 2 kolom, catatan ketersediaan, dan empty state dengan “Reset filter”. Section trust dan CTA hanya tampil di beranda.
- Submit pencarian memakai `router.get('/', params, { preserveState, preserveScroll })`; skeleton `aria-busy`, error state “Pilihan kost belum bisa dimuat.” dengan “Coba lagi”, dan form native GET tetap menjadi fallback.
- Merombak `resources/js/pages/Public/Property.svelte`: band biru muda, breadcrumb, galeri dengan pill “N foto properti”, placeholder krem tanpa foto, panel info transparan, rentang harga, trust box krem, deskripsi statis netral, `RoomRow`, dan callout tiga pengingat.
- Menambah `CatalogState.svelte` (empty/error) dan `RoomRow.svelte` (foto, nama/tipe, kode, fasilitas, harga, CTA “Tanya kamar {kode}”). Pesan WhatsApp properti dan kamar tetap sama seperti sebelumnya; tanpa nomor, CTA tidak dirender dan diganti penjelasan.
- `SearchForm` memperjelas pesan validasi harga maksimum dan menampilkan harga minimum sebagai hint.
- Verifikasi CDP 1440/390 px: pencarian `q`, filter budget, empty state, validasi tanpa request, skeleton dengan latensi, error offline + retry, pagination berfilter dengan `#hasil`, detail dengan/tanpa foto, WhatsApp, fasilitas, dan tanpa kamar. Tidak ada overflow atau error console.
- Gate: `composer test` 188 test/1540 assertion, `npm run check` 79 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus. Tidak ada perubahan route, payload, availability, harga, media, atau tenant isolation. Data uji sementara sudah dihapus.
- Progress: [UIUX-S04](docs/plan/ui-ux-redesign/sprints/UIUX-S04-search-detail.md).

## 2026-12-08 — feat: beranda katalog dan `/homepage` publik (UIUX-S03)

- Merombak `resources/js/pages/Public/Catalog.svelte` menjadi beranda: hero biru dengan foto properti pertama atau placeholder, tiga trust chip, `SearchForm` di anchor `#cari-kost`, `BudgetFilter`, grid kartu 1/2/3/4 kolom, `PublicPagination`, section trust, dan CTA navy dengan tombol oranye bertulisan navy.
- `PropertyController` memakai `PER_PAGE = 8`, `fragment('hasil')`, dan `Inertia::preserveFragment()` agar pagination/filter kembali ke bagian hasil meski Symfony menormalkan urutan query. Test baru mengunci 8 kartu halaman 1, 1 kartu halaman 2, URL `?page=2#hasil`, dan flag `preserveFragment` (total 188 test/1540 assertion).
- Memperbaiki key `{#each}` di `PublicPagination` yang duplikat karena tautan “Berikutnya” dan nomor halaman memakai URL sama; key kini memakai `kind`, URL/label, dan indeks.
- Menyelaraskan `/homepage`: header/footer lokal dan `<main>` kedua dihapus, konten tetap, dan `app.ts` mengarahkan `Welcome` ke `PublicLayout`. `PublicLayout` mengunci tema publik ke terang dan memulihkan tema sebelumnya saat unmount agar konten berbasis token tidak tampil gelap.
- Verifikasi CDP 390/768/1024/1440 px: grid 1/2/3/4 kolom, tanpa overflow, pagination kembali ke `#hasil`, dan `/homepage` memiliki satu header/main/footer dengan section `#fitur`, `#alur`, `#keamanan` utuh. Data uji pagination sementara sudah dihapus.
- Gate: `composer test` 188 test/1539 assertion, `npm run check` 79 file format/126 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus.
- Tidak ada route baru, perubahan skema, atau perubahan availability/harga/WhatsApp. Progress: [UIUX-S03](docs/plan/ui-ux-redesign/sprints/UIUX-S03-homepage-catalog.md).

## 2026-12-08 — feat: layout publik, menu mobile, dan footer (UIUX-S02)

- Menyusun ulang `PublicLayout.svelte`: header putih sticky dengan tinggi konten 80 px, logo tanpa titik oranye, navigasi tengah, urutan aksi “Untuk pemilik” → Login → Daftar, dan tautan dashboard untuk pengguna login.
- Menambahkan `resources/js/components/public/MobileMenu.svelte` sebagai panel penuh berbasis `<dialog>` native dengan `aria-modal`, fokus awal ke tombol Tutup, focus trap, Escape, scroll lock, pengembalian fokus, dan penutupan saat rute berubah. Menu memakai item biru solid untuk state aktif dan tint biru muda untuk item lain.
- Mengganti footer menjadi tiga kolom: identitas + tagline, Jelajahi, dan Punya properti kost. Hover memakai navy, seluruh tautan memiliki target minimum 44 px, dan tidak ada tautan/data karangan.
- Menyelaraskan skip link ke `<main id="main">` dan memastikan hanya ada satu `<main>` di layout.
- Verifikasi CDP pada 390, 768, 1024, dan 1440 px: tanpa overflow horizontal, pergantian nav pada 1024 px, footer 1/2/3 kolom, panel menu 390×640/844, focus trap, Escape, pemulihan scroll, dan pengembalian fokus ke hamburger. State pencarian `/?q=kost` menandai “Cari Kost” aktif.
- Verifikasi: `npm run check` (79 file format, 126 file lint), `npm run types:check` (0 error/0 warning), `npm run build` lulus, dan `composer test` 187 test/1505 assertion lulus.
- Tidak ada perubahan route, backend, skema, dependency, atau tema owner/platform. Branch pengguna login dipertahankan; sesi login tidak dibuat karena alur masuk memakai tautan email. Progress: [UIUX-S02](docs/plan/ui-ux-redesign/sprints/UIUX-S02-layout-navigation.md).

## 2026-12-08 — feat: fondasi design system publik (UIUX-S01)

- Menambahkan token publik di `resources/css/app.css`: `brand-line`, `brand-input`, `brand-sky`, `brand-focus`, `brand-orange-hover`, dan `brand-danger`. Token lama tidak diubah.
- Menambahkan tipe katalog bersama di `resources/js/types/catalog.ts` dan helper publik di `resources/js/lib/public-ui.ts` (class tombol/input/card/focus, preset budget, helper URL).
- Menambahkan primitif publik: `PropertyCard`, `SearchForm`, `BudgetFilter`, dan `PublicPagination` di `resources/js/components/public/`. Semua tautan internal memakai `Link` Inertia.
- `SearchForm` memakai fallback `method="get"`, validasi `max_price < min_price`, label/error aksesibel, dan input harga string yang aman untuk fallback native.
- Kontras terverifikasi: navy/oranye 4.98:1, navy/oranye hover 5.59:1, slate/krem 4.82:1, focus/putih 4.02:1, batas input/putih 3.06:1, error/putih 6.47:1.
- Verifikasi: `npm run check` (79 file format, 125 file lint), `npm run types:check` (0 error/0 warning), dan `npm run build` lulus. Tidak ada dependency baru, perubahan backend, atau perubahan tema owner/platform.
- Komponen belum diintegrasikan ke halaman; integrasi dilakukan di S02–S04. Progress: [UIUX-S01](docs/plan/ui-ux-redesign/sprints/UIUX-S01-design-system.md).

## 2026-12-08 — docs: rencana implementasi dan sprint redesign UI/UX publik

- Menambahkan [Rencana Implementasi Redesign UI/UX Publik](docs/plan/ui-ux-redesign/implementation-plan.md) sebagai SSOT pelaksanaan redesign publik, berisi keputusan yang disetujui, scope, requirement, design system, risiko, acceptance criteria, dan approval gate.
- Menambahkan tujuh sprint di [docs/plan/ui-ux-redesign/sprints/](docs/plan/ui-ux-redesign/sprints/): design system (S01), layout/navigasi (S02), beranda dan `/homepage` (S03), pencarian/detail (S04), polish upload (S05), responsive/aksesibilitas (S06), serta integrasi/audit akhir (S07).
- Menegaskan batas: owner/platform tidak di-rebrand, tidak ada migrasi/skema baru, deskripsi properti memakai copy statis, harga kartu memakai minimum, dan teks tombol oranye memakai navy demi kontras WCAG.
- Menyelaraskan [CATALOG-04](docs/quality/testing.md) dan [design brief](docs/ux/design-brief.md) ke keputusan harga minimum di kartu; halaman detail tetap menampilkan rentang harga kamar.
- Menautkan plan dari [indeks dokumentasi](docs/README.md).
- Verifikasi: seluruh tautan Markdown relatif resolve; `git diff --check` bersih.
- Tidak ada perubahan source code, database, deployment, atau merge PR; eksekusi menunggu persetujuan eksplisit.

## 2026-12-08 — docs: brief desain dan inventaris fitur untuk agen desain

- Menambahkan [Brief Desain](docs/ux/design-brief.md) yang memetakan peran, peta informasi, inventaris layar, status, pola lintas layar, alur prototipe, non-goals, dan deliverables untuk agen desain, beserta gambar referensi visual `docs/ux/KostKita.png`.
- Brief menegaskan fitur yang tidak boleh dikarang (rating, tipe/gender kost, booking online, chat internal, peta, akun penyewa) dan membedakan palet publik dari tema owner/platform.
- Menautkan brief dari [indeks dokumentasi](docs/README.md) dan [Kebutuhan Antarmuka](docs/ux/requirements.md) sebagai dokumen turunan, bukan sumber aturan bisnis.
- Verifikasi: semua tautan Markdown relatif resolve; `git diff --check` bersih.
- Tidak ada perubahan perilaku aplikasi.

## 2026-12-08 — style: identitas visual publik biru, krem, dan oranye

- Mengganti tampilan katalog `/`, detail `/kost/{id}`, dan layout publik dengan palet biru `#5DBBF0` (dominan), krem `#FFEFD2` (section/card pendukung), dan oranye `#FF671A` (CTA/badge/aksen).
- Header publik putih dengan aksen biru, tombol Login outline biru, dan tombol Daftar oranye; footer krem. Tema dasbor pemilik tidak berubah.
- Hero katalog memakai foto sampul properti pertama pada halaman hasil dan placeholder bila belum ada foto; kartu menampilkan ketersediaan, alamat, serta harga mulai.
- Shortcut budget hanya memakai filter `min_price`/`max_price` yang sudah didukung backend; tidak ada kategori tipe atau gender kost yang dikarang.
- Detail properti memakai galeri properti, panel WhatsApp, dan kartu kamar dengan tautan tanya kamar; empty state dan fallback kontak tetap tersedia.
- Memperbarui [Kebutuhan Antarmuka](docs/ux/requirements.md) dengan aturan palet dan perilaku katalog publik.
- Verifikasi: `composer test` (187 test / 1505 assertion, Pint, PHPStan), `npm run check` (67 file format, 119 file lint), `npm run types:check` (0 error/0 warning), `npm run build`, serta uji manual filter `q`, `min_price`, `max_price`, tautan WhatsApp, dan layout 390 px/1440 px.
- Migrasi produksi dan deployment tetap menunggu persetujuan eksplisit.

## 2026-12-08 — feat: foto properti/kamar dan konversi WebP

- Menambahkan tabel `photos` dengan tepat satu parent properti/kamar, composite FK tenant, dan partial unique index satu sampul per parent.
- Pemilik dapat mengunggah maksimal 4 foto per properti dan 3 per kamar, memilih sampul, dan menghapus foto; foto pertama menjadi sampul awal dan penghapusan sampul mempromosikan foto berikutnya.
- Semua foto dikonversi sinkron ke WebP terkompresi (GD, orientasi EXIF JPEG, sisi terpanjang maksimal 1600 px, kualitas 80); input JPG/PNG/WEBP maksimal 5 MB dan dimensi maksimal 6000 × 6000.
- Bukti deposit berupa gambar juga dikonversi ke WebP; PDF dan batas 10 MB tidak berubah.
- Foto publik disajikan melalui `GET /media/photos/{photo}` dengan cache immutable dan 404 untuk properti/kamar arsip, pemilik nonaktif, atau file hilang; tidak ada perubahan Compose, nginx, atau symlink storage.
- UI katalog memakai foto sampul; detail menampilkan galeri properti dan foto kamar; halaman properti/kamar memiliki pengelola foto.
- Dokumen: [ADR-005](docs/decisions/ADR-005-property-photo-gallery.md), [Kebutuhan UI](docs/ux/requirements.md), [Skema Relasional](docs/data/relational-schema.md), [Keamanan dan Akses](docs/security/access-control.md), [Strategi Kualitas](docs/quality/testing.md).
- Verifikasi: PHPUnit 187 test / 1505 assertion, Pint, PHPStan level 7, svelte-check, `npm run check`, `npm run build`, CI policy tests, 274 tautan Markdown relatif, dan `git diff --check`.
- Migrasi `2026_12_08_000001_create_photos_table.php` belum dijalankan di produksi; deployment menunggu persetujuan eksplisit.

## 2026-12-08 — feat: katalog kost publik dan kontak WhatsApp pemilik

- `/` sekarang menampilkan katalog properti aktif dengan kamar tersedia hari ini; halaman pemilik sebelumnya tersedia di `/homepage`.
- Detail `/kost/{id}` menampilkan kamar tersedia, harga efektif bulanan, fasilitas, deskripsi, dan CTA WhatsApp.
- Menambahkan pencarian nama/alamat, filter harga minimum/maksimum, dan pagination.
- Menambahkan `tenants.whatsapp_number` nullable dan field pengaturan profil pemilik; nomor dinormalisasi ke format `62` sebelum dipakai pada `wa.me`.
- Properti arsip, properti milik akun nonaktif, dan properti tanpa kamar tersedia tidak tampil di katalog.
- Verifikasi: 162 test / 1314 assertion, Pint, PHPStan level 7, svelte-check, dan `npm run check`.
- Migrasi produksi belum dijalankan; deployment memerlukan persetujuan dan langkah migrasi terpisah.

## 2026-12-07 — docs: pusatkan dokumentasi proyek di docs/

- Memindahkan tujuh dokumen operasional dari root ke `docs/audit/`, `docs/reports/`, dan `docs/plan/`.
- Menambahkan `AGENTS.md` sebagai entry point agent dan `LOG.md` sebagai catatan perubahan.
- Memperbarui [docs/README.md](docs/README.md) dengan peta direktori dan indeks audit/laporan/rencana.
- Memperbarui tautan relatif di dokumen yang terdampak.
- Menyelaraskan dokumentasi autentikasi dengan alur JWT + email challenge yang sudah ada di `main`.
- Tidak ada perubahan perilaku aplikasi.
- Verifikasi: semua tautan Markdown relatif resolve; `git diff --check` bersih.

## 2026-12-07 — auth: login JWT dengan email challenge (PR #8)

- Access token JWT berlaku 8 jam dan refresh token 12 jam sliding; login diverifikasi melalui challenge email sekali pakai yang terikat pada perangkat.
- Logout, reset kata sandi, perubahan kata sandi, dan penangguhan owner mencabut seluruh sesi.
- Verifikasi email menerbitkan JWT langsung, tetapi tidak untuk akun yang ditangguhkan.
- Verifikasi: PHPUnit 146 test / 1120 assertion, Pint, PHPStan level 7, svelte-check, dan `npm run check`.
- Dokumen: [Keamanan dan Akses](docs/security/access-control.md).
