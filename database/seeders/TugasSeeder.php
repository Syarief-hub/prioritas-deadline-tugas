<?php

namespace Database\Seeders;

use App\Models\Tugas;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Seed contoh tugas dengan deadline relatif terhadap waktu seeding.
     */
    public function run(): void
    {
        $now = now();

        $daftarTugas = [
            [
                'nama_tugas' => 'Membuat CRUD Aplikasi Web',
                'mata_kuliah' => 'Pemrograman Web',
                'deadline' => $now->copy()->addHours(6),
                'estimasi_pengerjaan' => 4,
                'status_selesai' => false,
            ],
            [
                'nama_tugas' => 'Laporan Praktikum Normalisasi Basis Data',
                'mata_kuliah' => 'Basis Data',
                'deadline' => $now->copy()->addDay(),
                'estimasi_pengerjaan' => 3,
                'status_selesai' => false,
            ],
            [
                'nama_tugas' => 'Konfigurasi VLAN di Cisco Packet Tracer',
                'mata_kuliah' => 'Jaringan Komputer',
                'deadline' => $now->copy()->addDays(3),
                'estimasi_pengerjaan' => 5,
                'status_selesai' => false,
            ],
            [
                'nama_tugas' => 'Makalah Manajemen Memori',
                'mata_kuliah' => 'Sistem Operasi',
                'deadline' => $now->copy()->addDays(7),
                'estimasi_pengerjaan' => 6,
                'status_selesai' => false,
            ],
            [
                'nama_tugas' => 'Proposal Penelitian',
                'mata_kuliah' => 'Metode Penelitian',
                'deadline' => $now->copy()->subDay(),
                'estimasi_pengerjaan' => 2,
                'status_selesai' => false,
            ],
        ];

        foreach ($daftarTugas as $tugas) {
            Tugas::create($tugas);
        }
    }
}
