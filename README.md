# Sistem Manajemen UMKM dan Produk Lokal

Sistem web berbasis **Laravel 12** untuk pendataan dan promosi UMKM (Usaha Mikro, Kecil, dan Menengah) beserta produk lokal Indonesia.

## 🌟 Fitur Utama

### Admin
- ✅ Dashboard dengan statistik dan chart
- ✅ CRUD UMKM (Create, Read, Update, Delete)
- ✅ CRUD Produk dengan upload multiple foto
- ✅ CRUD Kategori
- ✅ Manajemen Pengguna

### Pemilik UMKM
- ✅ Dashboard personal
- ✅ Manajemen profil UMKM sendiri
- ✅ CRUD produk milik sendiri
- ✅ Upload foto produk (multiple)

### Publik
- ✅ Homepage dengan produk unggulan
- ✅ Listing produk dengan pencarian dan filter
- ✅ Detail produk dengan galeri foto
- ✅ Profil UMKM
- ✅ Integrasi WhatsApp untuk kontak

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB
- Extension PHP: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## 🚀 Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd umkm_addclass
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Setup Database
```bash
php artisan migrate
php artisan db:seed
```

### 5. Setup Storage
```bash
php artisan storage:link
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Server
```bash
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

## 👤 Akun Default

### Admin
- Email: `admin@example.com`
- Password: `password`

### UMKM Owner (contoh)
- Email: `budi@example.com`
- Password: `password`

## 📁 Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Controller untuk admin
│   │   ├── Umkm/           # Controller untuk pemilik UMKM
│   │   └── PublicController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Umkm.php
│   ├── Product.php
│   ├── Category.php
│   └── ProductImage.php
└── Policies/
    ├── UmkmPolicy.php
    └── ProductPolicy.php

resources/views/
├── admin/          # View untuk admin
├── umkm/           # View untuk pemilik UMKM
├── products/       # View produk publik
├── layouts/        # Layout templates
└── welcome.blade.php

database/
├── migrations/     # File migrasi database
└── seeders/        # Data seeder
```

## 🗄️ Struktur Database

| Tabel | Deskripsi |
|-------|-----------|
| users | Data pengguna (admin & pemilik UMKM) |
| umkms | Data UMKM |
| categories | Kategori produk |
| products | Data produk |
| product_images | Foto-foto produk |
| category_product | Relasi many-to-many produk-kategori |

## 🔐 Autentikasi & Otorisasi

Sistem menggunakan **Laravel Breeze** dengan 2 role:

1. **Admin** - Akses penuh ke seluruh fitur manajemen
2. **UMKM Owner** - Hanya bisa mengelola UMKM dan produk miliknya sendiri

## 📝 API Routes

### Public Routes
- `GET /` - Homepage
- `GET /products` - Daftar produk
- `GET /products/{slug}` - Detail produk
- `GET /umkm/{slug}` - Profil UMKM

### Admin Routes (prefix: `/admin`)
- `GET /dashboard` - Dashboard admin
- Resource: `/umkms`, `/products`, `/categories`, `/users`

### UMKM Owner Routes (prefix: `/umkm-panel`)
- `GET /dashboard` - Dashboard UMKM
- `GET|PUT /profile` - Profil UMKM
- Resource: `/products`

## 🖼️ Upload Foto

- **Format**: JPG, PNG, GIF, WebP
- **Maksimal ukuran**: 2MB per foto
- **Multiple upload**: Ya (untuk produk)
- **Storage**: `storage/app/public/products` dan `storage/app/public/umkm/logos`

## 📱 Responsif

Aplikasi didesain responsif untuk berbagai ukuran layar:
- Desktop
- Tablet
- Mobile

## 🛠️ Teknologi

- **Backend**: Laravel 12
- **Frontend**: Blade Templates, Bootstrap 5
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Charts**: Chart.js
- **Icons**: Bootstrap Icons

## 📄 Lisensi

MIT License

---

Dibuat dengan ❤️ menggunakan Laravel 12
