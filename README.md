# Lab10Web_php_oop

# Lab10Web_php_oop - Praktikum 10: PHP OOP dan Framework Modular

## Deskripsi Project
Aplikasi web berbasis PHP Object-Oriented Programming (OOP) yang menerapkan pemisahan logika ke dalam _class library_ (`Form` dan `Database`), konfigurasi koneksi database terpusat, komponen _template_ bersama (`header`, `sidebar`, `footer`), _front controller_ dengan _whitelist routing_, _URL rewrite_ melalui `.htaccess`, serta integrasi operasi CRUD untuk modul **Data Barang**, **Artikel**, dan **Kategori**.

## Kebutuhan Perangkat

- Windows 10/11
- XAMPP (Apache dengan `mod_rewrite` aktif & MySQL / MariaDB)
- PHP 8.x
- Browser, Visual Studio Code, dan Git

## Instalasi dan Konfigurasi Database

1. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
2. Letakkan folder proyek `Lab10Web_php_oop` di dalam direktori `C:\xampp\htdocs\`.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) dan siapkan dua database berikut:
   - **`latihan_oop`** dengan tabel `users` (`id`, `nama`, `email`) untuk pengujian koneksi & CRUD dasar (`latihan3.php`).
   - **`latihan1`** dengan tiga tabel utama:
     - `data_barang` (`id_barang`, `nama`, `kategori`, `harga_jual`, `harga_beli`, `stok`, `gambar`)
     - `artikel` (`id_artikel`, `judul`, `kategori`, `status`, `tag`, `isi`, `created_at`)
     - `kategori` (`id_kategori`, `nama_kategori`, `keterangan`)
4. Sesuaikan pengaturan `host`, `username`, `password`, dan `db_name` pada file `config.php`.
5. Pastikan modul `mod_rewrite` dan direktif `AllowOverride All` aktif pada konfigurasi Apache (`C:\xampp\apache\conf\httpd.conf`).

## Struktur Folder

- `index.php` : _Front controller_ dan pengelola _whitelist routing_ utama aplikasi.
- `.htaccess` : Aturan _URL rewrite_ Apache untuk menyembunyikan `index.php` dari URL.
- `config.php` : Konfigurasi koneksi database MySQLi terpusat.
- `class/Form.php` : _Class library_ pembangkit elemen form HTML dinamis (`text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, `number`, `email`, `file`).
- `class/Database.php` : _Class library_ pengelola koneksi MySQLi dan _prepared statement_ untuk operasi CRUD.
- `module/barang/` : Modul CRUD `data_barang` (`index.php`, `tambah.php`, `ubah.php`, `hapus.php`).
- `module/artikel/` : Modul CRUD `artikel` dengan validasi _server-side_ dan _sticky form_ (`index.php`, `tambah.php`, `ubah.php`, `hapus.php`).
- `module/kategori/` : Modul manajemen `kategori` (`index.php`, `tambah.php`, `ubah.php`).
- `template/` : Komponen antarmuka bersama (`header.php`, `sidebar.php`, `footer.php`).
- `assets/` : File statis CSS (`assets/css/style.css`) dan penyimpanan gambar barang (`assets/gambar/`).
- `mobil.php`, `latihan1.php`, `form_input.php`, `latihan3.php`, `pengayaan_produk.php` : File praktik OOP dasar (`Mobil`, `Mahasiswa`, `Produk`), form dinamis, dan uji koneksi database.

## Daftar Route

- `/Lab10Web_php_oop/barang/index` : Menampilkan daftar data barang.
- `/Lab10Web_php_oop/barang/tambah` : Form tambah data barang menggunakan `class Form`.
- `/Lab10Web_php_oop/barang/ubah?id={id}` : Form ubah data barang berdasarkan ID.
- `/Lab10Web_php_oop/barang/hapus` : Proses hapus data barang (metode `POST`).
- `/Lab10Web_php_oop/artikel/index` : Menampilkan daftar artikel.
- `/Lab10Web_php_oop/artikel/tambah` : Form tambah artikel dengan validasi _server-side_.
- `/Lab10Web_php_oop/artikel/ubah?id={id}` : Form ubah artikel berdasarkan ID.
- `/Lab10Web_php_oop/artikel/hapus` : Proses hapus artikel (metode `POST`).
- `/Lab10Web_php_oop/kategori/index` : Menampilkan daftar kategori.
- `/Lab10Web_php_oop/kategori/tambah` : Form tambah kategori.
- `/Lab10Web_php_oop/kategori/ubah?id={id}` : Form ubah kategori berdasarkan ID.

## Langkah Pengujian

1. **OOP Dasar & Pengayaan Class**: Akses `http://localhost/Lab10Web_php_oop/mobil.php`, `latihan1.php`, dan `pengayaan_produk.php` untuk memastikan pembuatan _object_ independen serta perubahan _property_ melalui _method_.
2. **Class Form Dinamis**: Akses `http://localhost/Lab10Web_php_oop/form_input.php`, isi seluruh jenis input (termasuk `date` dan `checkbox`), lalu kirim form untuk melihat hasil sanitasi output.
3. **Class Database**: Akses `http://localhost/Lab10Web_php_oop/latihan3.php` untuk menguji koneksi database `latihan_oop` serta tambah/hapus data user.
4. **CRUD Barang, Artikel & Kategori**: Akses `http://localhost/Lab10Web_php_oop/barang/index`, lalu uji navigasi sidebar dan operasi tambah, ubah, serta hapus pada masing-masing modul—termasuk pengujian validasi wajib isi dan input karakter tanda kutip (`'` dan `"`) pada modul Artikel.
5. **Penanganan Rute 404**: Akses URL yang tidak terdaftar seperti `http://localhost/Lab10Web_php_oop/admin/rahasia` dan pastikan aplikasi mengembalikan status HTTP `404` beserta pesan rute tidak ditemukan.

## Kendala dan Solusi

- **Kendala 1**: Tata letak elemen di dalam `<main>` sempat berjajar menyamping (_horizontal_) saat halaman dibuka.
- **Solusi 1**: Memindahkan tag penutup `</main>` dari `template/header.php` ke `template/footer.php` serta menetapkan `display: block;` pada selektor `main` di `assets/css/style.css`.
- **Kendala 2**: Aset CSS gagal dimuat ketika URL bertingkat (seperti `/barang/index` atau `/artikel/tambah`) diakses melalui `.htaccess`.
- **Solusi 2**: Menggunakan path absolut dari root server (`/Lab10Web_php_oop/assets/css/style.css`) di dalam `template/header.php`.
