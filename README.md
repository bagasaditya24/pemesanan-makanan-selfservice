<div align="center">

<!-- Ganti src di bawah jika kamu sudah membuat gambar banner sendiri di folder docs/ -->
<h1>🍽️ Pesan.in</h1>
<p><strong>Sistem Pemesanan Makanan Self-Service Menggunakan QR Code dan Real-Time Order Tracking</strong></p>

<p>
  <a href="#kenapa-pesanin">Kenapa Pesan.in</a> •
  <a href="#fitur-per-modul">Fitur</a> •
  <a href="#tampilan-aplikasi">Tampilan</a> •
  <a href="#arsitektur">Arsitektur</a> •
  <a href="#menjalankan-secara-lokal">Instalasi</a> •
  <a href="#dokumentasi-uml">Dokumentasi UML</a>
</p>

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Status-MVP_Functional-2EA44F?style=for-the-badge)

</div>

> [!NOTE]
> Repository ini memuat **source code penuh aplikasi web Laravel (`Pesan.in`)** beserta seluruh dokumen spesifikasi kebutuhan dan perancangan UML (SRS, Use Case, Activity, Sequence, State Machine, Class, Object, Deployment Diagram, serta UI/UX) dalam satu tempat.

---

| 👥 Role Pengguna | 🧩 Modul Utama | 📐 Dokumen UML | 🗄️ Arsitektur |
| :---: | :---: | :---: | :---: |
| **4 Role** (Pelanggan, Kasir, Dapur, Admin) | **6 Modul** | **9 Dokumen** | **Monolith MVC (Laravel + MySQL)** |

## Daftar Isi

