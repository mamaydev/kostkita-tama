# Sprint UIUX-S05 — Polish UX Upload Foto

Status: **selesai** — 8/8 task; menunggu review sebelum S06.
Tanggal: 8 Desember 2026.
Plan induk: [Rencana Implementasi Redesign UI/UX Publik](../implementation-plan.md).
Dependensi: [UIUX-S01](UIUX-S01-design-system.md). Sprint ini independen dari halaman publik dan boleh berjalan paralel setelah S01.

## 1. Tujuan

Menyempurnakan UX unggah foto properti/kamar yang sudah berfungsi: dropzone, preview sebelum unggah, progres, error per file, dan modal konfirmasi hapus. Backend, route, validasi server, dan skema database tidak berubah.

## 2. Scope

### In scope

- `PhotoManager.svelte`: pemilihan file, dropzone, preview, validasi klien, progres, error per file, konfirmasi hapus.
- State sisa slot, batas tercapai, properti/kamar arsip, dan tombol yang dinonaktifkan.
- Aksi sampul dan hapus tetap memakai route yang ada.
- Uji manual dan regresi test foto yang sudah ada.

### Out of scope

- Perubahan `PhotoController`, `WebpImageService`, route, policy, atau tabel `photos`.
- Caption, alt text terkelola, urutan foto, crop, atau editor gambar.
- Upload langsung ke storage dari browser; file tetap melewati server.
- Perubahan tema owner/platform di luar komponen ini.
- Thumbnail/responsive variants.

## 3. Kebutuhan teknis

1. **Model state lokal**
    - `selectedFiles`: daftar objek `{ id, file, previewUrl, error? }`.
    - `uploading`, `progress`, `generalError`, dan status per file.
    - `remaining` tetap dihitung dari `limit - photos.length`; file yang dipilih belum mengurangi slot sampai tersimpan.
2. **Dropzone**
    - Area klik dan drag/drop; input file multiple dengan `accept="image/jpeg,image/png,image/webp"`.
    - Label dan instruksi terlihat; area dapat diaktifkan dengan keyboard (Enter/Space).
    - Maksimal 5 MB per file; jumlah file yang dipilih tidak boleh melebihi sisa slot.
    - Tampilkan sisa slot dan batas 4 properti/3 kamar.
3. **Validasi klien**
    - Tolak tipe selain JPG/PNG/WEBP, file > 5 MB, dan jumlah berlebih.
    - Error ditampilkan per file sebelum upload; file invalid tidak dikirim.
    - Server tetap menjadi sumber kebenaran; validasi klien hanya mempercepat umpan balik.
4. **Preview**
    - Gunakan `URL.createObjectURL(file)` untuk pratinjau.
    - Bersihkan object URL saat file dihapus, upload selesai, atau komponen dihancurkan; jangan membocorkan memori.
    - Tampilkan nama file, ukuran, dan tombol hapus per item.
5. **Upload dan progres**
    - Kirim melalui `router.post(uploadAction, formData, options)` dengan `FormData` eksplisit (`photos[]`), `forceFormData: true`, `preserveScroll: true`.
    - Gunakan `onProgress` dan `progress.percentage` (opsional sesuai tipe Inertia) untuk progress bar dan teks persentase.
    - Tombol submit menampilkan “Mengunggah…”, dinonaktifkan selama proses, dan tidak mengirim ganda.
    - Setelah sukses, kosongkan pilihan, bersihkan preview, dan biarkan Inertia memuat ulang daftar foto.
6. **Error**
    - Petakan error validasi `photos.0`, `photos.1`, dst. ke item file yang sesuai; error `photos` umum ditampilkan di atas.
    - Tampilkan nama file pada pesan error agar pemilik tahu file mana yang gagal.
    - Error jaringan/HTTP ditampilkan sebagai pesan umum yang dapat dicoba ulang; file yang valid tetap tersedia untuk dikirim ulang.
7. **Hapus foto**
    - Ganti `confirm()` native dengan modal konfirmasi.
    - Modal menampilkan nama file, tombol Batal, dan tombol Hapus; fokus masuk ke modal, Escape menutup, fokus kembali ke tombol pemicu.
    - Gunakan `<dialog>` native (preferred) atau primitif yang sudah memenuhi fokus/Escape; jangan menambah dependency.
    - Konfirmasi memanggil route hapus yang ada; jangan mengubah perilaku promosi sampul.
8. **Sampul dan state khusus**
    - Aksi “Jadikan sampul” tetap memakai route yang ada dan dinonaktifkan selama proses.
    - Bila `disabled` (arsip) atau slot habis, jelaskan alasannya dan jangan tampilkan kontrol yang akan gagal.
    - Jangan menampilkan tombol upload saat tidak ada slot.
