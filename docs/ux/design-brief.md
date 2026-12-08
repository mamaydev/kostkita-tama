# KostKita — Inventaris Fitur dan Brief Desain

Status: dokumen kerja untuk agen desain. Disusun 8 Desember 2026 dari route, halaman, dan perilaku aplikasi yang sudah ada. Dokumen ini **bukan sumber aturan bisnis**. Aturan bisnis, keamanan, dan perhitungan keuangan tetap mengikuti dokumen yang ditautkan di bagian [Referensi](#13-referensi).

Tujuan dokumen:

- Memberi agen desain gambaran lengkap tentang fitur, layar, peran, dan alur yang sudah ada.
- Menjadi dasar untuk menentukan arah visual, information architecture, wireframe, high-fidelity, dan prototype.
- Mencegah desain menampilkan data atau kontrol yang tidak didukung backend.

## Cara memakai dokumen ini

1. Baca [Ringkasan produk](#1-ringkasan-produk), [Peran](#2-peran-dan-batas-akses), dan [Prinsip desain](#3-prinsip-desain).
2. Gunakan [Peta informasi](#5-peta-informasi) dan [Inventaris layar](#6-inventaris-layar) sebagai checklist cakupan desain.
3. Gunakan [Alur utama](#9-alur-utama-untuk-prototipe) untuk menentukan prototype yang harus dibuat lebih dulu.
4. Sebelum menggambar detail finansial, baca aturan bisnis yang ditautkan. Jangan mengarang angka, status, atau tombol yang tidak ada di inventaris.

## 1. Ringkasan produk

KostKita adalah aplikasi web SaaS untuk pemilik kost mengelola beberapa properti, kamar, booking, masa sewa, pembayaran, deposit, maintenance, biaya operasional, dan laporan. Aplikasi juga punya katalog publik untuk calon penyewa melihat kost yang memiliki kamar tersedia hari ini lalu menghubungi pemilik melalui WhatsApp.

| Aspek               | Ketentuan                             |
| ------------------- | ------------------------------------- |
| Pengguna utama      | Pemilik kost dan Super Admin platform |
| Pengguna publik     | Calon penyewa tanpa akun              |
| Bahasa              | Indonesia                             |
| Mata uang           | Rupiah (IDR)                          |
| Zona waktu          | Asia/Jakarta                          |
| Perangkat           | Ponsel, tablet, dan desktop           |
| Kanal komunikasi    | WhatsApp pemilik, bukan chat internal |
| Akun penyewa        | Tidak ada pada MVP                    |
| Akun staf/pengelola | Tidak ada pada MVP                    |

Alur nilai utama:

1. Pemilik mendaftar, memverifikasi email, lalu membuat properti, kamar, tipe kamar, harga, dan foto.
2. Calon penyewa menemukan kost di katalog publik dan menghubungi pemilik via WhatsApp.
3. Pemilik mencatat booking, melakukan check-in, mencatat pembayaran, dan mengelola masa sewa.
4. Pemilik menutup masa sewa, menyelesaikan deposit, mencatat biaya, dan membaca laporan.
5. Super Admin memantau kesehatan platform dan mengaktifkan atau menangguhkan akun pemilik.

Rujukan: [Ringkasan Produk](../product/overview.md), [Cakupan Fitur](../product/scope.md).

## 2. Peran dan batas akses

| Peran             | Bisa melihat                                                         | Bisa melakukan                                                                                                                | Tidak boleh                                                                |
| ----------------- | -------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| Pengunjung publik | Katalog, detail kost, foto publik, halaman pemilik                   | Mencari, memfilter, membuka detail, menghubungi WhatsApp                                                                      | Melihat data penyewa, booking, keuangan, atau data internal                |
| Pemilik kost      | Data tenant miliknya sendiri                                         | Mengelola properti, kamar, harga, foto, penyewa, booking, masa sewa, pembayaran, deposit, biaya, maintenance, laporan, profil | Membaca atau mengubah data pemilik lain; mengubah role/status akun sendiri |
| Super Admin       | Statistik platform, daftar pemilik, properti agregat, audit platform | Mengaktifkan atau menangguhkan akun pemilik dengan alasan dan konfirmasi                                                      | Mengedit data operasional atau finansial tenant secara bebas               |

Catatan desain:

- Jangan menampilkan menu, tombol, atau kolom yang tidak boleh diakses peran tersebut.
- Untuk aksi administratif, selalu tampilkan konsekuensi dan minta konfirmasi.
- Data publik tidak boleh memuat `tenant_id`, email pemilik, data penyewa, booking, tenancy, maintenance, atau status internal.

Rujukan: [Keamanan dan Akses](../security/access-control.md).

## 3. Prinsip desain

### Backend adalah sumber kebenaran

UI membantu pengguna memahami dan memasukkan data, tetapi keputusan akhir ada di backend. Jangan mendesain perhitungan saldo, ketersediaan, atau status yang hanya ada di frontend.

### Jangan mengarang data

Fitur yang **tidak ada** dan tidak boleh muncul sebagai kontrol palsu:

- Rating, ulasan, jumlah review, atau label “Populer” tanpa data backend.
- Kategori tipe/gender kost seperti Putra, Putri, Campur, atau Eksklusif.
- Fasilitas pada kartu katalog jika payload katalog tidak mengirimkannya.
- Chat internal, favorit, keranjang, booking online oleh penyewa, atau pembayaran online.
- Akun penyewa, login staf, atau dashboard pengelola.
- Peta lokasi, jarak, atau estimasi transportasi.
- Email, telepon, alamat kantor, atau tautan sosial yang tidak dikelola backend.
- Grafik atau tren yang tidak dihitung dari data nyata.

Jika arah desain membutuhkan salah satu hal di atas, tandai sebagai **usulan fitur baru** dan minta keputusan produk sebelum divisualisasikan sebagai fitur yang sudah ada.

### Kejelasan sebelum kepadatan

- Setiap layar punya satu tujuan utama yang terlihat jelas.
- Angka penting diberi label, satuan, dan konteks tanggal.
- Aksi destruktif dipisahkan dari aksi utama.
- Istilah bisnis konsisten: “Tagihan”, “Penerimaan”, “Deposit”, “Masa sewa”, “Maintenance”, “Arus Kas Bersih”.
- Jangan memakai “Laba Bersih” untuk laporan arus kas.

### Riwayat tidak dihapus

Desain harus mendukung koreksi dan audit:

- Perubahan status booking, masa sewa, pembayaran, deposit, dan maintenance adalah aksi eksplisit, bukan dropdown status bebas.
- Data historis tetap terlihat.
- Aksi pembatalan, check-out, settlement, dan penangguhan akun membutuhkan konfirmasi dan alasan bila diminta backend.

### Semua state harus dirancang

Setiap layar daftar, detail, dan formulir membutuhkan:

- Default.
- Loading.
- Kosong.
- Error validasi.
- Error server.
- Sukses.
- Data panjang atau teks terpotong.
- State disabled/arsip/read-only bila relevan.
- State mobile.

### Responsif dan aksesibel

- Navigasi dan tabel tetap dapat digunakan di ponsel tanpa menghilangkan informasi penting.
- Target sentuh kontrol publik minimal 44 × 44 px; fokus keyboard terlihat dan label form eksplisit.
- Fokus keyboard publik memakai ring navy 2 px dengan offset putih; jangan menghapus outline tanpa pengganti.
- Jangan mengandalkan warna saja untuk status; gunakan label teks.
- Kontras teks harus cukup, terutama teks putih di atas biru atau oranye.
- Teks pada tombol oranye memakai navy; putih tidak dipakai untuk teks kecil di atas oranye atau biru `#5DBBF0`.
- Hormati `prefers-reduced-motion`: matikan transisi/transform hover yang tidak esensial saat pengguna memintanya.

Rujukan: [Kebutuhan Antarmuka](requirements.md), [Strategi Kualitas](../quality/testing.md).

## 4. Identitas visual dan design system

### Palet publik saat ini

| Peran           | Warna     | Hex       | Penggunaan                                   |
| --------------- | --------- | --------- | -------------------------------------------- |
| Primary blue    | Biru      | `#5DBBF0` | Hero, navigasi aktif, elemen visual utama    |
| Soft cream      | Krem      | `#FFEFD2` | Background section, card pendukung, footer   |
| Accent orange   | Oranye    | `#FF671A` | CTA utama, badge, indikator, aksen           |
| Dark navy       | Navy      | `#0D2B45` | Heading dan teks utama                       |
| Muted blue gray | Blue gray | `#4F6D82` | Deskripsi dan teks sekunder                  |
| White           | Putih     | `#FFFFFF` | Teks pada latar navy/gelap, permukaan netral |

Proporsi yang diminta: sekitar 60% biru, 30% krem, 10% oranye. Krem dan putih dipakai untuk memberi napas; oranye hanya untuk hal yang perlu perhatian.

Aturan teks:

- Navy untuk heading dan teks utama.
- Blue gray untuk deskripsi.
- Putih hanya pada latar navy atau biru gelap yang cukup kontras.
- Jangan memakai putih pada `#5DBBF0` untuk teks kecil.

### Tipografi dan bentuk

- Font saat ini: Plus Jakarta Sans.
- Heading tebal dan rapat, body tetap mudah dibaca.
- Sudut membulat: card dan panel besar memakai radius 16–24 px; tombol utama berbentuk pill pada area publik.
- Foto menjadi elemen utama kartu properti dan kamar.
- Gunakan bayangan lembut, bukan bayangan gelap pekat.

### Referensi visual

Referensi yang dilampirkan: [KostKita.png](KostKita.png).

Ciri yang sudah diterapkan pada area publik:

- Header putih, logo biru, navigasi dengan underline biru, Login outline biru, Daftar oranye.
- Hero biru dengan heading navy, aksen oranye, search card putih, dan foto properti.
- Section krem untuk filter budget dan rekomendasi.
- Kartu properti putih dengan foto, badge ketersediaan biru, nama navy, alamat blue gray, harga, dan panah detail.
- Section “Mengapa memilih kami” biru dengan kartu putih.
- CTA biru dengan tombol oranye.
- Footer krem.

### Area owner dan platform

Area owner dan platform saat ini memakai shell aplikasi dengan sidebar, komponen netral, dan warna primer emerald/hijau. Palet publik biru/krem/oranye **belum otomatis berlaku** di area ini.

Keputusan yang perlu diambil: apakah desain baru akan menyatukan seluruh aplikasi dengan identitas biru/krem/oranye, atau mempertahankan area owner/platform netral dan hanya memakai brand pada area publik. Lihat [Keputusan desain](#11-keputusan-desain-yang-perlu-diambil).

### Komponen yang sudah ada dan perlu dipetakan ulang

- `PageHeader`, `Panel`, `StatCard`, `EmptyState`, `StatusBadge`, `Pagination`.
- Sidebar, breadcrumb, top bar, user menu, theme switcher.
- Tabel, filter, form field, input error, password input, select, checkbox, dialog, toast.
- `PhotoManager` untuk unggah, sampul, dan hapus foto.
- Grafik arus kas dan ringkasan okupansi pada dasbor.

## 5. Peta informasi

| Area            | Route utama                                                                                                                                             | Pengguna          | Inti                                            |
| --------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------- | ----------------------------------------------- |
| Katalog publik  | `/`                                                                                                                                                     | Publik            | Cari kost yang tersedia hari ini                |
| Detail kost     | `/kost/{id}`                                                                                                                                            | Publik            | Galeri, kamar, harga, WhatsApp                  |
| Landing pemilik | `/homepage`                                                                                                                                             | Publik            | Menjelaskan manfaat aplikasi untuk pemilik      |
| Autentikasi     | `/login`, `/register`, `/forgot-password`, `/reset-password`, `/verify-email`, `/login/challenge/{token}`, `/two-factor-challenge`, `/confirm-password` | Guest/auth        | Masuk, daftar, verifikasi, pemulihan            |
| Dasbor owner    | `/owner`                                                                                                                                                | Owner             | Ringkasan operasional dan keuangan              |
| Ketersediaan    | `/owner/availability`                                                                                                                                   | Owner             | Cek kamar per tanggal                           |
| Properti        | `/owner/properties`                                                                                                                                     | Owner             | Kelola properti, foto, kamar, tipe              |
| Kamar           | `/owner/properties/{id}/rooms`, `/owner/rooms/{id}`                                                                                                     | Owner             | Kelola kamar, fasilitas, foto, harga            |
| Tipe kamar      | `/owner/properties/{id}/room-types`                                                                                                                     | Owner             | Kelompokkan kamar dan harga                     |
| Harga           | `/owner/rooms/{id}/prices`, `/owner/room-types/{id}/prices`                                                                                             | Owner             | Riwayat dan periode tarif                       |
| Penyewa         | `/owner/residents`                                                                                                                                      | Owner             | Identitas penyewa dan riwayat                   |
| Booking         | `/owner/bookings`                                                                                                                                       | Owner             | Calon penyewa dan periode                       |
| Masa sewa       | `/owner/tenancies`, `/owner/direct-check-ins/create`                                                                                                    | Owner             | Hunian aktif, check-in, perpanjangan, check-out |
| Maintenance     | `/owner/maintenance`                                                                                                                                    | Owner             | Kerusakan, jadwal, vendor, status               |
| Tagihan         | `/owner/invoices`                                                                                                                                       | Owner             | Kewajiban sewa dan saldo                        |
| Penerimaan      | `/owner/payments`                                                                                                                                       | Owner             | Kas masuk dan alokasi                           |
| Deposit         | `/owner/deposits`                                                                                                                                       | Owner             | Jaminan, movement, settlement                   |
| Biaya           | `/owner/expenses`                                                                                                                                       | Owner             | Beban operasional dan pembayaran                |
| Laporan         | `/owner/reports`                                                                                                                                        | Owner             | Arus kas, tagihan, sewa, booking, maintenance   |
| Platform        | `/platform`                                                                                                                                             | Super Admin       | Kesehatan jaringan dan pemilik                  |
| Pengaturan      | `/settings/profile`, `/settings/security`, `/settings/appearance`                                                                                       | Owner/Super Admin | Profil, keamanan, tema                          |

## 6. Inventaris layar

### 6.1 Publik

#### `/` — Katalog kost

Tujuan: membantu calon penyewa menemukan kost yang memiliki kamar tersedia hari ini dan membuka detail atau menghubungi pemilik.

Blok utama:

- Header publik: logo, navigasi Beranda/Cari Kost/Tentang Kami, Login, Daftar, tautan Untuk Pemilik.
- Hero biru: badge katalog, heading, deskripsi, tiga trust chip, foto properti pertama atau placeholder, search card.
- Search card: kata kunci nama/alamat, harga minimum, harga maksimum, tombol Cari Kost, tombol Reset bila ada filter.
- Bar budget: Semua Harga, < Rp 1 jt, Rp 1–2 jt, Rp 2–3 jt, > Rp 3 jt.
- Hasil: jumlah kost, rentang yang ditampilkan, catatan ketersediaan hari ini.
- Kartu properti: foto sampul atau placeholder, badge jumlah kamar tersedia, nama, alamat, harga mulai, panah detail.
- Section Mengapa Memilih Kami: ketersediaan nyata, harga transparan, hubungi langsung.
- CTA bawah: Mulai Cari Kost dan Untuk Pemilik Kost.
- Footer: deskripsi, navigasi, tautan pemilik, catatan kontak WhatsApp.

Data yang boleh tampil:

- Nama dan alamat properti.
- Jumlah kamar tersedia hari ini.
- Harga bulanan minimum/maksimum dari kamar yang tersedia.
- Foto sampul properti.

Aksi:

- Submit pencarian dan filter harga.
- Pilih rentang budget.
- Reset filter.
- Buka detail properti.
- Pindah halaman lewat pagination.
- Login/daftar.
- Buka landing pemilik.

State:

- Tidak ada hasil: jelaskan bahwa katalog hanya menampilkan kamar tersedia hari ini dan tawarkan reset.
- Error validasi harga maksimum lebih kecil dari minimum.
- Foto belum ada: placeholder, bukan foto karangan.
- Loading saat navigasi.
- Mobile: hero foto disembunyikan, search card bertumpuk, kartu satu kolom.

Catatan desain:

- Jangan menambahkan rating, review, favorit, atau tipe kost.
- Badge harus menyatakan ketersediaan nyata, bukan label marketing.
- Harga harus jelas “per bulan” dan rentang bila berbeda.

#### `/kost/{id}` — Detail kost

Tujuan: memberi keyakinan sebelum menghubungi pemilik.

Blok utama:

- Breadcrumb Katalog / nama properti.
- Tombol kembali ke katalog.
- Galeri properti: foto utama, jumlah foto, thumbnail.
- Panel informasi: badge jumlah kamar tersedia, nama, alamat, harga mulai, deskripsi singkat, CTA WhatsApp atau pesan bahwa nomor belum tersedia, dua catatan kepercayaan.
- Daftar kamar tersedia: foto, badge Tersedia, jumlah foto, nama/tipe, kode, harga bulanan, deskripsi, fasilitas, tautan tanya kamar.
- Empty state bila tidak ada kamar.
- Footer publik.

Aksi:

- Buka foto ukuran penuh.
- Hubungi pemilik via WhatsApp.
- Tanya kamar tertentu via WhatsApp dengan pesan yang sudah terisi.
- Kembali ke katalog.

State:

- Properti tanpa foto: panel placeholder.
- Pemilik tanpa nomor WhatsApp: pesan jelas, bukan tombol mati.
- Tidak ada kamar tersedia: empty state dan CTA tanya ketersediaan.
- Properti tidak valid/arsip: 404.

Catatan desain:

- Nomor WhatsApp jangan ditampilkan mentah sebagai teks utama; gunakan CTA.
- Jangan menampilkan data penyewa atau booking.
- Fasilitas hanya dari data kamar.

#### `/homepage` — Landing pemilik

Tujuan: menjelaskan nilai aplikasi kepada pemilik kost dan mengarahkan ke daftar/masuk.

Blok saat ini:

- Hero “Kelola properti dan operasional kost dengan lebih rapi”.
- Section fitur.
- Langkah penggunaan.
- Penjelasan isolasi tenant, audit perubahan, kas aktual, dan jadwal konsisten.
- CTA daftar/masuk.
- Footer.

Status desain:

- Halaman ini masih memakai desain lama dan belum diselaraskan dengan palet publik baru.
- Keputusan desain: apakah halaman ini ikut di-redesign sebagai bagian dari brand publik, atau tetap menjadi halaman penjelas produk yang terpisah.

### 6.2 Autentikasi dan akun

| Layar                  | Tujuan                                        | Blok dan field utama                                                 | State penting                                                 |
| ---------------------- | --------------------------------------------- | -------------------------------------------------------------------- | ------------------------------------------------------------- |
| Login                  | Masuk dengan email dan kata sandi             | Email, kata sandi, ingat saya, lupa kata sandi, tautan daftar        | Error kredensial, status challenge terkirim, loading          |
| Daftar                 | Membuat akun pemilik                          | Nama, email, kata sandi, ulangi kata sandi, tautan masuk             | Error validasi, password rules, loading                       |
| Cek email              | Memberi tahu bahwa tautan masuk sudah dikirim | Email tujuan, instruksi, kirim ulang, cooldown 60 detik, ganti email | Sukses, gagal kirim, cooldown                                 |
| Konfirmasi masuk       | Menyelesaikan login lewat tautan email        | Konteks perangkat/browser, tombol konfirmasi                         | Token valid, kedaluwarsa, sudah dipakai, error                |
| Verifikasi email       | Meminta verifikasi alamat email               | Status verifikasi, kirim ulang                                       | Terverifikasi, menunggu, gagal                                |
| Lupa kata sandi        | Meminta tautan reset                          | Email                                                                | Email terkirim, email tidak ditemukan (tetap netral), loading |
| Reset kata sandi       | Mengatur kata sandi baru                      | Email/token, kata sandi baru, konfirmasi                             | Token invalid/expired, validasi password                      |
| Autentikasi dua faktor | Meminta kode 2FA                              | Kode OTP atau kode pemulihan                                         | Salah, kedaluwarsa, mode recovery                             |
| Konfirmasi kata sandi  | Membuka pengaturan keamanan                   | Kata sandi saat ini                                                  | Salah, loading                                                |
| Profil                 | Mengubah nama dan email                       | Nama, email, status verifikasi                                       | Sukses, validasi, email berubah butuh verifikasi              |
| Keamanan               | Mengubah kata sandi dan 2FA                   | Kata sandi saat ini/baru, setup 2FA, recovery codes                  | Sukses, error, modal setup                                    |
| Tampilan               | Memilih tema                                  | Terang, gelap, ikuti perangkat                                       | Preferensi tersimpan                                          |

Catatan desain:

- Alur login memakai challenge email; jangan mendesain login yang langsung masuk setelah submit kredensial.
- Halaman konfirmasi login harus terasa aman dan menjelaskan bahwa tautan terikat browser.
- Pesan error jangan membocorkan apakah email terdaftar.
- Desain harus mencakup state loading dan cooldown.

### 6.3 Shell owner dan dasbor

#### Shell aplikasi

- Sidebar dapat diciutkan menjadi ikon.
- Grup navigasi owner: Ringkasan, Operasional, Data kost, Keuangan, Akun.
- Grup navigasi platform: Ringkasan, Jaringan, Pengawasan, Akun.
- Top bar: breadcrumb, pencarian/aksi kontekstual bila ada, theme switcher, user menu.
- Mobile: sidebar menjadi sheet/drawer; konten tetap dapat dibaca.
- Tema owner: terang, gelap, dan ikuti perangkat.

#### `/owner` — Dasbor pemilik

Tujuan: memberi gambaran cepat kondisi operasional dan keuangan.

Blok:

- Sapaan pemilik dan tanggal acuan.
- Kartu statistik: okupansi kamar, kas masuk bulan ini, kas keluar bulan ini, tagihan belum lunas.
- Grafik arus kas enam bulan: kas masuk dan kas keluar per bulan.
- Panel kesehatan hunian: occupied, available, maintenance-blocked, occupancy percent.
- Aksi cepat: pekerjaan yang sering dilakukan.
- Pengingat: tagihan jatuh tempo ≤ 7 hari, tagihan terlambat, masa sewa berakhir ≤ 30 hari, refund deposit lewat deadline, klaim deposit tertahan.
- Properti terbaru dan aktivitas terbaru.

State:

- Belum ada properti/kamar: empty state yang mengarahkan ke pembuatan properti.
- Tidak ada pengingat: empty state positif.
- Data keuangan nol: tampilkan nol dengan konteks, bukan grafik kosong tanpa penjelasan.

Catatan desain:

- Bedakan “kas” dari “tagihan”. Angka dashboard adalah kas aktual dan saldo tagihan, bukan laba.
- Okupansi adalah snapshot hari ini.

### 6.4 Properti, kamar, tipe, dan harga

#### `/owner/properties` — Daftar properti

- Filter pencarian nama/alamat dan status.
- Daftar properti: nama, alamat, status, jumlah kamar/tipe, aksi buka/edit.
- Tombol tambah properti.
- Empty state saat belum ada properti.

#### `/owner/properties/create` dan edit

- Field: nama properti, alamat.
- Aksi simpan dan batal.
- Validasi inline.
- Setelah simpan, arahkan ke detail properti.

#### `/owner/properties/{id}` — Detail properti

- Informasi properti: nama, alamat, status, jumlah kamar, jumlah tipe.
- Pengelola foto properti: maksimal 4 foto, unggah beberapa file, pilih sampul, hapus dengan konfirmasi, tampilkan dimensi dan ukuran file.
- Pintasan ke daftar kamar dan tipe kamar.
- Panel arsip properti dengan konfirmasi dan konsekuensi.

#### `/owner/properties/{id}/rooms` — Daftar kamar

- Konteks properti.
- Daftar kamar: kode, tipe, status operasional, harga aktif, aksi detail/edit/arsip.
- Tombol tambah kamar.
- Empty state.

#### Kamar create/edit

- Kode kamar.
- Tipe kamar opsional.
- Status operasional: dapat disewakan atau tidak beroperasi.
- Deskripsi.
- Fasilitas (daftar label, maksimal 30).
- Aksi simpan/batal.
- Peringatan bila status tidak beroperasi sementara ada booking/tenancy/maintenance aktif.

#### Detail kamar

- Informasi kamar: kode, tipe, status, deskripsi, fasilitas.
- Harga aktif dan tanggal berlaku.
- Riwayat tarif.
- Pengelola foto kamar: maksimal 3 foto, sampul, hapus.
- Arsip kamar.
- Pintasan ke booking/tenancy terkait bila ada.

#### Tipe kamar

- Daftar tipe: nama, deskripsi, status, jumlah kamar, tautan harga.
- Create/edit: nama dan deskripsi.
- Arsip tipe.
- Harga dapat dikelola per tipe atau per kamar.

#### Harga kamar/tipe

- Harga aktif saat ini.
- Riwayat periode tarif: nominal, berlaku dari, berlaku sampai, status.
- Tambah tarif baru: nominal bulanan, tanggal mulai, tanggal akhir opsional.
- Edit hanya untuk tarif yang belum berlaku; tarif yang sudah berlaku tidak ditulis ulang.
- Akhiri periode tarif.

Catatan desain:

- Tampilkan tanggal dan nominal dengan jelas; jangan memakai grafik yang menyiratkan proyeksi.
- Bedakan “harga katalog” dan “harga kesepakatan” pada booking/tenancy.
- Foto adalah bagian penting; desain harus menunjukkan slot kosong, progress upload, error per file, dan state arsip.

### 6.5 Penyewa, booking, dan masa sewa

#### `/owner/residents` — Penyewa

- Pencarian nama/kontak.
- Opsi tampilkan arsip.
- Daftar penyewa: nama, WhatsApp, kontak, status arsip.
- Tambah/edit penyewa: nama lengkap, nomor WhatsApp, kontak tambahan, catatan.
- Detail penyewa: profil, riwayat masa sewa, riwayat booking, aksi edit/arsip.

#### `/owner/bookings` — Booking

- Filter status, properti, kamar, dan rentang tanggal.
- Daftar booking: penyewa, properti/kamar, periode, status, harga kesepakatan, deposit.
- Tambah booking: pilih properti/kamar, tanggal rencana masuk/keluar, penyewa lama atau baru, harga kesepakatan, deposit, catatan.
- Detail booking: status, properti/kamar, penyewa, periode, harga, deadline check-in, catatan, deposit account, tenancy terkait.
- Aksi: konfirmasi, batalkan, perpanjang grace period, check-in.

State:

- Pending, confirmed, checked_in, cancelled, no_show.
- Deadline lewat/expired.
- Tombol aksi hanya muncul bila diizinkan backend.

#### `/owner/tenancies` — Masa sewa

- Filter status, properti, kamar.
- Daftar masa sewa: penyewa, kamar, periode rencana/aktual, status, harga.
- Detail: status, tanggal, harga, billing anchor, syarat pembayaran, catatan, invoice, deposit, riwayat.
- Aksi: aktivasi tenancy terjadwal, perpanjangan, check-out, pembatalan tenancy terjadwal.
- Check-in langsung: pilih kamar, penyewa lama/baru, tanggal, harga, deposit, syarat pembayaran, catatan.

Catatan desain:

- Booking dan masa sewa adalah dua entitas berbeda; jangan digabung menjadi satu status.
- Tampilkan konsekuensi jadwal saat check-in, perpanjangan, dan check-out.
- Jangan membuat tombol “hapus” untuk histori.

### 6.6 Maintenance, tagihan, penerimaan, deposit, dan biaya

#### `/owner/maintenance` — Maintenance

- Filter properti dan status.
- Form laporan: properti, kamar opsional, kategori, deskripsi, centang memblokir kamar, jadwal mulai/selesai, vendor.
- Daftar pekerjaan: properti/kamar, kategori, status, jadwal, vendor, dampak ketersediaan.
- Detail: deskripsi, jadwal, status, biaya terkait, aksi jadwalkan, selesaikan, batalkan.

State:

- reported, scheduled, completed, cancelled.
- Konflik jadwal harus ditampilkan sebagai error yang jelas.
- Pembayaran biaya maintenance dicatat terpisah dari penyelesaian pekerjaan.

#### `/owner/invoices` — Tagihan

- Filter properti, tenancy, status saldo, due date.
- Daftar tagihan: nomor, penyewa/kamar, periode, due date, total, saldo, status.
- Detail: line items, periode, due date, alokasi pembayaran, settlement deposit, saldo.
- Aksi: buat penyesuaian debit/kredit dengan alasan dan referensi.

#### `/owner/payments` — Penerimaan

- Filter periode, metode, properti, status.
- Daftar penerimaan: tanggal, nomor/referensi, nominal, metode, alokasi.
- Catat penerimaan: nominal aktual, tanggal/jam, metode, referensi, bukti, alokasi ke satu atau beberapa tagihan/deposit.
- Detail: receipt, alokasi sewa, pergerakan deposit, bukti, refund.
- Aksi refund sewa dengan alasan, tanggal, metode, referensi, bukti.

Catatan desain:

- Alokasi harus terlihat sebagai komposisi nominal, bukan angka tunggal.
- Tampilkan sisa saldo sebelum/sesudah alokasi.
- Jangan menyiratkan pembayaran online; ini pencatatan transfer yang sudah terjadi.

#### `/owner/deposits` — Deposit jaminan

- Daftar akun deposit: penyewa/kamar, nominal wajib, saldo, status.
- Detail: saldo liability, movement history, update nominal deposit, settlement, rekonsiliasi kelebihan dana eksternal, refund.
- Buat settlement: pilih invoice/klaim, isi item, dasar kesepakatan, bukti inspeksi, deadline.
- Detail settlement: status, item, bukti, deadline, notifikasi WhatsApp manual, approve/cancel, finalisasi klaim tertahan, refund.

Catatan desain:

- Ini area paling kompleks. Gunakan pola bertahap: ringkasan saldo → item settlement → aksi.
- Deadline hari ke-7 dan hari ke-30 harus terlihat sebagai tanggal, bukan hanya label.
- Jangan mendesain refund otomatis.

#### `/owner/expenses` — Biaya

- Filter properti/status/jenis.
- Daftar biaya: properti/kamar, kategori, deskripsi, nominal, tanggal, status bayar.
- Catat biaya: properti, kamar opsional, kategori, deskripsi, nominal owed, tanggal transaksi, vendor/metode.
- Detail: rincian, edit selama belum dibayar, catat pembayaran, riwayat pembayaran.
- Biaya maintenance dapat terhubung ke pekerjaan maintenance.

### 6.7 Laporan

#### `/owner/reports` — Indeks laporan

Kartu laporan:

- Arus kas.
- Saldo tagihan.
- Masa sewa.
- Booking.
- Maintenance.

#### `/owner/reports/{report}` — Detail laporan

- Filter: properti, kamar, rentang tanggal, tipe transaksi/status sesuai laporan.
- Tabel data dengan total/subtotal.
- Pagination 50 baris.
- Ekspor XLSX dan PDF.
- Catatan bahwa arus kas adalah kas aktual, bukan laba bersih.
- Batas ekspor 5.000 baris; tampilkan error 422 yang ramah bila filter terlalu luas.

State:

- Tidak ada data pada filter.
- Loading.
- Error ekspor.
- Tabel panjang di mobile: pilih strategi card ringkas, kolom prioritas, atau scroll horizontal yang jelas.

### 6.8 Platform (Super Admin)

#### `/platform` — Dasbor platform

- Jumlah pemilik aktif/suspended, properti, kamar, tenant, tenancy aktif, pemilik baru.
- Ringkasan kesehatan jaringan.
- Pemilik terbaru.
- Aktivitas platform terbaru.

#### `/platform/owners` — Daftar pemilik

- Pencarian dan filter status.
- Tabel pemilik: nama, email, status, tenant, jumlah properti, tanggal daftar.
- Pagination.
- Detail pemilik: profil, status verifikasi, properti dan jumlah kamar.
- Aksi aktifkan/suspend dengan alasan dan konfirmasi.

#### `/platform/statistics` — Statistik

- Ringkasan inventor: pemilik, properti, kamar, tenancy.
- Tren pertumbuhan pemilik.
- Okupansi per properti.
- Read-only; tidak membuka detail operasional tenant.

#### `/platform/audit` — Audit dan monitoring

- Filter aksi dan rentang tanggal.
- Tabel jejak audit: waktu, aktor, aksi, subjek, ringkasan.
- Empty state.

### 6.9 Pengaturan

| Layar    | Isi                                  | Catatan desain                         |
| -------- | ------------------------------------ | -------------------------------------- |
| Profil   | Nama, email, status verifikasi       | Perubahan email membutuhkan verifikasi |
| Keamanan | Ubah kata sandi, 2FA, recovery codes | Konfirmasi kata sandi sebelum akses    |
| Tampilan | Terang, gelap, ikuti perangkat       | Desain owner harus punya state gelap   |

## 7. Status, badge, dan format data

Gunakan badge dengan label teks dan tone yang konsisten. Jangan mengandalkan warna saja.

| Tone    | Contoh status                                                      | Makna visual                        |
| ------- | ------------------------------------------------------------------ | ----------------------------------- |
| Success | active, paid, completed, checked_in, rentable, approved, settled   | Kondisi sehat/selesai               |
| Info    | confirmed, initiated                                               | Berjalan/menunggu proses berikutnya |
| Warning | scheduled, pending, partial, reported, pending_approval, unpaid    | Perlu perhatian atau belum selesai  |
| Danger  | overdue, cancelled, no_show, terminated, suspended, out_of_service | Risiko, gagal, atau tidak aktif     |
| Neutral | archived, draft                                                    | Tidak aktif/draf                    |

Label status yang sudah ada di aplikasi mencakup:

- Properti/kamar: aktif, diarsipkan, dapat disewakan, tidak beroperasi.
- Booking: menunggu, dikonfirmasi, sudah check-in, dibatalkan, tidak hadir.
- Masa sewa: terjadwal, aktif, selesai, dihentikan, dibatalkan.
- Tagihan: belum dibayar, dibayar sebagian, lunas, terlambat.
- Maintenance: dilaporkan, terjadwal, selesai, dibatalkan.
- Platform: aktif, ditangguhkan.

Format data:

- Rupiah: `Rp1.500.000` tanpa desimal; nominal besar boleh disingkat pada grafik, tetapi angka lengkap harus tersedia.
- Tanggal: `8 Des 2026`; rentang tanggal memakai en dash.
- Waktu: tanggal + jam, zona Asia/Jakarta.
- Persentase: satu angka desimal bila perlu.
- Nomor WhatsApp: tampil sebagai CTA, bukan teks mentah.
- Foto: tampilkan dimensi dan ukuran hasil konversi WebP pada pengelola foto.

## 8. Pola lintas layar

### Navigasi

- Sidebar owner dengan grup yang jelas; item aktif terlihat.
- Breadcrumb pada halaman detail.
- Mobile: drawer/sheet, item yang sama, tidak ada fitur yang hilang.
- User menu berisi profil, pengaturan, dan logout.

### Tabel dan daftar

- Filter di atas tabel, jelas dan dapat direset.
- Kolom utama: identitas, konteks (properti/kamar), status, angka, aksi.
- Nominal rata kanan; tanggal dan status mudah dipindai.
- Aksi baris tidak boleh tersembunyi tanpa alternatif keyboard.
- Pagination mempertahankan filter.
- Empty state menjelaskan mengapa kosong dan apa langkah berikutnya.
- Mobile: card list atau tabel dengan kolom prioritas; jangan memaksa tabel desktop mengecil.

### Formulir

- Label di atas field, bukan placeholder sebagai satu-satunya label.
- Bantuan singkat untuk field yang kompleks.
- Error di dekat field, ringkasan error di atas bila perlu.
- Tombol utama jelas; tombol batal sekunder.
- State processing/disabled saat submit.
- Konfirmasi untuk aksi destruktif dan aksi yang mengubah uang/jadwal.
- Setelah sukses, tampilkan toast dan arahkan ke halaman yang relevan.

### Dialog dan konfirmasi

- Gunakan dialog untuk konfirmasi arsip, pembatalan, check-out, settlement, refund, dan suspend.
- Jelaskan konsekuensi, bukan hanya “Apakah Anda yakin?”.
- Minta alasan bila backend mewajibkan.

### Foto

- Maksimal 4 foto properti dan 3 foto kamar.
- Input JPG/PNG/WEBP, maksimal 5 MB per file.
- Konversi WebP terjadi sinkron; tampilkan progress.
- Satu sampul per properti/kamar.
- Hapus foto dengan konfirmasi; jika sampul dihapus, foto berikutnya menjadi sampul.
- Tampilkan slot kosong dan batas jumlah.
- Properti/kamar arsip tidak dapat diubah fotonya; jelaskan, jangan tampilkan kontrol yang gagal.

### Empty, loading, error

Setiap layar harus punya copy yang spesifik:

- Empty pertama kali: ajakan membuat data.
- Empty karena filter: jelaskan filter dan tawarkan reset.
- Error: apa yang gagal, apa yang bisa dilakukan, dan apakah data aman.
- Loading: skeleton atau spinner yang tidak menggeser layout.

## 9. Alur utama untuk prototipe

Prioritas 1 — akuisisi publik:

1. Katalog → cari/filter → buka detail → WhatsApp.
2. Katalog tanpa hasil → reset filter.

Prioritas 2 — onboarding pemilik:

3. Daftar → verifikasi email → login challenge → dasbor kosong → buat properti → unggah foto → buat kamar/tipe/harga.

Prioritas 3 — operasional inti:

4. Booking → konfirmasi → check-in → masa sewa aktif.
5. Catat penerimaan → alokasi ke tagihan → saldo berubah.
6. Check-out → settlement deposit → refund/klaim.

Prioritas 4 — kontrol dan laporan:

7. Laporkan maintenance → jadwalkan → selesaikan → catat biaya.
8. Filter laporan → lihat total → ekspor XLSX/PDF.

Prioritas 5 — platform:

9. Super Admin → cari pemilik → buka detail → suspend/aktifkan dengan alasan.

Untuk setiap alur, desain harus menunjukkan state sukses, error, dan batal.

## 10. Batas produk (non-goals)

Jangan memasukkan hal berikut ke desain seolah-olah sudah ada:

- Akun, login, atau dashboard penyewa.
- Booking atau pembayaran online oleh penyewa.
- Chat internal, notifikasi otomatis ke penyewa, atau integrasi WhatsApp API.
- Rating, ulasan, favorit, atau rekomendasi berbasis algoritma.
- Kategori tipe/gender kost.
- Peta, geocoding, atau perhitungan jarak.
- Media sosial, email perusahaan, atau nomor telepon publik.
- Multi-bahasa atau multi-mata uang.
- Role staf/pengelola dengan izin terbatas.
- Edit data operasional/finansial tenant oleh Super Admin.

Jika ingin menambahkan salah satunya, itu keputusan produk baru dan harus dicatat sebelum desain final.

## 11. Keputusan desain yang perlu diambil

1. **Apakah area owner/platform ikut memakai palet biru/krem/oranye?**
    - Opsi A: seluruh aplikasi memakai brand publik.
    - Opsi B: publik memakai brand; owner/platform tetap netral/emerald.
    - Dampak: konsistensi brand vs biaya redesign dan kerumitan dark mode.

2. **Apakah `/homepage` ikut di-redesign?**
    - Halaman ini adalah landing pemilik, bukan katalog publik.
    - Opsi: selaraskan dengan brand publik, atau pertahankan sebagai halaman produk terpisah.

3. **Bagaimana tabel finansial di ponsel?**
    - Card ringkas per baris.
    - Tabel dengan kolom prioritas dan detail yang dapat diperluas.
    - Scroll horizontal dengan kolom pertama sticky.

4. **Seberapa padat dasbor?**
    - Ringkasan satu layar dengan angka utama dan pengingat.
    - Dashboard analitis dengan grafik lebih besar dan lebih banyak metrik.

5. **Apakah katalog publik perlu menampilkan fasilitas di kartu?**
    - Saat ini payload katalog belum mengirim fasilitas.
    - Jika ingin ditampilkan, backend harus diperluas lebih dulu; jangan membuat chip fasilitas palsu.

6. **Apakah publik mendukung dark mode?**
    - Saat ini publik dirancang terang dengan palet brand.
    - Owner memiliki pengaturan terang/gelap/ikuti perangkat.

7. **Gaya copywriting**
    - Formal dan operasional untuk owner.
    - Lebih hangat dan aspirational untuk publik.
    - Tentukan mana yang berlaku di auth dan error state.

8. **Foto dan placeholder**
    - Rasio foto properti dan kamar.
    - Gaya placeholder saat belum ada foto.
    - Apakah foto publik memakai crop seragam atau aspect ratio asli.

## 12. Deliverables untuk agen desain

Minimal:

- Peta information architecture final.
- Wireframe low-fidelity untuk semua layar di [Inventaris layar](#6-inventaris-layar).
- High-fidelity desktop dan mobile untuk alur prioritas 1–3.
- Komponen dan state: tombol, input, select, date picker, table, card, badge, modal, toast, pagination, empty/loading/error, photo uploader, chart.
- Prototype klik untuk alur katalog → WhatsApp, onboarding, booking → check-in, dan pembayaran.
- Desain state gelap untuk area owner jika brand diterapkan.
- Catatan handoff: spacing, token warna, tipografi, breakpoint, perilaku responsif, copy, dan pemetaan data.

Untuk setiap layar, sertakan:

- Default.
- Empty.
- Loading.
- Error validasi.
- Error server.
- Sukses.
- Data panjang/teks terpotong.
- Mobile.
- State arsip/disabled/read-only bila ada.

## 13. Referensi

Dokumen produk dan aturan:

- [Indeks Dokumentasi](../README.md)
- [Ringkasan Produk](../product/overview.md)
- [Cakupan Fitur](../product/scope.md)
- [Kebutuhan Antarmuka](requirements.md)
- [Keamanan dan Akses](../security/access-control.md)
- [Ketersediaan Kamar](../business/availability.md)
- [Booking dan Masa Sewa](../business/booking-tenancy.md)
- [Keuangan dan Laporan](../business/finance.md)
- [Perawatan dan Biaya Operasional](../business/maintenance.md)
- [Kontrak Route dan Action](../architecture/route-actions.md)
- [ADR-005 Foto Properti dan Kamar](../decisions/ADR-005-property-photo-gallery.md)
- [Strategi Kualitas](../quality/testing.md)

Referensi visual:

- [KostKita.png](KostKita.png) — gambar referensi tampilan publik yang dilampirkan.
