# AYE Bouquet & Gift Pati

Website katalog dan sistem manajemen usaha untuk **AYE Bouquet & Gift**, sebuah usaha buket dan hadiah yang berlokasi di Wedarijaksa, Kabupaten Pati, Jawa Tengah.

Proyek ini dikembangkan untuk membantu digitalisasi pengelolaan usaha, mulai dari penyajian informasi produk kepada pelanggan hingga pengelolaan pesanan, persediaan bahan, dan administrasi usaha.

## Akses Website & Dokumentasi

Website dan dokumentasi proyek dapat diakses melalui tautan berikut:

- **Production (`main`):** [https://aye-bouquet.vercel.app](https://aye-bouquet.vercel.app)
- **Staging (`staging`):** [https://aye-bouquet-staging.vercel.app](https://aye-bouquet-staging.vercel.app)
- **Dokumentasi Lengkap (Google Drive):** [Lihat Folder Dokumentasi Proyek](https://drive.google.com/drive/folders/1_GYeae-o6SM7TdyF_PghystTzS7ezYiI?usp=sharing) — *untuk melihat dokumentasi proyek secara lebih lengkap (laporan, bukti pengujian, presentasi, dan lampiran lainnya).*

Website telah ditempatkan pada server hosting (Vercel Container + Supabase PostgreSQL) sehingga dapat diakses langsung melalui browser tanpa perlu melakukan instalasi aplikasi secara lokal.

## Fitur Utama

### 1. Halaman Publik

- **Etalase Produk:** Menampilkan katalog produk buket dan hadiah beserta informasi harga, kategori, dan detail produk.
- **Pencarian dan Filter:** Memudahkan pelanggan menemukan produk berdasarkan nama maupun rentang harga.
- **Flash Sale:** Menampilkan produk yang sedang mendapatkan penawaran khusus.
- **Informasi Promosi:** Menampilkan daftar diskon dan promo yang sedang berlaku.
- **Rekomendasi AI:** Membantu pelanggan menemukan produk berdasarkan anggaran, kategori, dan momen tertentu.
- **Panduan Pemesanan:** Menyediakan informasi terkait prosedur dan estimasi waktu pemesanan.
- **Informasi Toko:** Menampilkan informasi kontak, lokasi, dan pengumuman dari pihak usaha.
- **Integrasi WhatsApp:** Mengarahkan pelanggan untuk melakukan komunikasi dan pemesanan melalui WhatsApp.

### 2. Dashboard Administrator

Sistem administrasi menyediakan fitur pengelolaan usaha dengan pembagian hak akses antara pemilik usaha (*owner*) dan karyawan (*employee*).

| Fitur | Deskripsi |
|---|---|
| Dashboard | Menampilkan ringkasan pesanan, omzet, kas, stok bahan yang menipis, dan antrean pesanan terbaru. |
| Manajemen Pesanan | Mengelola data pesanan, status pesanan, status pembayaran, penanggung jawab florist, dan pencetakan invoice. |
| Manajemen Produk | Mengelola informasi produk, harga, kategori, variasi, stok produk, dan status ketersediaan. |
| Manajemen Kategori | Mengelola kategori produk beserta ikon dan urutan tampilannya. |
| Manajemen Stok Bahan | Mengelola bahan baku, kategori bahan, satuan, serta pencatatan stok masuk dan keluar. |
| Manajemen Promosi | Mengelola diskon berdasarkan produk, kategori, maupun keseluruhan toko. |
| Manajemen Keuangan | Mencatat pemasukan dan pengeluaran serta melihat transaksi berdasarkan periode dan metode pembayaran. |
| Pengumuman Toko | Mengelola informasi promosi, pemberitahuan, dan kondisi operasional toko. |
| Manajemen Tag | Mengelola tag atau momen yang digunakan untuk mengelompokkan dan mendukung rekomendasi produk. |
| Manajemen Pengguna | Mengelola akun pemilik usaha dan karyawan beserta status keaktifannya. |

### 3. Teknologi yang Digunakan

- **Backend:** Laravel (PHP 8.4)
- **Frontend:** Blade Template & Tailwind CSS
- **Database:** SQLite (Pengembangan Lokal) & PostgreSQL / Supabase (Staging & Produksi)
- **AI Integration:** Groq API
- **Deployment:** Docker (FrankenPHP + Caddy) pada Vercel (Zero-Downtime Deployment)
- **Dependency Management:** Composer & NPM
- **Version Control:** Git & GitHub (Branch `main` & `staging`)

### 4. Struktur Sistem

Aplikasi dikembangkan menggunakan arsitektur Model-View-Controller (MVC) yang disediakan oleh Laravel.

Struktur direktori utama:

```text
aye-bouquet/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/
│   └── storage/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── layouts/
│       └── public/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
└── composer.json
```

### 5. Hak Akses Pengguna

| Peran | Hak Akses |
|---|---|
| Owner | Memiliki akses ke seluruh fitur administrasi, termasuk pengelolaan pengguna, keuangan, dan promosi. |
| Employee | Memiliki akses ke fitur operasional seperti dashboard, pesanan, produk, stok bahan, kategori, pengumuman, dan tag. |
| Customer / Pengunjung | Dapat mengakses katalog produk, promosi, rekomendasi AI, panduan pemesanan, serta informasi toko tanpa login. |

## Menjalankan Source Code Secara Lokal

Bagian ini ditujukan bagi developer yang ingin menjalankan, mempelajari, atau mengembangkan source code aplikasi. Pengguna website yang hanya ingin mengakses layanan tidak perlu mengikuti langkah-langkah ini.

### Prasyarat

- PHP `^8.3`
- Composer
- Ekstensi PHP: `pdo_sqlite`, `mbstring`, `openssl`, dan `fileinfo`
- Laravel Herd, Laragon, atau PHP Built-in Server

### Instalasi

1. Clone repository dan masuk ke direktori proyek.

   ```bash
   git clone https://github.com/TeknologiRekayasaInternetB24/Kelompok-3_PWA.git
   cd Kelompok-3_PWA
   ```

2. Instal dependensi.

   ```bash
   composer install
   ```

3. Salin file konfigurasi dan buat application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Untuk Windows Command Prompt, gunakan:

   ```cmd
   copy .env.example .env
   ```

4. Buat file database SQLite kosong jika belum tersedia.

   ```bash
   touch database/database.sqlite
   ```

5. Jalankan migrasi dan seeder.

   ```bash
   php artisan migrate --seed
   ```

6. Hubungkan direktori penyimpanan file publik.

   ```bash
   php artisan storage:link
   ```

7. Jalankan aplikasi.

   ```bash
   php artisan serve
   ```

8. Buka aplikasi melalui browser pada alamat:

   ```text
   http://127.0.0.1:8000
   ```

### Konfigurasi AI

Fitur rekomendasi AI dan generator deskripsi produk menggunakan integrasi Groq API.

Untuk mengaktifkan layanan AI, tambahkan API key pada file `.env`:

```env
GROQ_API_KEY=your_api_key
```

Apabila API key tidak tersedia atau layanan AI tidak dapat digunakan, aplikasi tetap menyediakan mekanisme *fallback* sesuai implementasi yang tersedia.

**Catatan:** API key merupakan informasi rahasia dan tidak boleh dimasukkan ke repository publik.

### Akun Pengujian Lokal

Setelah menjalankan `php artisan migrate --seed`, akun berikut dapat digunakan apabila data akun bawaan masih tersedia pada seeder:

| Peran | Username | Email | Password |
|---|---|---|---|
| Owner | `yosy` | `owner@ayebouquet.com` | `password` |
| Karyawan | `siti` | `siti@ayebouquet.com` | `password` |

Akun tersebut ditujukan untuk pengujian lokal. Jangan menggunakan kredensial bawaan untuk lingkungan produksi.

### Menjalankan Automated Test

Untuk menjalankan pengujian otomatis aplikasi:

```bash
php artisan test
```

### Menyiapkan Database Staging

Seeder staging memakai database aplikasi yang sedang aktif sebagai **target**. Pastikan target staging berbeda dari database sumber sebelum menjalankan migrasi atau seeder.

Untuk staging lokal berbasis SQLite, buat database terpisah dan arahkan konfigurasi seperti berikut pada `.env` lokal:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/staging.sqlite

STAGING_SOURCE_DB_CONNECTION=sqlite
STAGING_SOURCE_DB_DATABASE=database/database.sqlite
```

Buat file `database/staging.sqlite`, lalu jalankan migrasi dan seeder staging:

```bash
php artisan migrate
php artisan db:seed --class="Database\Seeders\StagingDatabaseSeeder"
```

Seeder menyalin baris `users`, `categories`, `products`, dan `tags` dari database sumber, termasuk path gambar produk. ID dipertahankan agar relasi kategori dan produk tetap cocok. Data pesanan, pelanggan (tersimpan pada pesanan), promo, transaksi, bahan, pergerakan stok, dan pengumuman dibuat sebagai data contoh berbahasa Indonesia untuk pengujian. Seeder tidak menulis ke database sumber.

Untuk staging hosting, gunakan database PostgreSQL khusus sebagai `DB_DATABASE`. Arahkan `STAGING_SOURCE_DB_CONNECTION=pgsql` dan `STAGING_SOURCE_DB_*` ke database utama. Gunakan kredensial baca saja untuk koneksi sumber, dan simpan nilainya sebagai environment variables privat pada deployment preview/staging. Jangan memakai database produksi sebagai target migrasi.

### Mengukur Waktu Respons Katalog

Gunakan `scripts/measure-public-load.ps1` sebelum dan sesudah perubahan performa dengan URL, server, dan jumlah request yang sama. Cara menjalankan serta hasil benchmark cache lokal dicatat di [docs/public-cache-benchmark.md](docs/public-cache-benchmark.md).

## Pengembang

**Kelompok 3 – Praktikum Pemrograman Web dan Aplikasi**

| Nama | NRP | Peran |
|---|---|---|
| Deni Andriansyah | 2424600042 | Team Leader |
| M. Reza Dwi Saputra | 2424600031 | Developer |
| Dewangga Adi Saputra | 2424600039 | Developer |

**Mitra:** AYE Bouquet & Gift Pati

**Pemilik Usaha:** Ananda Yosy Dea Kartika

**Lokasi:** Ds. Sukoharjo Ngulaan, Kec. Wedarijaksa, Kab. Pati, Jawa Tengah.

---

Dikembangkan sebagai bagian dari proyek Praktikum Pemrograman Web dan Aplikasi.
