# E-Report — Sistem Pengaduan Masyarakat

## Deskripsi Singkat

**E-Report** adalah aplikasi web responsif berbahasa Indonesia untuk menyampaikan, mengelola, dan memantau pengaduan masyarakat secara transparan. Warga dapat mengirim laporan disertai lokasi peta dan lampiran foto/video, melacak progres menggunakan nomor tiket tanpa perlu masuk, serta memberikan dukungan dan ulasan. Petugas instansi dan admin dapat menindaklanjuti laporan melalui dashboard sesuai peran masing-masing.

---

## Fitur Utama

### Publik & Warga
- **Autentikasi & Verifikasi Email:** Registrasi, masuk menggunakan email atau nomor ponsel, serta verifikasi email sebelum membuat laporan.
- **Pelacakan Tanpa Login:** Nomor tiket otomatis yang dapat dilacak kapan saja oleh pelapor maupun publik.
- **Form Pengaduan Lengkap:** Pilihan kategori dengan penugasan instansi otomatis, alamat, titik koordinat peta, lampiran foto/video (maks. 10 MB), serta opsi pelaporan anonim.
- **Daftar & Peta Sebaran Publik:** Pencarian laporan, filter kategori/status/wilayah, detail riwayat tindak lanjut, serta peta interaktif sebaran pengaduan.
- **Interaksi Warga:** Fitur dukungan pada laporan dan pemberian ulasan/rating setelah laporan berstatus selesai.

### Petugas & Admin
- **Dashboard Multi-Peran:** Tampilan khusus untuk warga, petugas, dan admin (petugas hanya melihat laporan yang ditujukan ke instansinya).
- **Manajemen Master Data (Admin):** Pengelolaan pengguna dan peran, instansi, serta kategori pengaduan.
- **Ekspor & Cetak Laporan:** Ekspor data ke format CSV (kompatibel dengan Excel) dan halaman cetak/simpan PDF langsung dari browser.

### Keamanan
- Pembatasan percobaan masuk & pengiriman laporan (*rate limiting*).
- Proteksi *honeypot*, validasi tipe dan ukuran berkas, enkripsi nomor ponsel di database, serta pencatatan *audit log* aktivitas.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| **Bahasa Pemrograman** | PHP 8.3+, JavaScript (ES Modules) |
| **Framework Backend** | Laravel 13 (`laravel/framework`) |
| **Template & Styling** | Laravel Blade, Tailwind CSS 4 (`@tailwindcss/vite`) |
| **Build Tool** | Vite 8 (`laravel-vite-plugin`) |
| **Peta Interaktif** | Leaflet 1.9.4 & OpenStreetMap |
| **Database** | MySQL 8+ / MariaDB (SQLite in-memory untuk pengujian) |
| **Pengujian & Code Style** | Pest 5 (`pestphp/pest`), Laravel Pint |

---

## Struktur Folder

Struktur proyek mengikuti standar resmi framework Laravel:

```text
e-report/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Controller autentikasi, laporan, peta, dashboard, admin, dan ekspor
│   │   ├── Middleware/       # Middleware pembatasan akses berdasarkan peran (role)
│   │   └── Requests/         # Form Request untuk validasi laporan dan perubahan status
│   ├── Models/               # Model Eloquent (User, Laporan, Kategori, Instansi, dll.)
│   ├── Notifications/        # Notifikasi email saat status laporan berubah
│   └── Providers/            # Service provider aplikasi
├── bootstrap/                # Konfigurasi bootstrap aplikasi dan middleware
├── config/                   # File konfigurasi Laravel
├── database/
│   ├── factories/            # Model factories untuk pengujian
│   ├── migrations/           # Skema tabel pengguna, pengaduan, dan relasi
│   └── seeders/              # Seeder instansi, kategori, akun demo, dan data contoh
├── public/                   # Entry point publik (index.php) dan aset hasil build
├── resources/
│   ├── css/                  # Stylesheet utama dan tema responsif E-Report
│   ├── js/                   # Script frontend
│   └── views/                # Blade template (publik, autentikasi, dashboard, admin, cetak)
├── routes/
│   ├── web.php               # Definisi rute publik dan rute berdasarkan peran
│   └── console.php           # Definisi command Artisan
├── storage/                  # File upload, log aplikasi, dan cache
├── tests/
│   ├── Feature/              # Pengujian fitur alur pengaduan
│   └── Unit/                 # Pengujian unit
├── .env.example              # Contoh konfigurasi environment
├── composer.json             # Daftar dependensi PHP & skrip Composer
├── package.json              # Daftar dependensi Node.js & skrip Vite
└── vite.config.js            # Konfigurasi bundler Vite
```

