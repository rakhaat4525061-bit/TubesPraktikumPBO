# 🍞 Toko Roti Babeh

Aplikasi web pemesanan roti berbasis **Laravel 12** dengan pemisahan peran **admin** dan **user**.

## Penjelasan Project

**Toko Roti Babeh** adalah aplikasi pemesanan roti online untuk pelanggan toko roti dan pengelolanya.

- **Untuk siapa:** pembeli (user) yang ingin memesan roti dan mengambilnya pada tanggal tertentu, serta admin toko yang mengelola menu dan pesanan.
- **Masalah yang diselesaikan:** pemesanan roti yang masih manual (lewat chat atau datang langsung) sering membuat pesanan terlewat dan stok sulit dikelola. Aplikasi ini mencatat pesanan beserta tanggal ambil, menghitung diskon otomatis, dan melacak status pesanan.

### Fitur
- Registrasi dan login satu pintu, dengan peran **admin** dan **user**
- Daftar menu roti, keranjang, dan checkout (pembeli hanya memilih tanggal ambil)
- Diskon otomatis 10% untuk belanja minimal Rp50.000
- Admin: kelola menu (tambah, ubah, hapus) dan ubah status pesanan (Baru → Diproses → Selesai)

### Penerapan OOP
| Konsep | Implementasi |
|---|---|
| Pewarisan | `BakeryException` → `EmptyCartException`, `ProductNotFoundException`, `InvalidStatusTransitionException` |
| Komposisi | `Cart` membuat dan memiliki `CartItem` |
| Interface | `DiscountPolicy` → `NoDiscount`, `BulkDiscount` |
| Enum berperilaku | `OrderStatus` (`label`, `next`, `transitionTo`), `Role` (`label`, `homePath`) |
| Custom exception | Membawa data: `customerName`, `productId`, `from` dan `to` |
| Repository Pattern + DI | `ProductRepositoryInterface`, `OrderRepositoryInterface`, injeksi lewat constructor |

## Instalasi

### Kebutuhan
- PHP 8.2 atau lebih baru (ekstensi: `mbstring`, `openssl`, `pdo_mysql`, `fileinfo`, `zip`)
- Composer
- MySQL (misalnya dari XAMPP)

### Langkah
1. Clone repository
   ```bash
   git clone <URL-REPOSITORY-ANDA>
   cd TubesPBO
   ```
2. Pasang dependency
   ```bash
   composer install
   ```
3. Salin file environment dan buat app key
   ```bash
   copy .env.example .env      # Windows (cmd)
   # cp .env.example .env      # Linux / macOS
   php artisan key:generate
   ```
4. Nyalakan **MySQL** (XAMPP Control Panel → Start pada MySQL)
5. Atur database di file `.env`
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tokoroti_babeh
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Kalau database belum ada, `php artisan migrate` akan menawarkan untuk membuatnya (jawab `yes`).
6. Jalankan migrasi dan isi data awal
   ```bash
   php artisan migrate --seed
   ```
7. Jalankan server
   ```bash
   php artisan serve
   ```
8. Buka **http://127.0.0.1:8000**. Pengunjung yang belum login diarahkan ke halaman login.

### Akun admin (dari seeder)
| Email | Password |
|---|---|
| `admin@rotibabeh.test` | `<ISI PASSWORD DARI database/seeders/DatabaseSeeder.php>` |

Akun user dibuat sendiri lewat halaman **Daftar** (`/register`).

### Menjalankan unit test
```bash
php artisan test --testsuite=Unit
```

## Alur Penggunaan

### Sebagai user (pembeli)
1. Buka `/register`, buat akun. Setelah berhasil, otomatis login (atau masuk lewat `/login`).
2. Di halaman menu `/`, klik **+ Pesan** pada roti yang diinginkan.
3. Buka `/cart` untuk melihat keranjang, subtotal, diskon, dan total.
4. Pilih **tanggal ambil**, lalu klik **Checkout**. Nama pemesan diambil dari akun.
5. Setelah berhasil, muncul pesan "Pesanan berhasil dibuat".

### Sebagai admin
1. Buka `/login`, masuk dengan akun admin. Otomatis diarahkan ke `/admin/products`.
2. Kelola menu: **Tambah Roti** (`/admin/products/create`), **Edit**, atau **Hapus**.
3. Di bagian **Pesanan Masuk**, klik tombol status untuk mengubah **Baru → Diproses → Selesai**.
4. Klik **Logout** untuk keluar.

> User biasa yang membuka `/admin/*` mendapat respons **403 Forbidden**.

## Endpoint

