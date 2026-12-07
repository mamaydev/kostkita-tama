# LOG — Catatan Perubahan KostKita

Catatan kronologis perubahan codebase. Entri terbaru di atas. Setiap entri memuat tanggal (Asia/Jakarta), jenis perubahan, ringkasan yang dapat diverifikasi, dan tautan ke dokumen atau PR terkait. Log ini tidak menggantikan dokumen pemilik aturan; untuk aturan produk gunakan [docs/README.md](docs/README.md).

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
