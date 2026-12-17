# Pengujian UAS — CFG `StatusTugas::tentukanStatusTugas()`

Sumber: `app/Support/StatusTugas.php` baris 21–48.
Fungsi ini murni: 5 predikat keputusan, 6 keluaran. Perilaku tidak diubah.

## 1. Kode fungsi dengan nomor simpul CFG

Penomoran mengikuti ketentuan: simpul 1 masuk fungsi, simpul 2–12 adalah
predikat dan `return` sesuai urutan kode, simpul 13 keluar fungsi.
Penomoran ini dipakai konsisten di seluruh dokumen.

```php
21:  public static function tentukanStatusTugas(          // 1  masuk fungsi
22:      bool $statusSelesai,
23:      CarbonInterface $deadline,
24:      CarbonInterface $waktuMulaiPalingLambat,
25:      CarbonInterface $sekarang,
26:  ): string {
27:      if ($statusSelesai) {                            // 2  if statusSelesai
28:          return 'Selesai';                            // 3  return Selesai
29:      }
30:
31:      if ($sekarang->greaterThan($deadline)) {         // 4  if sekarang > deadline
32:          return 'Terlambat';                          // 5  return Terlambat
33:      }
34:
35:      if ($sekarang->greaterThanOrEqualTo($waktuMulaiPalingLambat)) { // 6 if sekarang >= waktuMulaiPalingLambat
36:          return 'Mulai sekarang';                     // 7  return Mulai sekarang
37:      }
38:
39:      if ($deadline->isSameDay($sekarang)) {           // 8  if deadline hari ini
40:          return 'Hari ini';                           // 9  return Hari ini
41:      }
42:
43:      if ($deadline->isSameDay($sekarang->copy()->addDay())) { // 10 if deadline besok
44:          return 'Besok';                              // 11 return Besok
45:      }
46:
47:      return 'Masih aman';                             // 12 return Masih aman
48:  }                                                    // 13 keluar fungsi
```

Catatan nomor baris: nomor simpul di kolom kanan adalah nomor CFG, bukan
nomor baris berkas. Nomor baris berkas yang sebenarnya: fungsi mulai baris 21
dan selesai baris 48.

Daftar simpul:

| Simpul | Jenis | Keterangan |
|---|---|---|
| 1 | Masuk | Awal fungsi |
| 2 | Keputusan | `if ($statusSelesai)` |
| 3 | Return | `'Selesai'` |
| 4 | Keputusan | `if ($sekarang->greaterThan($deadline))` |
| 5 | Return | `'Terlambat'` |
| 6 | Keputusan | `if ($sekarang->greaterThanOrEqualTo($waktuMulaiPalingLambat))` |
| 7 | Return | `'Mulai sekarang'` |
| 8 | Keputusan | `if ($deadline->isSameDay($sekarang))` |
| 9 | Return | `'Hari ini'` |
| 10 | Keputusan | `if ($deadline->isSameDay($sekarang->copy()->addDay()))` |
| 11 | Return | `'Besok'` |
| 12 | Return | `'Masih aman'` |
| 13 | Keluar | Akhir fungsi |

## 2. Daftar sisi CFG dan V(G)

Total simpul N = 13. Total sisi E = 17.

| No | Sisi | Arti |
|---|---|---|
| 1 | 1 → 2 | Masuk ke keputusan pertama |
| 2 | 2 → 3 | `statusSelesai` benar |
| 3 | 2 → 4 | `statusSelesai` salah |
| 4 | 3 → 13 | `Selesai` keluar |
| 5 | 4 → 5 | sekarang > deadline (benar) |
| 6 | 4 → 6 | sekarang > deadline (salah) |
| 7 | 5 → 13 | `Terlambat` keluar |
| 8 | 6 → 7 | sekarang >= waktu mulai (benar) |
| 9 | 6 → 8 | sekarang >= waktu mulai (salah) |
| 10 | 7 → 13 | `Mulai sekarang` keluar |
| 11 | 8 → 9 | deadline hari ini (benar) |
| 12 | 8 → 10 | deadline hari ini (salah) |
| 13 | 9 → 13 | `Hari ini` keluar |
| 14 | 10 → 11 | deadline besok (benar) |
| 15 | 10 → 12 | deadline besok (salah) |
| 16 | 11 → 13 | `Besok` keluar |
| 17 | 12 → 13 | `Masih aman` keluar |

Hitungan V(G):

- V(G) = E − N + 2 = 17 − 13 + 2 = **6**
- Cek silang: jumlah predikat keputusan + 1 = 5 + 1 = **6**
  (simpul keputusan: 2, 4, 6, 8, 10)

Kedua hitungan sama, yaitu 6.

## 3. Enam jalur independen

Jalur dasar (semua predikat salah): 1 → 2 → 4 → 6 → 8 → 10 → 12 → 13.
Setiap jalur di bawah ini membalik satu predikat dari jalur dasar.

| Jalur | Urutan simpul | Kondisi masukan | Keluaran diharapkan |
|---|---|---|---|
| J1 | 1 → 2 → 3 → 13 | `statusSelesai = true` (kondisi lain tidak diperiksa) | `Selesai` |
| J2 | 1 → 2 → 4 → 5 → 13 | `statusSelesai = false`, `sekarang > deadline` | `Terlambat` |
| J3 | 1 → 2 → 4 → 6 → 7 → 13 | `statusSelesai = false`, `sekarang <= deadline`, `sekarang >= waktuMulaiPalingLambat` | `Mulai sekarang` |
| J4 | 1 → 2 → 4 → 6 → 8 → 9 → 13 | `statusSelesai = false`, `sekarang <= deadline`, `sekarang < waktuMulaiPalingLambat`, `deadline` di hari yang sama dengan `sekarang` | `Hari ini` |
| J5 | 1 → 2 → 4 → 6 → 8 → 10 → 11 → 13 | `statusSelesai = false`, `sekarang <= deadline`, `sekarang < waktuMulaiPalingLambat`, `deadline` bukan hari ini, `deadline` = besok | `Besok` |
| J6 | 1 → 2 → 4 → 6 → 8 → 10 → 12 → 13 | `statusSelesai = false`, `sekarang <= deadline`, `sekarang < waktuMulaiPalingLambat`, `deadline` bukan hari ini, `deadline` bukan besok | `Masih aman` |