9. **Konsistensi visual**
    - Gunakan token dan primitif owner yang sudah ada; jangan me-rebrand halaman owner.
    - Target sentuh minimal 44 px; fokus terlihat; label/error terhubung dengan `aria-describedby`.
10. **Tanpa perubahan backend/skema.** Test foto yang ada (14 test) harus tetap lulus tanpa perubahan perilaku.

## 4. File terdampak

| Path                                              | Jenis | Perubahan                                                            |
| ------------------------------------------------- | ----- | -------------------------------------------------------------------- |
| `resources/js/components/PhotoManager.svelte`     | ubah  | Dropzone, preview, progres, error, modal hapus                       |
| `resources/js/components/ui/dialog/*`             | tetap | Tidak dipakai; modal hapus memakai `<dialog>` native                 |
| `resources/js/pages/Owner/Properties/Show.svelte` | tetap | Props/limit tidak berubah; `disabled` dari `property.status`         |
| `resources/js/pages/Owner/Rooms/Show.svelte`      | tetap | Props/limit tidak berubah; `disabled` dari `room.operational_status` |

## 5. Task checklist

| ID      | Task                                                         | Bukti selesai                           |
| ------- | ------------------------------------------------------------ | --------------------------------------- |
| S05-T01 | Buat state pemilihan file dan validasi tipe/ukuran/jumlah    | Uji file valid dan invalid              |
| S05-T02 | Implementasikan dropzone dan input multiple                  | Uji klik, keyboard, drag/drop           |
| S05-T03 | Tampilkan preview, nama, ukuran, dan hapus per file          | Uji cleanup object URL                  |
| S05-T04 | Kirim FormData melalui `router.post` dengan progress         | Uji upload 1 dan beberapa file          |
| S05-T05 | Petakan error per file dan error umum                        | Uji PDF, >5 MB, dan melebihi slot       |
| S05-T06 | Ganti `confirm()` dengan modal konfirmasi hapus              | Uji Batal, Escape, Hapus, fokus kembali |
| S05-T07 | Pertahankan aksi sampul, batas, dan state arsip              | Uji properti dan kamar                  |
| S05-T08 | Jalankan test foto, gate frontend, dan uji manual end-to-end | Output di progress sprint               |

## 6. Acceptance criteria

| ID        | Kriteria                                                               |
| --------- | ---------------------------------------------------------------------- |
| AC-S05-01 | Pemilik dapat memilih file lewat klik, keyboard, atau drag/drop.       |
| AC-S05-02 | Preview tampil sebelum upload dan dibersihkan setelah selesai/dihapus. |
| AC-S05-03 | Progres upload terlihat dan tombol tidak dapat dikirim ganda.          |
| AC-S05-04 | Error tipe/ukuran/jumlah dan error server ditampilkan per file.        |
| AC-S05-05 | Hapus foto memakai modal konfirmasi yang aksesibel.                    |
| AC-S05-06 | Batas 4/3, sampul, hapus, dan state arsip tetap benar.                 |
| AC-S05-07 | Tidak ada perubahan backend, route, skema, atau caption/alt/urutan.    |
| AC-S05-08 | 14 test foto dan gate frontend lulus.                                  |

## 7. Testing checklist

- [x] Upload JPG, PNG, dan WEBP berhasil; file tersimpan sebagai WebP.
- [x] Upload PDF/teks ditolak dengan pesan per file.
- [x] File > 5 MB ditolak sebelum dikirim.
- [x] Memilih lebih dari sisa slot ditolak; tidak ada request parsial.
- [x] Upload beberapa file menampilkan progres dan selesai dengan benar.
- [x] Error server `photos.0` tampil pada file pertama, bukan sebagai error umum.
- [x] Hapus foto: modal muncul, Batal tidak menghapus, Escape menutup, Hapus menghapus.
- [x] Menghapus sampul mempromosikan foto berikutnya sesuai perilaku lama.
- [x] Properti/kamar arsip tidak menampilkan kontrol yang gagal.
- [x] `composer test` (termasuk 14 test foto), `npm run check`, `npm run types:check`, `npm run build` lulus.
- [x] `git diff --check` bersih.

## 8. Definition of Done

- Semua task S05 selesai dan acceptance criteria terpenuhi.
- Upload end-to-end tetap berfungsi dengan batas, sampul, dan hapus yang sama.
- Tidak ada perubahan backend, route, skema, atau tema owner di luar `PhotoManager`.
- Test foto dan gate kualitas lulus; hasil dicatat.
- Tidak ada pekerjaan S06–S07 yang dikerjakan di sprint ini.

