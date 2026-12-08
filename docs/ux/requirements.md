# Kebutuhan Antarmuka

Dokumen ini adalah sumber aturan antarmuka. Untuk inventaris layar, alur, dan deliverables yang ditujukan kepada agen desain, gunakan [Brief Desain](design-brief.md). Brief tersebut adalah turunan dan tidak menggantikan aturan di dokumen ini atau dokumen bisnis terkait.

## Prinsip

Antarmuka harus jelas, responsif, berfokus pada data, dapat diakses dengan keyboard, dan memakai hierarki visual konsisten. Sediakan loading, empty, error, serta validation feedback untuk halaman yang memuat atau mengubah data.

## Navigasi pemilik

Area navigasi yang tercatat:

- Dasbor;
- Properti;
- Unit kamar;
- Tipe kamar dan harga;
- Booking;
- Penyewa dan masa sewa;
- Pembayaran dan perpanjangan;
- Servis/maintenance;
- Biaya operasional;
- Laporan dan keuangan;
- Pengaturan akun.

## Navigasi platform

Area Super Admin yang tercatat:

- Dasbor platform;
- Manajemen pemilik kost;
- Manajemen properti;
- Statistik platform;
- Audit dan monitoring;
- Pengaturan platform.

MVP tidak menyediakan navigasi atau login staf. Jika staf ditambahkan pada rilis berikutnya, navigasi mengikuti matriks izin yang disetujui di [Keamanan dan Akses](../security/access-control.md).

## Katalog publik

- `/` menampilkan properti aktif milik pemilik aktif yang memiliki minimal satu kamar tersedia hari ini.
- `/` adalah satu route dengan dua state visual: beranda katalog saat tidak ada kata kunci/filter, dan state hasil pencarian saat `q`/`min_price`/`max_price` aktif. Beranda memakai grid 4/3/2/1 kolom (1440/1024/768/390); state pencarian maksimum 2 kolom. Keduanya menampilkan maksimal 8 kartu per halaman.
- Card properti menampilkan foto sampul, nama, alamat, jumlah kamar tersedia, dan harga mulai dengan label “Mulai dari”. Bila belum ada foto, gunakan ilustrasi/placeholder.
- Pengunjung dapat mencari nama/alamat dan memfilter harga minimum/maksimum. Hasil memakai pagination yang mempertahankan filter pada URL, memuat 8 kartu per halaman, dan kembali ke anchor `#hasil` setelah berpindah halaman.
- Detail `/kost/{id}` menampilkan rentang harga kamar yang tersedia dengan label “Rentang harga”; bila hanya satu harga, gunakan “Mulai dari”. Deskripsi properti memakai copy statis netral dan tidak menambah field data baru.
- Shortcut budget pada katalog hanya memetakan parameter `min_price` dan `max_price` yang didukung backend. Jangan menampilkan kategori tipe atau gender kost yang tidak memiliki data.
- Detail `/kost/{id}` menampilkan nama/alamat properti, galeri foto properti, kamar yang tersedia hari ini, foto kamar, tipe/kode kamar, harga bulanan, fasilitas, deskripsi, dan tombol WhatsApp bila pemilik mengisi nomor.
- Foto publik dimuat dengan `loading="lazy"` kecuali foto utama, memakai rasio konsisten, dan memiliki alt text yang menyebut properti atau kamar.
- Menu hamburger membuka panel navigasi berisi Beranda, Cari Kost, Tentang Kami, Masuk, Daftar, dan Untuk pemilik (`/homepage`). Halaman pemilik lama tetap tersedia di `/homepage`.
- Empty state menjelaskan bahwa katalog hanya menampilkan kamar yang tersedia hari ini dan menawarkan reset filter.
- Jangan menampilkan data internal seperti `tenant_id`, email pemilik, data penyewa, booking, atau status operasional mentah.

### Identitas visual publik

