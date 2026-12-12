<?php

namespace App\Support;

use App\Models\Tugas;
use Illuminate\Support\Collection;

final class SaringanTugas
{
    public const SEMUA = 'Semua';

    /**
     * Urutan pilihan status mengikuti label dari StatusTugas.
     *
     * @var list<string>
     */
    public const STATUS = [
        'Terlambat',
        'Mulai sekarang',
        'Hari ini',
        'Besok',
        'Masih aman',
        'Selesai',
    ];

    private function __construct()
    {
        //
    }

    /**
     * @return list<string>
     */
    public static function opsiStatus(): array
    {
        return [self::SEMUA, ...self::STATUS];
    }

    public static function kataKunci(?string $cari): string
    {
        return trim((string) $cari);
    }

    /**
     * Status di luar daftar dianggap "Semua" agar query aneh tidak
     * menghasilkan halaman kosong tanpa penjelasan.
     */
    public static function status(?string $status): string
    {
        $status = (string) $status;

        return in_array($status, self::STATUS, true) ? $status : self::SEMUA;
    }

    public static function aktif(string $cari, string $status): bool
    {
        return $cari !== '' || $status !== self::SEMUA;
    }

    /**
     * Saring baris tugas tanpa mengubah urutannya.
     *
     * @param  Collection<int, array{tugas: Tugas, status: string}>  $daftarBaris
     * @return Collection<int, array{tugas: Tugas, status: string}>
     */
    public static function terapkan(Collection $daftarBaris, string $cari, string $status): Collection
    {
        $kataKunci = mb_strtolower($cari);

        return $daftarBaris
            ->when(
                $kataKunci !== '',
                fn (Collection $baris) => $baris->filter(
                    fn (array $item) => str_contains(mb_strtolower($item['tugas']->nama_tugas), $kataKunci)
                        || str_contains(mb_strtolower($item['tugas']->mata_kuliah), $kataKunci),
                ),
            )
            ->when(
                $status !== self::SEMUA,
                fn (Collection $baris) => $baris->filter(
                    fn (array $item) => $item['status'] === $status,
                ),
            )
            ->values();
    }
}
