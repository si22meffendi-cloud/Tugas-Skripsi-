# Katalog Buku Perpustakaan

Website katalog buku perpustakaan menggunakan **PHP CodeIgniter 3** dengan database **MySQL**.

## Fitur

- Katalog buku dengan tampilan card yang responsif (Bootstrap 5)
- Pencarian buku berdasarkan judul, pengarang, penerbit, ISBN, dan nomor induk
- Pagination untuk navigasi data
- Halaman detail buku
- Halaman statistik perpustakaan
- Data dari **1484 buku** dari Buku Induk Bacaan

## Persyaratan

- PHP >= 7.2
- MySQL >= 5.7
- Apache / Nginx / PHP Built-in Server

## Instalasi

### 1. Clone Repository

```bash
git clone <repo-url> perpustakaan
cd perpustakaan
```

### 2. Buat Database

```bash
mysql -u root -p < sql/perpustakaan.sql
```

### 3. Import Data Buku

```bash
mysql -u root -p perpustakaan < sql/data_buku.sql
```

### 4. Konfigurasi Database

Edit file `application/config/database.php`:

```php
'hostname' => 'localhost',
'username' => 'root',       // sesuaikan
'password' => '',            // sesuaikan
'database' => 'perpustakaan',
```

### 5. Konfigurasi Base URL

Edit file `application/config/config.php`:

```php
$config['base_url'] = 'http://localhost:8080/';
```

### 6. Jalankan Server

Menggunakan PHP built-in server:

```bash
php -S localhost:8080
```

Kemudian buka browser dan akses: **http://localhost:8080**

## Struktur Direktori

```
perpustakaan/
├── application/
│   ├── config/
│   │   ├── autoload.php
│   │   ├── config.php
│   │   ├── database.php
│   │   └── routes.php
│   ├── controllers/
│   │   └── Katalog.php
│   ├── models/
│   │   └── Buku_model.php
│   └── views/
│       ├── katalog/
│       │   ├── index.php
│       │   ├── detail.php
│       │   └── statistik.php
│       └── templates/
│           ├── header.php
│           └── footer.php
├── sql/
│   ├── perpustakaan.sql
│   └── data_buku.sql
├── system/
├── .htaccess
├── index.php
└── README.md
```

## Screenshots

### Halaman Beranda / Katalog
Menampilkan daftar buku dalam bentuk card dengan fitur pencarian.

### Halaman Detail
Menampilkan informasi lengkap tentang buku.

### Halaman Statistik
Menampilkan ringkasan data perpustakaan.

## Teknologi

- **Backend**: PHP CodeIgniter 3.1.13
- **Frontend**: Bootstrap 5.3, Bootstrap Icons
- **Database**: MySQL
