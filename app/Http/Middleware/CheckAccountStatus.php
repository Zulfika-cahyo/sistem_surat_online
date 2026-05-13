<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            return $next($request);
        }

        if ($user->status !== 'active') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('status', $this->message($user->status));
        }

        return $next($request);
    }

    private function message(string $status): string
    {
        return match ($status) {
            'pending' => 'Akun Anda sedang menunggu validasi admin.',
            'rejected' => 'Akun Anda ditolak. Silakan hubungi admin desa.',
            'inactive' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin desa.',
            default => 'Akun Anda belum dapat digunakan.',
        };
    }
}
