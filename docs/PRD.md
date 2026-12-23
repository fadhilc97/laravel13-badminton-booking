# PRD Sistem Booking Lapangan Badminton

Untuk: Sport Hall Tepok Bulu\
Disusun oleh: Fadhil, Web Developer\
Status: Ready

## 1. Tujuan

Sistem ini dibuat agar pengelolaan sewa lapangan sehari-hari lebih rapi dan mudah. Yang ingin dicapai:

- Booking lapangan tercatat rapi di satu tempat, sehingga **tidak ada lagi jadwal yang bentrok**.
- Rekap pesanan harian bisa dilihat dengan mudah, tanpa menghitung manual.
- Admin bisa mengatur data lapangan dan tarif sendiri kapan saja.
- Status pembayaran setiap pesanan (sudah atau belum bayar) jelas terlihat.
- Pemilik bisa memantau seluruh pesanan lewat satu halaman ringkasan.

## 2. Fitur yang Termasuk

| No | Fitur | Penjelasan singkat |
| --- | --- | --- |
| 1 | Pencatatan booking | Admin mencatat pesanan: tanggal, jam, lapangan, nama pemesan, dan nomor telepon. Sistem otomatis mencegah booking di lapangan dan jam yang sama. |
| 2 | Rekap pesanan harian | Daftar semua pesanan pada tanggal tertentu, lengkap dengan lapangan, jam, dan status pembayaran. |
| 3 | Pengaturan data lapangan | Admin dapat menambah, mengubah, dan menonaktifkan lapangan (misalnya Lapangan 1, 2, 3). |
| 4 | Pengaturan tarif | Admin dapat menentukan dan mengubah tarif sewa tunggal per jam. |
| 5 | Status pembayaran | Admin menandai setiap pesanan sebagai “Belum Bayar” atau “Sudah Bayar”. |
| 6 | Halaman ringkasan | Satu halaman untuk memantau pesanan: jumlah pesanan hari ini, jumlah yang belum bayar, dan total pendapatan. |
| 7 | Login admin | Hanya admin yang memiliki akun yang dapat membuka dan mengelola sistem. |

## 3. Fitur yang Tidak Termasuk

Hal-hal berikut **tidak dikerjakan** pada tahap ini, supaya pekerjaan fokus dan selesai tepat waktu. Semuanya bisa dibahas sebagai pengembangan lanjutan.

- Booking online oleh pelanggan (pelanggan memesan sendiri lewat website).
- Pembayaran online (transfer, e-wallet, atau QRIS yang terhubung otomatis ke sistem).
- Notifikasi otomatis ke pelanggan (WhatsApp, SMS, atau email).
- Sistem membership atau paket langganan.
- Pengelolaan hal lain di luar sewa lapangan, seperti kantin dan sewa raket.
- Pengelolaan lebih dari satu cabang.
- Aplikasi mobile (sistem dibuka lewat browser di HP atau komputer).
- Tarif yang berbeda berdasarkan hari (misalnya hari biasa dan akhir pekan), jam (misalnya jam ramai), atau per lapangan. Pada tahap ini berlaku satu tarif tunggal per jam untuk semua lapangan.

## 4. Pengguna dan Alur Utama

### Siapa yang memakai sistem

- **Admin**: staf yang menerima pesanan dan mengelola data harian. Memakai semua fitur di atas.
- **Pemilik**: memantau ringkasan pesanan dan pendapatan. Bisa merangkap sebagai admin.

### Alur utama

**Alur 1: Menyiapkan data awal (sekali di awal, lalu diubah jika perlu)**

1. Admin masuk ke sistem dengan akun masing-masing.
2. Admin mengisi data lapangan.
3. Admin mengisi tarif sewa.

**Alur 2: Mencatat pesanan baru (setiap ada pemesan)**

1. Pemesan menghubungi admin seperti biasa (misalnya lewat WhatsApp atau datang langsung).
2. Admin memilih tanggal, lapangan, dan jam di sistem.
3. Jika jadwal masih kosong, admin mengisi nama dan nomor telepon pemesan, lalu menyimpan.
4. Jika jadwal sudah terisi, sistem menampilkan peringatan dan booking tidak bisa disimpan.
5. Tarif terhitung otomatis sesuai pengaturan.

**Alur 3: Menandai pembayaran**

1. Setelah pemesan membayar, admin membuka pesanan terkait.
2. Admin mengubah status menjadi “Sudah Bayar”.

**Alur 4: Memantau pesanan**

1. Admin atau pemilik membuka rekap harian untuk melihat semua pesanan pada tanggal tertentu.
2. Admin atau pemilik membuka halaman ringkasan untuk melihat gambaran keseluruhan.

## 5. Kriteria Selesai

Sistem dianggap selesai dan siap diserahterimakan jika semua poin berikut terpenuhi:

- [ ] Admin dapat masuk ke sistem dengan akun, dan orang tanpa akun tidak dapat masuk.
- [ ] Admin dapat menambah, mengubah, dan menonaktifkan data lapangan.
- [ ] Admin dapat membuka halaman pengaturan tarif dan melihat tarif sewa per jam yang berlaku saat ini.
- [ ] Admin dapat mengisi tarif sewa per jam dalam rupiah (contoh: Rp50.000) dan menyimpannya. Tarif tetap tampil setelah halaman dimuat ulang, dan setelah admin keluar lalu masuk kembali.
- [ ] Admin dapat mengubah tarif yang sudah tersimpan, dan tarif baru langsung tampil di halaman pengaturan.
- [ ] Sistem menolak tarif yang kosong, nol, negatif, atau bukan angka. Sistem menampilkan pesan yang jelas dan tidak menyimpan perubahan.
- [ ] Booking baru yang dicatat setelah tarif diubah memakai tarif terbaru. Contoh: tarif Rp50.000 per jam, booking 2 jam menghasilkan total Rp100.000.
- [ ] Mengubah tarif tidak mengubah total pada pesanan yang sudah tercatat sebelumnya.
- [ ] Tarif dan total ditampilkan dalam format rupiah yang mudah dibaca (contoh: Rp100.000) di form booking, rekap harian, dan halaman ringkasan.
- [ ] Hanya admin yang sudah masuk dengan akun yang dapat melihat dan mengubah tarif.
- [ ] Admin dapat mencatat booking baru dengan tanggal, jam, lapangan, nama, dan nomor telepon.
- [ ] Sistem menolak booking pada lapangan dan jam yang sudah terisi (tidak ada jadwal bentrok).
- [ ] Admin dapat menandai status pembayaran “Belum Bayar” atau “Sudah Bayar” untuk setiap pesanan.
- [ ] Rekap pesanan harian menampilkan semua pesanan pada tanggal yang dipilih beserta status pembayarannya.
- [ ] Halaman ringkasan menampilkan jumlah pesanan, jumlah yang belum bayar, dan total pendapatan dengan angka yang sesuai data.
- [ ] Sistem dapat dibuka dengan baik di HP dan komputer.
- [ ] Sistem sudah diuji bersama klien memakai contoh data, dan hal yang perlu diperbaiki sudah ditangani.
- [ ] Sistem sudah terpasang online dan dapat dipakai, serta klien sudah mendapat panduan penggunaan singkat.