---

## Persyaratan Sistem

Pastikan perangkat Anda telah terpasang:
- **PHP** versi 8.3 atau lebih baru
- **Composer**
- **Node.js** dan **npm**
- **MySQL 8+** atau **MariaDB** (atau SQLite untuk pengembangan cepat)

---

## Langkah Instalasi & Menjalankan Project

1. **Masuk ke direktori proyek**
   ```powershell
   cd e-report
   ```

2. **Install dependensi PHP dan salin file konfigurasi**
   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   *(Untuk macOS/Linux, gunakan `cp .env.example .env`)*

3. **Konfigurasi Database pada file `.env`**
   Sesuaikan koneksi database MySQL Anda pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e_report
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan migrasi database, seeder, dan storage link**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Install dependensi frontend dan build aset**
   ```powershell
   npm install
   npm run build
   ```
   *(Jika PowerShell memblokir eksekusi skrip npm, gunakan `npm.cmd install` dan `npm.cmd run build`)*

6. **Jalankan server pengembangan**
   ```powershell
   php artisan serve
   ```
   Buka aplikasi di browser melalui alamat yang ditampilkan Artisan (default: `http://127.0.0.1:8000`).

   > **Mode Pengembangan Frontend:** Jika sedang mengubah tampilan CSS/JS, jalankan `npm run dev` pada terminal terpisah.

---

## Akun Demo

Seeder (`DatabaseSeeder`) menyediakan akun bawaan berikut untuk pengujian lokal:

| Peran | Email | Kata Sandi |
|---|---|---|
| **Admin** | `admin@gmail.com` | `Password123!` |
| **Petugas** | `petugas@gmail.com` | `Password123!` |

Warga dapat mendaftar akun sendiri melalui halaman `/daftar`. Email harus diverifikasi terlebih dahulu sebelum dapat membuat pengaduan atau mengakses dashboard.

---

## Alur Status Pengaduan

```text
Diterima → Diverifikasi → Diproses → Selesai
```

Petugas juga dapat mengubah status laporan menjadi **Ditolak** dari status *Diterima*, *Diverifikasi*, atau *Diproses* dengan menyertakan catatan penolakan. Setiap perubahan status tercatat dalam riwayat dan memicu notifikasi email kepada pelapor.

---

## Skema Database

- **`users`**: Data warga, petugas, dan admin; petugas terhubung ke `instansis`. Nomor ponsel disimpan terenkripsi pada `phone` dengan `phone_hash` untuk pencarian saat login.
- **`instansis` (1—N) `kategoris`**: Setiap kategori menentukan instansi penanggung jawab otomatis.
- **`users` (1—N) `laporans`**: Terhubung ke kategori dan instansi, menyimpan nomor tiket unik, lampiran, dan koordinat lokasi.
- **`laporans` (1—N) `riwayat_status_laporans`**: Catatan riwayat perubahan status beserta petugas yang memproses.
- **`laporans` (N—N) `users` melalui `dukungan_laporans`**: Pasangan unik laporan dan pengguna (1 warga = 1 dukungan aktif per laporan).
- **`laporans` (1—N) `ulasan_laporans`**: Rating dan ulasan warga setelah laporan selesai.
- **`log_aktivitas`**: Audit aktivitas (aktor, tindakan, subjek, metadata, dan alamat IP).
- **Tabel bawaan Laravel**: `sessions`, `password_reset_tokens`, `cache`, dan `jobs`.

---

## Pengujian (Testing)

Jalankan pengujian otomatis dengan perintah:

```powershell
php artisan test --compact
```

Pengujian menggunakan SQLite *in-memory* sesuai konfigurasi `phpunit.xml` sehingga tidak memengaruhi database MySQL lokal Anda.

---

## Catatan Operasional

- **Peta Interaktif:** Menggunakan tile OpenStreetMap sehingga memerlukan koneksi internet saat menampilkan peta.
- **Notifikasi Email:** Untuk pengiriman email sungguhan, isi konfigurasi `MAIL_*` di `.env`. Tanpa SMTP, gunakan `MAIL_MAILER=log` untuk memeriksa isi email verifikasi dan notifikasi di `storage/logs/laravel.log`.
- **Ekspor Data:** Format CSV kompatibel dengan Microsoft Excel, sedangkan dokumen PDF dapat dibuat menggunakan fitur cetak/simpan PDF dari browser.
