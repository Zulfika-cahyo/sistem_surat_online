<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AkunDitolakController extends Controller
{
    public function index(): View
    {
        $users = User::where('role', 'user')
            ->where('status', 'rejected')
            ->latest('verified_at')
            ->paginate(10);

        return view('admin.akun-ditolak.index', compact('users'));
    }

    public function show(User $user): View
    {
        abort_if($user->role !== 'user' || $user->status !== 'rejected', 404);

        return view('admin.akun-ditolak.show', compact('user'));
    }

    public function aktifkan(User $user): RedirectResponse
    {
        abort_if($user->role !== 'user' || $user->status !== 'rejected', 404);

        $user->update([
            'status' => 'active',
            'alasan_penolakan' => null,
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.akun-ditolak.index')
            ->with('success', 'Akun berhasil diaktifkan kembali.');
    }

    public function hapus(User $user): RedirectResponse
    {
        abort_if($user->role !== 'user' || $user->status !== 'rejected', 404);

        $user->forceDelete();

        return redirect()
            ->route('admin.akun-ditolak.index')
            ->with('success', 'Akun ditolak berhasil dihapus. NIK dapat digunakan untuk daftar ulang.');
    }
}
