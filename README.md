# Sistem Informasi Kasir & Manajemen Stok — UMKM Celoteh (POS)

Aplikasi Point of Sale (POS) dan manajemen inventaris bahan baku berbasis web menggunakan **Laravel** untuk mendukung operasional UMKM **Celoteh**.

## Anggota Kelompok 5
- **Abduraziq Anwar**
- **Cindy Putri Cahyaningrum**
- **Dwi Nur Agustin**
- **Jibran Novryan Aliftra**
- **Marcello Damarius Noell**

## Fitur Utama
1. Autentikasi Multi-Role (**Owner** & **Kasir**)
2. Transaksi Kasir (POS) & Perhitungan Kembalian Otomatis
3. Manajemen Antrean Pesanan (*Diproses*, *Selesai*, *Dibatalkan*)
4. Pencatatan Mutasi Stok Bahan Baku & Peringatan Stok Menipis
5. CRUD Master Data (Menu, Kategori, Bahan Baku, Pengguna)
6. Dashboard Ringkasan & Laporan Penjualan

## Cara Menjalankan Proyek (Local)
1. Clone repository ini: `git clone https://github.com/marcellonoell/TUGASBESAR_PAW_KELOMPOK5.git`
2. Masuk ke folder proyek dan jalankan `composer install`
3. Salin `.env.example` menjadi `.env`, atur `DB_DATABASE=db_celoteh`
4. Jalankan `php artisan key:generate`
5. Jalankan `php artisan migrate:fresh --seed`
6. Jalankan server: `php artisan serve`

### Catatan Tambahan
- Jalankan `php artisan storage:link` agar foto menu yang diunggah dapat tampil di katalog dan POS.
