<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RingkasanBebanTest extends TestCase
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

    public function test_ringkasan_beban_tampil_di_atas_daftar_tugas(): void
    {
        Tugas::create([
            'nama_tugas' => 'Proposal Terlambat',
            'mata_kuliah' => 'Metode Penelitian',
            'deadline' => '2026-12-10 09:00:00',
            'estimasi_pengerjaan' => 1,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Laporan Basis Data',
            'mata_kuliah' => 'Basis Data',
            'deadline' => '2026-12-10 12:00:00',
            'estimasi_pengerjaan' => 5,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Makalah Sistem Operasi',
            'mata_kuliah' => 'Sistem Operasi',
            'deadline' => '2026-12-11 08:00:00',
            'estimasi_pengerjaan' => 2,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Sudah Selesai',
            'mata_kuliah' => 'Pemrograman Web',
            'deadline' => '2026-12-09 09:00:00',
            'estimasi_pengerjaan' => 10,
            'status_selesai' => true,
        ]);

        $respons = $this->get('/');

        $respons->assertOk();
        $respons->assertSeeInOrder([
            'Ringkasan beban tugas',
            'Tugas aktif',
            '3 tugas',
            'Terlambat',
            '1 tugas',
            'Total estimasi',
            '8 jam',
            'Berikutnya',
            'Laporan Basis Data',
            'Basis Data',
        ]);
        $respons->assertSeeInOrder(['Ringkasan beban tugas', 'Tugas belum selesai']);
        // Tugas yang sudah selesai tidak ikut dihitung.
        $respons->assertDontSee('18 jam');
    }

    public function test_ringkasan_menampilkan_nol_saat_tidak_ada_tugas(): void
    {
        $respons = $this->get('/');

        $respons->assertOk();
        $respons->assertSeeInOrder([
            'Tugas aktif',
            '0 tugas',
            'Terlambat',
            '0 tugas',
            'Total estimasi',
            '0 jam',
            'Berikutnya',
            'Belum ada',
            'Tidak ada tugas aktif.',
        ]);
    }
}
