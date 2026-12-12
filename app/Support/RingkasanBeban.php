<?php

namespace App\Support;

use App\Models\Tugas;
use Carbon\CarbonInterface;

final class RingkasanBeban
{
    private function __construct()
    {
        //
    }

    /**
     * Hitung ringkasan beban dari daftar tugas aktif (belum selesai).
     *
     * Status "Terlambat" diambil dari StatusTugas::tentukanStatusTugas agar
     * angka ringkasan selalu sama dengan label yang tampil di daftar tugas.
     *
     * @param  iterable<Tugas>  $tugasAktif
     * @return array{
     *     jumlahAktif: int,
     *     jumlahTerlambat: int,
     *     totalEstimasi: int,
     *     tugasTerdekat: array{nama_tugas: string, mata_kuliah: string, waktuMulaiPalingLambat: CarbonInterface}|null
     * }
     */
    public static function hitung(iterable $tugasAktif, CarbonInterface $sekarang): array
    {
        $jumlahAktif = 0;
        $jumlahTerlambat = 0;
        $totalEstimasi = 0;
        $tugasTerdekat = null;
        $waktuTerdekat = null;

        foreach ($tugasAktif as $tugas) {
            $jumlahAktif++;
            $totalEstimasi += $tugas->estimasi_pengerjaan;

            $waktuMulaiPalingLambat = $tugas->waktuMulaiPalingLambat();

            $status = StatusTugas::tentukanStatusTugas(
                $tugas->status_selesai,
                $tugas->deadline,
                $waktuMulaiPalingLambat,
                $sekarang,
            );

            if ($status === 'Terlambat') {
                $jumlahTerlambat++;
            }

            if ($waktuTerdekat === null || $waktuMulaiPalingLambat->lessThan($waktuTerdekat)) {
                $waktuTerdekat = $waktuMulaiPalingLambat;
                $tugasTerdekat = [
                    'nama_tugas' => $tugas->nama_tugas,
                    'mata_kuliah' => $tugas->mata_kuliah,
                    'waktuMulaiPalingLambat' => $waktuMulaiPalingLambat,
                ];
            }
        }

        return [
            'jumlahAktif' => $jumlahAktif,
            'jumlahTerlambat' => $jumlahTerlambat,
            'totalEstimasi' => $totalEstimasi,
            'tugasTerdekat' => $tugasTerdekat,
        ];
    }
}