## 4. Rencana masukan uji lewat antarmuka (disusun sebelum pengujian)

Antarmuka: halaman daftar tugas (`/tugas`), formulir tambah tugas dengan
field `nama_tugas`, `mata_kuliah`, `deadline` (tanggal dan jam), dan
`estimasi_pengerjaan` (bilangan bulat 1–24 jam). Status selesai diatur dengan
tombol **Tandai selesai** pada baris tugas. Aplikasi menghitung
`waktuMulaiPalingLambat = deadline − estimasi_pengerjaan`.

Notasi: **T** = waktu saat pengujian dijalankan (zona waktu lokal aplikasi).

| Jalur | Deadline (relatif ke T) | Estimasi | Status selesai | Syarat waktu pengujian | Keluaran diharapkan |
|---|---|---|---|---|---|
| J1 | T + 2 hari pukul 10.00 | 2 jam | Ya (klik **Tandai selesai**) | Kapan saja | `Selesai` |
| J2 | T − 2 jam | 1 jam | Tidak | Kapan saja | `Terlambat` |
| J3 | T + 2 jam | 4 jam | Tidak | Kapan saja (waktu mulai = T − 2 jam, sudah tercapai) | `Mulai sekarang` |
| J4 | Hari ini pukul 23.00 | 1 jam | Tidak | Jalankan sebelum pukul 22.00 (waktu mulai = 22.00, belum tercapai) | `Hari ini` |
| J5 | Besok pukul 10.00 | 2 jam | Tidak | Kapan saja hari ini (waktu mulai = besok 08.00, belum tercapai) | `Besok` |
| J6 | T + 3 hari pukul 10.00 | 2 jam | Tidak | Kapan saja (waktu mulai = T + 2 hari 08.00, belum tercapai) | `Masih aman` |

Untuk J4, pastikan pengujian dijalankan sebelum pukul 22.00 waktu lokal agar
`sekarang < waktuMulaiPalingLambat`. Bila terlewat, ganti deadline menjadi
pukul 23.59 dan estimasi 1 jam, lalu jalankan sebelum pukul 22.59.

## 5. Cakupan sisi yang direncanakan

| Sisi | Jalur yang melewati |
|---|---|
| 1 → 2 | J1, J2, J3, J4, J5, J6 |
| 2 → 3 | J1 |
| 2 → 4 | J2, J3, J4, J5, J6 |
| 3 → 13 | J1 |
| 4 → 5 | J2 |
| 4 → 6 | J3, J4, J5, J6 |
| 5 → 13 | J2 |
| 6 → 7 | J3 |
| 6 → 8 | J4, J5, J6 |
| 7 → 13 | J3 |
| 8 → 9 | J4 |
| 8 → 10 | J5, J6 |
| 9 → 13 | J4 |
| 10 → 11 | J5 |
| 10 → 12 | J6 |
| 11 → 13 | J5 |
| 12 → 13 | J6 |

Semua 17 sisi CFG tercakup oleh keenam jalur. Tidak ada jalur tak tercapai;
keenam keluaran dapat dicapai lewat masukan yang sah di antarmuka.

## 6. Hasil pengujian aktual (17 Desember 2026 malam)

Pengujian dilakukan lewat antarmuka sesuai rencana bagian 4. Waktu acuan
server: 2026-12-17 18:29 WITA. Semua jalur diuji pada malam yang sama.

| Jalur | Nama tugas uji | Deadline | Estimasi | Aksi tambahan | Hasil diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|---|---|
| J1 | Uji Jalur J1 Selesai | 2026-12-19 10:00 | 2 jam | **Tandai selesai** | `Selesai` | `Selesai` | Lulus |
| J2 | Uji Jalur J2 Terlambat | 2026-12-17 16:30 | 1 jam | — | `Terlambat` | `Terlambat` | Lulus |
| J3 | Uji Jalur J3 Mulai Sekarang | 2026-12-17 23:00 | 6 jam | — | `Mulai sekarang` | `Mulai sekarang` | Lulus |
| J4 | Uji Jalur J4 Hari Ini | 2026-12-17 23:00 | 1 jam | — | `Hari ini` | `Hari ini` | Lulus |
| J5 | Uji Jalur J5 Besok | 2026-12-18 10:00 | 2 jam | — | `Besok` | `Besok` | Lulus |
| J6 | Uji Jalur J6 Masih Aman | 2026-12-20 10:00 | 2 jam | — | `Masih aman` | `Masih aman` | Lulus |

Semua tugas uji memakai mata kuliah IPPL dan dibuat dengan status belum
selesai. Tugas J1 ditandai selesai setelah dibuat.

Ringkasan hasil:

- Keenam jalur lulus: 6/6.
- Cakupan sisi CFG: 17/17 sisi = **100%**.
- Tidak ada cacat (defect) yang ditemukan.

Keadaan akhir data setelah pengujian:

- 10 tugas belum selesai + 1 tugas selesai (total 11 tugas: 5 dari seed + 6 tugas uji).
- Ringkasan beban: aktif 10, terlambat 2, total estimasi 32 jam.
