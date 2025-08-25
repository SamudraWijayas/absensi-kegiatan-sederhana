<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Tentang Proyek Ini

Ini adalah aplikasi Laravel yang dirancang untuk mengelola kehadiran (absensi) dan fungsionalitas terkait.

## Petunjuk Instalasi

### Prasyarat
- PHP versi 8.2 atau lebih tinggi
- Composer terinstal di mesin Anda

### Langkah-langkah Instalasi
1. Clone repository:
   ```bash
   git clone https://github.com/yourusername/yourproject.git
   cd yourproject
   ```

2. Install dependensi:
   ```bash
   composer install
   ```

3. Setup file environment:
   ```bash
   cp .env.example .env
   ```

4. Generate kunci aplikasi:
   ```bash
   php artisan key:generate
   ```

5. Setup database:
   - Update file `.env` dengan kredensial database Anda
   - Jalankan migrasi:
   ```bash
   php artisan migrate
   ```

## Menjalankan Proyek

Untuk memulai server development, jalankan:
```bash
php artisan serve
```
Anda dapat mengakses aplikasi di `http://localhost:8000`.

## Berkontribusi

Jika Anda ingin berkontribusi pada proyek ini, silakan fork repository dan kirim pull request.

## Lisensi

Proyek ini dilisensikan di bawah Lisensi MIT.
