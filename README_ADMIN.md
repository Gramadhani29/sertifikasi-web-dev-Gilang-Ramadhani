# 📱 Web Admin Toko Elektronik

## Deskripsi
Aplikasi web admin untuk mengelola toko elektronik dengan fitur lengkap untuk manajemen produk, kategori, dan inventori.

## 🎯 Fitur Utama

### 1. Dashboard
- Statistik total produk, kategori, stok, dan nilai inventori
- Grafik visual untuk data penjualan
- Daftar produk terbaru
- Widget multimedia interaktif

### 2. Manajemen Produk
- **Tambah Produk**: Form lengkap dengan upload thumbnail
- **Edit Produk**: Update data produk dan gambar
- **Hapus Produk**: Menghapus produk dengan konfirmasi
- **Lihat Daftar Produk**: Tabel produk dengan pagination
- **Filter & Search**: Mencari produk berdasarkan kategori

### 3. Fitur Upload & Multimedia
- Upload thumbnail produk (JPEG, PNG, GIF)
- Preview gambar sebelum upload
- Manajemen storage file

## 📊 Kolom Data Produk
1. **Thumbnail** - Gambar produk
2. **Kategori** - Klasifikasi produk (Smartphone, Laptop, Aksesoris, Audio, Komponen PC)
3. **Produk** - Nama produk
4. **Harga** - Harga produk dalam Rupiah
5. **Stok** - Jumlah stok tersedia
6. **Deskripsi** - Detail produk

## 🛠️ Teknologi
- **Backend**: Laravel 11 (PHP)
- **Frontend**: Blade Templates, HTML5, CSS3, JavaScript
- **Database**: MySQL/MariaDB
- **Storage**: Local File System

## 📁 Struktur Folder
```
sertifikasi/
├── app/
│   ├── Http/Controllers/Admin/
│   │   ├── DashboardController.php
│   │   └── ProductController.php
│   └── Models/
│       ├── Category.php
│       └── Product.php
├── database/
│   ├── migrations/
│   │   ├── create_categories_table.php
│   │   └── create_products_table.php
│   └── seeders/
│       ├── CategorySeeder.php
│       └── ProductSeeder.php
├── resources/views/admin/
│   ├── layout.blade.php
│   ├── dashboard.blade.php
│   └── products/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── routes/
│   └── web.php
└── public/
    └── storage/ (symbolic link)
```

## 🚀 Instalasi & Menjalankan Aplikasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Laragon (atau XAMPP/WAMP)

### Langkah Instalasi

1. **Install Dependencies**
```bash
composer install
```

2. **Konfigurasi Database**
Edit file `.env` dan sesuaikan:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sertifikasi
DB_USERNAME=root
DB_PASSWORD=
```

3. **Setup Database**
```bash
# Jalankan migrasi dan seeder
php artisan migrate:fresh --seed

# Buat symbolic link storage
php artisan storage:link
```

4. **Jalankan Aplikasi**
```bash
php artisan serve
```

5. **Akses Aplikasi**
Buka browser dan akses: `http://127.0.0.1:8000`

## 📝 Perintah Eksekusi

### Perintah Teks (CLI)
```bash
# Membuat migration baru
php artisan make:migration create_table_name

# Menjalankan migration
php artisan migrate

# Rollback migration
php artisan migrate:rollback

# Refresh migration dengan seed
php artisan migrate:fresh --seed

# Membuat model
php artisan make:model ModelName

# Membuat controller
php artisan make:controller ControllerName

# Membuat seeder
php artisan make:seeder SeederName

# Menjalankan seeder
php artisan db:seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Perintah Database
```bash
# Akses MySQL console
mysql -u root -p

# Lihat database
SHOW DATABASES;

# Gunakan database
USE sertifikasi;

# Lihat tabel
SHOW TABLES;

# Lihat struktur tabel
DESCRIBE products;

# Query data
SELECT * FROM products;
SELECT * FROM categories;
```

### Perintah Grafik (Visualisasi)
```php
// Di Laravel Blade Template
// Chart.js untuk grafik
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('myChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar'],
        datasets: [{
            label: 'Penjualan',
            data: [12, 19, 3]
        }]
    }
});
</script>
```

### Perintah Multimedia
```bash
# Install library untuk image processing
composer require intervention/image

# Optimize gambar
php artisan image:optimize

# Generate thumbnail
php artisan thumbnail:generate
```

```php
// Upload file di Controller
$request->file('thumbnail')->store('thumbnails', 'public');

// Tampilkan gambar di view
<img src="{{ asset('storage/' . $product->thumbnail) }}" alt="Product">

// Video player
<video controls>
    <source src="{{ asset('videos/demo.mp4') }}" type="video/mp4">
</video>

// Audio player
<audio controls>
    <source src="{{ asset('audio/background.mp3') }}" type="audio/mpeg">
</audio>
```

## 🎨 Menu Navigasi
1. **Dashboard** - Halaman utama dengan statistik
2. **Produk** - Manajemen produk (CRUD)

## 💾 Data Dummy
Aplikasi sudah dilengkapi dengan 15 produk dummy dalam 5 kategori:
- Smartphone (3 produk)
- Laptop (3 produk)
- Aksesoris (3 produk)
- Audio (3 produk)
- Komponen PC (3 produk)

## 🔐 Catatan Keamanan
- Aplikasi ini dibuat **tanpa sistem login** sesuai permintaan
- Untuk production, disarankan menambahkan autentikasi
- Validasi input sudah diterapkan di semua form

## 📱 Responsive Design
- Layout responsive menggunakan CSS Grid & Flexbox
- Mobile-friendly interface
- Modern UI dengan animasi

## 🎯 Endpoint API

### Dashboard
- `GET /admin/dashboard` - Halaman dashboard

### Produk
- `GET /admin/products` - Daftar semua produk
- `GET /admin/products/create` - Form tambah produk
- `POST /admin/products` - Simpan produk baru
- `GET /admin/products/{id}/edit` - Form edit produk
- `PUT /admin/products/{id}` - Update produk
- `DELETE /admin/products/{id}` - Hapus produk

## 🐛 Troubleshooting

### Error: Storage link not found
```bash
php artisan storage:link
```

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Database connection
```bash
# Pastikan MySQL running
# Cek konfigurasi .env
# Pastikan database sudah dibuat
```

## 📚 Referensi
- Laravel Documentation: https://laravel.com/docs
- PHP Manual: https://www.php.net/manual/
- MySQL Documentation: https://dev.mysql.com/doc/

## 👨‍💻 Developer
Web Admin Toko Elektronik - 2025

---
**Selamat menggunakan! 🎉**
