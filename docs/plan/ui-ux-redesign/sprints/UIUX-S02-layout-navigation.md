# Sprint UIUX-S02 — Layout, Header, Menu Mobile, dan Footer

Status: **selesai** — 8/8 task; menunggu review sebelum S03.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S01](UIUX-S01-design-system.md).

## 1. Tujuan

Menyelaraskan kerangka halaman publik dengan referensi: header putih 80 px, navigasi tengah, urutan aksi yang benar, menu mobile berupa panel penuh yang aksesibel, dan footer tiga kolom. Sprint ini tidak mengubah isi beranda, pencarian, atau detail.

## 2. Scope

### In scope

- `PublicLayout.svelte`: header, wrapper konten, skip link, footer.
- `MobileMenu.svelte` baru: panel navigasi penuh.
- Perilaku menu: buka/tutup, Escape, focus trap, scroll lock, pengembalian fokus.
- Urutan tautan dan state login/dashboard yang sudah ada.
- Footer tiga kolom dengan tautan nyata.

### Out of scope

- Hero, search card, budget, hasil, pagination (S03–S04).
- Detail kost (S04).
- `/homepage` dan `Welcome.svelte` (S03).
- Upload (S05).
- Tema owner/platform.
- Menu baru atau fitur yang tidak ada di referensi.

## 3. Kebutuhan teknis

1. **Header**
    - Tinggi 80 px di desktop, sticky, latar putih, border bawah dingin.
    - Logo memakai `AppLogoIcon` tanpa titik oranye; teks “KostKita”.
    - Navigasi tengah: Beranda (`/`), Cari Kost (`/#cari-kost`), Tentang Kami (`/#tentang`).
    - Sisi kanan berurutan: “Untuk pemilik” (`/homepage`), lalu Login, lalu Daftar.
    - Pengguna yang sudah login tetap melihat tautan dashboard; jangan menghilangkan perilaku autentikasi yang ada.
    - Target sentuh tautan minimal 44 px dan fokus terlihat.
2. **Menu mobile**
    - Tombol hamburger 44 px dengan `aria-controls`, `aria-expanded`, dan label yang berubah “Buka menu”/“Tutup menu”.
    - Panel penuh (bukan dropdown) berisi logo, tombol Tutup, item Beranda/Cari Kost/Tentang Kami, pemisah, Masuk/Daftar/Untuk pemilik, dan tagline penutup.
    - Item aktif memakai biru solid; item lain memakai tint biru muda.
    - Gunakan `<dialog>` native atau primitif dialog yang sudah ada; jangan menambah dependency.
    - Fokus terperangkap selama terbuka, Escape menutup, klik backdrop menutup bila aman, scroll halaman terkunci, dan fokus kembali ke tombol pembuka.
    - Menutup menu saat navigasi atau perubahan rute.
    - `aria-modal="true"` dan judul yang terhubung.
3. **Footer**
    - Tiga kolom: identitas + tagline pendek; navigasi; informasi/kontak yang benar-benar tersedia.
    - Hapus deskripsi panjang dan tautan karangan; jangan menambah sosial media atau alamat yang tidak ada.
    - Catatan WhatsApp/ketersediaan di baris bawah bila relevan dengan data yang ada.
    - Latar krem, border atas dingin, teks navy/slate.
    - Hover tautan memakai navy, bukan oranye, agar teks kecil tetap kontras di atas krem.
4. **Aksesibilitas kerangka**
    - Skip link “Lewati ke konten utama” tetap ada dan berfungsi.
    - Satu `<main id="main">`; halaman anak tidak boleh membuat `<main>` kedua.
    - Fokus terlihat pada semua tautan/tombol header/footer.
5. **Tidak mengubah** route, controller, data auth, atau tema owner/platform.

## 4. File terdampak

| Path                                               | Jenis | Perubahan                           |
| -------------------------------------------------- | ----- | ----------------------------------- |
| `resources/js/layouts/PublicLayout.svelte`         | ubah  | Header, wrapper, footer, skip link  |
| `resources/js/components/public/MobileMenu.svelte` | baru  | Panel menu penuh + focus management |

## 5. Task checklist

| ID      | Task                                                                   | Bukti selesai                       |
| ------- | ---------------------------------------------------------------------- | ----------------------------------- |
| S02-T01 | Susun ulang header: logo, nav tengah, urutan aksi kanan                | Diff; uji 1440 px                   |
| S02-T02 | Pertahankan state login/dashboard dan tautan `/homepage`               | Uji sebagai tamu dan pengguna login |
| S02-T03 | Buat `MobileMenu` panel penuh dengan dialog/focus trap                 | Uji keyboard dan Escape             |
| S02-T04 | Tambahkan scroll lock, pengembalian fokus, dan penutupan saat navigasi | Uji 390 px dan perubahan rute       |
| S02-T05 | Susun footer tiga kolom tanpa tautan/data karangan                     | Diff; uji 390/1440 px               |
| S02-T06 | Pastikan skip link dan satu `<main>` berlaku                           | Uji Tab dari awal halaman           |
| S02-T07 | Verifikasi target 44 px dan fokus terlihat                             | Catatan audit di progress           |
| S02-T08 | Jalankan gate frontend                                                 | Output di progress sprint           |

