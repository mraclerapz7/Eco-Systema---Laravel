# Eco Systema — Sustainable Environment & Circular Economy Platform

**Eco Systema** adalah platform web berbasis **Laravel 13** dan **Bootstrap 5** yang menghubungkan warga (**User**), petugas bank sampah (**Staff**), dan pengelola (**Admin**) dalam satu ekosistem ekonomi sirkular: setor sampah terpilah, dapatkan **Eco Coins**, konversi ke saldo rupiah (**Eco Wallet**), laporkan titik penumpukan sampah (**Eco Map**), dan jual-beli barang preloved (**Eco Marketplace**).

---

## Tech Stack
- **Backend**: Laravel 13, PHP 8.3
- **Database**: MySQL 8.x (Laragon port `3308` atau default `3306`) dengan **8 MySQL Triggers** penjaga integritas ledger dompet & stok marketplace
- **Frontend**: Blade + **Bootstrap 5.3** + **Bootstrap Icons** + **Sass** (dikompilasi dengan **Vite**)
- **Peta & Grafik**: Leaflet.js (OpenStreetMap), Chart.js, DataTables Bootstrap 5
- **Ekspor**: Maatwebsite Excel (`.xlsx`), Barryvdh DomPDF (`.pdf`)

---

## Struktur Role & Layout UI
| Role | Layout Navigasi | Fitur Utama |
|------|------------------|-------------|
| **Guest** | Floating dark-green pill top navbar | Landing Page, Waste Map publik, Kategori & Tarif Sampah, Marketplace read-only |
| **User** | Floating dark-green pill top navbar + dropdown + mobile bottom nav | Dashboard, Setor Sampah + Bukti PDF, Eco Map & Lapor Sampah, Eco Wallet (Konversi & Withdraw), Marketplace (Beli & Jual) |
| **Staff** | Floating dark-green pill top navbar (4 menu sederhana tanpa dropdown) | Dashboard Titik Pengumpulan, Terima & Timbang Berat Aktual + Bukti Foto, Riwayat Pemeriksaan, Profil |
| **Admin** | Sidebar hijau tua (`#166534`) + offcanvas mobile + topbar | Dashboard Analitik, Verifikasi Setoran & Koin, Laporan Sampah, Aktivitas Staff, Master Data (User, Staff, Kategori, Lokasi), Finance Withdraw, Moderasi Produk & Transaksi Marketplace, Pengaturan Sistem |

---

## Akun Demo (Seeder)
Password semua akun demo adalah: `password`

- **Admin**: `admin@ecosystema.test`
- **Staff 1 (Bank Sampah Bogor Tengah)**: `staff1@ecosystema.test`
- **Staff 2 (Bank Sampah Tanah Sareal)**: `staff2@ecosystema.test`
- **Staff 3 (Bank Sampah Bogor Timur)**: `staff3@ecosystema.test`
- **User 1–5**: `user1@ecosystema.test` s.d. `user5@ecosystema.test`

---

## Panduan Instalasi Lokal (Laragon MySQL)

1. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database (pada Laragon dengan MySQL port `3308`):
   ```env
   APP_NAME="Eco Systema"
   APP_LOCALE=id
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3308
   DB_DATABASE=ecosystema
   DB_USERNAME=root
   DB_PASSWORD=
   ```
2. Pastikan database `ecosystema` (dan `ecosystema_test` untuk PHPUnit) sudah dibuat di HeidiSQL / MySQL.
3. Instal dependensi & kompilasi aset frontend:
   ```bash
   composer install
   npm install
   npm run build
   ```
4. Jalankan migrasi (beserta trigger MySQL), seeder data demo, dan symlink storage:
   ```bash
   php artisan key:generate
   php artisan config:clear
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```

---

## Menjalankan Pengujian Otomatis
Pastikan database `ecosystema_test` tersedia pada MySQL sesuai `phpunit.xml`, lalu jalankan:
```bash
php artisan test
```

---

## Dokumentasi Tambahan
- [docs/PRD.md](docs/PRD.md) — Ringkasan spesifikasi & kepatuhan PRD v1.0
- [docs/ORM_TO_SQL.md](docs/ORM_TO_SQL.md) — Pemetaan query Eloquent ORM ke Raw SQL MySQL & daftar trigger
- [docs/USER_MANUAL.md](docs/USER_MANUAL.md) — Panduan penggunaan per role
- [docs/engineering/CHANGELOG.md](docs/engineering/CHANGELOG.md) — Catatan revisi arsitektur & perbaikan audit
