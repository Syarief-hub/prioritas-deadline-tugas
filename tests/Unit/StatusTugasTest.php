<?php

namespace Tests\Unit;

use App\Support\StatusTugas;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StatusTugasTest extends TestCase
{
    /**
     * @return array<string, array{bool, string, string, string}>
     */
    public static function kasusStatus(): array
    {
        return [
            'selesai menang atas kondisi lain' => [true, '2026-12-01 08:00', '2026-11-30 09:00', 'Selesai'],
            'sudah lewat deadline' => [false, '2026-12-10 09:00', '2026-12-10 08:00', 'Terlambat'],
            'sudah mencapai waktu mulai' => [false, '2026-12-10 15:00', '2026-12-10 08:00', 'Mulai sekarang'],
            'tepat di waktu mulai' => [false, '2026-12-10 15:00', '2026-12-10 10:00', 'Mulai sekarang'],
            'deadline hari ini' => [false, '2026-12-10 20:00', '2026-12-10 11:00', 'Hari ini'],
            'deadline besok' => [false, '2026-12-11 08:00', '2026-12-10 22:00', 'Besok'],
            'deadline beberapa hari lagi' => [false, '2026-12-13 08:00', '2026-12-12 08:00', 'Masih aman'],
        ];
    }

    #[DataProvider('kasusStatus')]
    public function test_label_status_sesuai_urutan_percabangan(
        bool $selesai,
        string $deadline,
        string $waktuMulaiPalingLambat,
        string $labelDiharapkan,
    ): void {
        $zona = 'Asia/Makassar';
        $sekarang = CarbonImmutable::parse('2026-12-10 10:00:00', $zona);

        $label = StatusTugas::tentukanStatusTugas(
            $selesai,
            CarbonImmutable::parse($deadline, $zona),
            CarbonImmutable::parse($waktuMulaiPalingLambat, $zona),
            $sekarang,
        );

        $this->assertSame($labelDiharapkan, $label);
    }
}
