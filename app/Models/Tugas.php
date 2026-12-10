<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tugas';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_tugas',
        'mata_kuliah',
        'deadline',
        'estimasi_pengerjaan',
        'status_selesai',
    ];

    /**
     * Waktu paling lambat untuk mulai mengerjakan tugas ini.
     */
    public function waktuMulaiPalingLambat(): CarbonInterface
    {
        return $this->deadline->copy()->subHours($this->estimasi_pengerjaan);
    }

    /**
     * Sisa waktu menuju deadline, misalnya "2 hari 3 jam lagi" atau
     * "terlambat 5 jam".
     */
    public function sisaWaktu(CarbonInterface $sekarang): string
    {
        $selisihDetik = $this->deadline->getTimestamp() - $sekarang->getTimestamp();

        if ($selisihDetik < 0) {
            return 'terlambat '.$this->formatDurasi($selisihDetik);
        }

        return $this->formatDurasi($selisihDetik).' lagi';
    }

    /**
     * Ubah durasi detik menjadi teks hari/jam/menit (maksimal dua satuan).
     */
    private function formatDurasi(int $detik): string
    {
        $detik = abs($detik);

        if ($detik < 60) {
            return 'kurang dari 1 menit';
        }

        $totalMenit = intdiv($detik, 60);
        $hari = intdiv($totalMenit, 1440);
        $jam = intdiv($totalMenit % 1440, 60);
        $menit = $totalMenit % 60;

        if ($hari > 0) {
            return $jam > 0 ? "{$hari} hari {$jam} jam" : "{$hari} hari";
        }

        if ($jam > 0) {
            return $menit > 0 ? "{$jam} jam {$menit} menit" : "{$jam} jam";
        }

        return "{$menit} menit";
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'estimasi_pengerjaan' => 'integer',
            'status_selesai' => 'boolean',
        ];
    }
}
