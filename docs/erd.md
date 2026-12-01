# Entity Relationship Diagram (ERD) - Web SINAR

Dokumen ini menjelaskan struktur basis data, entitas, atribut, serta relasi antar-tabel pada **Sistem Informasi Inventaris Perlengkapan Studio Berbasis Web (SINAR)**.

## 1. Entitas & Struktur Kolom

### 1.1. `users` (Pengguna & Hak Akses)
Menyimpan akun pengguna sistem beserta peran (*Role-Based Access Control*) untuk membedakan hak akses antara `admin` dan `petugas`.

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik pengguna |
| `name` | `string` | Nama lengkap pengguna |
| `email` | `string` | Alamat email untuk autentikasi login |
| `password` | `string` | Kata sandi terenkripsi |
| `role` | `string` | Peran pengguna (`admin` atau `petugas`) |
| `created_at` | `timestamp` | Waktu pembuatan akun |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir akun |

### 1.2. `categories` (Master Kategori Perlengkapan)
Mengelompokkan perlengkapan studio berdasarkan jenisnya (misalnya kamera, pencahayaan, audio, dan aksesori).

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik kategori perlengkapan |
| `code` | `string` | Kode unik kategori |
| `name` | `string` | Nama kategori |
| `description` | `text` | Deskripsi detail mengenai cakupan kategori |
| `created_at` | `timestamp` | Waktu pembuatan data |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir data |

### 1.3. `locations` (Master Lokasi Penyimpanan)
Menyimpan daftar ruangan, rak, atau area studio tempat perlengkapan disimpan maupun dipindahkan.

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik lokasi penyimpanan |
| `code` | `string` | Kode unik lokasi |
| `name` | `string` | Nama ruangan atau rak penyimpanan |
| `floor_or_building` | `string` | Informasi lantai atau gedung lokasi |
| `created_at` | `timestamp` | Waktu pembuatan data |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir data |

### 1.4. `suppliers` (Master Pemasok / Vendor)
Menyimpan informasi vendor atau pemasok pengadaan perlengkapan studio.

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik pemasok/vendor |
| `name` | `string` | Nama perusahaan atau toko pemasok |
| `contact_person` | `string` | Nama narahubung (*PIC*) pemasok |
| `phone` | `string` | Nomor telepon pemasok |
| `address` | `text` | Alamat lengkap pemasok |
| `created_at` | `timestamp` | Waktu pembuatan data |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir data |

### 1.5. `items` (Katalog Barang Studio)
Menyimpan data master setiap perlengkapan studio beserta jumlah stok aktual, batas minimum stok, dan lokasi penempatannya saat ini.

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik barang studio |
| `category_id` | `bigint` (**FK**) | Referensi ke `categories.id` |
| `location_id` | `bigint` (**FK**) | Referensi ke `locations.id` (lokasi penyimpanan saat ini) |
| `sku` | `string` | Kode *Stock Keeping Unit* (SKU) unik barang |
| `name` | `string` | Nama perlengkapan studio |
| `unit` | `string` | Satuan unit barang (misalnya `unit`, `set`, `pcs`) |
| `stock` | `int` | Jumlah stok tersedia saat ini |
| `minimum_stock` | `int` | Ambang batas stok minimum untuk deteksi stok menipis (`low_stock`) |
| `condition` | `string` | Kondisi fisik barang (misalnya baik, perlu perawatan, rusak) |
| `created_at` | `timestamp` | Waktu pembuatan data |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir data |

### 1.6. `stock_mutations` (Riwayat Mutasi Stok)
Mencatat seluruh transaksi pergerakan stok (barang masuk dari pemasok, barang keluar/pemakaian, maupun perpindahan antar-lokasi studio).

| Kolom | Tipe / Kunci | Keterangan |
| :--- | :--- | :--- |
| `id` | `bigint` (**PK**) | Identifier unik transaksi mutasi stok |
| `reference_no` | `string` | Nomor referensi unik dokumen mutasi |
| `item_id` | `bigint` (**FK**) | Referensi barang yang dimutasikan ke `items.id` |
| `user_id` | `bigint` (**FK**) | Referensi petugas/admin pencatat ke `users.id` |
| `supplier_id` | `bigint` (**FK**, *nullable*) | Referensi pemasok ke `suppliers.id` (diisi saat mutasi masuk) |
| `from_location_id` | `bigint` (**FK**, *nullable*) | Referensi lokasi asal ke `locations.id` (untuk mutasi keluar/pindah) |
| `to_location_id` | `bigint` (**FK**, *nullable*) | Referensi lokasi tujuan ke `locations.id` (untuk mutasi masuk/pindah) |
| `type` | `string` | Jenis transaksi mutasi (`in` / masuk, `out` / keluar, `transfer` / pindah lokasi) |
| `quantity` | `int` | Jumlah unit barang yang dimutasikan |
| `mutation_date` | `date` | Tanggal terjadinya mutasi stok |
| `notes` | `text` | Catatan tambahan mengenai transaksi mutasi |
| `created_at` | `timestamp` | Waktu pencatatan transaksi |
| `updated_at` | `timestamp` | Waktu pembaruan terakhir transaksi |

## 2. Penjelasan Kardinalitas & Relasi Antar-Tabel

1. **`categories` (1) $\rightarrow$ (N) `items`**
   - Setiap kategori dapat membawahi banyak barang studio, sedangkan setiap barang termasuk dalam satu kategori melalui `items.category_id`.
2. **`locations` (1) $\rightarrow$ (N) `items`**
   - Satu lokasi studio dapat menyimpan banyak perlengkapan, sedangkan setiap barang memiliki satu lokasi penyimpanan aktif melalui `items.location_id`.
3. **`items` (1) $\rightarrow$ (N) `stock_mutations`**
   - Satu perlengkapan dapat memiliki banyak catatan historis mutasi stok, sedangkan setiap baris mutasi merujuk ke satu barang melalui `stock_mutations.item_id`.
4. **`users` (1) $\rightarrow$ (N) `stock_mutations`**
   - Satu pengguna (`admin` atau `petugas`) dapat mencatat banyak transaksi mutasi stok, sedangkan setiap transaksi mutasi memiliki satu pencatat melalui `stock_mutations.user_id`.
5. **`suppliers` (1) $\rightarrow$ (N) `stock_mutations`**
   - Satu pemasok dapat menyuplai banyak transaksi barang masuk melalui `stock_mutations.supplier_id`. Kolom ini bersifat *nullable* karena tidak digunakan pada mutasi keluar maupun perpindahan antar-lokasi.
6. **`locations` (1) $\rightarrow$ (N) `stock_mutations` (Relasi Ganda: `from_location_id` & `to_location_id`)**
   - Tabel `stock_mutations` memiliki dua *foreign key* yang merujuk ke `locations.id` untuk mendukung pelacakan perpindahan barang dari lokasi asal (`fromLocation`) menuju lokasi tujuan (`toLocation`).