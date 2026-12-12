<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TambahTugasTest extends TestCase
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

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'nama_tugas' => 'Tugas Baru',
            'mata_kuliah' => 'Kecerdasan Buatan',
            'deadline' => '2026-12-12T10:00',
            'estimasi_pengerjaan' => '4',
        ], $ubah);
    }

    public function test_tugas_baru_tersimpan_dan_langsung_tampil(): void
    {
        $respons = $this->post('/tugas', $this->dataValid());

        $respons->assertRedirect('/');
        $respons->assertSessionHas('sukses');

        $this->assertDatabaseHas('tugas', [
            'nama_tugas' => 'Tugas Baru',
            'mata_kuliah' => 'Kecerdasan Buatan',
            'estimasi_pengerjaan' => 4,
            'status_selesai' => false,
        ]);

        $halaman = $this->get('/');
        $halaman->assertOk();
        $halaman->assertSee('Tugas Baru');
        $halaman->assertSee('Tugas "Tugas Baru" berhasil ditambahkan.');
    }

    public function test_tugas_baru_langsung_masuk_urutan_prioritas_yang_benar(): void
    {
        Tugas::create([
            'nama_tugas' => 'Tugas Agak Longgar',
            'mata_kuliah' => 'Sistem Operasi',
            'deadline' => '2026-12-14 10:00:00',
            'estimasi_pengerjaan' => 2,
            'status_selesai' => false,
        ]);

        Tugas::create([
            'nama_tugas' => 'Tugas Longgar',
            'mata_kuliah' => 'Jaringan Komputer',
            'deadline' => '2026-12-20 10:00:00',
            'estimasi_pengerjaan' => 2,
            'status_selesai' => false,
        ]);

        // Waktu mulai paling lambat 11 Des 09.00, lebih awal dari dua tugas di atas.
        $this->post('/tugas', $this->dataValid(['deadline' => '2026-12-11T12:00']));

        $halaman = $this->get('/');
        $halaman->assertSeeInOrder([
            'Tugas Baru',
            'Tugas Agak Longgar',
            'Tugas Longgar',
        ]);
    }

    public function test_estimasi_24_jam_diterima(): void
    {
        $respons = $this->post('/tugas', $this->dataValid(['estimasi_pengerjaan' => '24']));

        $respons->assertRedirect('/');
        $respons->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tugas', [
            'nama_tugas' => 'Tugas Baru',
            'estimasi_pengerjaan' => 24,
        ]);

        $this->get('/')->assertSee('24 jam');
    }

    public function test_estimasi_25_jam_ditolak(): void
    {
        $respons = $this->post('/tugas', $this->dataValid(['estimasi_pengerjaan' => '25']));

        $respons->assertRedirect('/');

        $this->assertDatabaseCount('tugas', 0);
        $this->assertDatabaseMissing('tugas', ['nama_tugas' => 'Tugas Baru']);

        $halaman = $this->get('/');
        $halaman->assertOk();
        $halaman->assertSee('Tugas tidak disimpan.');
        $halaman->assertSee('Estimasi pengerjaan harus antara 1 sampai 24 jam.');
        $halaman->assertSee('value="25"', false);
    }

    public function test_estimasi_di_bawah_1_jam_ditolak(): void
    {
        $respons = $this->post('/tugas', $this->dataValid(['estimasi_pengerjaan' => '0']));

        $respons->assertRedirect('/');
        $this->assertDatabaseCount('tugas', 0);
        $this->assertDatabaseMissing('tugas', ['nama_tugas' => 'Tugas Baru']);

        $halaman = $this->get('/');
        $halaman->assertOk();
        $halaman->assertSee('Tugas tidak disimpan.');
        $halaman->assertSee('Estimasi pengerjaan harus antara 1 sampai 24 jam.');
        $halaman->assertSee('value="0"', false);
    }

    public function test_input_estimasi_tidak_memblokir_nilai_di_luar_batas_di_browser(): void
    {
        // Tanpa min/max, browser tidak menolak form lebih dulu sehingga
        // nilai 0/25 sampai ke server dan pesan validasi aplikasi tampil.
        $this->get('/')
            ->assertOk()
            ->assertSee('id="estimasi_pengerjaan"', false)
            ->assertDontSee('min="1"', false)
            ->assertDontSee('max="24"', false);
    }

    public function test_estimasi_desimal_ditolak(): void
    {
        $respons = $this->post('/tugas', $this->dataValid(['estimasi_pengerjaan' => '2.5']));

        $respons->assertSessionHasErrors('estimasi_pengerjaan');
        $this->assertDatabaseCount('tugas', 0);
    }

    public function test_semua_kolom_wajib_diisi(): void
    {
        $respons = $this->post('/tugas', []);

        $respons->assertRedirect('/');
        $this->assertDatabaseCount('tugas', 0);

        $this->get('/')
            ->assertOk()
            ->assertSee('Nama tugas wajib diisi.')
            ->assertSee('Mata kuliah wajib diisi.')
            ->assertSee('Deadline wajib diisi.')
            ->assertSee('Estimasi pengerjaan wajib diisi.');
    }

    public function test_tugas_bisa_ditandai_selesai_dan_pindah_ke_bagian_bawah(): void
    {
        $tugas = Tugas::create([
            'nama_tugas' => 'Tugas Dicentang',
            'mata_kuliah' => 'Basis Data',
            'deadline' => '2026-12-11 10:00:00',
            'estimasi_pengerjaan' => 3,
            'status_selesai' => false,
        ]);

        $respons = $this->patch("/tugas/{$tugas->id}/selesai");

        $respons->assertRedirect('/');
        $this->assertDatabaseHas('tugas', ['id' => $tugas->id, 'status_selesai' => true]);

        $halaman = $this->get('/');
        $halaman->assertOk();
        $halaman->assertSeeInOrder(['Tugas belum selesai', 'Tidak ada tugas yang belum selesai.']);
        $halaman->assertSeeInOrder(['Tugas selesai', 'Tugas Dicentang', 'Selesai']);
        $halaman->assertSee('Tugas "Tugas Dicentang" ditandai selesai.');
        $halaman->assertDontSee('Tandai selesai');
    }

    public function test_tugas_bisa_dihapus(): void
    {
        $tugas = Tugas::create([
            'nama_tugas' => 'Tugas Dihapus',
            'mata_kuliah' => 'Basis Data',
            'deadline' => '2026-12-11 10:00:00',
            'estimasi_pengerjaan' => 3,
            'status_selesai' => false,
        ]);

        $respons = $this->delete("/tugas/{$tugas->id}");

        $respons->assertRedirect('/');
        $this->assertDatabaseCount('tugas', 0);

        $halaman = $this->get('/');
        $halaman->assertDontSee('Tugas Dihapus</td>', false);
        $halaman->assertSee('Tugas "Tugas Dihapus" dihapus.');
    }
}
