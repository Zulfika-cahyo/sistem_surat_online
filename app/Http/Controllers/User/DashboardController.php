<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use App\Services\JamPelayananService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(JamPelayananService $jamPelayanan)
    {
        $userId = Auth::id();

        $data = [
            'statusPelayanan' => $jamPelayanan->status(),

            'totalPengajuan' => PengajuanSurat::where('user_id', $userId)->count(),
            'menungguValidasi' => PengajuanSurat::where('user_id', $userId)->where('status', 'menunggu_validasi')->count(),
            'diproses' => PengajuanSurat::where('user_id', $userId)->where('status', 'diproses')->count(),
            'selesai' => PengajuanSurat::where('user_id', $userId)->where('status', 'selesai')->count(),
            'ditolak' => PengajuanSurat::where('user_id', $userId)->where('status', 'ditolak')->count(),

            'pengajuanTerbaru' => PengajuanSurat::with('jenisSurat')
                ->where('user_id', $userId)
                ->latest()
                ->limit(5)
                ->get(),
        ];

        return view('user.dashboard', $data);
    }
}
