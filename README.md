# Sistem Pelayanan dan Pengolahan Data Stok Barang
## Toko Dita Elektronik dan Meubel

Sistem ini dibangun menggunakan Laravel 12 dengan template AdminLTE untuk mengelola stok barang dan transaksi penjualan.

## Fitur Utama

### Fitur Pemilik Toko
- Dashboard dengan ringkasan stok dan penjualan
- Manajemen Data Barang (CRUD) dengan kode barang otomatis
- Input Stok Masuk
- Monitoring Stok (barang hampir habis/habis)
- Log Perubahan Stok
- Manajemen User (kasir)
- Laporan Penjualan dan Stok

### Fitur Kasir
- Transaksi Penjualan
- Cetak Struk
- Riwayat Transaksi
- Update Profil

## Persyaratan Sistem
- PHP >= 8.2
- MySQL >= 5.7
- Composer

## Instalasi

1. **Clone atau ekstrak project**

2. **Install dependencies PHP:**
```bash
composer install
```

3. **Salin file .env:**
```bash
cp .env.example .env
```

4. **Generate application key:**
```bash
php artisan key:generate
```

5. **Konfigurasi database di file .env:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dita_meubel
DB_USERNAME=root
DB_PASSWORD=
```

6. **Buat database MySQL:**
```sql
CREATE DATABASE dita_meubel;
```

7. **Jalankan migrasi dan seeder:**
```bash
php artisan migrate --seed
```

8. **Buat symbolic link untuk storage:**
```bash
php artisan storage:link
```

9. **Jalankan server development:**
```bash
php artisan serve
```

10. **Akses aplikasi di browser:**
```
http://localhost:8000
```

## Akun Default

### Pemilik Toko
- Email: pemilik@tokodita.com
- Password: password

### Kasir
- Email: kasir@tokodita.com
- Password: password

## Struktur Database

### Tabel Utama
- `users` - Data pengguna (pemilik dan kasir)
- `barang` - Data barang (kode_barang otomatis)
- `stok_masuk` - Riwayat stok masuk
- `transaksi` - Data transaksi penjualan
- `detail_transaksi` - Detail item transaksi
- `log_stok` - Log perubahan stok

## Hak Akses

### Pemilik
- Akses penuh ke semua fitur
- Kelola master data barang
- Kelola stok masuk
- Lihat laporan
- Kelola user

### Kasir
- Transaksi penjualan
- Lihat riwayat transaksi
- Update profil sendiri

## Teknologi yang Digunakan
- Laravel 12
- MySQL
- AdminLTE 3
- jQuery
- DataTables
- Chart.js
- Select2
- SweetAlert2

## Lisensi
Aplikasi ini dibuat untuk Toko Dita Elektronik dan Meubel.
