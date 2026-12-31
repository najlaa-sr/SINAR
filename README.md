## ✨ SINAR — Sistem Informasi Inventaris Perlengkapan Studio

**SINAR** adalah aplikasi web *full-stack* dan layanan RESTful API berbasis **Laravel**, **Bootstrap 5**, serta **MySQL / TiDB Cloud** untuk mengelola inventaris barang perlengkapan studio (kamera, lensa, *lighting*, audio, *tripod*, dan aksesori pendukung) sekaligus mencatat riwayat mutasi stok antar-ruang produksi. Proyek ini dikembangkan oleh **Kelompok 2** untuk memenuhi **Milestone 2 (UAS)** pada mata kuliah **Pengembangan Web (IT23310)**.

### Tautan & Identitas Rilis

| Item | Detail |
| :--- | :--- |
| **Repositori GitHub** | `https://github.com/najlaa-sr/SINAR` |
| **URL Aplikasi Publik** | `https://sinar-inventaris.wasmer.app` |
| **Halaman Login Publik** | `https://sinar-inventaris.wasmer.app/login` |
| **Branch Rujukan** | `main` (Merge PR #18 — commit `22ae9d0`) |
| **Tag Rilis UAS** | `uas-v1.0` |
| **Postman Collection** | `docs/SINAR_UAS_v1.0.postman_collection.json` |
| **Mata Kuliah / Dosen** | Pengembangan Web (IT23310 — 4 SKS) / Abdul Malik, S.Kom., M.Cs. |
| **Institusi** | Fakultas Ilmu Komputer, Universitas Mega Buana Palopo |

### Tim Pengembang (Kelompok 2 — 5 Anggota)

| No | Nama Lengkap | NIM | Peran (Milestone 2 / UAS) | Tanggung Jawab Utama |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Najla Salsabila Ridwan** | `SI2512004` | PIC, Full-Stack Master Pemasok & Documentation Lead | Routing akhir `/api/suppliers` & RBAC, master layout `layouts/app.blade.php`, helper `public/js/api.js`, halaman CRUD `/suppliers`, manajemen branch/PR, tag rilis `uas-v1.0`, `README.md`, laporan teknis UAS, & paket LMS Edlink. |
| 2 | **Nurianti Sine** | `SI2512010` | Full-Stack Auth, RBAC & Master Data Dev | Proteksi atribut sensitif `User`, alur token Laravel Sanctum, halaman `/login` & logout, halaman CRUD `/categories` & `/locations`, serta Feature Test autentikasi & proteksi role (`401`/`403`). |
| 3 | **Muh. Akbar Sapar** | `SI2512001` | Core Full-Stack Dev (Katalog Barang & Mutasi Stok) | Perbaikan ENUM (`masuk`, `keluar`, `pindah`) & transfer parsial, halaman katalog `/items` (filter `?low_stock=1`), formulir dinamis `/mutations/create`, serta Feature Test transaksi mutasi & validasi stok kurang (`422`). |
| 4 | **Marwah Akhiratul** | `SI2512008` | Full-Stack Dashboard/Laporan, QA Automation & Deployment Lead | Sinkronisasi Postman Collection UAS, verifikasi `php artisan test`, deployment publik (`APP_DEBUG=false`), halaman `/dashboard` & riwayat mutasi `/mutations`. |
| 5 | **Muh. Farid Alfarizi H.** | `SI2512002` | Database, Query Optimization & Unit Testing Lead | Rekonsiliasi stok awal *seeder*, finalisasi ERD, optimasi query & pencegahan N+1 (`with(...)`), serta minimal 2 Unit Test logika perhitungan stok & `minimum_stock`. |

### Ruang Lingkup & Fitur Utama (Milestone 2 — UAS)

1. **Autentikasi Token & Pembatasan Hak Akses (RBAC):**
   - Login/logout berbasis **Laravel Sanctum** (`POST /api/login`, `POST /api/logout`) dengan token tersimpan di `localStorage` browser saat sesi aktif.
   - Dua peran pengguna: **`admin`** (akses penuh data master & transaksi) dan **`petugas`** (akses baca data master, filter katalog, dan pencatatan mutasi harian).
2. **Antarmuka Web Responsif (Blade + Bootstrap 5 + Fetch/Axios):**
   - Master layout responsif (`resources/views/layouts/app.blade.php`) dengan navigasi desktop & seluler (*offcanvas*) serta helper terpusat `public/js/api.js`.
   - Penerapan **4 kondisi UI wajib** pada setiap halaman API: *loading state*, *empty state*, *success state*, dan *error state* (`401` redirect `/login`, `403` akses ditolak, `404` tidak ditemukan, `422` validasi / stok kurang).
3. **Manajemen Data Master (CRUD via Modal):**
   - Kategori (`/categories`), Lokasi / Ruang Studio (`/locations`), Pemasok / Vendor (`/suppliers`), dan Katalog Perlengkapan (`/items`) dengan pencarian, filter kategori/lokasi, dan tab **Stok Menipis** (`?low_stock=1`).
4. **Transaksi Mutasi Stok & Dashboard:**
   - Mendukung mutasi **`masuk`**, **`keluar`**, dan **`pindah`** ruangan (validasi stok kurang `422 Unprocessable Entity` dan transaksi atomik `DB::transaction`).
   - Halaman **Dashboard (`/dashboard`)** dan **Riwayat Mutasi (`/mutations`)**.

### Prasyarat & Instalasi Lokal

```powershell
git clone https://github.com/najlaa-sr/SINAR.git
cd SINAR
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

### Akun Pengujian Default (Hasil Seeder)

| Peran (*Role*) | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@sinar.local` | `password123` |
| **Petugas** | `petugas@sinar.local` | `password123` |

*(Jangan menyimpan kredensial database produksi, token Wasmer, atau file `.env` di repositori GitHub.)*

### Pengujian Otomatis, Optimasi Query & Postman

```powershell
php artisan test
```

- **Unit Test (min. 2 test):** logika perhitungan stok (`masuk`/`keluar`/`pindah`) dan penentuan status stok menipis (`stock <= minimum_stock`).
- **Feature Test (min. 4 test):** autentikasi login & token Sanctum, pembatasan hak akses `petugas` (`403`), validasi input & kegagalan stok kurang (`422`), serta transaksi mutasi stok *end-to-end* (`201`).
- **Optimasi N+1:** eager loading `with(...)` pada `ItemController` (`category`, `location`) dan `StockMutationController` (`item`, `user`, `fromLocation`, `toLocation`, `supplier`).
- **Postman:** impor `docs/SINAR_UAS_v1.0.postman_collection.json`, atur `base_url` (`http://127.0.0.1:8000` atau `https://sinar-inventaris.wasmer.app`), jalankan `Auth > Login`, lalu uji seluruh folder.

### Ringkasan Deployment Produksi (Wasmer Edge + TiDB Cloud)

- **Hosting Publik:** `https://sinar-inventaris.wasmer.app`, `APP_ENV=production`, `APP_DEBUG=false`.
- **Database Produksi:** TiDB Cloud Serverless (`sinar`, port `4000`) dengan koneksi TLS/SSL (`Pdo\Mysql::ATTR_SSL_CA` pada `config/database.php` — commit `7e06bf5`).
- **Konfigurasi Build:** `app.yaml` (`app_id: da_nzrI7tJUJbve`, commit `5bce10b`), PHP `8.3.29`, Laravel `13.43`, Symfony `7.4.x` (commit `d6a2704`).
- **Status Migrasi:** 12 migrasi inti (`users`, `cache`, `jobs`, `categories`, `locations`, `suppliers`, `items`, `stock_mutations`, `personal_access_tokens`, `item_location_stocks`) dan `db:seed --force` telah dijalankan ke database produksi `sinar`.

---

## Dokumentasi Proyek

- [Laporan Teknis & Dokumentasi UAS — Aplikasi SINAR](docs/laporan_uas_sinar.md)
- [Logbook Kontribusi Anggota & Catatan AI (Milestone 1 & 2 - UTS & UAS)](docs/logbook_proyek_sinar_uts_uas.md)
- [Entity Relationship Diagram (ERD) & Skema Database](docs/erd.md)
- [Koleksi Postman API Tahap 6 (21 Endpoints)](SINAR_Tahap_6.postman_collection.json)
- [Koleksi Postman API UAS](docs/SINAR_UAS_v1.0.postman_collection.json)