# Sprint UIUX-S07 — Integrasi, Regresi, dan Audit Akhir

Status: **selesai** — 10/10 task; menunggu keputusan commit/PR.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S06](UIUX-S06-responsive-accessibility.md).

## 1. Tujuan

Menutup redesign dengan verifikasi menyeluruh: seluruh halaman publik dan upload bekerja bersama, tidak ada regresi pada katalog/foto/owner, dokumentasi dan LOG diperbarui, dan laporan akhir memuat bukti serta sisa masalah. Sprint ini tidak menambah fitur.

## 2. Scope

### In scope

- Regresi end-to-end beranda, pencarian, detail, `/homepage`, dan upload.
- Gate backend/frontend lengkap.
- Audit diff untuk memastikan scope tidak melebar.
- Pembaruan `docs/ux/requirements.md`, progress plan/sprint, dan `LOG.md`.
- Laporan akhir `docs/reports/ui-ux-redesign-final-report.md`.
- Verifikasi tautan Markdown dan `git diff --check`.

### Out of scope

- Fitur baru atau redesign tambahan.
- Migrasi database, deployment produksi, merge PR.
- Perubahan aturan bisnis, availability, harga, WhatsApp, media, atau tenant isolation.
- Perbaikan minor yang sudah didokumentasikan sebagai follow-up, kecuali disetujui.

## 3. Kebutuhan teknis

1. **Gate lengkap** dari root repository:
    - `composer test` (Pint, PHPStan, PHPUnit).
    - `npm run check`.
    - `npm run types:check`.
    - `npm run build`.
2. **Regresi manual**
    - `/` tanpa filter: hero, search, budget, 8 kartu, pagination, trust, CTA.
    - `/?q=...`, `/?min_price=...`, `/?max_price=...`, kombinasi, dan `max < min`.
    - Pagination halaman 1↔2 dengan query dan `#hasil`; back/forward browser.
    - `/kost/{id}`: galeri, info, kamar tersedia, WhatsApp properti/kamar, tanpa foto/nomor/kamar.
    - `/homepage`: header/footer publik, konten lama, tautan login/daftar/dashboard.
    - Upload: JPG/PNG/WEBP, PDF, >5 MB, batas 4/3, sampul, hapus, arsip.
    - Owner pages lain tidak berubah tema/perilaku.
    - Media 404 untuk properti/kamar arsip, pemilik suspended, atau file hilang.
3. **Audit diff**
    - Hanya file in-scope yang berubah.
    - Tidak ada migrasi baru, perubahan route, perubahan skema, atau perubahan `composer.json`/`package.json`.
    - Tidak ada import owner/platform ke komponen publik dan sebaliknya.
    - Tidak ada teks mockup (“Pratinjau desain dengan data contoh”) atau data karangan.
4. **Dokumentasi**
    - `docs/ux/requirements.md`: perbarui aturan final katalog/pencarian (satu route dua state, 8 per halaman, kartu harga minimum, menu panel, upload UX) tanpa menyalin plan.
    - `docs/quality/testing.md`: pastikan CATALOG-04 dan acceptance test lain yang terdampak tetap selaras dengan perilaku final; jangan mengubah ambang keamanan/availability.
    - `docs/plan/ui-ux-redesign/implementation-plan.md`: tandai sprint selesai dan tautkan bukti.
    - Progress tiap sprint: status task dan bukti.
    - `LOG.md`: entri kronologis redesign, keputusan, verifikasi, dan catatan migrasi/deployment tidak dijalankan.
5. **Laporan akhir**
    - Ringkasan scope dan keputusan yang disetujui.
    - Perubahan per area (layout, beranda, pencarian, detail, upload).
    - Bukti gate dan uji manual.
    - Penyimpangan yang disengaja: teks navy pada tombol oranye (kontras), deskripsi statis, kompromi input harga, initial-load error Laravel.
    - Remaining issues/follow-up: thumbnail responsif, error page khusus bila diinginkan, PR stacking.
    - Pernyataan eksplisit: tidak ada migrasi/deployment/merge pada sprint ini.
6. **Berhenti dan minta persetujuan** bila muncul kebutuhan migrasi, perubahan skema, deployment, atau merge PR. Jangan mengerjakannya diam-diam.

## 4. File terdampak