- Area publik memakai palet biru `#5DBBF0` sebagai warna dominan (sekitar 60%), krem `#FFEFD2` untuk section dan card pendukung (sekitar 30%), serta oranye `#FF671A` sebagai aksen CTA, badge, dan indikator (sekitar 10%).
- Heading dan teks utama memakai navy `#0D2B45`; deskripsi dan teks sekunder memakai blue-gray `#4F6D82`. Putih hanya dipakai pada latar navy atau biru gelap yang cukup kontras.
- Header publik berwarna putih dengan aksen biru, tombol Login outline biru, dan tombol Daftar oranye; footer berwarna krem. Tema dasbor pemilik tidak berubah.
- Hero katalog memakai foto sampul properti pertama pada halaman hasil; bila tidak ada foto, tampilkan placeholder tanpa mengarang foto atau kontak.

## Foto properti dan kamar

- Pemilik mengelola foto dari halaman detail properti dan detail kamar. Maksimal 4 foto per properti dan 3 foto per kamar.
- Form unggah menerima beberapa file JPG, PNG, atau WEBP sekaligus, maksimal 5 MB per foto, dan menampilkan sisa slot.
- Dropzone dapat dipakai dengan klik, Enter/Space, atau drag/drop; file terpilih ditampilkan sebagai preview sebelum dikirim, dan file invalid diberi badge “Perlu diperbaiki” tanpa dikirim.
- Setiap foto diperkecil dan dikonversi ke WebP sebelum respons selesai; UI menampilkan status "Mengunggah…", progress bar, dan error validasi per file.
- Foto pertama otomatis menjadi sampul. Pemilik dapat menjadikan foto lain sebagai sampul; hanya satu sampul per properti/kamar.
- Menghapus foto meminta konfirmasi memakai dialog native yang dapat ditutup dengan Escape; fokus kembali ke pemicu. Bila foto sampul dihapus, foto berikutnya otomatis menjadi sampul.
- Saat slot penuh, form unggah diganti penjelasan batas dan tidak merender input file; pemilik harus menghapus foto untuk mengunggah yang baru.
- Foto tidak dapat diubah saat properti atau kamar diarsipkan; halaman menampilkan penjelasan, bukan kontrol yang gagal.
- Setiap thumbnail menampilkan dimensi dan ukuran file hasil konversi agar pemilik tahu foto sudah dioptimalkan.

## Kartu kamar

Pada tanggal pilihan, kartu kamar menjelaskan kondisi yang dihitung backend:

- **Tersedia:** nomor, tipe, harga, detail, tombol booking dan check-in.
- **Dihuni:** nama dan kontak penghuni, tanggal masuk/akhir sewa, durasi, sisa masa sewa, status pembayaran, serta aksi detail, pembayaran, perpanjangan, dan check-out.
- **Kosong dengan booking masa depan:** jadwal booking berikutnya dan periode; nama calon penyewa hanya untuk aktor yang berhak.
- **Maintenance:** indikator bahwa kamar tidak dapat digunakan.

Kartu tidak boleh menyatakan kamar tersedia untuk rentang tanggal tertentu tanpa memeriksa semua pemblokir jadwal. Definisi jadwal ada di [Ketersediaan Kamar](../business/availability.md).

## Pengingat dan laporan

Pisahkan pengingat tagihan segera jatuh tempo, tagihan terlambat, dan masa sewa mendekati akhir. Setiap kategori menampilkan data tindak lanjut yang sesuai. Pengingat hanya tampil di dashboard pemilik; aplikasi tidak mengirim pesan ke penyewa pada MVP.

Dashboard menunjukkan snapshot okupansi per tanggal, arus kas bulan berjalan, serta tren arus kas enam bulan. Halaman laporan mendukung filter properti, rentang tanggal, kamar, jenis transaksi, dan status pembayaran bila relevan. Laporan booking merangkum jumlah per status dalam periode, dan laporan maintenance merangkum pembayaran kas aktual per kategori pekerjaan. Ekspor mengikuti filter aktif. Tabel besar mendukung pencarian/filter serta pagination bila volume memerlukannya.

## Interaksi yang sensitif

- Tampilkan validasi di dekat input yang salah.
- Minta konfirmasi untuk pembatalan atau tindakan yang mengubah data keuangan/jadwal.
- Setelah aksi berhasil, tampilkan status yang bersumber dari respons backend.
- Sediakan aksesibilitas semantik dan fokus keyboard.
- Pada ponsel, navigasi dan tabel tetap dapat digunakan tanpa kehilangan informasi penting.
