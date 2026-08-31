<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk membatasi dan mengamankan hak akses area Administrator.
 * Memastikan hanya pengguna yang sudah login dan berstatus 'admin' yang dapat melanjutkan request.
 */
class AdminMiddleware
{
    /**
     * Menangani request masuk dan memverifikasi izin akses admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Periksa apakah pengguna sudah melakukan login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman Admin.');
        }

        // 2. Periksa apakah peran (role) pengguna adalah 'admin'
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke area Admin.');
        }

        // 3. Jika lolos verifikasi, teruskan request ke controller/tujuan berikutnya
        return $next($request);
    }
}
