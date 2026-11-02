# E-Report — Sistem Pengaduan Masyarakat

Aplikasi web responsif berbahasa Indonesia untuk mengirim dan memantau pengaduan warga. Aplikasi menggunakan Laravel 13, MySQL, Blade, dan Tailwind CSS 4.

## Fitur

- Pendaftaran, masuk dengan email atau nomor ponsel, dan verifikasi email.
- Nomor tiket otomatis untuk pelacakan pengaduan tanpa masuk.
- Form pengaduan dengan kategori, penugasan instansi otomatis, alamat, titik peta, lampiran foto/video maksimal 10 MB, dan opsi anonim.
- Daftar publik dengan pencarian dan filter kategori, status, serta wilayah; halaman detail menampilkan riwayat tindak lanjut.
- Dukungan warga, ulasan setelah laporan selesai, dan peta sebaran pengaduan.
- Dashboard warga, petugas, dan admin; petugas hanya melihat laporan instansinya.
- Admin dapat mengelola pengguna/peran, instansi, dan kategori. Ekspor tersedia dalam CSV yang bisa dibuka di Excel dan halaman cetak/simpan PDF dari browser.
- Pembatasan percobaan masuk/pengaduan, honeypot, validasi berkas, audit aktivitas, dan enkripsi nomor ponsel.

## Persyaratan

- PHP 8.3 atau lebih baru dan Composer.
- MySQL 8+ (atau MariaDB yang kompatibel).
- Node.js dan npm.

## Instalasi lokal

Jalankan perintah dari folder proyek:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Atur koneksi MySQL pada `.env` (`DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`), lalu jalankan:

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

Mulai server Laravel:

```powershell
php artisan serve
```

Untuk perubahan frontend selama pengembangan, jalankan `npm run dev` di terminal terpisah. Jika PowerShell memblokir skrip npm, gunakan `npm.cmd run dev` dan `npm.cmd run build`.

Buka alamat lokal yang ditampilkan Artisan. Peta interaktif menggunakan tile OpenStreetMap dan memerlukan koneksi internet. Untuk notifikasi email sungguhan, isi konfigurasi `MAIL_*` di `.env`; tanpa SMTP, gunakan mailer `log` untuk melihat email verifikasi dan perubahan status di log aplikasi.

## Akun demo

Seeder menyediakan akun berikut (khusus pengembangan lokal):

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@gmail.com` | `Password123!` |
| Petugas | `petugas@gmail.com` | `Password123!` |

Warga dapat membuat akun sendiri. Email harus diverifikasi sebelum membuat pengaduan atau mengakses dashboard.

## Alur status

`Diterima → Diverifikasi → Diproses → Selesai`

Petugas dapat menolak laporan dari status diterima, diverifikasi, atau diproses; penolakan harus disertai catatan. Perubahan status disimpan sebagai riwayat dan mengirim notifikasi email kepada pelapor.

## Skema database

- `users`: warga, petugas, dan admin; relasi petugas ke `instansis`. Nomor ponsel terenkripsi disimpan pada `phone`, sedangkan `phone_hash` dipakai untuk pencarian login.
- `instansis` 1—N `kategoris`; kategori menentukan instansi penanggung jawab.
- `users` 1—N `laporans`; setiap laporan juga terkait kategori dan instansi, dengan nomor tiket unik dan koordinat lokasi.
- `laporans` 1—N `riwayat_status_laporans`; setiap catatan menghubungkan status, petugas, dan laporan.
- `laporans` N—N `users` melalui `dukungan_laporans`; pasangan laporan/pengguna unik agar satu warga hanya dapat memberi satu dukungan aktif.
- `laporans` 1—N `ulasan_laporans`; pasangan laporan/pengguna unik dan rating disimpan setelah laporan selesai.
- `log_aktivitas`: aktor, tindakan, subjek, metadata, dan alamat IP untuk audit.
- `sessions`, `password_reset_tokens`, serta tabel bawaan Laravel untuk cache dan antrean.

Relasi memakai foreign key. Penghapusan laporan menghapus riwayat, dukungan, dan ulasannya; penghapusan akun petugas tidak menghapus instansi atau laporan.

## Struktur folder

```text
app/
  Http/Controllers/       Autentikasi, pengaduan, dashboard, admin, dan ekspor
  Http/Middleware/        Pembatasan akses berdasarkan peran
  Http/Requests/          Validasi pengaduan dan perubahan status
  Models/                 User, Laporan, Kategori, Instansi, dan audit
  Notifications/          Notifikasi email perubahan status
database/
  migrations/             Skema pengguna, pengaduan, dan relasi
  seeders/                Data contoh instansi, kategori, dan akun demo
resources/
  css/                    Tema responsif E-Report
  views/                  Halaman publik, autentikasi, admin, dan dashboard
routes/web.php            Rute publik dan rute per peran
tests/Feature/            Pengujian alur pengaduan
```

## Pengujian

```powershell
php artisan test --compact
```

Pengujian menggunakan SQLite in-memory dan tidak memodifikasi database MySQL lokal.

## Catatan operasional

Rate limit dan honeypot sudah tersedia untuk mengurangi spam; CAPTCHA pihak ketiga dan integrasi WhatsApp belum dikonfigurasi. CSV kompatibel dengan Excel, sedangkan PDF dibuat melalui fitur cetak browser. Atur kredensial email dan tinjau kebijakan retensi data sebelum digunakan di produksi.
