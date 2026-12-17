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

### Pengujian batas estimasi (BVA)

Batas 1–24 jam diuji dengan **Boundary Value Analysis** memakai lima nilai: satu di bawah batas bawah, kedua batas, satu di bawah batas atas, dan satu di atas batas atas.

| Nilai estimasi | Posisi | Hasil yang diharapkan |
|---|---|---|
| 0 | di bawah batas bawah | ditolak |
| 1 | tepat batas bawah | diterima |
| 23 | di bawah batas atas | diterima |
| 24 | tepat batas atas | diterima |
| 25 | di atas batas atas | ditolak |

Penolakan 0 dan 25 harus menampilkan pesan **"Estimasi pengerjaan harus antara 1 sampai 24 jam."** dan tugas tidak bertambah. Pengujian ini dilakukan lewat form tambah tugas di browser dengan nama tugas, mata kuliah, dan deadline yang sama untuk kelima nilai, sehingga hanya variabel estimasi yang berbeda. Pengujian otomatis terkait ada di `tests/Feature/TambahTugasTest.php`.

**Catatan perbaikan pesan validasi:** input estimasi semula memakai atribut HTML `min="1"` dan `max="24"`. Akibatnya browser menolak submit lebih dulu dan menampilkan pesan bawaannya, sehingga pesan validasi server tidak pernah tampil. Atribut `min`/`max` dihapus (input tetap `type="number"` dengan `step="1"`), sehingga nilai 0 dan 25 terkirim ke server dan pesan Indonesia dari `StoreTugasRequest` yang tampil. Aturan validasi 1–24 jam sendiri tidak berubah.

## Fitur utama

- Halaman utama langsung terbuka tanpa login.
- Ringkasan beban tugas di atas daftar: jumlah tugas aktif, jumlah tugas terlambat, total estimasi jam tugas aktif, dan tugas terdekat berikutnya (nama tugas + mata kuliah). Ringkasan selalu menghitung semua tugas, tidak terpengaruh saringan.
- Pencarian tugas berdasarkan nama tugas atau mata kuliah (tidak peka huruf besar/kecil) lewat parameter GET `?cari=...`; hasil saringan tetap mengikuti urutan prioritas.
- Filter status (Semua, Terlambat, Mulai sekarang, Hari ini, Besok, Masih aman, Selesai) lewat parameter GET `?status=...`, bisa digabung dengan pencarian. Urutan prioritas hasil saringan tetap sama, dan tersedia tombol **Hapus saringan**.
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

## Pengujian UAS

Pengujian UAS menguji fungsi murni `StatusTugas::tentukanStatusTugas()` di `app/Support/StatusTugas.php`. Fungsi ini punya 5 predikat keputusan dan 6 keluaran status. Kompleksitas siklomatik (V(G)) fungsi ini adalah **6** (E − N + 2 = 17 − 13 + 2 = 6, sama dengan 5 predikat + 1). Keenam jalur independen diuji lewat antarmuka dan semuanya lulus dengan cakupan sisi CFG 17/17 (100%).

Detail CFG, daftar sisi, rencana masukan uji, dan hasil aktual ada di [docs/pengujian-uas-cfg.md](docs/pengujian-uas-cfg.md).

## Menjalankan pengujian

```bash
php artisan test
```

Tes mencakup fungsi status, perhitungan ringkasan beban tugas, pencarian dan filter status (termasuk kombinasi serta hasil kosong), pengurutan prioritas, perhitungan waktu mulai dan sisa waktu, serta aksi tambah/tandai selesai/hapus termasuk aturan estimasi 1–24 jam.

## File penting

| File | Fungsi |
|---|---|
| `routes/web.php` | Rute halaman utama, tambah, tandai selesai, dan hapus tugas |
| `app/Http/Controllers/TugasController.php` | Pengambilan data, pengurutan prioritas, dan aksi tambah/selesai/hapus |
| `app/Http/Requests/StoreTugasRequest.php` | Validasi form tambah tugas (estimasi 1–24 jam) |
| `app/Models/Tugas.php` | Model tugas, perhitungan waktu mulai paling lambat dan sisa waktu |
| `app/Support/StatusTugas.php` | Fungsi murni `tentukanStatusTugas` |
| `app/Support/RingkasanBeban.php` | Perhitungan ringkasan beban tugas |
| `app/Support/SaringanTugas.php` | Normalisasi dan penerapan pencarian/filter status |
| `database/migrations/*_create_tugas_table.php` | Struktur tabel `tugas` (engine InnoDB) |
| `database/seeders/TugasSeeder.php` | 5 tugas contoh dengan deadline relatif |
| `resources/views/layouts/app.blade.php` | Layout dan CSS responsif |
| `resources/views/tugas/index.blade.php` | Halaman utama |
| `resources/views/tugas/_ringkasan.blade.php` | Blok ringkasan beban tugas |
| `resources/views/tugas/_saringan.blade.php` | Form pencarian dan filter status |
| `resources/views/tugas/_form.blade.php` | Form tambah tugas |
| `resources/views/tugas/_tabel.blade.php` | Tabel/kartu daftar tugas |
| `tests/Unit/StatusTugasTest.php` | Tes semua cabang label status |
| `tests/Unit/RingkasanBebanTest.php` | Tes perhitungan ringkasan beban |
| `tests/Feature/RingkasanBebanTest.php` | Tes tampilan ringkasan di halaman utama |
| `tests/Feature/SaringanTugasTest.php` | Tes pencarian, filter status, kombinasi, dan hasil kosong |
| `tests/Feature/PrioritasTugasTest.php` | Tes pengurutan dan perhitungan waktu |
| `tests/Feature/TambahTugasTest.php` | Tes tambah, validasi estimasi, selesai, hapus |
