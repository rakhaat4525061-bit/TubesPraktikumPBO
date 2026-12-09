# Toko Roti Babeh

Toko Roti Babeh adalah REST API yang dibangun dengan framework Laravel 12 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola daftar roti dan pesanan pelanggan, termasuk menghitung diskon otomatis dan melacak status pesanan. Semua respons berupa JSON, tanpa tampilan web.

## Penjelasan Project

**Aplikasi apa:** API untuk toko roti yang mengelola data **roti** (nama, deskripsi, harga) dan **pesanan** beserta item pesanannya (nama pemesan, tanggal ambil, total, status).

**Untuk siapa:** aplikasi web atau mobile yang membutuhkan backend toko roti, serta admin toko yang mencoba API lewat Thunder Client atau Postman.

**Fitur utama:**

- Mengelola roti: melihat, menambah, mengubah, dan menghapus (CRUD)
- Membuat pesanan berisi beberapa roti, dengan diskon yang dihitung otomatis
- Melihat daftar pesanan dan detail satu pesanan
- Mengubah status pesanan secara berurutan: `baru`, `diproses`, `selesai`
- Respons error berbentuk JSON yang membawa data penyebab error

**Aturan bisnis yang dijaga:**

- Belanja minimal Rp50.000 mendapat diskon 10%
- Pesanan tidak boleh kosong, dan semua roti yang dipesan harus ada
- Status pesanan hanya boleh maju berurutan (`baru` ke `diproses` ke `selesai`) dan tidak boleh melompat
- Tanggal ambil tidak boleh sebelum hari ini

## Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
|---|---|---|
| 1 | Minimal 8 class, satu tanggung jawab | Controller (`ProductController`, `OrderController`), Service (`OrderService`, `OrderStatusService`), Repository (`EloquentProductRepository`, `EloquentOrderRepository`), Model (`Product`, `Order`, `OrderItem`), Resource (`ProductResource`, `OrderResource`), Domain (`Cart`, `CartItem`) |
| 2 | Inheritance dan composition | Inheritance: `BakeryException` menjadi induk `ProductNotFoundException`, `OrderNotFoundException`, `EmptyCartException`, dan `InvalidStatusTransitionException`. Composition: `Cart` tersusun dari objek `CartItem`, dan `Order` memiliki `OrderItem` |
| 3 | Interface dengan minimal 2 implementasi | `DiscountPolicy` diimplementasikan oleh `NoDiscount` dan `BulkDiscount` |
| 4 | Enum dengan behavior | `OrderStatus` dengan method `label()`, `next()`, dan `transitionTo()` |
| 5 | Minimal 3 custom exception yang membawa data | `ProductNotFoundException` (`productId`), `OrderNotFoundException` (`orderId`), `EmptyCartException` (`customerName`), `InvalidStatusTransitionException` (`from`, `to`) |
| 6 | Repository pattern dan DI lewat constructor | Binding di `app/Providers/AppServiceProvider.php`: `ProductRepositoryInterface` ke `EloquentProductRepository`, `OrderRepositoryInterface` ke `EloquentOrderRepository`, `DiscountPolicy` ke `BulkDiscount` |
| 7 | Minimal 8 unit test lulus | Unit test di `tests/Unit`, dijalankan dengan `php artisan test` |
| 8 | Class diagram (PlantUML) dan ERD | `docs/diagram/` |

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- PHP >= 8.2
- Composer
- MySQL (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya)
- Git
- Thunder Client (ekstensi VS Code) atau Postman untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/[username]/[nama-repository].git
cd [nama-repository]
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

Lalu sesuaikan koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokoroti_babeh
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy (5 roti):

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://localhost:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file `docs/collection/Toko-Roti-Babeh.postman_collection.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan. Jalankan dari database yang baru (`php artisan migrate:fresh --seed`) agar ID pada contoh sesuai.

## Alur Penggunaan

1. Lihat daftar roti lewat `GET /api/products`.
2. (Opsional) Tambah roti baru lewat `POST /api/products`, lalu ubah atau hapus lewat `PUT` dan `DELETE /api/products/{id}`.
3. Buat pesanan lewat `POST /api/orders` dengan mengirim nama pemesan, tanggal ambil, dan daftar roti beserta jumlahnya.
4. Lihat hasilnya lewat `GET /api/orders` atau `GET /api/orders/{id}`.
5. Ubah status pesanan secara berurutan lewat `PATCH /api/orders/{id}/status`: `diproses`, lalu `selesai`.

