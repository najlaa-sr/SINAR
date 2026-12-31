# Logbook Proyek SINAR (Milestone 1 - UTS & Milestone 2 - UAS)

- **SINAR:** Sistem Informasi Inventaris Perlengkapan Studio Berbasis Web
- **Kelompok:** Kelompok 2
- **Repositori:** `https://github.com/najlaa-sr/SINAR`
- **URL Aplikasi Publik:** `https://sinar-inventaris.wasmer.app`
- **Rilis Tag:** `uts-v1.0` (Milestone 1) | `uas-v1.0` (Milestone 2, commit `22ae9d0` / PR #18)

---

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
| 25 Nov 2026 | Marwah Akhiratul (*Backend & API QA*) | Mengembangkan *endpoint* riwayat mutasi (`GET /api/mutations`) & filter stok menipis (`GET /api/items?low_stock=1`). |
| 25 Nov 2026 | Marwah Akhiratul | Penyusunan & pengujian *Postman Collection* untuk 18 *endpoint* (skenario sukses `200`/`201` dan gagal `401`/`403`/`404`/`422`). |
| 26 Nov 2026 | Najla Salsabila R. | Merapikan repositori, melengkapi `README.md`, rilis tag `uts-v1.0`, menyusun logbook & catatan AI, serta unggah berkas ke Edlink. |

---

## 2. Logbook Kontribusi Anggota (Milestone 2 - UAS)

| Tanggal | Anggota (GitHub) | Tugas / Bukti PR & Commit |
| :--- | :--- | :--- |
| 14 Des 2026 | Nurianti Sine (`nuriantisine-afk`) | Menyembunyikan atribut sensitif `User` (`fix: hide sensitive user attributes (#2)`). |
| 15 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Merge PR `#7` (`fix/user-hidden-attributes`). |
| 15 Des 2026 | Muh. Farid Alfarizi H. (`muhfaridalrizihasby`) | Rekonsiliasi stok awal pada seeder (`fix: reconcile initial stock in seeders (#5)`). |
| 15 Des 2026 | Marwah Akhiratul (`patondonmarwah-droid`) | Pembaruan Postman Collection tahap 6, filter stok menipis, dan model mutasi stok (`feat(qa): update stage 6 postman collection, low stock filter, and stock mutation model`). |
| 16 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Sanitasi query pencarian & finalisasi rute pemasok (`fix: sanitize search query and finalize supplier routes (#4)`), merge PR `#9` (`fix/suppliers-final-routes`), CRUD items & rute admin (`feat(items): add show, store, update, destroy methods and admin CRUD routes`), merge PR `#12` (`feat/items-crud-routes`). |
| 16 Des 2026 | Muh. Akbar Sapar (`muhammadakbar-us`) | Penyelarasan ENUM mutasi & transfer parsial (`fix: align mutation enum and partial transfer (#3)`), merge PR `#10` (`fix/stock-mutation-enum-transfer`). |
| 16 Des 2026 | Marwah Akhiratul (`patondonmarwah-droid`) | Penambahan rute `POST` mutasi, validasi kapasitas stok `422`, detail lookup, dan resolusi konflik merge (`fix(mutations): add POST route, stock capacity 422 validation, and show detail lookup`, `chore: resolve merge conflict with origin/main`), merge PR `#11` (`fix/stock-mutation-validation-and-show`). |
| 17 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Layout dasar, helper API, view login, & halaman CRUD pemasok (`feat(ui): add base layout, api helper, login view, and suppliers CRUD page`), merge PR `#13` (`feat/ui-layout-suppliers`). |
| 17–18 Des 2026 | Nurianti Sine (`nuriantisine-afk`) | Halaman login, RBAC UI, CRUD kategori/lokasi, pembersihan marker merge `routes/web.php`, ekspektasi redirect root route, dan Feature Test auth/RBAC/CRUD (`feat: add login, rbac ui, and categories/locations master pages`, `fix: remove merge conflict marker in routes/web.php`, `fix: remove leftover merge commit hash in routes/web.php`, `feat: complete login and master data views with RBAC and error states`, `test: expect redirect status on root route`, `test: add feature tests for auth, RBAC, validation, and master data CRUD`). |
| 19 Des 2026 | Muh. Farid Alfarizi H. (`muhfaridalrizihasby`) | Unit test perhitungan stok & ambang batas stok menipis (`test: add unit tests for stock calculation and low stock threshold`, `test: implement stock calculation and low stock threshold unit tests`). |
| 19 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Merge PR `#14` (`feat/ui-auth-masters`) dan PR `#15` (`test/automated-tests-optimization`). |
| 20 Des 2026 | Marwah Akhiratul (`patondonmarwah-droid`) | Halaman dashboard & riwayat mutasi dengan tema SINAR (`feat: add dashboard and mutations views with SINAR theme`). |
| 21 Des 2026 | Muh. Akbar Sapar (`muhammadakbar-us`) | Katalog perlengkapan & form transaksi mutasi stok (`feat: add items catalog and stock mutation forms`), merge PR `#16` (`feat/ui-items-mutations`). |
| 25 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Standarisasi view UI & koleksi Postman UAS v1.0 (`chore(release): standardize UI views and add UAS v1.0 Postman collection`), merge PR `#17` (`chore/production-ready`). |
| 31 Des 2026 | Najla Salsabila R. (`najlaa-sr`) | Kompatibilitas build PHP 8.3.29 (`chore: pin laravel 13.43 and symfony 7.4 for php 8.3.29 build`), TLS CA TiDB Cloud (`chore: enable tls ca options for tidb cloud`), sinkronisasi `app.yaml` (`chore: update app.yaml with wasmer app_id and jobs`), merge PR `#18` (`chore/production-ready`), dan push tag rilis `uas-v1.0`. |

## 3. Catatan Penggunaan AI (AI Usage Log — Milestone 1 & 2)

| Anggota & Periode | Kegunaan / Tujuan Penggunaan AI |
| :--- | :--- |
| Najla Salsabila R. (`najlaa-sr`) — Nov & Des 2026 | Penyusunan draf `README.md`, struktur laporan UAS, logbook kontribusi, analisis log deployment Wasmer, opsi TLS/CA TiDB Cloud, dan verifikasi kelengkapan rilis `uas-v1.0`. |
| Nurianti Sine (`nuriantisine-afk`) — Nov & Des 2026 | Bantuan penyusunan `RoleMiddleware`, skenario Feature Test auth/RBAC/CRUD, dan pemeriksaan konflik rute `routes/web.php`. |
| Muh. Akbar Sapar (`muhammadakbar-us`) — Nov & Des 2026 | Bantuan transaksi atomik `DB::transaction()`, logika transfer parsial/ENUM mutasi, dan UI katalog/form mutasi. |
| Marwah Akhiratul (`patondonmarwah-droid`) — Nov & Des 2026 | Bantuan query filter `low_stock`, validasi kapasitas `422`, koleksi Postman, dan penyelarasan view dashboard/mutasi. |
| Muh. Farid Alfarizi H. (`muhfaridalrizihasby`) — Nov & Des 2026 | Bantuan migrasi/relasi Eloquent, rekonsiliasi stok seeder, dan perancangan Unit Test perhitungan stok & batas minimum. |