Aplikasi ini mengembalikan halaman HTML. Kolom **Hasil** berisi status HTTP dan perilaku respons.

### Autentikasi (hanya untuk yang belum login)
| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `/login` | Halaman login | `200 OK`, form login |
| POST | `/login` | Proses login (`email`, `password`) | Berhasil: `302` ke `/` (user) atau `/admin/products` (admin). Gagal: `302` kembali ke `/login` dengan pesan "Email atau password salah" |
| GET | `/register` | Halaman pendaftaran | `200 OK`, form daftar |
| POST | `/register` | Buat akun user (`name`, `email`, `password`, `password_confirmation`) | Berhasil: `302` ke `/` dan langsung login. Gagal validasi: `302` kembali dengan pesan error |

### Pembeli (wajib login)
| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `/` | Daftar menu roti | `200 OK`, kartu menu |
| GET | `/cart` | Lihat keranjang, diskon, dan total | `200 OK`, ringkasan keranjang |
| POST | `/cart/{product}` | Tambah satu roti ke keranjang | `302` kembali, pesan "Ditambahkan ke keranjang" |
| DELETE | `/cart/{id}` | Hapus roti dari keranjang | `302` kembali |
| POST | `/checkout` | Buat pesanan (`pickup_date`, minimal hari ini) | Berhasil: `302` ke `/`, pesan "Pesanan berhasil dibuat". Keranjang kosong: `302` dengan pesan dari `EmptyCartException` |
| POST | `/logout` | Keluar | `302` ke `/login` |

### Admin (wajib login sebagai admin)
| Method | URL | Deskripsi | Hasil |
|---|---|---|---|
| GET | `/admin/products` | Dashboard: daftar roti dan pesanan masuk | `200 OK` (user biasa: `403`) |
| GET | `/admin/products/create` | Form tambah roti | `200 OK` |
| POST | `/admin/products` | Simpan roti baru (`name`, `description`, `price`) | `302` ke `/admin/products` |
| GET | `/admin/products/{id}/edit` | Form ubah roti | `200 OK` |
| PUT | `/admin/products/{id}` | Perbarui roti | `302` ke `/admin/products` |
| DELETE | `/admin/products/{id}` | Hapus roti | `302` kembali |
| PATCH | `/admin/orders/{id}/status` | Ubah status pesanan (`status`: `diproses` atau `selesai`) | Berhasil: `302` kembali. Status tidak berurutan: pesan dari `InvalidStatusTransitionException` |

## ERD

Entity Relationship Diagram database Toko Roti Babeh.

![ERD Toko Roti Babeh](docs/diagram/ERD.png)

Sumber diagram (PlantUML): [docs/diagram/ERD.puml](docs/diagram/ERD.puml)

## Class Diagram

Class Diagram yang menunjukkan pewarisan, komposisi, interface, enum, dan Repository Pattern.

![Class Diagram Toko Roti Babeh](docs/diagram/ClassDiagram.png)

Sumber diagram (PlantUML): [docs/diagram/ClassDiagram.puml](docs/diagram/ClassDiagram.puml)

## Tim Pengembang

| No | Nama | NPM | Peran |
|---|---|---|---|
| 1 | Rakha Athallah Fawwaz | 4525210061 | Pengembang (seluruh pengerjaan) |

### Rincian Kontribusi

**Rakha Athallah Fawwaz (4525210061)**
- **Database:** perancangan tabel, migration, seeder, dan model Eloquent
- **OOP:** pewarisan exception, komposisi `Cart` dan `CartItem`, interface `DiscountPolicy`, enum `OrderStatus` dan `Role`
- **Arsitektur:** Repository Pattern dengan dependency injection lewat constructor, serta service
- **Backend:** controller, route, dan autentikasi dengan role admin dan user
- **Frontend:** tampilan Blade (menu, keranjang, login, dan dashboard admin)
- **Pengujian:** unit test dengan PHPUnit
- **Dokumentasi:** ERD, Class Diagram, dan README

## Struktur Singkat
```
app/
├── Contracts/      # Interface (DiscountPolicy, repository)
├── Discounts/      # NoDiscount, BulkDiscount
├── Domain/         # Cart, CartItem
├── Enums/          # OrderStatus, Role
├── Exceptions/     # BakeryException dan turunannya
├── Http/           # Controller dan middleware AdminOnly
├── Models/         # Product, Order, OrderItem, User
├── Repositories/   # EloquentProductRepository, EloquentOrderRepository
└── Services/       # CartService, CheckoutService, OrderStatusService
docs/diagram/       # ERD dan Class Diagram
tests/Unit/         # Unit test
```