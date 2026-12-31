# Laporan Teknis & Dokumentasi UAS — Aplikasi SINAR

**SINAR (Sistem Informasi Inventaris Perlengkapan Studio Berbasis Web)**

| Item | Detail |
| :--- | :--- |
| **Mata Kuliah** | Pengembangan Web (IT23310 — 4 SKS) |
| **Dosen Pengampu** | Abdul Malik, S.Kom., M.Cs. |
| **Institusi** | Fakultas Ilmu Komputer, Universitas Mega Buana Palopo |
| **Kelompok** | Kelompok 2 |
| **Repositori GitHub** | `https://github.com/najlaa-sr/SINAR` |
| **Branch Rujukan** | `main` (Merge PR #18 — commit `22ae9d0`) |
| **Tag Rilis UAS** | `uas-v1.0` |
| **URL Aplikasi Publik** | `https://sinar-inventaris.wasmer.app` |
| **Halaman Login Publik** | `https://sinar-inventaris.wasmer.app/login` |
| **Koleksi Postman** | `docs/SINAR_UAS_v1.0.postman_collection.json` |

---

## 1. Identitas Tim & Pembagian Peran (Milestone 2 / UAS)

| No | Nama Lengkap | NIM | Peran Utama | Tanggung Jawab Inti |
| :--- | :--- | :--- | :--- | :--- |
| 1 | **Najla Salsabila Ridwan** | `SI2512004` | PIC, Full-Stack Master Pemasok & Documentation Lead | Routing akhir `/api/suppliers` & RBAC, master layout `layouts/app.blade.php`, helper `public/js/api.js`, halaman CRUD `/suppliers`, manajemen branch/PR, tag rilis `uas-v1.0`, `README.md`, laporan teknis UAS, dan dokumentasi rilis. |
| 2 | **Nurianti Sine** | `SI2512010` | Full-Stack Auth, RBAC & Master Data Dev | Proteksi atribut sensitif `User`, alur token Laravel Sanctum, halaman `/login` & logout, halaman CRUD `/categories` & `/locations`, serta Feature Test autentikasi & proteksi role (`401`/`403`). |
| 3 | **Muh. Akbar Sapar** | `SI2512001` | Core Full-Stack Dev (Katalog Barang & Mutasi Stok) | Perbaikan ENUM (`masuk`, `keluar`, `pindah`) & transfer parsial, halaman katalog `/items` (filter `?low_stock=1`), formulir dinamis `/mutations/create`, serta Feature Test transaksi mutasi & validasi stok kurang (`422`). |
| 4 | **Marwah Akhiratul** | `SI2512008` | Full-Stack Dashboard/Laporan, QA Automation & Deployment Lead | Sinkronisasi Postman Collection UAS, verifikasi `php artisan test`, deployment publik (`APP_DEBUG=false`), halaman `/dashboard` & riwayat mutasi `/mutations`. |
| 5 | **Muh. Farid Alfarizi H.** | `SI2512002` | Database, Query Optimization & Unit Testing Lead | Rekonsiliasi stok awal *seeder*, finalisasi ERD, optimasi query & pencegahan N+1 (`with(...)`), serta minimal 2 Unit Test logika perhitungan stok & `minimum_stock`. |

---

## 2. Masalah, Solusi & Aturan Bisnis

### 2.1 Kebutuhan Pengguna
- **Sebagai petugas/admin inventaris**, saya perlu mencatat mutasi stok (`masuk`, `keluar`, `pindah`) perlengkapan studio agar saldo stok per lokasi dan ambang batas `minimum_stock` selalu akurat.
- **Sebagai admin**, saya perlu mengelola data master (kategori, lokasi, pemasok) dan hak akses agar perubahan struktur data hanya dilakukan oleh pihak berwenang.
- **Sebagai sistem API (Sanctum)**, saya perlu menolak akses tanpa token (`401`), aksi terlarang bagi `petugas` (`403`), dan mutasi melebihi stok tersedia (`422`).

### 2.2 Tabel Masukan, Proses, dan Keluaran (Transaksi Mutasi)

| ID | Masukan / Skenario | Proses Server | Keluaran Harapan |
| :--- | :--- | :--- | :--- |
| M01 | Mutasi `masuk` valid (`item_id`, `to_location_id`, `qty > 0`) | Validasi token & input, tambah stok lokasi tujuan, catat mutasi | `201 Created`; stok bertambah & tercatat di riwayat |
| M02 | Mutasi `keluar` melebihi stok tersedia | Cek saldo stok lokasi asal sebelum pengurangan | `422 Unprocessable Entity`; stok tidak berubah |
| M03 | Mutasi `pindah` valid (`from_location_id != to_location_id`) | Kurangi lokasi asal, tambah lokasi tujuan, catat mutasi | `201 Created`; perpindahan stok konsisten |
| M04 | Request endpoint privat tanpa Bearer Token | Middleware `auth:sanctum` menolak akses | `401 Unauthorized`; data privat tidak tampil |
| M05 | Akun `petugas` mencoba aksi khusus `admin` | Middleware RBAC menolak otorisasi | `403 Forbidden`; status/data tidak berubah |

---

## 3. Arsitektur Sistem & Diagram Relasi Entitas (ERD)

- **Lapisan Presentasi:** Laravel Blade + Bootstrap 5 (CDN) + helper terpusat `public/js/api.js` (Fetch/Axios, `Accept: application/json`, `Authorization: Bearer <token>`, penanganan `401/403/404/422`).
- **Lapisan API & Keamanan:** Laravel REST API + Sanctum + middleware RBAC (`admin` vs `petugas`).
- **Basis Data Produksi:** TiDB Cloud Serverless (`sinar`, port `4000`, koneksi TLS/CA).

```mermaid
erDiagram
    users ||--o{ personal_access_tokens : authenticates
    users ||--o{ stock_mutations : records
    categories ||--o{ items : classifies
    locations ||--o{ item_location_stocks : stores
    items ||--o{ item_location_stocks : tracked_in
    items ||--o{ stock_mutations : mutated
    suppliers ||--o{ stock_mutations : supplies
    locations ||--o{ stock_mutations : from_or_to
```

Tabel inti: `users`, `categories`, `locations`, `suppliers`, `items`, `item_location_stocks`, `stock_mutations`, `personal_access_tokens`, `cache`, dan `jobs`.

---

## 4. Implementasi & Status Deployment Produksi

- **Hosting Publik:** Wasmer Edge (`https://sinar-inventaris.wasmer.app`), `APP_ENV=production`, `APP_DEBUG=false`.
- **Konfigurasi Kompatibilitas:** PHP `8.3.29`, Laravel `v13.43.0`, Symfony `v7.4.x` (commit `d6a2704`).
- **Konfigurasi TLS & Wasmer:** `config/database.php` dengan opsi `Pdo\Mysql::ATTR_SSL_CA` & `Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT` (commit `7e06bf5`), serta `app.yaml` (`app_id: da_nzrI7tJUJbve`, commit `5bce10b`).
- **Merge & Rilis GitHub:** PR #18 (`chore/production-ready` → `main`, commit `22ae9d0`), telah diberi tag rilis **`uas-v1.0`**.
- **Migrasi & Seeding:** 12 migrasi dan `php artisan db:seed --force` berhasil dijalankan ke database `sinar` pada TiDB Cloud menggunakan sertifikat CA `isrgrootx1.pem`.
- **Keamanan:** File `.env`, password database asli, dan token aktif tidak di-commit ke GitHub. Kredensial produksi dikelola melalui Environment Variables di dashboard Wasmer.

---

## 5. Pengujian, Lembar Uji (U01–U08) & Observasi Pengguna (P01)

### 5.1 Lembar Uji Fungsional & Non-Fungsional

| ID | Kondisi dan Tindakan | Hasil Harapan | Hasil Aktual | Status |
| :--- | :--- | :--- | :--- | :--- |
| U01 | Login akun valid (`POST /api/login` & `/login`) | `200`/redirect ke dashboard, token tersimpan di `localStorage` | Login berhasil ke /dashboard, token Sanctum tersimpan di localStorage | Lulus |
| U02 | Buat/ubah/hapus data master via modal (admin) | `200/201`, tabel ter-update tanpa reload penuh | CRUD data master via modal (admin) berhasil, tabel ter-update tanpa reload penuh | Lulus |
| U03 | Kirim mutasi `keluar` melebihi stok | `422`, pesan stok kurang muncul, stok tetap | `StockMutationTest` — transfer is rejected with http 422 when source stock is insufficient | Lulus |
| U04 | Akses API privat tanpa token | `401`, redirect ke `/login` | `AuthAndMasterDataTest`— unauthenticated user gets 401 on master endpoints | Lulus |
| U05 | Akun `petugas` akses/ubah fitur khusus `admin` | `403`, akses ditolak, menu/tombol tersembunyi | `AuthAndMasterDataTest` — petugas cannot create category or location and gets 403 | Lulus |
| U06 | Jalankan mutasi valid & reload halaman `/mutations` | Data tersimpan konsisten di DB & riwayat | Mutasi stok valid tersimpan dan tetap konsisten di /mutations setelah reload | Lulus |
| U07 | Filter `/items?low_stock=1` & pencarian kosong | Empty state tampil, reset filter mengembalikan data | Filter ?low_stock=1 & empty state pencarian tampil, reset filter mengembalikan data | Lulus |
| U08 | Buka URL publik di ponsel & ajukan transaksi valid | Tata letak responsif (`.table-responsive`), transaksi sukses | Halaman responsif di ponsel (.table-responsive) dan transaksi valid tersimpan | Lulus |

### 5.2 Pengujian Pengguna (P01)

| Peserta | Tugas Pengguna | Hasil Pengamatan | Tindak Lanjut |
| :--- | :--- | :--- | :--- |
| P01 | Login, cari barang stok menipis, dan cek riwayat mutasi | Mandiri (tanpa bantuan); alur login, filter stok menipis, dan riwayat mutasi dapat dipahami dan diakses dengan lancar | Pertahankan penempatan tombol filter stok menipis; tambahkan label/petunjuk singkat jika ada kolom yang membingungkan|

### 5.3 Optimasi Query (N+1) & Automated Testing
**Optimasi Query (N+1):** Menerapkan *eager loading* (`with(...)`) pada `ItemController` (`category`, `location`) dan `StockMutationController` (`item`, `user`, `fromLocation`, `toLocation`, `supplier`) untuk mencegah kueri berulang per baris data. Bukti perbandingan jumlah kueri dan waktu eksekusi sebelum/sesudah optimasi: 
- **Hasil `php artisan test`:** **11 passed (41 assertions)** dalam **70.28s** (log lengkap tersimpan di `docs/test-result.txt`).
  - **Unit Test (3 test — memenuhi min. 2):** `StockLogicTest` (`stock calculation for masuk keluar and pindah`, `low stock threshold detection`) dan `ExampleTest`.
  - **Feature Test (8 test — memenuhi min. 4):** `AuthAndMasterDataTest` (`401`, `403`, `422`, CRUD category & location), `StockMutationTest` (transfer parsial antar lokasi & `422` saat stok tidak mencukupi), dan `ExampleTest`.

---

## 6. Slot Lampiran Bukti Tangkapan Layar UI & ERD

- ![Halaman Login](screenshots/login.png) — Halaman Login (`/login`) di `https://sinar-inventaris.wasmer.app/login`
- ![Dashboard Ringkasan](screenshots/dashboard.png) — Dashboard Ringkasan (`/dashboard`)
- ![Master Pemasok Modal CRUD](screenshots/crud-modal.png) — Modal CRUD & notifikasi
- ![Katalog Stok Menipis](screenshots/dashboard-items.png) — Katalog perlengkapan (`/items?low_stock=1`)
- ![Transaksi & Riwayat Mutasi](screenshots/mutations.png) — Mutasi stok & riwayat (`/mutations`)
- ![Diagram ERD SINAR](screenshots/ERD%20Web%20SINAR.jpg) — Diagram ERD akhir
---

## 7. Logbook Kontribusi & Catatan Penggunaan AI

Tersedia pada
- [Logbook Kontribusi Anggota & Catatan AI (Milestone 1 & 2 - UTS & UAS)](logbook_proyek_sinar_uts_uas.md)
---