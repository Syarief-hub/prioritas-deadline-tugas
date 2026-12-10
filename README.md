# Prioritas Tugas

Aplikasi web sederhana untuk membantu mahasiswa menentukan tugas kuliah mana yang harus dikerjakan lebih dulu.

## Masalah yang ingin dimudahkan

Mahasiswa biasanya memegang banyak tugas dari mata kuliah berbeda, dan deadline-nya sering berdekatan. Saat semua terasa mendesak, muncul kebingungan: tugas mana yang harus dikerjakan duluan? Menunda satu tugas bisa berarti kehilangan waktu untuk tugas lain, apalagi kalau waktu pengerjaannya juga panjang.

Aplikasi ini tidak sekadar menampilkan daftar tugas, tetapi menghitung kapan paling lambat setiap tugas harus **mulai** dikerjakan, mengurutkannya dari yang paling mendesak, dan menandai tugas yang sudah terlambat atau harus dikerjakan sekarang. Dengan begitu, mahasiswa bisa langsung melihat satu tugas yang paling perlu dikerjakan lebih dulu.

## Cara kerja penentuan prioritas

Setiap tugas yang belum selesai dihitung **waktu mulai paling lambat**-nya:

```
waktu mulai paling lambat = deadline − estimasi pengerjaan
```

Contoh: tugas dengan deadline pukul 20.00 dan estimasi 5 jam harus mulai dikerjakan paling lambat pukul 15.00.

Aturan pengurutan:

1. Tugas yang sudah melewati deadline selalu tampil paling atas (paling mendesak).
2. Sisanya diurutkan dari waktu mulai paling lambat yang paling awal.
3. Tugas yang belum selesai tampil di bagian atas, tugas yang sudah selesai dipisahkan di bagian bawah.
4. Baris pertama pada daftar tugas belum selesai diberi penanda **"Kerjakan ini dulu"**.

Setiap tugas juga menampilkan label status:

| Label | Arti |
|---|---|
| Selesai | Tugas sudah ditandai selesai |
| Terlambat | Waktu sekarang sudah melewati deadline |
| Mulai sekarang | Waktu sekarang sudah mencapai waktu mulai paling lambat |
| Hari ini | Deadline jatuh pada hari ini |
| Besok | Deadline jatuh pada hari esok |
| Masih aman | Deadline masih lebih dari satu hari lagi |

Label ditentukan dengan percabangan berurutan pada fungsi murni `tentukanStatusTugas` di `app/Support/StatusTugas.php` (tidak mengakses database). Warna label: merah untuk Terlambat/Mulai sekarang, kuning untuk Hari ini/Besok, hijau untuk Masih aman, dan abu untuk Selesai.

## Aturan estimasi pengerjaan

Estimasi pengerjaan harus berupa **bilangan bulat antara 1 sampai 24 jam**. Nilai 24 jam diterima, sedangkan 25 jam, 0, atau angka desimal seperti 2,5 ditolak. Validasi dilakukan di Form Request (`app/Http/Requests/StoreTugasRequest.php`) dengan pesan kesalahan berbahasa Indonesia, dan tugas yang tidak valid tidak disimpan.

## Fitur utama

- Halaman utama langsung terbuka tanpa login.
- Daftar tugas otomatis terurut berdasarkan prioritas (tugas terlambat di atas, lalu waktu mulai paling lambat paling awal).
- Waktu mulai paling lambat, sisa waktu menuju deadline (misalnya "2 hari 3 jam lagi" atau "terlambat 5 jam"), dan label status untuk setiap tugas.
- Form tambah tugas: nama tugas, mata kuliah, deadline (tanggal + jam), dan estimasi pengerjaan.
- Tombol **Tandai selesai** dan **Hapus** pada setiap tugas; daftar langsung terurut ulang setelah aksi.
- Tugas yang sudah selesai ditampilkan terpisah di bagian bawah.
- Tampilan responsif, nyaman dibuka di HP maupun laptop.
- Zona waktu aplikasi: Asia/Makassar (WITA), antarmuka berbahasa Indonesia.

## Syarat

- PHP **8.3 atau lebih baru** (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, dll. yang standar untuk Laravel)
- **Composer**
- **MySQL** lokal (MySQL 8 atau MariaDB)

## Cara menjalankan aplikasi

1. **Pasang dependensi**

   ```bash
   composer install
   ```

2. **Siapkan file environment**

   Salin `.env.example` menjadi `.env`:

   ```bash
   cp .env.example .env
   ```

   Lalu buka `.env` dan sesuaikan kredensial database lokal Anda (nama database, host, port, user, dan password). Pengaturan bawaan mengarah ke database `tugas_kuliah` di `127.0.0.1:3306`.

3. **Buat database**

   Buat database kosong sesuai nama di `.env`, misalnya lewat MySQL:

   ```sql
   CREATE DATABASE tugas_kuliah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Buat application key**

   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder**

   ```bash
   php artisan migrate --seed
   ```

   Seeder mengisi 5 contoh tugas dari mata kuliah berbeda dengan deadline relatif terhadap waktu seeding: 6 jam lagi, besok, 3 hari lagi, 7 hari lagi, dan 1 tugas yang sudah terlambat.

6. **Jalankan server**

   ```bash
   php artisan serve
   ```

7. **Buka aplikasi**

   Kunjungi <http://127.0.0.1:8000> di browser.

   Jika `php` di terminal masih versi 8.2, jalankan server dengan PHP 8.3+ secara eksplisit, misalnya:

   ```bash
   D:/laragon/bin/php/php-8.5.5-nts-Win32-vs17-x64/php.exe artisan serve
   ```

## Menjalankan pengujian

```bash
php artisan test
```

Tes mencakup fungsi status, pengurutan prioritas, perhitungan waktu mulai dan sisa waktu, serta aksi tambah/tandai selesai/hapus termasuk aturan estimasi 1–24 jam.

## File penting

| File | Fungsi |
|---|---|
| `routes/web.php` | Rute halaman utama, tambah, tandai selesai, dan hapus tugas |
| `app/Http/Controllers/TugasController.php` | Pengambilan data, pengurutan prioritas, dan aksi tambah/selesai/hapus |
| `app/Http/Requests/StoreTugasRequest.php` | Validasi form tambah tugas (estimasi 1–24 jam) |
| `app/Models/Tugas.php` | Model tugas, perhitungan waktu mulai paling lambat dan sisa waktu |
| `app/Support/StatusTugas.php` | Fungsi murni `tentukanStatusTugas` |
| `database/migrations/*_create_tugas_table.php` | Struktur tabel `tugas` (engine InnoDB) |
| `database/seeders/TugasSeeder.php` | 5 tugas contoh dengan deadline relatif |
| `resources/views/layouts/app.blade.php` | Layout dan CSS responsif |
| `resources/views/tugas/index.blade.php` | Halaman utama |
| `resources/views/tugas/_form.blade.php` | Form tambah tugas |
| `resources/views/tugas/_tabel.blade.php` | Tabel/kartu daftar tugas |
| `tests/Unit/StatusTugasTest.php` | Tes semua cabang label status |
| `tests/Feature/PrioritasTugasTest.php` | Tes pengurutan dan perhitungan waktu |
| `tests/Feature/TambahTugasTest.php` | Tes tambah, validasi estimasi, selesai, hapus |