- [Kenapa Pesan.in](#kenapa-pesanin)
- [Fitur per Modul](#fitur-per-modul)
- [Tampilan Aplikasi](#tampilan-aplikasi)
- [Arsitektur](#arsitektur)
- [Role & Akses](#role--akses)
- [Keamanan](#keamanan)
- [Tech Stack](#tech-stack)
- [Struktur Proyek](#struktur-proyek)
- [Menjalankan Secara Lokal](#menjalankan-secara-lokal)
- [Testing](#testing)
- [Progress](#progress)
- [Dokumentasi UML](#dokumentasi-uml)
- [Tim Pengembang](#tim-pengembang)

---

## Kenapa Pesan.in

Proses pemesanan makanan konvensional di restoran maupun kafe sering kali menimbulkan antrean panjang di meja kasir, kesalahan pencatatan pesanan secara manual, serta ketidakpastian bagi pelanggan mengenai status makanan yang sedang dimasak.

**Pesan.in** menyelesaikan masalah tersebut dalam satu alur terintegrasi: pelanggan cukup memindai **QR Code di setiap meja** untuk membuka buku menu digital, memilih pesanan, dan memantau progresnya secara langsung (*real-time order tracking*) tanpa perlu menginstal aplikasi tambahan. Di sisi operasional, pesanan yang masuk otomatis terhubung ke layar **Kasir** untuk verifikasi pembayaran, **Dapur (Kitchen)** untuk antrean masak, dan **Admin** untuk pengelolaan menu, meja, serta laporan transaksi.

---

## Fitur per Modul

| Modul | Yang Bisa Dilakukan |
| :--- | :--- |
| 📱 **QR Code & Katalog Menu** | Scan QR Code per nomor meja, melihat daftar kategori menu, ketersediaan stok, foto hidangan, dan catatan khusus pesanan |
| 🛒 **Keranjang & Checkout** | Mengatur jumlah item, menghitung subtotal/pajak otomatis, dan mengirimkan pesanan langsung dari meja pelanggan |
| ⏱️ **Order Tracking Pelanggan** | Memantau status pesanan secara bertahap (menunggu pembayaran, sedang diproses dapur, siap saji, hingga selesai) |
| 💳 **Dashboard Kasir** | Verifikasi pesanan masuk, konfirmasi pembayaran tunai/non-tunai, cetak struk, dan pembaruan status transaksi |
| 👨‍🍳 **Dashboard Dapur (Kitchen)** | Melihat antrean pesanan yang sudah terkonfirmasi bayar dan mengubah status masakan menjadi sedang dimasak atau siap diantar |
| 🛠️ **Panel Admin & Laporan** | Manajemen master data menu, kategori, generate QR Code meja, pengelolaan akun staf, dan rekap laporan penjualan |

---

## Tampilan Aplikasi

> *(Silakan unggah hasil screenshot aplikasi ke folder `docs/screenshots/` dan sesuaikan nama file gambar di bawah ini)*

### Pelanggan (Self-Service via QR Meja)

| Katalog Menu | Detail & Keranjang | Checkout Pesanan | Order Tracking |
| :---: | :---: | :---: | :---: |
| ![Menu](docs/screenshots/pelanggan-menu.png) | ![Keranjang](docs/screenshots/pelanggan-cart.png) | ![Checkout](docs/screenshots/pelanggan-checkout.png) | ![Tracking](docs/screenshots/pelanggan-tracking.png) |

### Operasional (Admin, Kasir & Dapur)

| Dashboard Admin | Kelola Menu & QR Meja | Dashboard Kasir | Antrean Dapur |
| :---: | :---: | :---: | :---: |
| ![Admin](docs/screenshots/admin-dashboard.png) | ![QR Meja](docs/screenshots/admin-meja.png) | ![Kasir](docs/screenshots/kasir-dashboard.png) | ![Dapur](docs/screenshots/dapur-dashboard.png) |

---

## Arsitektur

```mermaid
flowchart TD
    A["📱 Client Browser<br/>(Pelanggan via QR Meja / Staf via PC)"] -->|HTTP Request| B["🌐 Web Server<br/>(Nginx / Apache)"]
    B --> C["⚙️ Application Server<br/>(Laravel MVC & Blade + Tailwind CSS)"]
    C <-->|Eloquent ORM| D[("🗄️ MySQL Database")]
    C <-->|Upload & Baca Gambar| E[("📁 Local File Storage<br/>(storage/app/public)")]
```

### Alur Pemesanan & Order Tracking (Detail Interaksi)

```mermaid
sequenceDiagram
    actor Pelanggan
    participant Web as Laravel App (Pesan.in)
    participant DB as MySQL Database
    actor Kasir
    actor Dapur

    Pelanggan->>Web: Scan QR Code Meja & buka katalog menu
    Web->>DB: Ambil data meja & daftar menu tersedia
    DB-->>Web: Data meja & menu
    Pelanggan->>Web: Submit pesanan (POST /order)
    Web->>DB: Simpan pesanan (status: menunggu_pembayaran)
    Web-->>Pelanggan: Tampilkan halaman Order Tracking

    Kasir->>Web: Konfirmasi pembayaran pesanan
    Web->>DB: Update status -> diproses
    Dapur->>Web: Lihat antrean pesanan masuk & masak
    Dapur->>Web: Tandai pesanan siap (status -> siap_saji)
    Web->>DB: Update status pesanan
    Pelanggan->>Web: Pantau perubahan status pada Order Tracking
```

### Siklus Status Pesanan

Status pesanan bergerak secara berurutan mengikuti alur operasional restoran agar tidak terjadi pesanan ganda atau terlewat di dapur:

```mermaid
stateDiagram-v2
    [*] --> menunggu_pembayaran : Pelanggan checkout pesanan
    menunggu_pembayaran --> diproses : Kasir konfirmasi pembayaran
    menunggu_pembayaran --> dibatalkan : Pesanan dibatalkan / kedaluwarsa
    diproses --> siap_saji : Dapur selesai memasak
    siap_saji --> selesai : Pesanan diterima pelanggan di meja
    selesai --> [*]
    dibatalkan --> [*]
```

> [!IMPORTANT]
> Pesanan baru masuk ke layar antrean **Dapur** setelah status pembayaran diverifikasi oleh **Kasir**, sehingga meminimalkan risiko pesanan fiktif yang terlanjur dimasak.

---

## Role & Akses

| Fitur / Hak Akses | Pelanggan | Kasir | Dapur | Admin |
| :--- | :---: | :---: | :---: | :---: |
| Scan QR meja, lihat menu & buat pesanan | ✅ | ❌ | ❌ | ❌ |
| Pantau status pesanan (*Order Tracking*) | ✅ | ✅ | ✅ | ✅ |
| Konfirmasi pembayaran & kelola transaksi meja | ❌ | ✅ | ❌ | ✅ |
| Kelola antrean masak & status penyajian | ❌ | ❌ | ✅ | ✅ |
| Kelola data menu, kategori & stok | ❌ | ❌ | ❌ | ✅ |
| Kelola data meja, QR Code & akun pengguna | ❌ | ❌ | ❌ | ✅ |
| Lihat rekap laporan penjualan | ❌ | ✅ | ❌ | ✅ |

---

## Keamanan

- **Proteksi CSRF (`@csrf`):** Seluruh form transaksi, pembaruan status, dan manajemen data dilindungi token CSRF bawaan Laravel.
- **Role-Based Access Control (Middleware):** Pembatasan rute berdasarkan peran (`admin`, `kasir`, `dapur`) sehingga halaman operasional tidak dapat diakses oleh pelanggan umum.
- **Validasi Identitas Meja:** Parameter meja pada URL QR Code divalidasi terhadap tabel meja aktif di database sebelum pesanan diproses.
- **Pencegahan SQL Injection & XSS:** Seluruh query database menggunakan **Eloquent ORM / Query Builder** berparameter, dan output tampilan menggunakan sintaks **Blade** yang otomatis ter-escape.
- **Hashing Password & Isolasi Kredensial:** Kata sandi staf di-hash menggunakan **Bcrypt**, sementara kredensial database disimpan terpisah di file `.env` (dikecualikan via `.gitignore`).

---

## Tech Stack

| Layer | Pilihan |
| :--- | :--- |
| **Frontend** | HTML5, Blade Template, Tailwind CSS, JavaScript, Vite |
| **Backend** | PHP 8.x, Laravel Framework |
| **Database** | MySQL |
| **File Storage** | Laravel Local Storage (`storage/app/public` dengan symlink) |
| **QR Code** | QR Code Table Generator (URL berbasis nomor/kode meja) |

---

## Struktur Proyek

```text
pemesanan-makanan-selfservice/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Logika Pelanggan, Order, Kasir, Dapur, Admin
│   │   └── Middleware/         # Autentikasi & pembatasan hak akses role
│   └── Models/                 # Model Eloquent (User, Table, Category, Menu, Order, OrderItem)
├── database/
│   ├── migrations/             # Skema tabel database MySQL
│   └── seeders/                # Data awal akun staf, meja, dan contoh menu
├── public/                     # Aset publik, hasil build Vite (CSS/JS), dan storage link
├── resources/
│   └── views/                  # Tampilan Blade & Tailwind CSS per role
├── routes/
│   └── web.php                 # Definisi seluruh rute aplikasi
├── SRS FINAL.pdf               # Dokumen Software Requirements Specification
├── UI-UX KELOMPOK10.pdf        # Dokumen rancangan antarmuka pengguna
└── *.pdf / *.png               # Kumpulan diagram UML perancangan sistem
```

---

## Menjalankan Secara Lokal

Pastikan perangkat sudah terinstal **PHP (>= 8.1)**, **Composer**, **Node.js & NPM**, serta **MySQL** (misalnya melalui XAMPP atau Laragon).

```bash
# 1. Clone repository
git clone [https://github.com/bagasaditya24/pemesanan-makanan-selfservice.git](https://github.com/bagasaditya24/pemesanan-makanan-selfservice.git)
cd pemesanan-makanan-selfservice

# 2. Install dependensi PHP & JavaScript
composer install
npm install && npm run build

# 3. Salin konfigurasi environment & buat application key
cp .env.example .env
php artisan key:generate
```

Buka file `.env` dan sesuaikan pengaturan koneksi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_pesanin
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan proses migrasi database dan jalankan server lokal:

```bash
# 4. Jalankan migrasi tabel & seeder data awal
php artisan migrate --seed

# 5. Hubungkan folder storage agar gambar menu tampil
php artisan storage:link

# 6. Jalankan server lokal Laravel
php artisan serve
```

Aplikasi dapat diakses melalui browser di **`http://127.0.0.1:8000`**.

> [!TIP]
> Untuk mencoba alur pelanggan secara langsung tanpa memindai kamera, buka URL meja secara langsung di browser (misalnya `http://127.0.0.1:8000/meja/1` atau sesuai rute meja yang terdaftar di `routes/web.php`).

> [!WARNING]
> Pastikan perintah `php artisan storage:link` sudah dijalankan agar foto menu yang diunggah melalui panel Admin dapat tampil di katalog pelanggan.

---

## Testing

```bash
php artisan test
```

Pengujian dilakukan melalui **Black-Box Testing** pada seluruh skenario utama pengguna (pemindaian QR meja, pembuatan pesanan, verifikasi pembayaran kasir, pembaruan antrean dapur, hingga manajemen menu admin) serta pengujian fitur bawaan Laravel pada direktori `tests/`.

---

## Progress

| Fase | Cakupan | Status |
| :---: | :--- | :---: |
| 0 | Analisis kebutuhan sistem & penyusunan dokumen SRS | ✅ |
| 1 | Perancangan diagram UML & prototipe UI/UX | ✅ |
| 2 | Setup arsitektur Laravel, skema database MySQL & autentikasi role | ✅ |
| 3 | Modul katalog menu digital & pemesanan self-service berbasis QR meja | ✅ |
| 4 | Modul *Order Tracking* pelanggan & dashboard verifikasi Kasir | ✅ |
| 5 | Modul antrean pesanan Dapur (*Kitchen*) | ✅ |
| 6 | Panel Admin (CRUD menu, manajemen meja/QR Code & laporan penjualan) | ✅ |

Detail lengkap kebutuhan fungsional dan non-fungsional dapat dilihat pada dokumen [`SRS FINAL.pdf`](./SRS%20FINAL.pdf).

---

## Dokumentasi UML

Tugas Rekayasa Perangkat Lunak, disusun berdasarkan rancangan dan implementasi nyata sistem **Pesan.in**:

- [x] [SRS (Software Requirements Specification)](./SRS%20FINAL.pdf)
- [x] [Desain UI/UX](./UI-UX%20KELOMPOK10.pdf)
- [x] [Use Case Diagram](./use%20case%20lengkap%20final.pdf)
- [x] [Activity Diagram](./Activity%20Diagram%20lengkap%20final-1.pdf)
- [x] [Sequence Diagram](./sequence%20diagram%20final-1.pdf)
- [x] [State Machine Diagram](./State%20Machine%20Diagram%20final.pdf)
- [x] [State Machine Diagram (Revisi Final)](./State%20Machine%20Diagram%20revisi%20Final.pdf)
- [x] [Class Diagram](./Class%20Diagram.png)
- [x] [Object Diagram](./Object%20Diagram.png)
- [x] [Deployment Diagram](./Deployment%20diagram.png)

---

## Tim Pengembang

| NPM | Nama | Modul |
| :---: | :--- | :--- |
| `202343501625` | `Bagas Aditya` | `Frontend & UI/UX, Katalog Menu, Order Tracking, Dashboard` |
| `20234350XXXX` | `Huda Saputra` | `UI/UX, Database` |
| `20234350XXXX` | `Faiz Ramadhan` | `Testing / Quality Assurance` |

`Rekayasa Perangkat Lunak` • `Universitas Indraprasta PGRI`

---

<div align="center">
  <sub>Pesan.in — Sistem Pemesanan Makanan Self-Service Berbasis Web (Fase 0 s/d 6)</sub>
</div>