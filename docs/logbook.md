# Logbook Proyek SINAR (Milestone 1 - UTS)

- **SINAR:** Sistem Informasi Inventaris Perlengkapan Studio Berbasis Web (SINAR)
- **Kelompok:** Kelompok 2

## 1. Logbook Kontribusi Anggota (Milestone 1 - UTS)

| Tanggal | Anggota | Tugas / Hasil |
| :--- | :--- | :--- |
| 12 Nov 2026 | Najla Salsabila R. (*PIC & Doc Lead*) | Inisiasi repositori GitHub `web-sinar`, mengundang kolaborator, membuat `.env.example`, dan `README.md` awal. |
| 14 Nov 2026 | Najla Salsabila R. | Menyusun proposal ringkas proyek UTS, merapikan rancangan ERD awal, dan mengunggah dokumen ke repo. |
| 16 Nov 2026 | Muh. Farid Alfarizi H. (*Database Lead*) | Finalisasi rancangan ERD 5 tabel bisnis (`categories`, `locations`, `suppliers`, `items`, `stock_mutations`) dan relasi ke `users`. |
| 18 Nov 2026 | Muh. Farid Alfarizi H. | Membuat 6 file *migration* Laravel lengkap dengan *constraint foreign key* & penambahan kolom `role` pada `users`. |
| 19 Nov 2026 | Muh. Farid Alfarizi H. | Membuat Model Eloquent (`Category`, `Location`, `Supplier`, `Item`, `StockMutation`, `User`), atur `$fillable` & relasi Eloquent (`hasMany`, `belongsTo`, `fromLocation`, `toLocation`). |
| 20 Nov 2026 | Muh. Farid Alfarizi H. | Membuat file *Seeder* untuk data akun *dummy* (`admin` & `petugas`), kategori, lokasi, *supplier*, serta barang studio. |
| 21 Nov 2026 | Nurianti Sine (*Backend Dev*) | Implementasi *endpoint* autentikasi `POST /api/login` & `POST /api/logout` berbasis Laravel Sanctum. |
| 22 Nov 2026 | Nurianti Sine | Membuat `RoleMiddleware` untuk pembatasan hak akses *Role-Based Access Control* (Admin vs Petugas). |
| 23 Nov 2026 | Nurianti Sine | Mengembangkan CRUD Master Kategori (`/api/categories`) & Lokasi (`/api/locations`) beserta validasi *Form Request*. |
| 22 Nov 2026 | Muh. Akbar Sapar (*Backend Dev*) | Mengembangkan CRUD Katalog Barang Studio (`/api/items`) dengan *eager loading* relasi kategori & lokasi. |
| 24 Nov 2026 | Muh. Akbar Sapar | Implementasi logika pencatatan mutasi stok (`/api/mutations`) untuk tipe masuk, keluar, & pindah lokasi menggunakan `DB::transaction`. |
| 24 Nov 2026 | Najla Salsabila R. | Mengembangkan CRUD Master Pemasok/Vendor (`/api/suppliers`) dan validasi *Form Request*. |
| 25 Nov 2026 | Marwah (*Backend & API QA*) | Mengembangkan *endpoint* riwayat mutasi (`GET /api/mutations`) & filter stok menipis (`GET /api/items?low_stock=1`). |
| 25 Nov 2026 | Marwah | Penyusunan & pengujian *Postman Collection* untuk 18 *endpoint* (skenario sukses `200`/`201` dan gagal `401`/`403`/`404`/`422`). |
| 26 Nov 2026 | Najla Salsabila R. | Merapikan repositori, melengkapi `README.md`, rilis tag `uts-v1.0`, menyusun logbook & catatan AI, serta unggah berkas ke Edlink. |

## 2. Catatan Penggunaan AI (AI Usage Log)

| Anggota & Tanggal | Kegunaan / Tujuan Penggunaan AI |
| :--- | :--- |
| Najla Salsabila R. (14 Nov & 26 Nov 2026) | Menyusun draf struktur proposal ringkas, kerangka file `README.md`, serta penyusunan rekapitulasi logbook dan dokumentasi kelompok. |
| Muh. Farid Alfarizi H. (18 Nov 2026) | Membantu penyusunan sintaks *migration* 6 tabel database dan penentuan relasi Eloquent ORM (termasuk relasi ganda lokasi mutasi). |
| Nurianti Sine (22 Nov 2026) | Membantu logika pembuatan `RoleMiddleware` untuk otorisasi hak akses (*Role-Based Access Control*) Admin dan Petugas. |
| Muh. Akbar Sapar (24 Nov 2026) | Membantu penyusunan transaksi atomik `DB::transaction()` untuk pencatatan dan validasi mutasi stok barang studio. |
| Marwah (25 Nov 2026) | Membantu pembuatan *query builder* filter stok menipis (`low_stock`) dan penyusunan skrip pengujian pada *Postman Collection*. |