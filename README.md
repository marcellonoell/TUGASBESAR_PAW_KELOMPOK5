# Sistem Informasi Kasir & Manajemen Stok — UMKM Celoteh (POS)

Aplikasi **Point of Sale (POS)** dan manajemen inventaris bahan baku berbasis web yang dibangun menggunakan **Laravel** dan **MySQL** untuk mendukung operasional harian **UMKM Celoteh**.

## Anggota Kelompok 5
| No | Nama |
| :-: | :--- |
| 1 | **Abduraziq Anwar** |
| 2 | **Cindy Putri Cahyaningrum** |
| 3 | **Dwi Nur Agustin** |
| 4 | **Jibran Novryan Aliftra** |
| 5 | **Marcello Damarius Noell** |

## Fitur Utama
1. **Autentikasi & Otorisasi Multi-Role (`Owner` & `Kasir`)**
   - Pemisahan hak akses halaman dan aksi menggunakan `RoleMiddleware`.
   - Pengalihan otomatis setelah login (`Owner` ke *Dashboard*, `Kasir` ke *Halaman Transaksi/POS*).
2. **Transaksi Kasir (POS) Terintegrasi**
   - Pencatatan pesanan pelanggan dengan pilihan varian ukuran cup (*Regular* / *Jumbo*).
   - Pilihan metode pembayaran dan perhitungan kembalian otomatis.
3. **Manajemen Antrean & Status Pesanan**
   - Pemantauan dan pembaruan status pesanan dalam satu alur (*Diproses*, *Selesai*, *Dibatalkan*).
4. **Manajemen Bahan Baku & Pemotongan Stok Otomatis**
   - Relasi resep menu ke bahan baku sehingga stok bahan baku otomatis terpotong saat terjadi transaksi pembelian.
   - Pencatatan riwayat mutasi stok (*Stock Movement*) dan indikator peringatan stok menipis.
5. **CRUD Master Data**
   - Pengelolaan data **Menu** (termasuk unggah foto & deskripsi), **Kategori** (*Makanan* / *Minuman*), **Bahan Baku**, dan **Pengguna**.
6. **Dashboard Ringkasan & Laporan Penjualan**
   - Ringkasan performa penjualan dan fitur cetak laporan (*print view*).

## Teknologi yang Digunakan
* **Backend:** PHP, Laravel (Eloquent ORM, Blade Templating)
* **Frontend:** HTML, CSS, JavaScript
* **Database:** MySQL (`db_celoteh`)
* **Tools Pendukung:** Laragon, Composer, Git & GitHub

## Struktur Direktori Utama
```text
├── app/
│   ├── Http/Controllers/   # Logika bisnis (Auth, Dashboard, Menu, Order, RawMaterial, Report, dll.)
│   ├── Http/Middleware/    # Otorisasi berbasis role (RoleMiddleware)
│   └── Models/             # Model Eloquent (User, Category, Menu, Order, OrderItem, RawMaterial, StockMovement)
├── database/
│   ├── migrations/         # Skema tabel & pembaruan kolom (cup size, payment method, relasi bahan baku)
│   └── seeders/            # Data awal (DatabaseSeeder, OrderHistorySeeder, StockMovementHistorySeeder)
├── resources/views/        # Tampilan Blade (auth, dashboard, orders, menus, raw_materials, reports, users)
├── routes/web.php          # Definisi routing aplikasi (Auth, Owner, Kasir)
└── tests/                  # Unit & Feature test