## 9. Progress tracking

Status sprint: **selesai** — 8/8 task.

### Catatan eksekusi

- `PhotoManager.svelte` memakai state `selectedFiles` (`id`, `file`, `previewUrl`, `error`, `status`), `uploading`, `uploadProgress`, `generalError`, state drag, dan state modal hapus. Tidak ada perubahan `PhotoController`, `WebpImageService`, route, policy, skema, atau props halaman pemanggil.
- Dropzone dapat diklik, diaktifkan dengan Enter/Space, dan menerima drag/drop; input `multiple` memakai `accept="image/jpeg,image/png,image/webp"`. Diuji 4 slot: 5 file menghasilkan 4 file valid + 1 error “Melebihi sisa 4 slot foto.” dan **0 request**. PDF ditolak (“Format tidak didukung…”), file 6 MB ditolak (“Ukuran file melebihi 5 MB.”), keduanya tanpa request. Enter dan Space memicu file picker; drag/drop menambah preview.
- Preview memakai `URL.createObjectURL(file)` dan menampilkan nama, ukuran, serta hapus per item. “Bersihkan pilihan” merevoke 5 object URL; `onDestroy` membersihkan sisa URL.
- Upload memakai `router.post(uploadAction, formData, { forceFormData, preserveScroll, onProgress, ... })` dengan `photos[]`. Uji 3 file (JPG/PNG/WEBP) menampilkan progres 13% dan tombol “Mengunggah…” nonaktif; setelah sukses muncul 3 foto, 1 sampul, semua gambar termuat, sisa 1 slot, dan 3 object URL direvoke.
- Error server dipetakan per file: PNG 6001 px menghasilkan “Dimensi foto maksimal 6000 x 6000 piksel.” pada file tersebut, tanpa error umum, dengan 1 POST.
- Hapus foto memakai `<dialog>` native: fokus awal “Batal”; Escape menutup dan mengembalikan fokus ke “Hapus”; “Batal” tidak menghapus; “Hapus” menghapus sampul lalu mempromosikan foto berikutnya (3 → 2 foto).
- Batas slot: setelah 2 upload lagi menjadi 4 foto, dropzone hilang dan muncul “Batas 4 foto sudah tercapai…”. Kamar `/owner/rooms/4` menunjukkan sisa 3 slot, lalu 1 upload berhasil (sisa 2).
- State arsip: properti dengan `status=archived` + `archived_at` menampilkan “Foto tidak dapat diubah…”, menyembunyikan 4 preview, dan tidak merender kontrol upload/sampul/hapus. Kamar dengan `operational_status=archived` + `archived_at` juga menampilkan state yang sama. Keduanya dipulihkan setelah uji.
- Verifikasi visual CDP pada 1440/390 px tidak menemukan overflow atau error console. Data uji dibersihkan: database kembali ke 3 properti, 20 kamar, 0 foto, 0 fasilitas, tanpa nomor WhatsApp; file uji di `storage/app/public/property-photos` dan `room-photos` dihapus.
- Gate: `composer test` 188 test/1540 assertion (termasuk 14 test foto), `npm run check` 79 file format/128 file lint, `npm run types:check` 0 error/0 warning, `npm run build` lulus, tautan Markdown dan `git diff --check` bersih.

### Tabel task

| Task    | Status  | Bukti / catatan                                                           |
| ------- | ------- | ------------------------------------------------------------------------- |
| S05-T01 | Selesai | Validasi tipe/ukuran/jumlah; 5 file → 4 valid + 1 error slot, 0 request.  |
| S05-T02 | Selesai | Klik, Enter/Space, dan drag/drop berfungsi; input multiple.               |
| S05-T03 | Selesai | Preview nama/ukuran/hapus; 5 object URL direvoke saat dibersihkan.        |
| S05-T04 | Selesai | `router.post` + FormData; progres 13%, tombol disabled, 3 foto tersimpan. |
| S05-T05 | Selesai | PDF, 6 MB, dan dimensi 6001 px ditolak; error `photos.0` per file.        |
| S05-T06 | Selesai | `<dialog>`: fokus “Batal”, Escape, Batal, Hapus, fokus kembali.           |
| S05-T07 | Selesai | Sampul, batas 4/3, dan state arsip properti/kamar terverifikasi.          |
| S05-T08 | Selesai | Gate backend/frontend/build, 14 test foto, dan data uji bersih.           |