| Path                                              | Jenis | Perubahan                    |
| ------------------------------------------------- | ----- | ---------------------------- |
| `docs/ux/requirements.md`                         | ubah  | Aturan UI final              |
| `docs/plan/ui-ux-redesign/implementation-plan.md` | ubah  | Status sprint + tautan bukti |
| `docs/plan/ui-ux-redesign/sprints/*.md`           | ubah  | Progress dan bukti           |
| `docs/reports/ui-ux-redesign-final-report.md`     | baru  | Laporan akhir                |
| `LOG.md`                                          | ubah  | Entri redesign               |

## 5. Task checklist

| ID      | Task                                                  | Bukti selesai               |
| ------- | ----------------------------------------------------- | --------------------------- |
| S07-T01 | Jalankan `composer test` dan catat hasil              | Output ringkas di progress  |
| S07-T02 | Jalankan `npm run check`, `types:check`, dan `build`  | Output ringkas di progress  |
| S07-T03 | Regresi katalog/pencarian/pagination/back-forward     | Checklist + catatan         |
| S07-T04 | Regresi detail/WhatsApp/media 404                     | Checklist + catatan         |
| S07-T05 | Regresi `/homepage` dan halaman owner lain            | Checklist + catatan         |
| S07-T06 | Regresi upload end-to-end                             | Checklist + catatan         |
| S07-T07 | Audit diff: scope, dependency, migrasi, route, import | `git diff --stat` + catatan |
| S07-T08 | Perbarui requirements, plan, progress sprint, dan LOG | Diff dokumen                |
| S07-T09 | Tulis laporan akhir dengan bukti dan remaining issues | File laporan                |
| S07-T10 | Verifikasi tautan Markdown dan `git diff --check`     | Output pemeriksaan          |

## 6. Acceptance criteria

| ID        | Kriteria                                                                  |
| --------- | ------------------------------------------------------------------------- |
| AC-S07-01 | Semua gate backend/frontend lulus.                                        |
| AC-S07-02 | Regresi katalog, pencarian, detail, `/homepage`, upload, dan owner lulus. |
| AC-S07-03 | Tidak ada migrasi, route baru, dependency baru, atau perubahan skema.     |
| AC-S07-04 | Tidak ada data/fitur karangan atau teks mockup di produksi.               |
| AC-S07-05 | Requirements, plan, progress sprint, dan LOG sesuai kode final.           |
| AC-S07-06 | Laporan akhir memuat bukti, penyimpangan, dan remaining issues.           |
| AC-S07-07 | Semua tautan Markdown relatif resolve dan `git diff --check` bersih.      |
| AC-S07-08 | Tidak ada deployment/merge; status PR dicatat untuk keputusan pengguna.   |

## 7. Testing checklist

- [x] `composer test` lulus (Pint, PHPStan, PHPUnit).
- [x] `npm run check` lulus.
- [x] `npm run types:check` lulus tanpa error/warning baru.
- [x] `npm run build` lulus.
- [x] Beranda tanpa filter, pencarian dengan semua kombinasi filter, pagination, back/forward.
- [x] Detail dengan foto/kamar/WhatsApp, lalu tanpa foto, tanpa nomor, tanpa kamar.
- [x] `/homepage` dengan header/footer publik dan seluruh tautan lama.
- [x] Upload JPG/PNG/WEBP/PDF/>5 MB, batas, sampul, hapus, arsip.
- [x] Media 404 untuk kondisi tidak valid.
- [x] Owner pages lain tidak berubah tema/perilaku.
- [x] `git diff --check` bersih dan tautan Markdown resolve.
- [x] Laporan akhir dan LOG ada serta akurat.

## 8. Definition of Done

- Semua task S07 selesai dan acceptance criteria terpenuhi.
- Gate lengkap lulus dengan bukti yang dapat diperiksa.
- Dokumentasi, progress, LOG, dan laporan akhir sesuai kode final.
- Tidak ada migrasi, deployment, atau merge yang dilakukan.
- Pengguna menerima ringkasan hasil dan remaining issues sebelum keputusan PR/merge berikutnya.

## 9. Progress tracking

Status sprint: **selesai** — 10/10 task.

### Catatan regresi

