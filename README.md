Sistem Penjualan Obat Apotek

1. Identitas Anggota Kelompok
- Faathimah Annaafi'ah    250202011
- Gendhis Yuwita Sari     250202014
- Yulia Arzaki Ahmad      250202032

2. Deskripsi Aplikasi
Sistem Penjualan Obat Apotek merupakan website yang dibuat untuk mengelola data obat dan penjualan obat di apotek. Melalui website ini, admin dapat mengelola data obat, melakukan transaksi penjualan, melihat detail transaksi, dan memeriksa riwayat penjualan.
Aplikasi ini dikembangkan menggunakan PHP, MySQL, HTML, CSS, dan JavaScript.

3. Daftar Fitur
- Login Admin
- Pembuatan Akun Admin
- Data Obat  
- Tambah Obat  
- Edit Obat
- Hapus Obat 
- Transaksi Penjualan  
- Detail Transaksi 
- Riwayat Transaksi  
- Logout

4. Pembagian Tugas
- Faathimah Annaafi'ah: 1. Membuat repository GitHub dan mengatur branch anggota kelompok.
                        2. Membuat koneksi.php.
                        3. Membuat login.php dan logout.php.
                        4. Membuat index.php.
                        5. Membuat obat.php.
                        6. Membuat tambah_obat.php.
                        7. Membuat edit_obat.php.
                        8. Membuat hapus_obat.php.

- Gendhis Yuwita Sari:  1.  Membuat transaksi.php.
                        2. Membuat proses_transaksi.php.

- Yulia Arzaki Ahmad:   1. Membuat riwayat.php.
                        2. Membuat detail_transaksi.php.


5. Cara Instalasi
Berikut langkah-langkah untuk menjalankan aplikasi:
1. Clone repository dari GitHub:
   ```bash
   git clone https://github.com/Annaa-fa/pwd-kelompok-8-sistem-penjualan-obat.git
   ```
2. Pindahkan folder project ke dalam folder `htdocs` pada XAMPP atau `www` pada Laragon.
3. Buka XAMPP Control Panel, kemudian aktifkan Apache dan MySQL. Jika menggunakan Laragon klik Start All
4. Buka phpMyAdmin melalui browser:
   ```text
   http://localhost/phpmyadmin
   ```
5. Buat database baru sesuai dengan nama database yang digunakan pada file `koneksi.php`.
6. Impor file database SQL apabila sudah tersedia.
7. Periksa konfigurasi koneksi database pada file `koneksi.php`, sesuaikan nama database, username, dan password MySQL.
8. Buka aplikasi melalui browser:
   ```text
   http://localhost/pwd-kelompok-8-sistem-penjualan-obat/login.php
   ```
9. Login menggunakan akun admin yang sudah dibuat.