## Endpoint

Semua request memakai header `Accept: application/json`.

<!-- TODO: setelah API berjalan, ganti semua JSON di bawah dengan respons asli dari Postman atau Thunder Client -->

| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `http://localhost:8000/api/products` | Menampilkan semua roti | **200**<br>`{"data":[{"id":1,"name":"Roti Cokelat","description":"Roti lembut isi cokelat lumer","price":8000}]}` |
| GET | `http://localhost:8000/api/products/1` | Menampilkan satu roti berdasarkan ID | **200**<br>`{"data":{"id":1,"name":"Roti Cokelat","description":"Roti lembut isi cokelat lumer","price":8000}}` |
| POST | `http://localhost:8000/api/products` | Menambahkan roti baru<br>Body: `{"name":"Roti Pandan","description":"Roti lembut aroma pandan","price":12000}` | **201**<br>`{"message":"Roti berhasil ditambahkan","data":{"id":6,"name":"Roti Pandan","description":"Roti lembut aroma pandan","price":12000}}` |
| PUT | `http://localhost:8000/api/products/6` | Mengubah data roti<br>Body: `{"name":"Roti Pandan Spesial","description":"Roti pandan isi keju","price":13000}` | **200**<br>`{"message":"Roti berhasil diperbarui","data":{"id":6,"name":"Roti Pandan Spesial","description":"Roti pandan isi keju","price":13000}}` |
| DELETE | `http://localhost:8000/api/products/6` | Menghapus roti berdasarkan ID | **200**<br>`{"message":"Roti berhasil dihapus"}` |
| GET | `http://localhost:8000/api/orders` | Menampilkan semua pesanan | **200**<br>`{"data":[{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}]}` |
| GET | `http://localhost:8000/api/orders/1` | Menampilkan satu pesanan berdasarkan ID | **200**<br>`{"data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}}` |
| POST | `http://localhost:8000/api/orders` | Membuat pesanan baru<br>Body: `{"customer_name":"Budi","pickup_date":"2027-12-31","items":[{"product_id":1,"qty":2},{"product_id":2,"qty":1}]}` | **201**<br>`{"message":"Pesanan berhasil dibuat","data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"baru","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}}` |
| PATCH | `http://localhost:8000/api/orders/1/status` | Mengubah status pesanan<br>Body: `{"status":"diproses"}` | **200**<br>`{"message":"Status pesanan diperbarui","data":{"id":1,"customer_name":"Budi","pickup_date":"2027-12-31","status":"diproses","total":25000,"items":[{"product_name":"Roti Cokelat","price":8000,"qty":2},{"product_name":"Roti Keju","price":9000,"qty":1}]}}` |

## Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
|---|---|---|
| Roti tidak ditemukan | GET `http://localhost:8000/api/products/999` | **404**<br>`{"message":"Roti dengan ID 999 tidak ditemukan.","error":"product_not_found","data":{"product_id":999}}` |
| Pesanan tidak ditemukan | GET `http://localhost:8000/api/orders/999` | **404**<br>`{"message":"Pesanan dengan ID 999 tidak ditemukan.","error":"order_not_found","data":{"order_id":999}}` |
| Validasi gagal | POST `http://localhost:8000/api/products`<br>Body: `{}` | **422**<br>`{"message":"The name field is required. (and 1 more error)","errors":{"name":["The name field is required."],"price":["The price field is required."]}}` |
| Pesanan kosong | POST `http://localhost:8000/api/orders`<br>Body: `{"customer_name":"Budi","pickup_date":"2027-12-31","items":[]}` | **422**<br>`{"message":"Keranjang milik Budi masih kosong.","error":"empty_cart","data":{"customer_name":"Budi"}}` |
| Status melompat | PATCH `http://localhost:8000/api/orders/1/status`<br>Body: `{"status":"selesai"}` (saat status masih `baru`) | **422**<br>`{"message":"Status baru tidak bisa diubah ke selesai.","error":"invalid_status_transition","data":{"from":"baru","to":"selesai"}}` |

## ERD

![ERD](docs/diagram/ERD.png)

## Class Diagram

![Class Diagram](docs/diagram/ClassDiagram.png)

## Tim Pengembang

| Nama | NPM | Kontribusi |
|---|---|---|
| Rakha Athallah Fawwaz | 4525210061 | Seluruh pengerjaan: database dan migration, penerapan OOP (inheritance, composition, interface, enum, custom exception), repository pattern, service, controller API, unit test, ERD, class diagram, dan dokumentasi |