<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaringanTugasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-10 10:00:00'));

        // Terlambat, sekaligus tugas dengan waktu mulai paling awal.
        $this->buatTugas('Jaringan Komputer', 'Jaringan', '2026-12-10 09:00:00', 1);
        // Hari ini: waktu mulai 11.00, belum lewat.
        $this->buatTugas('Normalisasi Basis Data', 'Basis Data', '2026-12-10 12:00:00', 1);
        // Besok.
        $this->buatTugas('Struktur Data Lanjut', 'Algoritma', '2026-12-11 09:00:00', 2);
        // Sudah selesai.
        $this->buatTugas('Laporan Akhir', 'Basis Data', '2026-12-09 10:00:00', 3, true);
        // Masih aman.
        $this->buatTugas('Esai Filsafat', 'Filsafat', '2026-12-20 10:00:00', 2);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function buatTugas(
        string $nama,
        string $mataKuliah,
        string $deadline,
        int $estimasi,
        bool $selesai = false,
    ): void {
        Tugas::create([
            'nama_tugas' => $nama,
            'mata_kuliah' => $mataKuliah,
            'deadline' => $deadline,
            'estimasi_pengerjaan' => $estimasi,
            'status_selesai' => $selesai,
        ]);
    }

    public function test_pencarian_mencocokkan_nama_tugas_dan_mata_kuliah_tanpa_peka_huruf_besar_kecil(): void
    {
        $respons = $this->get('/?cari=BaSiS');

        $respons->assertOk();
        $respons->assertSee('Normalisasi Basis Data');
        $respons->assertSee('Laporan Akhir');
        $respons->assertDontSee('Struktur Data Lanjut');
        $respons->assertDontSee('Esai Filsafat');
    }

    public function test_filter_status_terlambat_hanya_menampilkan_tugas_terlambat(): void
    {
        $respons = $this->get('/?status=Terlambat');

        $respons->assertOk();
        $respons->assertSee('Jaringan Komputer');
        $respons->assertDontSee('Normalisasi Basis Data');
        $respons->assertDontSee('Struktur Data Lanjut');
        $respons->assertDontSee('Esai Filsafat');
        $respons->assertDontSee('Laporan Akhir');
    }

    public function test_filter_status_selesai_hanya_menampilkan_tugas_selesai(): void
    {
        $respons = $this->get('/?status=Selesai');

        $respons->assertOk();
        $respons->assertSee('Laporan Akhir');
        $respons->assertDontSee('Normalisasi Basis Data');
        $respons->assertDontSee('Struktur Data Lanjut');
        $respons->assertDontSee('Esai Filsafat');
    }

    public function test_pencarian_dan_filter_status_bisa_dipakai_bersamaan(): void
    {
        $respons = $this->get('/?cari=data&status=Hari%20ini');

        $respons->assertOk();
        $respons->assertSee('Normalisasi Basis Data');
        $respons->assertDontSee('Struktur Data Lanjut');
        $respons->assertDontSee('Laporan Akhir');
        $respons->assertDontSee('Esai Filsafat');
    }

    public function test_urutan_prioritas_tetap_sama_setelah_disaring(): void
    {
        $respons = $this->get('/?cari=data');

        $respons->assertOk();
        $respons->assertSeeInOrder([
            'Normalisasi Basis Data',
            'Struktur Data Lanjut',
            'Laporan Akhir',
        ]);
    }

    public function test_hasil_saringan_kosong_menampilkan_pesan_dan_tautan_reset(): void
    {
        $respons = $this->get('/?cari=basis&status=Terlambat');

        $respons->assertOk();
        $respons->assertSee('Tidak ada tugas yang cocok dengan pencarian/filter yang dipilih.');
        $respons->assertSee('Hapus saringan');
        $respons->assertSee('href="'.route('tugas.index').'"', false);
        $respons->assertDontSee('Tidak ada tugas yang belum selesai.');

        // Ringkasan tetap menghitung semua tugas, bukan hasil saringan.
        $respons->assertSeeInOrder(['Tugas aktif', '4 tugas', 'Total estimasi', '6 jam']);
    }

    public function test_tautan_hapus_saringan_tidak_muncul_tanpa_saringan(): void
    {
        $respons = $this->get('/');

        $respons->assertOk();
        $respons->assertDontSee('Hapus saringan');
        $respons->assertSee('Jaringan Komputer');
        $respons->assertSee('Normalisasi Basis Data');
        $respons->assertSee('Laporan Akhir');
    }
}
