# Toko Roti Babeh

> **Toko Roti Babeh** adalah REST API pemesanan roti yang dibangun dengan **Laravel 12** dan **PHP** untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek. API ini mengelola menu roti dan pesanan pelanggan, menghitung diskon otomatis berbasis strategi, serta menjaga alur status pesanan dengan validasi aturan bisnis. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem backend REST API untuk toko roti yang mengelola data menu roti (`products`) dan pesanan (`orders`) beserta item pesanannya (`order_items`).

**Untuk siapa:** Pemilik atau admin toko roti serta aplikasi klien (web atau mobile) yang membutuhkan layanan backend untuk mengelola menu, mencatat pesanan beserta tanggal ambil, dan melacak status pesanan.

**Masalah yang diselesaikan:** Pemesanan roti yang masih manual (lewat chat atau datang langsung) sering membuat pesanan terlewat. API ini mencatat setiap pesanan beserta tanggal ambilnya, menghitung diskon otomatis, dan melacak status pesanan dari awal sampai selesai.

**Fitur utama:**

- Mengelola menu roti: melihat daftar, melihat detail, menambah, mengubah, dan menghapus roti (`/api/products`).
- Membuat pesanan berisi satu atau lebih roti beserta jumlahnya dan tanggal ambil, serta melihat daftar dan detail pesanan (`/api/orders`).
- Diskon otomatis **10%** untuk total belanja minimal **Rp50.000** (`BulkDiscount`).
- Mengubah status pesanan secara berurutan: **baru → diproses → selesai** (`PATCH /api/orders/{id}/status`).
- Penanganan error terstruktur: *custom exception* diubah menjadi respons JSON yang membawa data konteks error.

**Aturan bisnis yang dijaga:**

