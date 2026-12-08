# Keamanan dan Akses

## Role dan status keputusan

| Aktor          | Izin yang tercatat                                                                                                                                                        | Status                                                                                   |
| -------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| Pemilik kost   | Mengelola properti/kamar, booking, penyewa, pembayaran, perawatan, laporan, serta kontak tenant melalui WhatsApp                                                          | MVP                                                                                      |
| Super Admin    | Melihat daftar dan status seluruh pemilik; mengaktifkan/menonaktifkan akun; mengelola akun sesuai kewenangan; melihat statistik jumlah pemilik aktif, properti, dan kamar | Baseline; akses ke data operasional lintas tenant harus punya alasan dan batas eksplisit |
| Pengelola/staf | Akun dengan akses terbatas                                                                                                                                                | Tidak memiliki login pada MVP                                                            |
| Penyewa        | Dicatat oleh pemilik; tidak memiliki akun atau akses aplikasi                                                                                                             | Tidak memiliki login                                                                     |

MVP hanya memiliki dua role login: Super Admin dan Pemilik Kost. Jangan membuat route atau akun login staf pada MVP; jika kebutuhan itu muncul untuk rilis berikutnya, tentukan matriks izinnya terlebih dahulu.

Super Admin tidak boleh mengubah catatan sewa atau finansial tenant secara otomatis. Tindakan administratif terhadap data operasional hanya boleh dilakukan melalui izin yang eksplisit dan audit trail.

## Isolasi tenant dan otorisasi

- Pemilik hanya dapat membaca atau mengubah data tenant miliknya.
- Setiap operasi membaca kepemilikan dari identitas terautentikasi dan relasi database, bukan mempercayai ID yang dikirim UI.
- Terapkan pemeriksaan ownership pada policy/otorisasi dan jalur backend yang memuat atau mengubah resource.
- Terapkan scoping tenant pada query dan ekspor agar ID langsung tidak membuka data tenant lain.
- Uji pemilik A tidak dapat membaca, mengubah, atau mengekspor resource pemilik B.
- Super Admin memakai jalur izin platform yang eksplisit. Perubahan data tenant harus tercatat; akses administratif tidak boleh menjadi bypass tersembunyi.

Pemeriksaan selesai bila setiap resource tenant-owned mengembalikan penolakan/not-found yang aman saat diminta aktor tanpa hak dan tidak menghasilkan data silang pada halaman, API, maupun file.

## Katalog publik

- `/` dan `/kost/{property}` dapat diakses tanpa login dan hanya mengirim field publik: nama/alamat properti, jumlah kamar tersedia, tipe/kode kamar, harga bulanan, fasilitas, deskripsi, foto properti/kamar, dan nomor WhatsApp pemilik bila diisi.
- Foto publik hanya disajikan melalui `GET /media/photos/{photo}`. Route mengembalikan 404 bila properti diarsipkan, pemilik tidak aktif, kamar diarsipkan, atau file hilang; jangan mengekspos path storage langsung atau symlink `/storage`.
- Jangan mengirim `tenant_id`, `owner_user_id`, email pemilik, data penyewa, booking, tenancy, maintenance, atau status internal ke props halaman publik.
- Hanya properti `active` milik pemilik `active` yang tampil; properti tanpa kamar tersedia disembunyikan dari daftar. Properti yang tidak valid menghasilkan 404 pada detail.
- Nomor WhatsApp bersifat opsional, disimpan pada tenant, dan diisi pemilik melalui pengaturan profil. Nomor hanya tampil setelah diisi dan dinormalisasi ke format `62` sebelum dipakai pada tautan `wa.me`.
- Katalog tidak menyediakan akun, login, booking, atau penyimpanan data calon penyewa. Komunikasi lanjutan terjadi di luar aplikasi melalui WhatsApp.

## Autentikasi dan sesi

Login web KostKita memakai JWT dan challenge email:

