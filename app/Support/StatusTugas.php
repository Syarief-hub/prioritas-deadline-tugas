<?php

namespace App\Support;

use Carbon\CarbonInterface;

final class StatusTugas
{
    private function __construct()
    {
        //
    }

    /**
     * Tentukan label status sebuah tugas.
     *
     * Fungsi ini murni: tidak mengakses database maupun state aplikasi.
     * Urutan percabangan sengaja dijaga karena menentukan label yang menang
     * ketika beberapa kondisi terpenuhi sekaligus.
     */
    public static function tentukanStatusTugas(
        bool $statusSelesai,
        CarbonInterface $deadline,
        CarbonInterface $waktuMulaiPalingLambat,
        CarbonInterface $sekarang,
    ): string {
        if ($statusSelesai) {
            return 'Selesai';
        }

        if ($sekarang->greaterThan($deadline)) {
            return 'Terlambat';
        }

        if ($sekarang->greaterThanOrEqualTo($waktuMulaiPalingLambat)) {
            return 'Mulai sekarang';
        }

        if ($deadline->isSameDay($sekarang)) {
            return 'Hari ini';
        }

        if ($deadline->isSameDay($sekarang->copy()->addDay())) {
            return 'Besok';
        }

        return 'Masih aman';
    }
}
