<?php

namespace App\Services;

use App\Models\HariLibur;
use App\Models\JamPelayanan;
use Carbon\Carbon;

class JamPelayananService
{
    public function status(): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $tanggalHariIni = $now->toDateString();
        $urutanHari = $now->dayOfWeekIso; // 1 = Senin, 7 = Minggu

        $hariLibur = HariLibur::whereDate('tanggal', $tanggalHariIni)
            ->where('status', 'aktif')
            ->first();

        if ($hariLibur) {
            return [
                'buka' => false,
                'judul' => 'Pelayanan Tutup',
                'tipe' => 'libur',
                'pesan' => 'Pelayanan tutup karena ' . $hariLibur->nama_libur . '. Pengajuan tetap dapat dikirim dan akan diproses pada jam pelayanan berikutnya.',
                'jam' => null,
                'tanggal' => $now->translatedFormat('d F Y'),
            ];
        }

        $jamPelayanan = JamPelayanan::where('urutan_hari', $urutanHari)->first();

        if (! $jamPelayanan || $jamPelayanan->status === 'tutup') {
            return [
                'buka' => false,
                'judul' => 'Pelayanan Tutup',
                'tipe' => 'tutup',
                'pesan' => 'Pelayanan tutup hari ini. Pengajuan tetap dapat dikirim dan akan diproses pada jam pelayanan berikutnya.',
                'jam' => null,
                'tanggal' => $now->translatedFormat('d F Y'),
            ];
        }

        $jamBuka = Carbon::parse($tanggalHariIni . ' ' . $jamPelayanan->jam_buka, 'Asia/Jakarta');
        $jamTutup = Carbon::parse($tanggalHariIni . ' ' . $jamPelayanan->jam_tutup, 'Asia/Jakarta');

        $labelJam = $jamBuka->format('H:i') . ' - ' . $jamTutup->format('H:i') . ' WIB';

        if ($now->betweenIncluded($jamBuka, $jamTutup)) {
            return [
                'buka' => true,
                'judul' => 'Pelayanan Sedang Buka',
                'tipe' => 'buka',
                'pesan' => 'Pelayanan sedang buka. Jam pelayanan hari ini: ' . $labelJam . '.',
                'jam' => $labelJam,
                'tanggal' => $now->translatedFormat('d F Y'),
            ];
        }

        return [
            'buka' => false,
            'judul' => 'Pelayanan Sedang Tutup',
            'tipe' => 'di_luar_jam',
            'pesan' => 'Pelayanan sedang tutup. Jam pelayanan hari ini: ' . $labelJam . '. Pengajuan tetap dapat dikirim dan akan diproses pada jam pelayanan berikutnya.',
            'jam' => $labelJam,
            'tanggal' => $now->translatedFormat('d F Y'),
        ];
    }
}
