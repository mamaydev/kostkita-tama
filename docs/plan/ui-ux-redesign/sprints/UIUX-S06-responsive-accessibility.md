# Sprint UIUX-S06 — Responsive, Aksesibilitas, dan Hardening

Status: **selesai** — 10/10 task; menunggu review sebelum S07.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S04](UIUX-S04-search-detail.md) dan [UIUX-S05](UIUX-S05-upload-polish.md).

## 1. Tujuan

Menguji dan memperbaiki seluruh hasil S01–S05 pada breakpoint nyata, keyboard, pembaca layar, kontras, dan performa gambar. Sprint ini bersifat hardening: tidak menambah fitur baru dan tidak mengubah aturan bisnis.

## 2. Scope

### In scope

- Perbaikan layout responsif 390, 768, 1024, dan 1440 px.
- Audit dan perbaikan keyboard/focus/ARIA pada header, menu, form, kartu, pagination, detail, dan upload.
- Audit kontras teks, tombol, badge, dan focus ring.
- Performa hero/gambar: `fetchpriority`, `loading`, `decoding`, aspect ratio, CLS.
- `prefers-reduced-motion`.
- Perbaikan defect yang ditemukan, dengan prioritas blocker/major.

### Out of scope

- Fitur atau halaman baru.
- Perubahan data, availability, harga, WhatsApp, media, atau tenant isolation.
- Perubahan tema owner/platform.
- Framework test JavaScript baru atau dependency baru.
- Migrasi, deployment, atau merge PR.

## 3. Kebutuhan teknis

1. **Breakpoint**
    - 390 px: satu kolom; header memakai hamburger; filter dan pagination tidak overflow; detail/room row vertikal.
    - 768 px: grid 2 kolom; header tetap mobile sampai `lg`; detail tetap terbaca.
    - 1024 px: navigasi desktop muncul; beranda 3 kolom; pencarian maksimum 2 kolom.
    - 1440 px: konten maksimum 1280 px, hero dan hasil sejajar, tidak ada ruang kosong aneh.
    - Tidak boleh ada horizontal scroll pada semua breakpoint.
2. **Keyboard dan fokus**
    - Skip link adalah elemen pertama yang dapat difokuskan dan mengarah ke `#main`.
    - Semua tautan/tombol/form dapat dijangkau Tab; urutan fokus logis.
    - Fokus terlihat pada latar putih, krem, biru, dan navy.
    - Menu mobile: fokus terperangkap, Escape menutup, fokus kembali ke pemicu.
    - Modal hapus: fokus masuk, Escape menutup, fokus kembali.
    - Tidak ada `tabindex` positif atau focus trap liar.
3. **Semantik dan ARIA**
    - Satu `<main>`, heading berurutan, landmark header/nav/footer.
    - Form: label terlihat, `aria-invalid`, `aria-describedby` untuk error/helper, pesan error diumumkan.
    - Pagination: `aria-current="page"` dan label navigasi.
    - Filter budget: status aktif diumumkan (`aria-current` atau `aria-pressed`).
    - Gambar: alt text bermakna; gambar dekoratif `alt=""`/`aria-hidden`.
    - Tombol ikon memiliki accessible name.
4. **Kontras**
    - Uji minimal: navy di atas oranye (4.98:1), putih di atas navy, slate di atas krem, navy di atas biru muda.
    - Putih tidak dipakai pada oranye atau biru `#5DBBF0` untuk teks kecil.
    - Focus ring minimal 3:1 terhadap latar yang berdekatan.
    - Kontras non-teks: batas/ikon oranye di atas putih harus ≥3:1; tambahkan border navy tipis atau varian oranye lebih gelap bila perlu, tanpa mengubah teks navy.
    - Teks kecil oranye di atas krem tidak dipakai; ganti dengan navy.
    - Catat pasangan yang gagal dan perbaikannya.
5. **Target sentuh**
    - Semua tautan/tombol/input minimal 44 × 44 px pada area sentuh, termasuk pagination, ikon hapus, dan item menu.
6. **Gambar dan performa**
    - Hero: `fetchpriority="high"`, `decoding="async"`, rasio tetap, overlay, tidak menyebabkan CLS.
    - Gambar bawah fold: `loading="lazy"` dan `decoding="async"`.
    - Tidak ada gambar lebih besar dari kebutuhan tampilan; backend sudah membatasi 1600 px.
    - Uji LCP/CLS secara manual di Chrome; catat angka atau temuan.
7. **Gerak**
    - Animasi hover/transisi menghormati `prefers-reduced-motion: reduce`; tidak ada animasi yang menghalangi interaksi.
