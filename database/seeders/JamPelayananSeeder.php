<?php

namespace Database\Seeders;

use App\Models\JamPelayanan;
use Illuminate\Database\Seeder;

class JamPelayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'urutan_hari' => 1,
                'nama_hari' => 'Senin',
                'jam_buka' => '08:00:00',
                'jam_tutup' => '14:00:00',
                'status' => 'buka',
            ],
            [
                'urutan_hari' => 2,
                'nama_hari' => 'Selasa',
                'jam_buka' => '08:00:00',
                'jam_tutup' => '14:00:00',
                'status' => 'buka',
            ],
            [
                'urutan_hari' => 3,
                'nama_hari' => 'Rabu',
                'jam_buka' => '08:00:00',
                'jam_tutup' => '14:00:00',
                'status' => 'buka',
            ],
            [
                'urutan_hari' => 4,
                'nama_hari' => 'Kamis',
                'jam_buka' => '08:00:00',
                'jam_tutup' => '14:00:00',
                'status' => 'buka',
            ],
            [
                'urutan_hari' => 5,
                'nama_hari' => 'Jumat',
                'jam_buka' => '08:00:00',
                'jam_tutup' => '12:00:00',
                'status' => 'buka',
            ],
            [
                'urutan_hari' => 6,
                'nama_hari' => 'Sabtu',
                'jam_buka' => null,
                'jam_tutup' => null,
                'status' => 'tutup',
            ],
            [
                'urutan_hari' => 7,
                'nama_hari' => 'Minggu',
                'jam_buka' => null,
                'jam_tutup' => null,
                'status' => 'tutup',
            ],
        ];

        foreach ($data as $item) {
            JamPelayanan::updateOrCreate(
                ['urutan_hari' => $item['urutan_hari']],
                $item
            );
        }
    }
}
