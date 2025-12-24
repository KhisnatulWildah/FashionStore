# Fashion UMKM - Sistem Manajemen UMKM & Produk Fashion

Sistem manajemen berbasis web untuk pendataan dan promosi UMKM beserta produk fashion lokal Indonesia. Dibangun dengan Laravel 12.

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)

## 📋 Fitur Utama

### Manajemen Data
- ✅ **CRUD UMKM** - Kelola data UMKM (nama, alamat, kontak, deskripsi, logo)
- ✅ **CRUD Produk** - Kelola produk dengan multiple foto
- ✅ **CRUD Kategori** - Pengelolaan kategori produk
- ✅ **Upload Foto** - Multiple upload dengan validasi tipe & ukuran

### Fitur Pencarian
- ✅ Pencarian berdasarkan nama produk
- ✅ Filter berdasarkan kategori
- ✅ Filter berdasarkan UMKM
- ✅ Filter rentang harga
- ✅ Sorting (terbaru, harga, nama)

### Dashboard & Autentikasi
- ✅ **Dashboard Admin** - Statistik lengkap dengan chart
- ✅ **Dashboard Owner** - Statistik UMKM sendiri
- ✅ **Multi-role Auth** - Admin & Pemilik UMKM
- ✅ **Otorisasi** - Owner hanya bisa kelola data sendiri

### Desain
- ✅ Responsif (Mobile-friendly)
- ✅ Tema warna: Putih, Pink, Biru
- ✅ Modern UI dengan Bootstrap 5

## 🚀 Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js & NPM

### Langkah Instalasi

1. **Clone atau extract project**
   ```bash
   cd c:\UMKM
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Copy file environment**
   ```bash
   copy .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi database di file `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fashion
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Buat database MySQL**
   ```sql
   CREATE DATABASE fashion;
   ```

7. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

8. **Buat symbolic link untuk storage**
   ```bash
   php artisan storage:link
   ```

9. **Jalankan development server**
   ```bash
   php artisan serve
   ```

10. **Akses aplikasi di browser**
    ```
    http://localhost:8000
    ```

## 👤 Akun Demo

Setelah menjalankan seeder, gunakan akun berikut:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@fashion.com | password |
| UMKM Owner 1 | budi@fashion.com | password |
| UMKM Owner 2 | siti@fashion.com | password |
| UMKM Owner 3 | ahmad@fashion.com | password |

## 📁 Struktur Database

```
users
├── id, name, email, password, role, phone, address

umkms
├── id, user_id, nama_usaha, slug, alamat, telepon, email, deskripsi, logo

categories
├── id, nama, slug, deskripsi, icon

products
├── id, umkm_id, nama, slug, deskripsi, harga, stok, is_active

product_images
├── id, product_id, path, is_primary, sort_order

category_product (pivot)
├── category_id, product_id
```

## 🔐 Hak Akses

### Admin
- Akses ke seluruh fitur
- Kelola semua UMKM, produk, dan kategori
- Lihat statistik global

### Pemilik UMKM
- Hanya bisa kelola UMKM sendiri
- Hanya bisa kelola produk sendiri
- Lihat statistik UMKM sendiri

## 📱 Halaman Publik

- **Beranda** - Landing page dengan produk & UMKM unggulan
- **Pencarian** - Cari produk dengan filter lengkap
- **Detail Produk** - Halaman detail produk dengan galeri
- **Profil UMKM** - Halaman profil UMKM dengan daftar produk

## 🛠️ Teknologi

- **Backend**: Laravel 12, PHP 8.2
- **Frontend**: Bootstrap 5, Blade Templates
- **Database**: MySQL
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js
- **Fonts**: Google Fonts (Poppins)

## 📄 Lisensi

MIT License

## 👨‍💻 Pengembang

Dibuat untuk kebutuhan pendataan dan promosi UMKM fashion Indonesia.
