<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekStatusAkun
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->status_akun === 'menunggu_verifikasi') {
            Auth::guard('web')->logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda masih menunggu verifikasi Admin.');
        }

        if ($user->status_akun === 'ditolak') {
            Auth::guard('web')->logout();
            return redirect()->route('login')
                ->with('error', 'Pendaftaran Anda ditolak. Alasan: ' . ($user->alasan_penolakan ?? '-'));
        }

        if ($user->status_akun === 'ditangguhkan') {
            $alasan = $user->suspensions()
                ->where('status', 'aktif')
                ->latest()
                ->value('alasan') ?? '-';
            Auth::guard('web')->logout();
            return redirect()->route('login')
                ->with('error', 'Akun Anda ditangguhkan. Alasan: ' . $alasan);
        }

        return $next($request);
    }
}