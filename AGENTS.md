# AGENTS.md — Entry Point Agent KostKita

Dokumen ini adalah titik masuk untuk setiap agent yang bekerja pada repository ini. Baca bagian ini sebelum membaca dokumen lain atau mengubah kode.

## Langkah awal

1. Baca [docs/README.md](docs/README.md). Dokumen itu adalah indeks SSOT produk dan aplikasi: aturan bisnis, arsitektur, data, keamanan, UX, kualitas, dan rencana. Selesai bila Anda tahu dokumen mana yang memiliki area yang akan diubah.
2. Baca dokumen pemilik area tersebut dan [docs/decisions/open-questions.md](docs/decisions/open-questions.md) bila perubahan menyentuh uang, ketersediaan kamar, masa sewa, akses, autentikasi, atau deployment. Selesai bila aturan dan keputusan terbuka yang membatasi perubahan sudah teridentifikasi.
3. Periksa [LOG.md](LOG.md) untuk perubahan terakhir yang mungkin sudah mencakup atau bertentangan dengan tugas. Selesai bila entri terbaru sudah ditinjau.
4. Implementasikan perubahan terkecil yang konsisten dengan dokumen pemilik area.
5. Perbarui dokumen pemilik area bila perilaku berubah, lalu tambahkan entri di [LOG.md](LOG.md). Selesai bila kode, dokumen, dan log saling sesuai.
6. Jalankan gerbang verifikasi di bawah. Selesai bila semua lulus atau kegagalan dilaporkan dengan bukti.

## Peta dokumentasi

| Path                                                                                                                 | Isi                                                        |
| -------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------- |
| `docs/README.md`                                                                                                     | Indeks SSOT dan urutan baca                                |
| `docs/product/`, `docs/architecture/`, `docs/data/`, `docs/security/`, `docs/ux/`, `docs/business/`, `docs/quality/` | Aturan produk dan aplikasi                                 |
| `docs/plan/`                                                                                                         | Roadmap, rencana fase, remediasi, dan rollback             |
| `docs/audit/`                                                                                                        | Audit bertanggal; perlakukan sebagai snapshot historis     |
| `docs/reports/`                                                                                                      | Laporan verifikasi, asesmen dampak, dan checklist kesiapan |
| `docs/deployment/`                                                                                                   | Runbook deployment, HOMELAB-SSOT, dan catatan migrasi      |
| `docs/decisions/`                                                                                                    | ADR dan pertanyaan terbuka                                 |
| `docs/archive/`                                                                                                      | Snapshot non-normatif                                      |
| `LOG.md`                                                                                                             | Catatan perubahan kronologis                               |

Jangan menyalin isi dokumen ke file ini. Tautkan dokumen pemilik topik agar aturan hanya punya satu rumah.

## Aturan dokumentasi

- File Markdown di root hanya `README.md` (onboarding manusia), `AGENTS.md` (entry point agent), dan `LOG.md` (catatan perubahan). Dokumen lain disimpan di `docs/`. Alasannya: root tetap menjadi pintu masuk yang dapat diprediksi, sedangkan `docs/` menjadi pusat SSOT.
- Tempatkan dokumen baru berdasarkan jenisnya:
    - `docs/plan/` — roadmap, rencana fase, remediasi, dan rollback yang berorientasi ke depan.
    - `docs/audit/` — temuan audit bertanggal.
    - `docs/reports/` — laporan verifikasi, asesmen dampak, dan checklist kesiapan.
    - `docs/decisions/` — ADR dan pertanyaan terbuka.
    - `docs/deployment/` — runbook deployment, HOMELAB-SSOT, dan catatan migrasi.

    Selesai bila path dokumen menunjukkan jenis dan pemilik topiknya.

- Beri tanggal pada dokumen operasional dan tandai snapshot historis sebagai non-normatif. Alasannya: temuan lama tidak boleh diperlakukan sebagai status saat ini.
- Satu aturan hanya punya satu dokumen pemilik. Dokumen lain menautkannya, tidak menyalinnya. Alasannya: salinan akan menyimpang dan agent mengikuti aturan yang salah.
- Catat setiap perubahan yang memengaruhi perilaku, konfigurasi, atau operasi di `LOG.md`, terbaru di atas. Alasannya: agent perlu melihat pekerjaan terakhir tanpa membaca seluruh riwayat Git.

## Guardrail engineering

- Backend adalah sumber kebenaran untuk validasi, otorisasi, ketersediaan, dan uang. UI tidak boleh menjadi lapisan perhitungan atau izin. Alasannya: input klien dapat dipalsukan dan aturan harus berlaku di semua jalur.
- Baca ownership tenant dari user terautentikasi dan relasi database; jangan percaya `tenant_id`/`property_id` dari klien. Alasannya: mencegah akses data lintas tenant.
- Operasi booking, ketersediaan, dan keuangan harus atomik serta aman terhadap request bersamaan. Pertahankan histori dengan koreksi yang dapat diaudit, bukan hapus. Alasannya: tulisan parsial dan histori yang hilang merusak rekonsiliasi.
- Role login MVP hanya `owner` dan `super_admin`. Perubahan role, perilaku produk, teknologi, atau aturan akses yang masih terbuka harus dicatat di [docs/decisions/open-questions.md](docs/decisions/open-questions.md) dan dikonfirmasi sebelum implementasi. Alasannya: keputusan diam-diam menghasilkan jadwal, saldo, atau eksposur data yang salah.
- Migrasi dan deployment produksi memerlukan persetujuan eksplisit. Ikuti [Panduan Deployment](docs/deployment/DEPLOYMENT-GUIDE.md) dan [HOMELAB-SSOT](docs/deployment/HOMELAB-SSOT.md); jalankan hanya setelah gerbang kesiapan terpenuhi. Alasannya: tindakan ini mengubah data dan runtime nyata.

## Gerbang verifikasi

Jalankan dari root repository:

```sh
composer test
npm run check
npm run types:check
```

- `composer test` adalah gerbang backend: Pint, PHPStan, dan PHPUnit.
- `npm run check` mencakup format dan lint frontend; `npm run types:check` menjalankan svelte-check.
- Perubahan selesai bila ketiganya lulus. Jika satu gerbang tidak dapat dijalankan, laporkan perintah, error, dan bagian yang belum terverifikasi.
- Untuk perubahan dokumentasi saja, pastikan semua tautan Markdown relatif resolve dan `git diff --check` bersih.

## Dokumen rujukan cepat

- Aturan produk dan indeks: [docs/README.md](docs/README.md)
- Keamanan dan autentikasi: [docs/security/access-control.md](docs/security/access-control.md)
- Kualitas dan acceptance: [docs/quality/testing.md](docs/quality/testing.md)
- Roadmap: [docs/plan/roadmap.md](docs/plan/roadmap.md)
- Deployment: [docs/deployment/DEPLOYMENT-GUIDE.md](docs/deployment/DEPLOYMENT-GUIDE.md), [docs/deployment/HOMELAB-SSOT.md](docs/deployment/HOMELAB-SSOT.md)
- Status operasional bertanggal: [docs/reports/](docs/reports/), [docs/audit/](docs/audit/)
