# LOG — Catatan Perubahan KostKita

Catatan kronologis perubahan codebase. Entri terbaru di atas. Setiap entri memuat tanggal (Asia/Jakarta), jenis perubahan, ringkasan yang dapat diverifikasi, dan tautan ke dokumen atau PR terkait. Log ini tidak menggantikan dokumen pemilik aturan; untuk aturan produk gunakan [docs/README.md](docs/README.md).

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
