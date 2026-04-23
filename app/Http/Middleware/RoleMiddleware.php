<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect('login');
        }

        // Cek apakah role user saat ini SESUAI dengan role yang diminta di route
        if (Auth::user()->role !== $role) {
            
            // Jika tidak sesuai, lempar kembali ke dashboard masing-masing
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif (Auth::user()->role === 'siswa') {
                return redirect()->route('dashboard');
            }
            
            // Fallback jika tidak ada role yang cocok (opsional)
            abort(403, 'Akses tidak diizinkan');
        }

        return $next($request);
    }
}
