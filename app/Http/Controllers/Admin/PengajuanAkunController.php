<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengajuanAkunController extends Controller
{
    public function index(): View
    {
        $users = User::where('role', 'user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.pengajuan-akun.index', compact('users'));
    }

    public function show(User $user): View
    {
        abort_if($user->role !== 'user' || $user->status !== 'pending', 404);

        return view('admin.pengajuan-akun.show', compact('user'));
    }

    public function setujui(User $user): RedirectResponse
    {
        abort_if($user->role !== 'user' || $user->status !== 'pending', 404);

        $user->update([
            'status' => 'active',
            'alasan_penolakan' => null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengajuan-akun.index')
            ->with('success', 'Pengajuan akun berhasil disetujui.');
    }

    public function tolak(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role !== 'user' || $user->status !== 'pending', 404);

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $user->update([
            'status' => 'rejected',
            'alasan_penolakan' => $validated['alasan_penolakan'],
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengajuan-akun.index')
            ->with('success', 'Pengajuan akun berhasil ditolak.');
    }
}
