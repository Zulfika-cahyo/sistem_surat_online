<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\PengajuanSurat;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalUserAktif' => User::where('role', 'user')->where('status', 'active')->count(),
            'pengajuanAkunPending' => User::where('role', 'user')->where('status', 'pending')->count(),
            'totalJenisSurat' => JenisSurat::where('status', 'aktif')->count(),

            'pengajuanMasuk' => PengajuanSurat::where('status', 'menunggu_validasi')->count(),
            'rekomendasiAntrian' => PengajuanSurat::where('status', 'tervalidasi')->count(),
            'suratDiproses' => PengajuanSurat::where('status', 'diproses')->count(),
            'suratSelesai' => PengajuanSurat::where('status', 'selesai')->count(),
            'suratDitolak' => PengajuanSurat::where('status', 'ditolak')->count(),

            'antrianTerbaru' => PengajuanSurat::with(['user', 'jenisSurat'])
                ->rekomendasiSjf()
                ->limit(5)
                ->get(),
        ];

        return view('admin.dashboard', $data);
    }
}