1. Pesanan tidak boleh kosong; jika `items` kosong, sistem melempar `EmptyCartException` (HTTP 422).
2. Roti yang dipesan harus ada; jika tidak, sistem melempar `ProductNotFoundException` (HTTP 404).
3. Tanggal ambil (`pickup_date`) tidak boleh sebelum hari ini dan jumlah (`qty`) minimal 1.
4. Status pesanan hanya boleh maju satu tahap (`baru` → `diproses` → `selesai`); selain itu sistem melempar `InvalidStatusTransitionException` (HTTP 422).
5. Nama dan harga roti disalin ke `order_items` saat pesanan dibuat, sehingga pesanan lama tetap utuh walaupun roti diubah atau dihapus.

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
| -- | ------ | ---------------- |
| 1 | Minimal 8 class, satu tanggung jawab | Controller (`ProductController`, `OrderController`), Service (`OrderService`, `OrderStatusService`), Repository (`EloquentProductRepository`, `EloquentOrderRepository`), Diskon (`NoDiscount`, `BulkDiscount`), Domain (`Cart`, `CartItem`), Resource (`ProductResource`, `OrderResource`), dan Model (`Product`, `Order`, `OrderItem`, `User`) di `app/` |
| 2 | Inheritance dan composition | **Inheritance:** `BakeryException` diwarisi oleh `EmptyCartException`, `ProductNotFoundException`, `OrderNotFoundException`, dan `InvalidStatusTransitionException`. **Composition:** `Cart` membuat dan memiliki `CartItem` |
| 3 | Interface dengan minimal 2 implementasi | `DiscountPolicy` diimplementasikan oleh `NoDiscount` dan `BulkDiscount`; selain itu ada `ProductRepositoryInterface` dan `OrderRepositoryInterface` di `app/Contracts/` |
| 4 | Enum dengan behavior | `OrderStatus` (method `label()`, `next()`, `transitionTo()`) dan `Role` (method `label()`, `homePath()`) di `app/Enums/` |
| 5 | Minimal 3 custom exception yang membawa data | `EmptyCartException` (`customerName`), `ProductNotFoundException` (`productId`), `OrderNotFoundException` (`orderId`), dan `InvalidStatusTransitionException` (`from`, `to`) di `app/Exceptions/` |
| 6 | Repository pattern dan DI lewat constructor | Kontrak interface di `app/Contracts/`, implementasi Eloquent di `app/Repositories/`, binding di `app/Providers/AppServiceProvider.php`, dan di-inject lewat `__construct` pada Service dan Controller |
| 7 | Minimal 8 unit test lulus | 19 unit test di `tests/Unit/` (`BakeryTest.php` 12 test dengan Pest, `ExtraTest.php` 6 test dengan PHPUnit, dan `ExampleTest.php` 1 test) |
| 8 | Class diagram (PlantUML) dan ERD | Gambar di `docs/diagram/`, sumber PlantUML di `docs/` |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** 8.2 atau lebih baru (ekstensi: `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `zip`)
- **Composer**
- **MySQL** (misalnya dari XAMPP atau Laragon, nyalakan dulu MySQL-nya)
- **Git**
- **Thunder Client** (ekstensi VS Code), **Postman**, atau `curl` untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/rakhaat4525061-bit/TubesPraktikumPBO.git
cd TubesPraktikumPBO
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Pastikan MySQL sudah menyala, lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tubespbo
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi sekaligus isi data awal (5 menu roti dan 1 akun admin):

```bash
php artisan migrate --seed
```

Jika database belum ada, `php artisan migrate` akan menawarkan untuk membuatnya (jawab `yes`).

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://127.0.0.1:8000/api/...`. Cek dengan membuka `http://127.0.0.1:8000/api/ping`.

### 7. Jalankan Unit Test

```bash
php artisan test --testsuite=Unit
```

---

## Data Awal (Seeder)

Menu roti yang dibuat oleh seeder:

| ID | Nama | Deskripsi | Harga |
| -- | ---- | --------- | ----- |
| 1 | Roti Cokelat | Roti lembut isi cokelat lumer | 8000 |
| 2 | Roti Keju | Roti dengan taburan keju | 9000 |
| 3 | Roti Sobek | Roti sobek aneka rasa | 22000 |
| 4 | Donat Gula | Donat empuk bertabur gula halus | 5000 |
| 5 | Roti Tawar | Roti tawar untuk sarapan | 15000 |

Seeder juga membuat satu akun admin (`admin@rotibabeh.test` dengan password `adminbabeh`). Catatan: saat ini API belum memakai autentikasi, sehingga semua endpoint dapat diakses langsung.

---

## Alur Penggunaan

1. Cek API aktif melalui `GET http://127.0.0.1:8000/api/ping`.
2. Lihat menu roti melalui `GET http://127.0.0.1:8000/api/products` dan catat `id` roti yang ingin dipesan.
3. (Opsional) Kelola menu: tambah roti lewat `POST /api/products`, ubah lewat `PUT /api/products/{id}`, atau hapus lewat `DELETE /api/products/{id}`.
4. Buat pesanan lewat `POST http://127.0.0.1:8000/api/orders` dengan mengirim `customer_name`, `pickup_date`, dan daftar `items` (`product_id` dan `qty`). Total dihitung otomatis dan diskon 10% diberikan jika total minimal Rp50.000. Status awal pesanan adalah `baru`.
5. Lihat pesanan lewat `GET /api/orders` atau `GET /api/orders/{id}`.
6. Ubah status pesanan secara berurutan lewat `PATCH /api/orders/{id}/status` dengan body `{"status":"diproses"}`, lalu `{"status":"selesai"}`.

---

## Endpoint

Semua request memakai header `Accept: application/json`, dan request yang memiliki body memakai `Content-Type: application/json`. Respons data dibungkus dalam kunci `data`.

### Umum

| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://127.0.0.1:8000/api/ping` | Mengecek API aktif | **200** `{"message":"API Toko Roti Babeh aktif"}` |

### Roti (Products)

| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://127.0.0.1:8000/api/products` | Menampilkan semua roti (contoh 1 item) | **200** `{"data":[{"id":1,"name":"Roti Cokelat","description":"Roti lembut isi cokelat lumer","price":8000}]}` |
| GET | `http://127.0.0.1:8000/api/products/1` | Menampilkan satu roti berdasarkan ID | **200** `{"data":{"id":1,"name":"Roti Cokelat","description":"Roti lembut isi cokelat lumer","price":8000}}` |
| POST | `http://127.0.0.1:8000/api/products` | Menambahkan roti baru.<br>Body: `{"name":"Roti Pisang","description":"Roti isi selai pisang","price":10000}` | **201** `{"data":{"name":"Roti Pisang","description":"Roti isi selai pisang","price":10000,"id":6},"message":"Roti berhasil ditambahkan"}` |
| PUT | `http://127.0.0.1:8000/api/products/6` | Memperbarui roti. Body sama seperti POST (`name` dan `price` wajib).<br>Body: `{"name":"Roti Pisang","description":"Roti isi selai pisang","price":12000}` | **200** `{"data":{"id":6,"name":"Roti Pisang","description":"Roti isi selai pisang","price":12000},"message":"Roti berhasil diperbarui"}` |
| DELETE | `http://127.0.0.1:8000/api/products/6` | Menghapus roti berdasarkan ID | **200** `{"message":"Roti berhasil dihapus"}` |

Validasi body roti: `name` wajib (teks, maksimal 255 karakter), `description` opsional, `price` wajib (bilangan bulat, minimal 0).

### Pesanan (Orders)

| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://127.0.0.1:8000/api/orders` | Menampilkan semua pesanan beserta item, urut terbaru (contoh 1 item) | **200** `{"data":[{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}]}` |
| GET | `http://127.0.0.1:8000/api/orders/1` | Menampilkan satu pesanan berdasarkan ID | **200** `{"data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}}` |
| POST | `http://127.0.0.1:8000/api/orders` | Membuat pesanan baru (total di bawah Rp50.000, tanpa diskon).<br>Body: `{"customer_name":"Budi","pickup_date":"2027-12-31","items":[{"product_id":1,"qty":2},{"product_id":2,"qty":1}]}` | **201** `{"data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]},"message":"Pesanan berhasil dibuat"}` |
| POST | `http://127.0.0.1:8000/api/orders` | Membuat pesanan dengan diskon 10% (3 × Roti Sobek = 66.000, dipotong 6.600).<br>Body: `{"customer_name":"Sari","pickup_date":"2027-12-31","items":[{"product_id":3,"qty":3}]}` | **201** `{"data":{"id":2,"customer_name":"Sari","pickup_date":"2027-12-31","status":"baru","total":59400,"items":[{"product_name":"Roti Sobek","price":22000,"qty":3}]},"message":"Pesanan berhasil dibuat"}` |
| PATCH | `http://127.0.0.1:8000/api/orders/1/status` | Mengubah status pesanan ke tahap berikutnya.<br>Body: `{"status":"diproses"}` | **200** `{"data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"diproses","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]},"message":"Status pesanan diperbarui"}` |

Validasi body pesanan: `customer_name` wajib (maksimal 255 karakter), `pickup_date` wajib (tanggal, minimal hari ini), `items` wajib ada dan berupa array, setiap item memiliki `product_id` (bilangan bulat, tidak boleh dobel) dan `qty` (bilangan bulat, minimal 1). Nilai `status` yang diterima: `baru`, `diproses`, `selesai`.

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
| ------- | -------------- | ----- |
| Roti tidak ditemukan (`ProductNotFoundException`) | GET `http://127.0.0.1:8000/api/products/999` | **404** `{"message":"Roti dengan ID 999 tidak ditemukan.","error":"product_not_found","data":{"product_id":999}}` |
| Pesanan tidak ditemukan (`OrderNotFoundException`) | GET `http://127.0.0.1:8000/api/orders/999` | **404** `{"message":"Pesanan dengan ID 999 tidak ditemukan.","error":"order_not_found","data":{"order_id":999}}` |
| Pesanan kosong (`EmptyCartException`) | POST `http://127.0.0.1:8000/api/orders` dengan `"items":[]` | **422** `{"message":"Keranjang milik Budi masih kosong.","error":"empty_cart","data":{"customer_name":"Budi"}}` |
| Status loncat tahap (`InvalidStatusTransitionException`) | PATCH `http://127.0.0.1:8000/api/orders/1/status` dengan `{"status":"selesai"}` saat status masih `baru` | **422** `{"message":"Status baru tidak bisa diubah ke selesai.","error":"invalid_status_transition","data":{"from":"baru","to":"selesai"}}` |
| Validasi input gagal | POST `http://127.0.0.1:8000/api/products` tanpa `name` | **422** `{"message":"The name field is required.","errors":{"name":["The name field is required."]}}` |

---

## ERD

![ERD Toko Roti Babeh](docs/diagram/ERD.png)

Sumber diagram (PlantUML): [docs/ERD.puml](docs/ERD.puml)

---

## Class Diagram

![Class Diagram Toko Roti Babeh](docs/diagram/ClassDiagram.png)

Sumber diagram (PlantUML): [docs/ClassDiagram.puml](docs/ClassDiagram.puml)

---

## Struktur Singkat

```
app/
├── Contracts/      # Interface (DiscountPolicy, repository)
├── Discounts/      # NoDiscount, BulkDiscount
├── Domain/         # Cart, CartItem
├── Enums/          # OrderStatus, Role
├── Exceptions/     # BakeryException dan turunannya
├── Http/
│   ├── Controllers/  # ProductController, OrderController
│   └── Resources/    # ProductResource, OrderResource
├── Models/         # Product, Order, OrderItem, User
├── Repositories/   # EloquentProductRepository, EloquentOrderRepository
└── Services/       # OrderService, OrderStatusService
routes/api.php      # Daftar endpoint API
docs/               # ERD dan Class Diagram
tests/Unit/         # Unit test
```

---

## Tim Pengembang

| No | Nama | NPM | Peran |
| -- | ---- | --- | ----- |
| 1 | Rakha Athallah Fawwaz | 4525210061 | Pengembang (seluruh pengerjaan) |
| 2 | Ghathfaan Rizqi Sumantri | 4525210025 | Pembuat Laporan dan PPT |

### Rincian Kontribusi

**Rakha Athallah Fawwaz (4525210061)**

- **Database:** perancangan tabel, migration, seeder, dan model Eloquent
- **OOP:** pewarisan exception, komposisi `Cart` dan `CartItem`, interface `DiscountPolicy`, enum `OrderStatus` dan `Role`
- **Arsitektur:** Repository Pattern dengan dependency injection lewat constructor, serta service
- **Backend:** controller, route API, validasi, resource JSON, dan penanganan exception
- **Pengujian:** unit test dengan Pest dan PHPUnit
- **Dokumentasi:** ERD, Class Diagram, dan README