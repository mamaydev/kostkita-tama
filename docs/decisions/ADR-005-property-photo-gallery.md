# ADR-005: Foto Properti dan Kamar dengan Konversi WebP

- Status: accepted
- Tanggal: 2026-12-08
- Pemilik keputusan: pengguna

## Konteks

Katalog publik sudah menampilkan properti dan kamar yang tersedia, tetapi belum memiliki foto. Calon penyewa membutuhkan gambaran visual sebelum menghubungi pemilik. Pemilik perlu mengunggah foto dari halaman properti dan kamar tanpa menambah layanan infrastruktur baru.

Saat keputusan diambil, `QUEUE_CONNECTION=database` tetapi tidak ada worker pada Compose (hanya `db`, `app`, `web`, `scheduler`). Container `web` menyajikan salinan statis `public/` tanpa mount volume storage, sedangkan volume persisten hanya terpasang pada `app`. Karena itu foto tidak dapat disajikan melalui symlink `/storage` tanpa mengubah Compose dan deployment.

## Keputusan

1. Batas foto adalah 4 per properti dan 3 per kamar. Satu tabel `photos` menyimpan foto properti dan kamar dengan tepat satu parent (`property_id` atau `room_id`), `tenant_id` eksplisit, composite FK ke parent dalam tenant yang sama, dan partial unique index untuk satu sampul per parent.
2. Sampul bersifat eksplisit melalui `is_cover`. Foto pertama yang diunggah menjadi sampul; pemilik dapat memilih sampul lain; menghapus sampul mempromosikan foto berikutnya menurut urutan `id`.
3. Semua foto publik dikonversi ke WebP terkompresi secara sinkron saat upload. Input yang diterima adalah JPG, PNG, dan WEBP maksimal 5 MB. Konversi memakai GD, memperbaiki orientasi EXIF untuk JPEG, membatasi input 6000 × 6000 piksel, memperkecil sisi terpanjang ke maksimal 1600 piksel, dan memakai kualitas 80.
4. Konversi tidak memakai queue worker. Service `WebpImageService` diisolasi agar dapat dipindahkan ke queue tanpa mengubah controller bila volume upload meningkat.
5. Bukti deposit berupa gambar (JPG/PNG/WEBP) memakai konversi WebP yang sama; PDF tetap disimpan sebagai PDF. Batas 10 MB bukti deposit tidak berubah.
6. Foto disimpan pada disk `public` (`storage/app/public`) dan disajikan melalui route Laravel `GET /media/photos/{photo}`, bukan symlink `/storage`. Route memakai cache `public, max-age=31536000, immutable` dan mengembalikan 404 bila properti diarsipkan, pemilik tidak aktif, kamar diarsipkan, atau file hilang.
7. Upload, pemilihan sampul, dan penghapusan hanya tersedia bagi pemilik aktif pada tenant pemiliknya dan hanya untuk properti aktif. Setiap perubahan dicatat pada audit log. Tidak ada moderasi; foto langsung publik.

## Konsekuensi

- Tidak ada perubahan Compose, nginx, symlink storage, atau langkah deployment baru. Foto mengikuti volume storage yang sudah persisten.
- Upload menahan request selama konversi (biasanya di bawah satu detik per foto). Tidak ada status "memproses", kegagalan konversi mengembalikan error validasi dan tidak menyisakan record.
- Ukuran file dan waktu render katalog lebih kecil dibanding menyimpan file asli. Kualitas WebP 80 dengan sisi terpanjang 1600 piksel cukup untuk kartu dan galeri.
- Route media menambah beban PHP untuk setiap permintaan foto, tetapi header immutable membuat browser dan edge cache menyimpannya. Bila volume trafik meningkat, foto dapat dipindahkan ke object storage atau disajikan langsung oleh web server tanpa mengubah kontrak URL publik.
- Menghapus foto menghapus file fisik. Penghapusan foto tidak menghapus histori audit.

## Referensi

- Aturan katalog publik: [Cakupan Fitur](../product/scope.md), [Kebutuhan UI](../ux/requirements.md), [Ketersediaan Kamar](../business/availability.md)
- Skema dan invariant: [Model Data](../data/model.md), [Skema Relasional](../data/relational-schema.md)
- Kontrak route: [Route dan Action](../architecture/route-actions.md)
- Aturan akses: [Keamanan dan Akses](../security/access-control.md)
- Acceptance test: [Strategi Kualitas](../quality/testing.md)