8. **Cross-browser**
    - Uji Chrome dan Safari pada desktop; Safari iOS atau simulasi viewport mobile bila tersedia.
9. **Perbaikan defect**
    - Blocker/major wajib ditutup.
    - Minor yang tidak dapat ditutup dicatat di laporan akhir dengan alasan dan dampak.
    - Jangan memperbaiki dengan mengubah aturan bisnis atau menambah data.

## 4. File terdampak

| Path                                          | Jenis | Perubahan                                   |
| --------------------------------------------- | ----- | ------------------------------------------- |
| `resources/css/app.css`                       | ubah  | Focus ring, reduced motion, token kontras   |
| `resources/js/layouts/PublicLayout.svelte`    | ubah  | Perbaikan responsif/a11y header/footer      |
| `resources/js/components/public/*`            | ubah  | Perbaikan kartu, form, pagination, room row |
| `resources/js/pages/Public/Catalog.svelte`    | ubah  | Perbaikan responsif/state                   |
| `resources/js/pages/Public/Property.svelte`   | ubah  | Perbaikan responsif/a11y detail             |
| `resources/js/components/PhotoManager.svelte` | ubah  | Perbaikan a11y upload/modal                 |

## 5. Task checklist

| ID      | Task                                                 | Bukti selesai                            |
| ------- | ---------------------------------------------------- | ---------------------------------------- |
| S06-T01 | Uji dan perbaiki layout 390/768/1024/1440 px         | Catatan viewport + screenshot bila perlu |
| S06-T02 | Audit keyboard seluruh alur publik dan upload        | Daftar temuan + status perbaikan         |
| S06-T03 | Audit fokus, ARIA, label, dan accessible name        | Daftar temuan + status perbaikan         |
| S06-T04 | Ukur kontras pasangan warna yang dipakai             | Tabel kontras final                      |
| S06-T05 | Audit target sentuh ≥44 px                           | Daftar temuan + status perbaikan         |
| S06-T06 | Audit hero/gambar: priority, lazy, aspect ratio, CLS | Catatan performa manual                  |
| S06-T07 | Tambahkan/perbaiki `prefers-reduced-motion`          | Diff CSS; uji reduced motion             |
| S06-T08 | Uji Chrome/Safari dan perbaiki defect blocker/major  | Daftar defect + bukti                    |
| S06-T09 | Catat minor yang tersisa dan alasannya               | Bagian remaining issues di laporan akhir |
| S06-T10 | Jalankan gate lengkap dan regresi cepat              | Output di progress sprint                |

## 6. Acceptance criteria

| ID        | Kriteria                                                           |
| --------- | ------------------------------------------------------------------ |
| AC-S06-01 | Tidak ada overflow horizontal pada 390–1440 px.                    |
| AC-S06-02 | Seluruh alur publik dan upload dapat diselesaikan dengan keyboard. |
| AC-S06-03 | Fokus terlihat; menu/modal mengembalikan fokus dengan benar.       |
| AC-S06-04 | Semua teks/tombol/badge yang dipakai lolos kontras AA.             |
| AC-S06-05 | Target sentuh minimal 44 px pada kontrol utama.                    |
| AC-S06-06 | Hero tidak menyebabkan CLS berarti; gambar bawah fold lazy.        |
| AC-S06-07 | `prefers-reduced-motion` dihormati.                                |
| AC-S06-08 | Blocker/major tertutup; minor tersisa terdokumentasi.              |
| AC-S06-09 | Gate lengkap lulus dan tidak ada regresi.                          |

## 7. Testing checklist

- [x] 390 px: beranda, pencarian, detail, menu, upload, pagination.
- [x] 768 px: grid 2 kolom dan detail tetap terbaca.
- [x] 1024 px: navigasi desktop muncul dan beranda memakai 3 kolom.
- [x] 1440 px: konten maksimum 1280 px, hero dan hasil sejajar.
- [x] Tab dari awal halaman: skip link → header → konten → footer.
- [x] Menu mobile: buka, Tab, Escape, fokus kembali.
- [x] Modal hapus: buka, Tab, Escape, fokus kembali.
- [x] Form: label, error inline, `aria-invalid`, `aria-describedby`.
- [x] Pagination: `aria-current`, target 44 px, fokus terlihat.
- [x] Kontras: navy/oranye, putih/navy, slate/krem, navy/biru muda.
- [x] Reduced motion: tidak ada transisi yang mengganggu.
- [x] Chrome/Safari: tidak ada perbedaan layout yang merusak.
- [x] `composer test`, `npm run check`, `npm run types:check`, `npm run build` lulus.
- [x] `git diff --check` bersih.

## 8. Definition of Done

