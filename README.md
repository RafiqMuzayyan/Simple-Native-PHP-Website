# Simple Native PHP Website

Aplikasi web sederhana yang dikembangkan menggunakan **PHP Native** tanpa framework sebagai media pembelajaran dan praktik dasar pengembangan web, khususnya dalam menghubungkan aplikasi web dengan database MySQL.

Proyek ini bertujuan untuk memahami bagaimana PHP berinteraksi dengan database dalam menjalankan operasi CRUD (*Create, Read, Update, Delete*), mulai dari menampilkan, menambahkan, mengubah, hingga menghapus data.

Aplikasi ini menggunakan studi kasus pengelolaan data barang sembako sebagai implementasi sederhana dari proses tersebut.

## Teknologi yang Digunakan

- **PHP Native** – Bahasa pemrograman sisi server.
- **MySQL** – Sistem manajemen database.
- **phpMyAdmin** – Antarmuka untuk mengelola database MySQL.
- **HTML** – Membuat struktur halaman web.
- **XAMPP** – Menyediakan lingkungan server lokal (Apache dan MySQL).

## Fitur

- Menampilkan daftar barang sembako.
- Menambahkan data barang.
- Mengubah data barang.
- Menghapus data barang.
- Menghitung jumlah data barang yang tersimpan.

## Struktur File

```text
Simple-Native-PHP-Website/
│
├── config.php       # Konfigurasi dan koneksi database
├── index.php        # Halaman utama untuk menampilkan data
├── tambah.php       # Form untuk menambahkan data
├── edit.php         # Form untuk mengubah data
├── proses.php       # Proses CRUD (tambah, ubah, hapus)
├── db_sembako.sql   # File database untuk diimpor
└── README.md        # Dokumentasi proyek
```

## Persyaratan

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- Git
- XAMPP
- PHP
- MySQL
- phpMyAdmin
- Web browser

## Cara Instalasi dan Penggunaan

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal.

### 1. Clone Repository

Buka terminal atau Command Prompt, kemudian masuk ke direktori `htdocs` milik XAMPP.

Contoh lokasi instalasi XAMPP:

```bash
cd C:\xampp\htdocs
```

Clone repository menggunakan perintah:

```bash
git clone https://github.com/RafiqMuzayyan/Simple-Native-PHP-Website.git
```

Setelah proses selesai, masuk ke folder proyek:

```bash
cd Simple-Native-PHP-Website
```

### 2. Jalankan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

- **Apache** – Untuk menjalankan aplikasi PHP.
- **MySQL** – Untuk menjalankan database.

Pastikan kedua layanan berhasil berjalan.

### 3. Buat Database di phpMyAdmin

1. Buka browser.
2. Akses `http://localhost/phpmyadmin`.
3. Pilih menu **New** atau **Baru**.
4. Masukkan nama database:

   ```text
   db_sembako
   ```

5. Klik **Create** atau **Buat**.

### 4. Import Database

Setelah database berhasil dibuat:

1. Pilih database `db_sembako` pada sidebar phpMyAdmin.
2. Buka tab **Import**.
3. Klik **Choose File** atau **Pilih File**.
4. Pilih file `db_sembako.sql` yang terdapat di dalam folder proyek.
5. Pastikan format file adalah SQL.
6. Klik **Import** atau **Go**.

Jika berhasil, tabel `sembako` akan muncul di dalam database `db_sembako` beserta beberapa data contoh.

### 5. Periksa Konfigurasi Database

Buka file `config.php` dan pastikan konfigurasi database sesuai dengan lingkungan lokal:

```php
<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $nama_database = "db_sembako";

    $db = mysqli_connect(
        $server,
        $user,
        $password,
        $nama_database
    );

    if (!$db) {
        die("Gagal terhubung dengan database: " . mysqli_connect_error());
    }
?>
```

Keterangan:

| Konfigurasi | Nilai |
|---|---|
| Server | localhost |
| Username | root |
| Password | Kosong (default XAMPP) |
| Database | db_sembako |

**Catatan:** Jika username atau password MySQL berbeda, sesuaikan nilainya dengan konfigurasi MySQL pada perangkat masing-masing.

### 6. Jalankan Aplikasi

Setelah semua konfigurasi selesai, buka browser dan akses:

```text
http://localhost/Simple-Native-PHP-Website/
```

Aplikasi akan menampilkan halaman daftar barang sembako.

## Cara Menggunakan Aplikasi

Setelah aplikasi berhasil dijalankan, pengguna dapat melakukan beberapa operasi berikut:

**1. Menampilkan Data (Read)**

Data barang yang tersimpan di database akan ditampilkan secara otomatis pada halaman utama.

**2. Menambahkan Data (Create)**

- Klik tombol `+ Tambah Barang`.
- Isi informasi barang seperti nama, kategori, harga, stok, dan satuan.
- Klik tombol `Tambah`.
- Data akan disimpan ke database.

**3. Mengubah Data (Update)**

- Pilih data yang ingin diubah.
- Klik tombol `Edit`.
- Ubah informasi barang.
- Klik `Simpan Perubahan`.

**4. Menghapus Data (Delete)**

- Pilih data yang ingin dihapus.
- Klik tombol `Hapus`.
- Konfirmasi penghapusan.
- Data akan dihapus dari database.

## Tujuan Pembelajaran

Melalui proyek sederhana ini, pengguna diharapkan dapat memahami:

- Cara menghubungkan PHP dengan database MySQL menggunakan MySQLi.
- Cara menjalankan perintah SQL melalui PHP.
- Cara mengambil dan menampilkan data dari database.
- Cara mengirim data menggunakan form HTML dengan metode GET dan POST.
- Cara menerapkan operasi CRUD dalam aplikasi web sederhana.

## Catatan

Proyek ini dibuat untuk keperluan pembelajaran dan praktik dasar pemrograman web menggunakan PHP Native. Implementasinya masih sederhana dan belum ditujukan untuk penggunaan produksi.

Untuk pengembangan lebih lanjut, aplikasi dapat ditingkatkan dengan validasi input, prepared statements, dan mekanisme keamanan lainnya.

---

**Author:** [Rafiq Muzayyan Nababan](https://github.com/RafiqMuzayyan)

**Repository:** [Simple-Native-PHP-Website](https://github.com/RafiqMuzayyan/Simple-Native-PHP-Website)
