<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrioritasTugasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-10 10:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_tugas_diurutkan_dari_waktu_mulai_paling_lambat_dengan_yang_terlambat_di_atas(): void
    {
        Tugas::create([
            'nama_tugas' => 'Tugas Jauh',
            'mata_kuliah' => 'Sistem Operasi',
            'deadline' => '2026-12-13 10:00:00',
            'estimasi_pengerjaan' => 80,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Terlambat',
            'mata_kuliah' => 'Metode Penelitian',
            'deadline' => '2026-12-10 09:00:00',
            'estimasi_pengerjaan' => 1,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Besok',
            'mata_kuliah' => 'Basis Data',
            'deadline' => '2026-12-11 20:00:00',
            'estimasi_pengerjaan' => 5,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Aman',
            'mata_kuliah' => 'Jaringan Komputer',
            'deadline' => '2026-12-14 10:00:00',
            'estimasi_pengerjaan' => 2,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Selesai',
            'mata_kuliah' => 'Pemrograman Web',
            'deadline' => '2026-12-09 09:00:00',
            'estimasi_pengerjaan' => 1,
            'status_selesai' => true,
        ]);

        $respons = $this->get('/');

        $respons->assertOk();
        $respons->assertSeeInOrder([
            'Tugas Terlambat',
            'Tugas Jauh',
            'Tugas Besok',
            'Tugas Aman',
            'Tugas Selesai',
        ]);
        $respons->assertSee('Terlambat');
        $respons->assertSee('Mulai sekarang');
        $respons->assertSee('Besok');
        $respons->assertSee('Masih aman');
        $respons->assertSee('terlambat 1 jam');
        $respons->assertSee('Tugas selesai');
    }

    public function test_waktu_mulai_paling_lambat_adalah_deadline_dikurangi_estimasi(): void
    {
        $tugas = new Tugas([
            'deadline' => '2026-12-11 20:00:00',
            'estimasi_pengerjaan' => 5,
        ]);

        $this->assertSame(
            '2026-12-11 15:00:00',
            $tugas->waktuMulaiPalingLambat()->format('Y-m-d H:i:s'),
        );
        $this->assertSame(
            '1 hari 10 jam lagi',
            $tugas->sisaWaktu(Carbon::parse('2026-12-10 10:00:00')),
        );
        $this->assertSame(
            'terlambat 2 jam',
            $tugas->sisaWaktu(Carbon::parse('2026-12-11 22:00:00')),
        );
    }
}