- Setelah email dan kata sandi valid (dan autentikasi dua faktor bila diaktifkan), backend membuat challenge sekali pakai yang terikat pada browser asal dan mengirim tautannya ke email pemilik. Login selesai hanya setelah tautan dikonfirmasi.
- Tautan challenge berlaku 15 menit, hanya dapat dipakai sekali, membuka halaman konfirmasi sebelum token dipakai, dan dapat dikirim ulang setelah cooldown 60 detik. Halaman konfirmasi mencegah pemindai email menyelesaikan login.
- Jika pengiriman email challenge gagal, login tidak diteruskan. Halaman challenge menampilkan error yang jelas dan menyediakan kirim ulang; jangan pernah melanjutkan login tanpa verifikasi.
- Access token JWT berlaku 8 jam; refresh token opaque berlaku 12 jam secara sliding dan dirotasi setiap kali dipakai. Keduanya disimpan di cookie HttpOnly; semua mutasi tetap memerlukan proteksi CSRF.
- Browser yang aktif memperbarui access token secara diam-diam. Jika tidak ada access atau refresh token yang valid, login berikutnya memerlukan challenge email baru.
- "Ingat saya di perangkat ini" hanya menyimpan alamat email di cookie. Kata sandi tidak disimpan dan challenge email tidak dilewati.
- Logout, reset kata sandi, perubahan kata sandi, dan penangguhan akun mencabut seluruh sesi JWT akun tersebut. Perubahan kata sandi dari halaman pengaturan menerbitkan ulang sesi untuk browser yang sedang dipakai.
- Tautan verifikasi akun menerbitkan JWT dan langsung membuka dashboard, kecuali akun sedang ditangguhkan. Verifikasi email dan challenge login adalah state terpisah; challenge login tidak mengubah `email_verified_at`.
- Endpoint JSON/API tidak menerbitkan JWT. Hanya alur web yang menyelesaikan challenge.

Persyaratan yang tetap berlaku:

- hashing kata sandi yang aman;
- rate limiting untuk login, pengiriman ulang challenge, dan endpoint sensitif;
- proteksi CSRF untuk semua mutasi berbasis cookie;
- pembatasan fitur administratif berdasarkan role.

Rincian implementasi ada di `config/jwt.php`, `app/Services/JwtService.php`, dan `app/Services/LoginChallengeService.php`; batas arsitektur mengikuti [Arsitektur Sistem](../architecture/overview.md).

## Perlindungan input dan operasi

- Semua input divalidasi backend sebelum tersimpan.
- Cegah broken access control, IDOR, SQL injection, XSS, CSRF, brute force, mass assignment, paparan informasi sensitif, dan ekspor tanpa izin.
- Operasi pembayaran, booking, perpanjangan, dan perubahan administratif memakai transaksi/konkurensi yang sesuai.
- Rahasia kredensial berada di konfigurasi environment/secret store, bukan source code.
- Catat audit untuk perubahan finansial serta tindakan administratif penting.

### Foto properti dan kamar

- Upload, pemilihan sampul, dan penghapusan foto hanya untuk pemilik aktif pada tenant pemiliknya; backend mengambil tenant dari user terautentikasi dan memeriksa ownership parent, bukan `tenant_id` dari form.
- Foto hanya dapat ditulis pada properti aktif; foto kamar juga ditolak bila kamarnya diarsipkan. Batas 4 foto per properti dan 3 per kamar diperiksa ulang di dalam transaksi dengan lock pada properti.
- Validasi backend menerima JPG, PNG, atau WEBP maksimal 5 MB dan dimensi maksimal 6000 × 6000 piksel. File diperiksa ulang sebagai gambar dan dikonversi ke WebP; konten yang tidak valid ditolak tanpa menyimpan record atau file.
- Bukti deposit berupa gambar mengikuti konversi WebP; PDF tetap PDF. Batas 10 MB bukti deposit tidak berubah dan file tetap berada di storage privat dengan route tenant-scoped.
- Hapus file fisik setelah record foto dihapus. Jangan menyimpan path storage publik pada props halaman publik; gunakan route `media.photos.show`.

Pemeriksaan keamanan dan daftar verifikasi untuk area bisnis terdapat di [Strategi Kualitas](../quality/testing.md).
