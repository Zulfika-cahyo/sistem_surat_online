<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_surat' => 'SKD',
                'nama_surat' => 'Surat Keterangan Domisili',
                'slug' => 'domisili',
                'deskripsi' => 'Surat keterangan domisili warga.',
                'estimasi_menit' => 10,
                'persyaratan' => 'KTP/KK atau dokumen pendukung lain jika diperlukan.',
                'status' => 'aktif',
            ],
            [
                'kode_surat' => 'SKU',
                'nama_surat' => 'Surat Keterangan Usaha',
                'slug' => 'usaha',
                'deskripsi' => 'Surat keterangan kepemilikan atau kegiatan usaha.',
                'estimasi_menit' => 15,
                'persyaratan' => 'KTP/KK dan data usaha.',
                'status' => 'aktif',
            ],
            [
                'kode_surat' => 'SKTM',
                'nama_surat' => 'Surat Keterangan Tidak Mampu',
                'slug' => 'tidak-mampu',
                'deskripsi' => 'Surat keterangan kondisi ekonomi tidak mampu.',
                'estimasi_menit' => 20,
                'persyaratan' => 'KTP/KK dan data pendukung ekonomi.',
                'status' => 'aktif',
            ],
            [
                'kode_surat' => 'SKL',
                'nama_surat' => 'Surat Keterangan Kelahiran',
                'slug' => 'kelahiran',
                'deskripsi' => 'Surat keterangan kelahiran.',
                'estimasi_menit' => 25,
                'persyaratan' => 'KTP/KK orang tua dan data kelahiran.',
                'status' => 'aktif',
            ],
            [
                'kode_surat' => 'SKK',
                'nama_surat' => 'Surat Keterangan Kematian',
                'slug' => 'kematian',
                'deskripsi' => 'Surat keterangan kematian warga.',
                'estimasi_menit' => 30,
                'persyaratan' => 'KTP/KK dan data kematian.',
                'status' => 'aktif',
            ],
        ];

        foreach ($data as $item) {
            JenisSurat::updateOrCreate(
                ['kode_surat' => $item['kode_surat']],
                $item
            );
        }
    }
}
