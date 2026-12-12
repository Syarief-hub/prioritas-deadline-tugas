<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Models\Tugas;
use App\Support\RingkasanBeban;
use App\Support\SaringanTugas;
use App\Support\StatusTugas;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    /**
     * Tampilkan daftar tugas yang sudah diurutkan berdasarkan prioritas.
     */
    public function index(Request $request): View
    {
        $sekarang = now();
        $cari = SaringanTugas::kataKunci($request->query('cari'));
        $status = SaringanTugas::status($request->query('status'));
        $saringanAktif = SaringanTugas::aktif($cari, $status);

        $semuaTugas = Tugas::all();

        $belumSelesai = $semuaTugas->where('status_selesai', false);

        // Tugas yang sudah lewat deadline selalu di atas, lalu sisanya
        // diurutkan dari waktu mulai paling lambat yang paling awal.
        $terlambat = $belumSelesai
            ->filter(fn (Tugas $tugas) => $sekarang->greaterThan($tugas->deadline))
            ->sortBy(fn (Tugas $tugas) => $tugas->waktuMulaiPalingLambat()->getTimestamp());

        $belumTerlambat = $belumSelesai
            ->reject(fn (Tugas $tugas) => $sekarang->greaterThan($tugas->deadline))
            ->sortBy(fn (Tugas $tugas) => $tugas->waktuMulaiPalingLambat()->getTimestamp());

        $tugasAktif = $terlambat
            ->concat($belumTerlambat)
            ->values()
            ->map(fn (Tugas $tugas) => $this->barisTugas($tugas, $sekarang));

        $tugasSelesai = $semuaTugas
            ->where('status_selesai', true)
            ->values()
            ->map(fn (Tugas $tugas) => $this->barisTugas($tugas, $sekarang));

        return view('tugas.index', [
            // Ringkasan selalu dihitung dari semua tugas, bukan hasil saringan.
            'ringkasan' => RingkasanBeban::hitung($belumSelesai, $sekarang),
            'tugasAktif' => SaringanTugas::terapkan($tugasAktif, $cari, $status),
            'tugasSelesai' => SaringanTugas::terapkan($tugasSelesai, $cari, $status),
            'cari' => $cari,
            'status' => $status,
            'opsiStatus' => SaringanTugas::opsiStatus(),
            'saringanAktif' => $saringanAktif,
        ]);
    }

    /**
     * Simpan tugas baru dari form. Validasinya ada di StoreTugasRequest.
     */
    public function store(StoreTugasRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['status_selesai'] = false;

        $tugas = Tugas::create($data);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', "Tugas \"{$tugas->nama_tugas}\" berhasil ditambahkan.");
    }

    /**
     * Tandai satu tugas sebagai selesai.
     */
    public function selesai(Tugas $tugas): RedirectResponse
    {
        $tugas->update(['status_selesai' => true]);

        return redirect()
            ->route('tugas.index')
            ->with('sukses', "Tugas \"{$tugas->nama_tugas}\" ditandai selesai.");
    }

    /**
     * Hapus satu tugas.
     */
    public function destroy(Tugas $tugas): RedirectResponse
    {
        $namaTugas = $tugas->nama_tugas;
        $tugas->delete();

        return redirect()
            ->route('tugas.index')
            ->with('sukses', "Tugas \"{$namaTugas}\" dihapus.");
    }

    /**
     * Siapkan data turunan yang dibutuhkan satu baris tugas.
     *
     * @return array{tugas: Tugas, waktuMulaiPalingLambat: CarbonInterface, sisaWaktu: string, status: string}
     */
    private function barisTugas(Tugas $tugas, CarbonInterface $sekarang): array
    {
        $waktuMulaiPalingLambat = $tugas->waktuMulaiPalingLambat();

        return [
            'tugas' => $tugas,
            'waktuMulaiPalingLambat' => $waktuMulaiPalingLambat,
            'sisaWaktu' => $tugas->sisaWaktu($sekarang),
            'status' => StatusTugas::tentukanStatusTugas(
                $tugas->status_selesai,
                $tugas->deadline,
                $waktuMulaiPalingLambat,
                $sekarang,
            ),
        ];
    }
}