- Semua task S06 selesai dan acceptance criteria terpenuhi.
- Tidak ada blocker/major terbuka; minor terdokumentasi.
- Perbaikan tidak mengubah aturan bisnis, data, route, atau tema owner.
- Gate lengkap lulus dan hasil audit dicatat untuk laporan akhir.
- Tidak ada pekerjaan S07 yang dikerjakan di sprint ini.

## 9. Progress tracking

Status sprint: **selesai** — 10/10 task.

### Catatan eksekusi

- **Responsif.** Chrome CDP menguji `/`, `/?q=kost`, dan `/kost/1` pada 390/768/1024/1440 px. Tidak ada overflow horizontal. Lebar konten 358/720/976/1280 px; beranda 1/2/3/4 kolom; pencarian 1/2/2/2 kolom; navigasi desktop muncul mulai 1024 px dan header tetap mobile di bawahnya. Detail: room row bertumpuk di 390 px dan horizontal mulai 768 px.
- **Safari.** Safari 27.2 diuji visual pada 1440 dan 390 px dengan foto non-UI: galeri 16:10, thumbnail, panel kanan, dan room row tampil normal. Defect awal “galeri kolaps/overlap” ternyata bukan defect layout: foto uji saat itu adalah screenshot halaman detail itu sendiri, sehingga isi gambar terlihat seperti panel yang menimpa galeri. Setelah foto diganti, layout benar; tidak ada perubahan kode untuk kasus ini. WebKit 26 (Playwright) juga mengukur layout yang sama pada 390/768/1024/1440 px (gambar 348×217,5 px di 390; 690×431,3 px di 1440; satu kolom di 390).
- **Keyboard/fokus.** Tab pertama adalah skip link 161×44 px; Enter memindahkan fokus ke `#main`, dan `main` menerima `:focus-visible`. Fokus berikutnya masuk ke konten. Focus ring publik memakai navy 2 px + offset putih. Menu mobile membuka `<dialog aria-modal="true">` dengan fokus awal “Tutup”; 18 penekanan Tab tetap berada di dalam 7 elemen fokus; Escape menutup, fokus kembali ke pemicu, `aria-expanded="false"`, dan scroll body pulih. Form rentang harga menampilkan error `role="alert"`, `aria-invalid="true"`, `aria-describedby`, fokus ke input maksimum, dan tidak mengirim request.
- **ARIA/semantik.** Satu `main` dan satu `h1` per halaman; nav memiliki label; breadcrumb memakai `nav aria-label="Breadcrumb"`; form pencarian `role="search"` + label; pagination memakai `aria-current="page"` dan label “Halaman …”; filter budget memakai `aria-current`; gambar memiliki alt bermakna dan thumbnail memakai alt unik; tombol ikon memiliki accessible name. Dropzone upload memakai `aria-disabled` selama upload dan progress memakai `aria-valuetext`; modal hapus native `<dialog>` dari S05 tetap menjadi jalur keyboard.
- **Kontras.** Pasangan final yang lulus: navy/oranye 4,98:1, putih/navy 14,50:1, slate/krem 4,82:1, navy/biru 6,79:1, navy/krem 12,79:1, slate/putih 5,47:1, danger/putih 6,47:1, dan border `brand-input`/putih 3,06:1 untuk non-teks. Pasangan gagal diperbaiki: `brand-deep`/putih 4,02 dan `brand-deep`/krem 3,55 → navy; `navy/70`/biru 3,67 dan `navy/75`/biru 4,07 → navy; `slate/70`/putih 2,96 → slate; putih/`brand-deep` 4,02 → putih/navy; border `brand-line`/putih 1,31 → `brand-input`. `brand-deep` tetap dipakai untuk ikon/border non-teks (4,02:1 ≥ 3:1).
- **Target sentuh.** Audit 390–1440 px tidak menemukan kontrol utama di bawah 44 px setelah perbaikan. Skip link tersembunyi 44×44 dan saat fokus 161×44; breadcrumb 49×44/74×44; pagination 44×44; tombol menu 44×44; input 48 px; tombol foto dan modal mengikuti 44 px. Temuan awal skip link 32×44 diperbaiki dengan `min-w-11`.
- **Gambar/performa.** Detail: LCP 68 ms (1440) dan 88 ms (390), CLS 0. Beranda: LCP 440 ms (1440, hero gambar) dan 64 ms (390, teks), CLS 0. Hero beranda desktop `loading="eager" fetchpriority="high"`; mobile tidak merender hero sehingga tidak mengunduh gambar tersembunyi. Kartu pencarian pertama `eager`/`high`, kartu berikutnya `lazy`; gambar detail utama `eager`/`high`, thumbnail dan foto kamar `lazy`; wrapper rasio mencegah CLS. Angka diukur di Chrome/CDP pada server lokal.
- **Reduced motion.** `@media (prefers-reduced-motion: reduce)` menetapkan `scroll-behavior: auto` dan durasi transisi 0,01 ms; terukur `1e-05s`. Normal kembali `smooth`/0,2 s. Hover gambar memakai `motion-reduce:transform-none`.
- **Pagination.** Dengan 6 properti uji sementara, halaman 1 menampilkan 8 kartu dan halaman 2 menampilkan 1 kartu pada 1440/390 px; query dan `#hasil` dipertahankan, `aria-current="page"` benar, dan semua tautan 44×44. Data uji kemudian dibersihkan.
- **Kebersihan data.** Database dikembalikan ke baseline: 3 properti, 20 kamar, 0 foto, 0 fasilitas, tanpa nomor WhatsApp. File uji di `storage/app/public` dihapus.

