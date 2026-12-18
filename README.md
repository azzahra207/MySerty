# MySerti

**MySerti** adalah aplikasi web untuk membuat sertifikat secara efisien dan massal. Rancang satu template melalui editor visual, masukkan data peserta, lalu sertifikat untuk seluruh peserta dapat diunduh sekaligus atau dikirim langsung ke email masing-masing.

🌐 **Demo:** [https://myserty.absensi-icsd.my.id](https://myserty.absensi-icsd.my.id)

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Tim Pengembang](#tim-pengembang)
- [Instalasi di Komputer Lokal](#instalasi-di-komputer-lokal)
- [Konfigurasi .env](#konfigurasi-env)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Format File CSV Penerima](#format-file-csv-penerima)
- [Struktur Folder](#struktur-folder)
- [Alur Kerja Tim (Git)](#alur-kerja-tim-git)
- [Deployment](#deployment)

---

## Fitur Utama

- **Editor template visual** — tambahkan elemen teks, gambar, kode QR, dan tanggal, lalu geser dan ubah ukurannya langsung di atas gambar latar. Dilengkapi *undo/redo*, *zoom*, garis bantu ke tengah, dan template latar bawaan.
- **Pembuatan sertifikat massal** — impor data penerima dari file CSV, setiap penerima otomatis mendapat sertifikatnya sendiri.
- **Ekspor fleksibel** — unduh sertifikat dalam format **PDF, PNG, atau JPG**, satuan maupun sekaligus dalam satu file **ZIP**.
- **Kirim melalui email** — sertifikat dapat dikirim langsung ke email setiap penerima.
- **Organisasi dan kolaborasi** — buat organisasi atau bergabung menggunakan kode unik, lalu kelola template bersama anggota lain dengan peran **Owner** dan **Admin**.
- **Login dengan Google** — selain login menggunakan email/username dan kata sandi.
- **Verifikasi email** untuk akun baru.
- **Kritik dan saran** — masukan pengguna dikirim ke tim pengembang melalui bot Telegram.
- **Chatbot bantuan** dan mode terang/gelap.

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 8, PHP 8.1 |
| Basis data | MySQL / MariaDB |
| Frontend | Blade, Bootstrap 5, Tailwind CSS, JavaScript |
| Editor & ekspor | JavaScript murni + Canvas 2D, jsPDF, JSZip, qrcode-generator |
| Autentikasi | Laravel UI, Laravel Socialite (Google OAuth) |
| Integrasi | SMTP (email), Telegram Bot API, Botpress Webchat |
| Server | Armbian Linux, Nginx, PHP-FPM, Cloudflare Tunnel |

---

## Tim Pengembang

| Nama | Peran |
|---|---|
| Sidqiana Azzahra | Backend Developer |
| Amira Nahda Zhafirah Baay | Database Engineer |
| Muhammad Rafli Anggara Hidayat | Frontend Developer |
| Ahmad Jouwdad Aufa Robbani | DevOps Engineer |

---

## Instalasi di Komputer Lokal

### Prasyarat

- **PHP 8.1** (maksimal 8.3 — PHP 8.4 ke atas tidak didukung oleh dependensi proyek ini)
- **Composer**
- **MySQL** atau **MariaDB** (misalnya melalui WampServer, Laragon, atau XAMPP)
- **Git**

Cek versi PHP yang dipakai terminal:

```bash
php -v
```

> Jika muncul versi 8.4 atau lebih baru, arahkan PATH ke PHP 8.1 terlebih dahulu. Contoh di PowerShell (WampServer):
> ```powershell
> $env:Path = "C:\wamp64\bin\php\php8.1.xx;" + $env:Path
> ```

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/azzahra207/MySerty.git
   cd MySerty
   ```

2. **Pasang dependensi PHP**
   ```bash
   composer install
   ```

3. **Siapkan file konfigurasi**
   ```bash
   cp .env.example .env        # Windows: copy .env.example .env
   php artisan key:generate
   ```

4. **Buat basis data kosong** bernama `sertifikat` melalui phpMyAdmin atau terminal, lalu sesuaikan bagian database di `.env` (lihat [Konfigurasi .env](#konfigurasi-env)).

5. **Buat seluruh tabel**
   ```bash
   php artisan migrate
   ```

6. **Hubungkan folder penyimpanan file**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka **http://127.0.0.1:8000** di browser.

> Proyek ini tidak memerlukan `npm install`, karena library tampilan dimuat melalui CDN.

### Verifikasi Email di Lokal

Dengan `MAIL_MAILER=log`, email verifikasi tidak benar-benar dikirim, melainkan dicatat di `storage/logs/laravel.log`. Buka file tersebut, cari tautan verifikasi paling bawah, lalu buka di browser.

---

## Konfigurasi .env

| Variabel | Contoh nilai (lokal) | Keterangan |
|---|---|---|
| `APP_NAME` | `MySerti` | Nama aplikasi |
| `APP_ENV` | `local` | Gunakan `production` di server |
| `APP_DEBUG` | `true` | **Wajib `false` di server** |
| `APP_URL` | `http://127.0.0.1:8000` | Alamat aplikasi |
| `DB_DATABASE` | `sertifikat` | Nama basis data |
| `DB_USERNAME` | `root` | Pengguna basis data |
| `DB_PASSWORD` | *(kosong)* | Kata sandi basis data |
| `MAIL_MAILER` | `log` | Gunakan `smtp` di server agar email benar-benar terkirim |
| `GOOGLE_CLIENT_ID` | — | Opsional, untuk login dengan Google |
| `GOOGLE_CLIENT_SECRET` | — | Opsional, untuk login dengan Google |
| `GOOGLE_REDIRECT_URI` | `http://localhost:8000/auth/google/callback` | Harus terdaftar di Google Cloud Console |
| `TELEGRAM_BOT_TOKEN` | — | Opsional, untuk fitur kritik dan saran |
| `TELEGRAM_ID_ZAHRA`, `TELEGRAM_ID_ZAHRA2` | — | Chat ID penerima kritik dan saran |

---

## Panduan Penggunaan

1. **Daftar akun** melalui menu *Daftar*, atau masuk dengan akun Google. Verifikasi email yang dikirim ke alamat Anda.
2. **Buat organisasi** di menu *Organisasi → + Join Organisasi → Buat Baru*. Kode organisasi dibuat otomatis — bagikan kode ini kepada rekan yang ingin bergabung. Pembuat organisasi menjadi **Owner**.
3. **Bergabung ke organisasi** (opsional) dengan memasukkan kode organisasi di tab *Join Organisasi*. Anggota yang bergabung menjadi **Admin**.
4. **Buat template** di menu *Sertifikat → Template → + Tambah Template*. Isi judul, pilih organisasi, orientasi (*Landscape/Portrait*), ukuran kertas (A4, A5, atau Letter), dan unggah gambar latar atau pilih template bawaan.
5. **Atur elemen di editor.** Tambahkan elemen teks, gambar, kode QR, atau tanggal, lalu geser dan ubah ukurannya. Setiap **label** elemen teks akan menjadi satu kolom data penerima. Klik **Simpan** setelah selesai.
6. **Masukkan data penerima** di tab *Data* — ketik manual atau impor file CSV (lihat format di bawah). Gunakan tombol `< Baris >` untuk melihat pratinjau sertifikat setiap penerima, lalu klik **Simpan**.
7. **Ekspor** melalui tombol **Ekspor** — pilih format PDF, PNG, atau JPG, satuan atau semua sekaligus dalam ZIP.
8. **Kirim email** melalui tombol **Kirim Email** untuk mengirim sertifikat ke setiap penerima yang memiliki alamat email.
9. **Kelola penerima** di menu *Sertifikat → Penerima* untuk melihat, mengubah, atau menghapus data penerima.

---

## Format File CSV Penerima

Baris pertama berisi nama kolom. Tiga kolom sistem selalu tersedia, ditambah satu kolom untuk setiap **label elemen teks** pada template.

| Kolom | Keterangan |
|---|---|
| `NamaPenerima` | Nama penerima sertifikat |
| `NomorSertifikat` | Nomor sertifikat |
| `Email` | Email penerima (untuk fitur kirim email) |
| *(label elemen)* | Contoh: `Nama Peserta`, `Juara`, `Asal Kampus` |

Contoh untuk template yang memiliki elemen teks berlabel `Nama Peserta` dan `Juara`:

```csv
NamaPenerima,NomorSertifikat,Email,Nama Peserta,Juara
Budi Santoso,001/2026,budi@example.com,Budi Santoso,Juara 1
Siti Aminah,002/2026,siti@example.com,Siti Aminah,Juara 2
```

> Simpan file dalam format **CSV**. Jika Anda mengisi template unduhan (.xlsx) di Excel, simpan kembali melalui *File → Save As → CSV (Comma delimited)* sebelum diimpor.

---

## Struktur Folder

```
MySerty/
├── app/
│   ├── Http/Controllers/   # Logika aplikasi (sertifikat, organisasi, akun, Telegram)
│   └── Models/             # Model Eloquent (Certificates, DetailsCertificate, Organization, Member, User)
├── database/migrations/    # Struktur seluruh tabel basis data
├── resources/views/        # Tampilan Blade
│   ├── layouts/            # Layout utama
│   └── sertifikat/         # Halaman template, editor, dan penerima
├── routes/web.php          # Daftar route aplikasi
├── public/                 # Aset publik (CSS, gambar)
└── storage/app/public/     # File unggahan pengguna
```

### Basis Data

| Tabel | Fungsi |
|---|---|
| `users` | Akun pengguna |
| `organizations` | Data organisasi dan kode bergabung |
| `member` | Keanggotaan pengguna dalam organisasi beserta perannya |
| `certificates` | Template sertifikat, termasuk susunan elemen (JSON) |
| `details_certificate` | Data setiap penerima sertifikat |

---

## Alur Kerja Tim (Git)

Agar kode tetap sinkron dan pekerjaan anggota tidak saling menimpa:

1. **Selalu `git pull` sebelum mulai bekerja dan sebelum `git push`.**
2. **Jangan pernah menggunakan `git push --force` ke branch `main`.** Jika push ditolak, jalankan `git pull` terlebih dahulu.
3. **Perubahan struktur basis data wajib menggunakan migration**, bukan langsung melalui phpMyAdmin:
   ```bash
   php artisan make:migration add_kolom_baru_to_nama_tabel --table=nama_tabel
   ```
4. Gunakan **branch baru dan Pull Request** untuk setiap fitur, lalu minta anggota lain meninjau sebelum digabungkan ke `main`.
5. Lakukan commit dari akun GitHub masing-masing.

---

## Deployment

Aplikasi produksi berjalan pada server Linux (Armbian) dengan susunan:

```
Pengguna → Cloudflare (HTTPS) → Cloudflare Tunnel → Nginx → PHP-FPM 8.1 → Laravel → MariaDB
```

Pembaruan aplikasi di server dilakukan setelah perubahan digabungkan ke branch `main`:

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:clear
php artisan view:clear
```

---

<p align="center">Dibuat sebagai proyek akademik — Teknik Informatika, Universitas Negeri Surabaya</p>
