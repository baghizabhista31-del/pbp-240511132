# KickBook Cirebon

Website booking lapangan mini soccer berbasis PHP Native, MySQL, HTML, CSS, JavaScript, dan Bootstrap 5. Project ini ditujukan sebagai starter project tugas kuliah dan berjalan di XAMPP.

## Fitur
- Daftar lapangan dan form booking online.
- DP 50% dari total harga; sisa 50% dicatat saat pelunasan.
- Booking online menggunakan transfer bank dan memiliki batas pembayaran DP 30 menit.
- Pelanggan dapat mencari booking dengan kode dan mengunggah bukti transfer (JPG/PNG/PDF, maksimal 3 MB).
- Admin memverifikasi atau menolak bukti transfer.
- Booking offline dapat dimasukkan admin ketika pelanggan datang langsung; DP dicatat tunai dan tidak memakai batas 30 menit.
- Admin mencatat pelunasan dengan metode tunai atau transfer.
- Pembatalan setelah DP terverifikasi mencatat DP sebagai hangus/non-refundable.
- Dashboard, pengelolaan lapangan, dan riwayat transaksi pembayaran.

## Instalasi di Windows + XAMPP
1. Ekstrak folder `kickbook_cirebon` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, lalu impor file `database.sql`.
   **Penting:** SQL ini membuat ulang tabel dan menghapus data project lama pada database `kickbook_cirebon`. Backup database terlebih dahulu jika sudah memiliki data yang ingin disimpan.
5. Pastikan pengaturan MySQL pada `config/database.php` sesuai. Default XAMPP biasanya `root` tanpa password.
6. Buka `http://localhost/kickbook_cirebon/`.
7. Login admin di `http://localhost/kickbook_cirebon/admin/login.php`.
   - Username: `admin`
   - Password: `password`

## Alur booking online
1. Pelanggan memilih lapangan, tanggal, jam, dan durasi.
2. Sistem membuat kode booking dan memberi waktu 30 menit untuk pembayaran DP 50%.
3. Pelanggan membuka menu **Cek Booking**, memasukkan kode, lalu mengunggah bukti transfer.
4. Admin membuka menu **Pesanan**, memeriksa bukti, lalu memilih Verifikasi atau Tolak.
5. Jika diverifikasi, booking dikonfirmasi dan slot tetap terpesan.
6. Sisa 50% dibayar sebelum waktu bermain. Admin mencatat pelunasan melalui metode tunai atau transfer.

## Alur booking offline
1. Pelanggan datang langsung ke tempat.
2. Admin membuka menu **Pesanan** dan mengisi bagian **Buat booking offline**.
3. Sistem otomatis mencatat DP 50% sebagai pembayaran tunai dan booking langsung dikonfirmasi.
4. Tidak ada batas waktu 30 menit untuk booking offline.
5. Pelunasan dicatat admin sebelum waktu bermain.

## Pembatalan dan DP
- Jika pelanggan membatalkan setelah DP terverifikasi/dibayar, DP dicatat hangus dan tidak dikembalikan.
- Kebijakan ini perlu ditampilkan dan dijelaskan kepada pelanggan sebelum pembayaran.
- Pembatalan oleh admin dilakukan dari halaman Pesanan.

## Menjalankan pembatalan otomatis 30 menit
Sistem memeriksa dan membatalkan booking online yang belum membayar DP ketika halaman website/admin dibuka. Agar tetap berjalan walaupun tidak ada pengunjung yang membuka website, aktifkan Windows Task Scheduler:

1. Buka **Task Scheduler** di Windows.
2. Pilih **Create Basic Task** dan beri nama `KickBook Expire Booking`.
3. Atur trigger **Daily**, lalu pilih **Repeat task every: 1 minute** (atur durasi sesuai opsi Windows).
4. Action: **Start a program**.
5. Program/script: `C:\xampp\php\php.exe`
6. Add arguments: `C:\xampp\htdocs\kickbook_cirebon\cron\expire-bookings.php`
7. Simpan. Pastikan lokasi folder sesuai tempat project disimpan.

Countdown di browser bukan penentu status. Server/database yang memutuskan apakah batas waktu telah lewat.

## Catatan pengembangan
- Belum terhubung ke payment gateway. Transfer diverifikasi manual oleh admin melalui bukti transfer.
- Nomor rekening resmi belum ditampilkan karena harus diisi sesuai rekening pengelola lapangan.
- Nama venue dan harga di database adalah data contoh/dummy, bukan daftar venue aktual yang telah diverifikasi.
- Gunakan HTTPS, CSRF protection, validasi tambahan, pembatasan login, backup database, dan konfigurasi upload yang aman sebelum website dipublikasikan.
- Ganti password demo sebelum digunakan di lingkungan publik.
- Bootstrap dimuat dari CDN sehingga koneksi internet diperlukan untuk tampilan penuh.

## Struktur tambahan
- `uploads/proofs/` menyimpan bukti transfer.
- `cron/expire-bookings.php` membatalkan booking online yang melewati tenggat DP.