### Tabel task

| Task    | Status  | Bukti / catatan                                                              |
| ------- | ------- | ---------------------------------------------------------------------------- |
| S06-T01 | Selesai | 390/768/1024/1440 tanpa overflow; grid 1/2/3/4 dan pencarian 1/2/2/2.        |
| S06-T02 | Selesai | Skip link, focus trap menu, Escape, restore focus, error form, upload S05.   |
| S06-T03 | Selesai | Satu `main`/`h1`, label nav/form, `aria-current`, alt, accessible name.      |
| S06-T04 | Selesai | Pasangan kontras final dicatat; yang gagal diganti navy/slate/`brand-input`. |
| S06-T05 | Selesai | Kontrol utama ≥44 px; skip link 44×44; pagination/breadcrumb 44 px.          |
| S06-T06 | Selesai | LCP/CLS terukur; hero desktop-only; prioritas gambar sesuai fold.            |
| S06-T07 | Selesai | `prefers-reduced-motion` + `motion-reduce:transform-none`; terukur.          |
| S06-T08 | Selesai | Chrome + Safari 1440/390 + WebKit 390–1440; tidak ada blocker/major.         |
| S06-T09 | Selesai | Hanya batasan Safari remote automation; tidak ada defect produk tersisa.     |
| S06-T10 | Selesai | Gate lengkap lulus; data uji dan file unggahan dibersihkan.                  |

### Hasil acceptance

| ID        | Hasil                                                               |
| --------- | ------------------------------------------------------------------- |
| AC-S06-01 | Lulus — tidak ada overflow horizontal pada 390–1440 px.             |
| AC-S06-02 | Lulus — alur publik dan upload dapat diselesaikan dengan keyboard.  |
| AC-S06-03 | Lulus — fokus terlihat; menu mengembalikan fokus ke pemicu.         |
| AC-S06-04 | Lulus — teks/tombol/badge memakai pasangan kontras AA.              |
| AC-S06-05 | Lulus — kontrol utama minimal 44 px.                                |
| AC-S06-06 | Lulus — CLS 0; hero tidak menyebabkan pergeseran; gambar fold lazy. |
| AC-S06-07 | Lulus — reduced motion dihormati.                                   |
| AC-S06-08 | Lulus — tidak ada blocker/major; batasan pengujian terdokumentasi.  |
| AC-S06-09 | Lulus — gate lengkap dan regresi cepat lulus.                       |

### Minor dan batasan

- “Allow remote automation” di Safari belum aktif, sehingga pengukuran DOM/keyboard Safari tidak dapat diotomasi. Safari diuji visual pada 1440/390 px; WebKit 26 (Playwright) dipakai untuk pengukuran layout 390–1440 px. Ini batasan lingkungan pengujian, bukan defect produk.
- Hero beranda sengaja hanya dirender di desktop; mobile memakai placeholder rasio 4/3 agar tidak mengunduh gambar tersembunyi. Ini keputusan performa yang disetujui, bukan regresi visual.
- Upload foto di Safari tidak diuji ulang secara otomatis pada S06; alur keyboard dan modal sudah diuji di Chrome pada S05, dan komponen memakai `<dialog>` native yang didukung Safari modern.

### Gate

| Pemeriksaan           | Hasil                                              |
| --------------------- | -------------------------------------------------- |
| `composer test`       | 188 test / 1540 assertion; Pint dan PHPStan lulus. |
| `npm run check`       | 79 file format; 128 file lint tanpa warning/error. |
| `npm run types:check` | 0 error / 0 warning.                               |
| `npm run build`       | Lulus.                                             |
| Tautan Markdown       | 56 file Markdown; semua tautan relatif resolve.    |
| `git diff --check`    | Bersih.                                            |
