# ✨ SINAR — Sistem Informasi Inventaris Perlengkapan Studio

**SINAR** adalah aplikasi web dan layanan RESTful API berbasis **Laravel** serta **MySQL/MariaDB** untuk mengelola inventaris barang perlengkapan studio (kamera, lensa, *lighting*, audio, *tripod*, dan aksesori pendukung) serta mencatat riwayat mutasi stok antar-ruang produksi. Proyek ini dikembangkan untuk memenuhi **Milestone 1 (UTS)** pada mata kuliah **Pengembangan Web**.

---

## Tim Pengembang (5 Anggota)

| No | Nama Lengkap | NIM | Peran | Tanggung Jawab Utama |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Muh. Farid Alfarizi H.** | `SI2512002` | Database & ORM Lead | Perancangan ERD, struktur basis data 5 tabel inti (*migration*), pengisian data uji sintetis (*seeder*), dan relasi Eloquent ORM. |
| 2 | **Nurianti Sine** | `SI2512010` | Backend Developer — Autentikasi & Master Data | Integrasi login/logout, pengaturan hak akses peran (`admin` & `petugas`), validasi input, serta pengelolaan kategori dan lokasi/ruang studio. |
| 3 | **Muh. Akbar Sapar** | `SI2512001` | Backend Developer — Modul Barang & Mutasi Stok | Pengelolaan katalog perlengkapan studio, logika pencatatan mutasi stok (`masuk`, `keluar`, `pindah`), validasi kecukupan stok, dan transaksi database atomik. |
| 4 | **Marwah Akhiratul** | `SI2512008` | Backend & API QA — Pemasok & Pengujian API | Pengelolaan data pemasok/vendor, fitur riwayat mutasi & filter stok menipis, serta pengujian menyeluruh seluruh *endpoint* API melalui Postman. |
| 5 | **Najla Salsabila Ridwan** | `SI2512004` | PIC, Backend Dev: Master Pemasok & Dokumentasi | Manajemen repositori GitHub & rilis tag `uts-v1.0`, penyusunan proposal, `README.md`, dokumen kebutuhan/ERD, logbook kontribusi, catatan AI, serta pengumpulan LMS. |

---

## Ruang Lingkup & Fitur Utama (Milestone 1 — UTS)

1. **Autentikasi & Pembatasan Hak Akses (RBAC):**
   * Endpoint `login` dan `logout` dengan verifikasi password ter-hash.
   * Dua peran pengguna: **`admin`** (akses penuh data master dan transaksi) dan **`petugas`** (akses baca katalog/lokasi dan pencatatan mutasi harian).
2. **Manajemen Data Master (CRUD):**
   * **Kategori Perlengkapan (`categories`):** Pengelompokan alat studio (Kamera, Lensa, Lighting, Audio, Aksesori).
   * **Lokasi / Ruang Studio (`locations`):** Titik penyimpanan alat (Gudang Utama, Studio Foto A, Studio Podcast/Audio).
   * **Pemasok / Vendor (`suppliers`):** Daftar penyedia perlengkapan studio.
   * **Perlengkapan Studio (`items`):** Katalog barang lengkap dengan kode SKU, jumlah stok saat ini, batas stok minimum, dan kondisi alat.
3. **Transaksi Mutasi Stok (`stock_mutations`) & Aturan Bisnis:**
   * Mendukung tiga jenis mutasi: **`masuk`**, **`keluar`**, dan **`pindah`** ruangan.
   * **Validasi Kecukupan Stok:** Mutasi `keluar` dan `pindah` otomatis ditolak (`422 Unprocessable Entity`) apabila jumlah melebihi stok tersedia.
   * **Transaksi Atomik (`DB::transaction`):** Setiap pencatatan mutasi otomatis memperbarui jumlah stok atau lokasi aktif barang secara konsisten.
4. **Filter & Pelacakan Inventaris:**
   * Filter daftar perlengkapan dengan stok menipis (`stock <= minimum_stock`) melalui parameter `?low_stock=1`.
   * Pelacakan riwayat mutasi lengkap dengan informasi barang, lokasi asal/tujuan, pemasok, dan operator pemroses.

---

## Prasyarat Sistem

Pastikan perangkat lokal Anda telah terpasang perangkat lunak berikut sebelum memulai instalasi:

- **PHP** $\ge 8.2$ (beserta ekstensi standar Laravel seperti `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer** $\ge 2.x$
- **MySQL** $\ge 8.0$ atau **MariaDB** $\ge 10.4$
- **Git**
- **Postman** (opsional, untuk pengujian API menggunakan koleksi yang tersedia)

---

## Cara Setup & Menjalankan Aplikasi

Ikuti langkah-langkah berikut untuk menyiapkan dan menjalankan proyek **SINAR** di lingkungan lokal:

### 1. Clone Repositori
```bash
git clone https://github.com/najlaa-sr/SINAR.git
cd SINAR
```

### 2. Instal Dependensi PHP
```bash
composer install
```

### 3. Konfigurasi File Environment (`.env`)
Salin berkas `.env.example` menjadi `.env`, lalu buat *application key* Laravel:
```bash
cp .env.example .env
php artisan key:generate
```
*(Untuk pengguna Windows Command Prompt/PowerShell, Anda dapat menggunakan perintah `copy .env.example .env`)*

### 4. Konfigurasi Database
1. Buat database baru di MySQL/MariaDB (misalnya dengan nama `sinar_db`).
2. Buka berkas `.env` dan sesuaikan pengaturan koneksi database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sinar_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5. Jalankan Migrasi & Seeder Database
Jalankan perintah berikut untuk membuat seluruh tabel beserta data awal (*dummy* akun admin, petugas, kategori, lokasi, pemasok, dan barang studio):
```bash
php artisan migrate --seed
```

### 6. Jalankan Server Pengembangan Lokal
```bash
php artisan serve
```
Aplikasi API akan berjalan secara default di alamat **`http://127.0.0.1:8000`**.

---

## Akun Pengujian Default (Hasil Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat menguji endpoint login (`POST /api/login`) menggunakan kredensial berikut:

| Peran (*Role*) | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@sinar.local` | `password123` |
| **Petugas** | `petugas@sinar.local` | `password123` |

*(Sesuaikan kredensial di atas apabila Anda mengubah data pada berkas `database/seeders/`)*

---

## Pengujian API Menggunakan Postman

1. Impor berkas koleksi **`SINAR_Tahap_6.postman_collection.json`** ke dalam Postman.
2. Pada tab **Variables** koleksi, pastikan `base_url` bernilai `http://127.0.0.1:8000`.
3. Jalankan request **`Auth > Login`** untuk mendapatkan *Bearer Token* Sanctum (token akan otomatis tersimpan ke variabel koleksi `{{token}}`).
4. Jalankan request lainnya pada folder **Items**, **Categories**, **Locations**, **Suppliers**, dan **Mutations**.

---

## Teknologi yang Digunakan

* **Back-End Framework:** Laravel (PHP)
* **ORM:** Eloquent ORM
* **Basis Data:** MySQL / MariaDB
* **Pengujian API:** Postman Collection
* **Version Control:** Git & GitHub (Single Branch Workflow: `main`)

## Dokumentasi Proyek

- [Logbook Kontribusi Anggota & Catatan AI (Milestone 1 - UTS)](docs/logbook.md)
- [Entity Relationship Diagram (ERD) & Skema Database](docs/erd.md)
- [Koleksi Postman API Tahap 6 (21 Endpoints)](SINAR_Tahap_6.postman_collection.json)