- **Katalog dan pencarian.** Dengan 9 properti uji, `/` menampilkan 8 kartu di halaman 1 dan 1 kartu di halaman 2 pada 1440/390 px; grid beranda 4 kolom di 1440 dan 1 kolom di 390. Pencarian `?q=Kost` memakai state pencarian, maksimum 2 kolom di 1440 dan 1 kolom di 390, dengan 8+1 kartu. Query dipertahankan pada halaman 2. Tidak ada overflow atau console error.
- **Pagination dan back/forward.** Klik halaman 2 mengarah ke `/?page=2#hasil`; browser back kembali ke `/` dengan 8 kartu; forward kembali ke halaman 2 dengan 1 kartu. `aria-current="page"` menandai halaman aktif dan tautan berukuran 44×44.
- **Filter dan validasi.** Shortcut `Rp 1–2 jt` menghasilkan `?min_price=1000000&max_price=2000000#hasil`, menampilkan 8 kartu tanpa pagination, dan filter aktif. `?q=zzzz-tidak-ada` menampilkan empty state dengan tautan reset ke `/`. `max_price < min_price` melalui URL menampilkan alert server “Harga maksimum harus lebih besar atau sama dengan harga minimum.”; validasi inline + fokus input sudah diverifikasi di S06.
- **Detail.** Properti 1 dengan 3 foto JPG/PNG/WEBP menampilkan pill “3 foto properti”, “Rentang harga” Rp 1.500.000–Rp 3.500.000, 5 kamar, fasilitas WiFi/AC/kamar mandi dalam, foto kamar, dan tautan `wa.me` dengan pesan nama properti. Properti 2 tanpa foto menampilkan placeholder dan “Mulai dari”; properti 3 tanpa WhatsApp menampilkan “Nomor WhatsApp belum tersedia”. Semua pada 1440/390 px tanpa gambar rusak, overflow, atau console error.
- **Media.** `GET /media/photos/37` mengembalikan 200 `image/jpeg` dengan `Cache-Control: public, max-age=31536000, immutable`; ID tidak dikenal dan properti tidak valid mengembalikan 404. Dua test media (arsip/suspended/kamar arsip/file hilang dan ID tidak dikenal) lulus.
- **`/homepage`.** Section `#fitur`, `#alur`, dan `#keamanan` tetap ada; header/footer publik, skip link, dan tautan “Kenal KostKita untuk pemilik” tampil di 1440/390 px. Tautan “Tentang Kami” menggulir ke `#tentang`; dari menu mobile anchor menutup panel dan mengembalikan `aria-expanded="false"`. Tidak ada overflow/console error.
- **Tema.** Dengan `localStorage.appearance=dark`, halaman owner tetap gelap; halaman publik memaksa terang; kembali ke owner memulihkan gelap. Ini memverifikasi lock/unmount `PublicLayout` tanpa mengubah tema owner.
- **Owner.** `/owner`, `/owner/properties`, `/owner/properties/1`, dan `/owner/rooms/4` tidak memakai skip link/menu publik, tidak overflow, dan tanpa console error. Dropzone properti 1 menampilkan 3 foto + sisa 1 slot; kamar 4 menampilkan 2 foto + sisa 1 slot.
- **Upload end-to-end.** Properti 2 dari 0 foto: unggah JPG/PNG/WEBP menampilkan progress 13%, tombol “Mengunggah…” nonaktif, lalu 3 foto termuat; ganti sampul berhasil (1 sampul); dialog hapus terbuka dengan fokus “Batal”, Escape menutup, Batal dan konfirmasi hapus bekerja (3 → 2 foto); tambah 2 foto menjadi 4; state batas menampilkan “Batas 4 foto sudah tercapai” dan tidak merender input file. Kamar 5: unggah WEBP menjadi 1 foto. `/kost/2` kemudian menampilkan 4 foto properti, 5 gambar galeri, dan CTA WhatsApp; kartu beranda menampilkan sampul tanpa gambar rusak. Data properti 2/kamar 5 lalu dibersihkan.
- **Validasi upload.** 5 file untuk 4 slot: 4 siap, 1 badge “Perlu diperbaiki”, error “Melebihi sisa 4 slot foto.”, tanpa POST. “Bersihkan pilihan” mencabut 5 object URL. PDF ditolak dengan “Format tidak didukung…”; file >5 MB ditolak dengan “Ukuran file melebihi 5 MB.”; tombol unggah nonaktif dan tanpa POST. Enter/Space pada dropzone memicu picker; drag/drop PNG valid siap diunggah.
- **Arsip.** Perilaku arsip properti/kamar dan media 404 tetap mengikuti bukti S05 dan test PHOTO-05; tidak ada perubahan pada sprint ini.
- **Audit diff.** Tidak ada perubahan `database/migrations`, `routes/`, `composer.json/lock`, atau `package.json/lock`. Tidak ada import komponen owner/platform di komponen publik atau sebaliknya, dan tidak ada teks mockup/data karangan di sumber. File yang berubah hanya controller katalog, komponen/layout/halaman publik, `Welcome`, test katalog, token CSS, serta dokumen.
- **Kebersihan data.** Database dikembalikan ke baseline: 3 properti, 20 kamar, 0 foto, 0 fasilitas, tanpa nomor WhatsApp; file uji di `storage/app/public` dihapus.

