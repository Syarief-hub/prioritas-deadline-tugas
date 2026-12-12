<?php

namespace Tests\Unit;

use App\Models\Tugas;
use App\Support\RingkasanBeban;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class RingkasanBebanTest extends TestCase
{
    private const ZONA = 'Asia/Makassar';

    private function tugas(
        string $nama,
        string $mataKuliah,
        string $deadline,
        int $estimasi,
        bool $selesai = false,
    ): Tugas {
        $tugas = new Tugas();
        $tugas->nama_tugas = $nama;
        $tugas->mata_kuliah = $mataKuliah;
        $tugas->deadline = CarbonImmutable::parse($deadline, self::ZONA);
        $tugas->estimasi_pengerjaan = $estimasi;
        $tugas->status_selesai = $selesai;

        return $tugas;
    }

    public function test_ringkasan_menghitung_jumlah_terlambat_total_estimasi_dan_tugas_terdekat(): void
    {
        $sekarang = CarbonImmutable::parse('2026-12-10 10:00:00', self::ZONA);

        $daftar = [
            $this->tugas('Proposal Terlambat', 'Metode Penelitian', '2026-12-10 09:00', 1),
            $this->tugas('Laporan Basis Data', 'Basis Data', '2026-12-10 12:00', 5),
            $this->tugas('Makalah Sistem Operasi', 'Sistem Operasi', '2026-12-11 08:00', 2),
        ];

        $ringkasan = RingkasanBeban::hitung($daftar, $sekarang);

        $this->assertSame(3, $ringkasan['jumlahAktif']);
        $this->assertSame(1, $ringkasan['jumlahTerlambat']);
        $this->assertSame(8, $ringkasan['totalEstimasi']);
        $this->assertNotNull($ringkasan['tugasTerdekat']);
        $this->assertSame('Laporan Basis Data', $ringkasan['tugasTerdekat']['nama_tugas']);
        $this->assertSame('Basis Data', $ringkasan['tugasTerdekat']['mata_kuliah']);
        $this->assertSame(
            '2026-12-10 07:00:00',
            $ringkasan['tugasTerdekat']['waktuMulaiPalingLambat']->format('Y-m-d H:i:s'),
        );
    }

    public function test_tugas_terdekat_adalah_waktu_mulai_paling_lambat_paling_awal_bukan_tugas_terlambat(): void
    {
        $sekarang = CarbonImmutable::parse('2026-12-10 10:00:00', self::ZONA);

        $daftar = [
            // Terlambat, tetapi waktu mulainya (08.00) bukan yang paling awal.
            $this->tugas('Tugas Terlambat', 'Basis Data', '2026-12-10 09:00', 1),
            // Waktu mulai 05.00, paling awal di antara semua tugas aktif.
            $this->tugas('Tugas Paling Mendesak', 'Jaringan Komputer', '2026-12-10 10:00', 5),
        ];

        $ringkasan = RingkasanBeban::hitung($daftar, $sekarang);

        $this->assertSame(1, $ringkasan['jumlahTerlambat']);
        $this->assertSame('Tugas Paling Mendesak', $ringkasan['tugasTerdekat']['nama_tugas']);
    }

    public function test_ringkasan_kosong_saat_tidak_ada_tugas_aktif(): void
    {
        $sekarang = CarbonImmutable::parse('2026-12-10 10:00:00', self::ZONA);

        $ringkasan = RingkasanBeban::hitung([], $sekarang);

        $this->assertSame(0, $ringkasan['jumlahAktif']);
        $this->assertSame(0, $ringkasan['jumlahTerlambat']);
        $this->assertSame(0, $ringkasan['totalEstimasi']);
        $this->assertNull($ringkasan['tugasTerdekat']);
    }

    public function test_tugas_tepat_pada_deadline_belum_dihitung_terlambat(): void
    {
        $sekarang = CarbonImmutable::parse('2026-12-10 10:00:00', self::ZONA);

        $daftar = [
            $this->tugas('Tepat Deadline', 'Pemrograman Web', '2026-12-10 10:00', 2),
        ];

        $ringkasan = RingkasanBeban::hitung($daftar, $sekarang);

        $this->assertSame(1, $ringkasan['jumlahAktif']);
        $this->assertSame(0, $ringkasan['jumlahTerlambat']);
        $this->assertSame(2, $ringkasan['totalEstimasi']);
    }
}