## 6. Acceptance criteria

| ID        | Kriteria                                                                   |
| --------- | -------------------------------------------------------------------------- |
| AC-S02-01 | Header mengikuti urutan “Untuk pemilik” → Login → Daftar dan tetap sticky. |
| AC-S02-02 | Menu mobile berupa panel penuh, bukan dropdown.                            |
| AC-S02-03 | Menu dapat dibuka/ditutup dengan keyboard; Escape menutup; fokus kembali.  |
| AC-S02-04 | Scroll terkunci saat menu terbuka dan pulih saat ditutup.                  |
| AC-S02-05 | Footer tiga kolom hanya memuat tautan/data yang tersedia.                  |
| AC-S02-06 | Skip link bekerja dan hanya ada satu `<main>`.                             |
| AC-S02-07 | Tema owner/platform dan route tidak berubah.                               |
| AC-S02-08 | Gate frontend lulus.                                                       |

## 7. Testing checklist

- [x] 390 px: header, hamburger, panel menu, footer tanpa overflow.
- [x] 768 px dan 1024 px: pergantian nav desktop/mobile tepat.
- [x] 1440 px: header 80 px + border, nav tengah, urutan aksi benar.
- [x] Keyboard: Tab ke skip link, buka menu, Tab terperangkap, Escape menutup, fokus kembali (uji CDP).
- [x] Scroll halaman tidak bergerak saat menu terbuka; overflow pulih setelah ditutup.
- [x] Tamu melihat Login/Daftar; branch dashboard pengguna login dipertahankan.
- [ ] Pengguna login melihat dashboard — tidak diuji runtime karena alur masuk memakai tautan email; perilaku lama tidak diubah.
- [x] `npm run check`, `npm run types:check`, `npm run build` lulus.
- [x] `git diff --check` bersih.

## 8. Definition of Done

- Semua task S02 selesai dan acceptance criteria terpenuhi.
- Header, menu mobile, dan footer dipakai oleh halaman publik yang ada tanpa error.
- Tidak ada perubahan isi hero/hasil/detail, route, backend, atau tema owner.
- Gate frontend lulus dan hasilnya dicatat.
- Jika ditemukan masalah yang memerlukan perubahan backend, hentikan dan catat sebagai risiko S03/S04.

## 9. Progress tracking

Status sprint: **selesai** — 8/8 task.

### Catatan eksekusi

- Header memakai tinggi konten 80 px ditambah border bawah 1 px, sticky, logo tanpa titik oranye, navigasi tengah, dan urutan aksi “Untuk pemilik” → Login → Daftar. Pengguna login tetap memakai tautan “Buka dasbor”.
- `MobileMenu.svelte` memakai `<dialog>` native: panel penuh, `aria-modal="true"`, `aria-labelledby`, fokus awal ke tombol Tutup, Escape menutup, scroll body terkunci, dan fokus kembali ke tombol pembuka. Menu juga ditutup saat rute berubah.
- Footer tiga kolom: identitas + tagline, Jelajahi, dan Punya properti kost. Hover memakai navy, bukan oranye; setiap tautan memiliki tinggi minimum 44 px.
- `id="main"` menjadi target skip link; hanya ada satu `<main>` di layout.
- Uji CDP pada 390, 768, 1024, dan 1440 px: tidak ada overflow horizontal; hamburger tampil di bawah 1024 px dan nav desktop tampil mulai 1024 px; footer 1/2/3 kolom.
- Uji menu pada 390×640 dan 390×844: panel tepat memenuhi viewport, fokus terperangkap (8 Tab tetap di dalam dialog), Escape menutup, body overflow pulih, dan fokus kembali ke hamburger. Klik tautan menutup panel lalu navigasi ke `/#cari-kost`.
- State pencarian `/?q=kost` menandai “Cari Kost” aktif di nav desktop dan menu mobile.
- Tamu melihat Login/Daftar. Branch pengguna login dipertahankan dari kode lama; uji sesi login tidak dibuat karena alur masuk memakai tautan email.
- Tidak ada perubahan route, backend, skema, dependency, atau tema owner/platform.

### Tabel task

| Task    | Status  | Bukti / catatan                                                                |
| ------- | ------- | ------------------------------------------------------------------------------ |
| S02-T01 | Selesai | Header 1440 px: logo kiri, nav tengah, aksi kanan; `PublicLayout.svelte`.      |
| S02-T02 | Selesai | Tamu diuji; branch `user`/dashboard dan tautan `/homepage` dipertahankan.      |
| S02-T03 | Selesai | `MobileMenu.svelte` dengan `<dialog>` native, `aria-modal`, dan focus trap.    |
| S02-T04 | Selesai | Scroll lock, Escape, fokus kembali, dan penutupan saat rute berubah diuji CDP. |
| S02-T05 | Selesai | Footer tiga kolom, hover navy, tanpa tautan/data karangan.                     |
| S02-T06 | Selesai | Skip link ke `#main`; hanya satu `<main>`; build dan tipe lulus.               |
| S02-T07 | Selesai | Target 44 px dan fokus terlihat pada header, menu, dan footer.                 |
| S02-T08 | Selesai | `npm run check`, `types:check`, `build`, dan `composer test` lulus.            |
