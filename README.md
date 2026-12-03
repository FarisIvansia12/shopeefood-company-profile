# Company Profile ShopeeFood Indonesia

Tugas praktikum Rekayasa Web. Website company profile independen dengan studi kasus layanan pesan-antar makanan ShopeeFood, dibangun dengan Laravel, Blade, SQLite, dan Bootstrap lokal melalui NPM dan Vite.

Proyek akademik independen. Bukan situs resmi ShopeeFood.

## Menu

| Menu | Route | Nama route |
|---|---|---|
| Beranda | `/` | `home` |
| Tentang ShopeeFood | `/tentang` | `about` |
| Layanan | `/layanan` | `services` |
| Daftar Merchant | `/merchant` | `merchants.index` |
| Detail merchant | `/merchant/{slug}` | `merchants.show` |
| Berita | `/berita` | `news.index` |
| Login admin | `/admin/login` | `admin.login` |
| Dashboard admin | `/admin` | `admin.dashboard` |

Daftar merchant mendukung pencarian nama, kategori, dan deskripsi. Kartu merchant membuka halaman detail dengan deskripsi dan contoh menu beserta harga dari database. Harga menu adalah data demonstrasi, bukan harga resmi. Entri Mie Gacoan adalah ringkasan umum merek; alamat serta jam operasional tidak mewakili cabang tertentu dan perlu diperiksa di aplikasi ShopeeFood.

## Tabel `merchants`

`name`, `slug`, `category`, `description`, `address`, `opening_hours`, `price_range`, `image`.

## Tabel `merchant_menu_items`

Setiap menu terhubung ke merchant melalui `merchant_id`, dengan `name`, `description`, dan `price`. Data menu contoh diisi oleh `MerchantSeeder`.

## Backend administrator

Backend memakai session Laravel dengan tabel `admin_users`; tidak menggunakan starter kit autentikasi. Admin dapat mengelola merchant/layanan, artikel/berita, dan profil perusahaan. Gambar disimpan pada disk publik Laravel, sedangkan laporan merchant dapat diunduh sebagai PDF menggunakan DomPDF.

Untuk database lokal/testing baru, `php artisan migrate --seed` membuat akun demo berikut:

- Email: `admin@example.com`
- Password: `password`

Kredensial tersebut hanya untuk lokal/testing. Untuk database yang sudah ada, jalankan `php artisan migrate`, kemudian `php artisan db:seed --class=AdminUserSeeder` untuk membuat akun administrator. Untuk menentukan akun saat melakukan seed, isi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` terlebih dahulu.

### Deploy ke Wasmer

1. Hubungkan repository GitHub ini melalui menu **Import from Git** di Wasmer.
2. Pilih preset Laravel dan aktifkan database terkelola MySQL; project ini mendukung variabel `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD` dari Wasmer.
3. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL` (URL Wasmer), `DB_CONNECTION=mysql`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` pada environment/secrets aplikasi. Buat `APP_KEY` dengan `php artisan key:generate --show`. Pastikan `APP_KEY`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` tersedia untuk **Build** dan **Runtime**, karena seeder admin berjalan pada `after_deploy`. Jangan simpan nilai rahasia di repository.
4. Jangan isi override install/build/start manual di Wasmer. Preset Laravel menjalankan `php artisan migrate --seed --force` dari `Anybuild`; build Vite disimpan di `public/build` agar manifest dan aset tersedia saat runtime. Setelah mengubah CSS/JS, jalankan `npm run build` lalu commit hasil di `public/build`.
5. Jangan gunakan akun demo lokal di hosting publik. Seeder production membutuhkan `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari environment Wasmer.
6. Setelah menambah atau mengubah environment variables, simpan perubahan di Wasmer lalu push commit ke branch yang terhubung agar deployment baru menjalankan migrasi dan seeder. Periksa deployment logs sampai command `after_deploy` selesai.

Wasmer menyediakan CI/CD untuk repository yang terhubung. Terapkan mount volume persisten untuk `storage/app/public` bila unggahan harus tetap ada setelah instance aplikasi dihentikan atau di-deploy ulang.

Jalankan `php artisan storage:link` sekali agar gambar unggahan dapat diakses dari website. Berita hanya tampil di halaman publik setelah tanggal terbit diisi dan tanggalnya tidak di masa depan.

Tabel backend: `admin_users`, `articles`, dan `company_profiles`, ditambah tabel merchant yang sudah ada.
Dump SQL database untuk pengumpulan tersedia di [database/company_profile.sql](./database/company_profile.sql).

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi PDO SQLite
- Composer
- Node.js 20 atau lebih baru dan npm
- Ekstensi PHP GD (untuk validasi dan pemrosesan gambar)

## Sumber informasi

- [ShopeeFood Indonesia](https://www.shopeefood.co.id/) — informasi umum layanan.
- [Mie Gacoan](https://miegacoan.com/) — situs merek; informasi cabang dan jam buka dapat berubah.

Data merchant lain pada proyek ini adalah data demonstrasi. Proyek ini bukan situs resmi ShopeeFood atau Mie Gacoan.

## Menjalankan di Windows (PowerShell)

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Database SQLite dibuat lokal di `database/database.sqlite`, jadi MySQL/MariaDB tidak diperlukan. Jalankan `npm run dev` di terminal terpisah sebagai pengganti `npm run build` saat mengembangkan.

Setelah instalasi awal, jalankan kembali aplikasi dengan `php artisan serve`. Jalankan `php artisan migrate --seed` hanya jika database belum diinisialisasi atau ingin menambahkan ulang data contoh.
