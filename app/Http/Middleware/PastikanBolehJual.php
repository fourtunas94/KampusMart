<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanBolehJual
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isDisetujui()) {
            return redirect()
                ->route('home')
                ->with('error', 'Akun Anda belum disetujui untuk berjualan.');
        }

        // Non-Polmed yang belum bayar Rp5.000 → arahkan ke halaman bayar
        if ($user->perluBayarBiayaPendaftaran()) {
            return redirect()
                ->route('seller.registration-fee.show')
                ->with('warning', 'Untuk mulai berjualan, selesaikan dulu biaya pendaftaran Rp5.000.');
        }

        return $next($request);
    }
}