### Tabel task

| Task    | Status  | Bukti / catatan                                                                   |
| ------- | ------- | --------------------------------------------------------------------------------- |
| S07-T01 | Selesai | `composer test`: 188 test/1540 assertion; Pint dan PHPStan lulus.                 |
| S07-T02 | Selesai | `npm run check`, `types:check`, dan `build` lulus.                                |
| S07-T03 | Selesai | 8+1 kartu, query/`#hasil`, back/forward, filter, empty state, validasi range.     |
| S07-T04 | Selesai | Detail 3 kondisi, WhatsApp, fasilitas, media 200/404, gambar tanpa kerusakan.     |
| S07-T05 | Selesai | `/homepage` lengkap, anchor/menu, tema, empat halaman owner tanpa regresi.        |
| S07-T06 | Selesai | Upload JPG/PNG/WEBP, progress, sampul, hapus, batas, kamar, PDF/>5 MB, drag/drop. |
| S07-T07 | Selesai | Tanpa migrasi/route/dependency/import silang; tidak ada teks mockup.              |
| S07-T08 | Selesai | Requirements, plan induk, sprint, design brief, `docs/README.md`, dan LOG.        |
| S07-T09 | Selesai | `docs/reports/ui-ux-redesign-final-report.md`.                                    |
| S07-T10 | Selesai | Tautan Markdown resolve; `git diff --check` bersih.                               |

### Hasil acceptance

| ID        | Hasil                                                                 |
| --------- | --------------------------------------------------------------------- |
| AC-S07-01 | Lulus — seluruh gate backend/frontend lulus.                          |
| AC-S07-02 | Lulus — katalog, pencarian, detail, `/homepage`, upload, owner lulus. |
| AC-S07-03 | Lulus — tidak ada migrasi, route baru, dependency, atau skema baru.   |
| AC-S07-04 | Lulus — tidak ada data/fitur karangan atau teks mockup.               |
| AC-S07-05 | Lulus — requirements, plan, progress, dan LOG sesuai kode final.      |
| AC-S07-06 | Lulus — laporan memuat bukti, penyimpangan, dan remaining issues.     |
| AC-S07-07 | Lulus — tautan Markdown resolve dan diff check bersih.                |
| AC-S07-08 | Lulus — tidak ada deployment/merge; status PR dicatat.                |

### Gate

| Pemeriksaan           | Hasil                                              |
| --------------------- | -------------------------------------------------- |
| `composer test`       | 188 test / 1540 assertion; Pint dan PHPStan lulus. |
| `npm run check`       | 80 file format; 128 file lint tanpa warning/error. |
| `npm run types:check` | 0 error / 0 warning.                               |
| `npm run build`       | Lulus.                                             |
| Tautan Markdown       | 57 file Markdown; semua tautan relatif resolve.    |
| `git diff --check`    | Bersih.                                            |

### Remaining issues

- Migrasi produksi `add_whatsapp_number_to_tenants_table` dan `create_photos_table` belum dijalankan; menunggu persetujuan terpisah.
- PR #11 masih stacked di atas `feat/public-kost-catalog`; PR #10 belum merge.
- Thumbnail galeri belum memakai `srcset` responsif; ukuran tetap memadai untuk data saat ini.
- Error page publik masih memakai halaman error Laravel bawaan; halaman error khusus dapat ditambahkan bila disetujui.
- Safari remote automation belum aktif; pengukuran Safari memakai screenshot manual + Playwright WebKit (batasan lingkungan, bukan defect).
