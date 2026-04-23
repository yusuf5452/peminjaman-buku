<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Update Validasi dengan menyertakan NIS, Kelas, Username
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'username' => ['required', 'string', 'max:50', 'unique:'.User::class],
            'nis'      => ['required', 'string', 'max:20', 'unique:'.User::class],
            'kelas'    => ['required', 'string', 'max:20'],
        ]);

        // 2. Tambahkan kolomnya ketika membuat User, dan paksa Role menjadi 'siswa'
        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'username'       => $request->username,
            'nis'            => $request->nis,
            'kelas'          => $request->kelas,
            'role'           => 'siswa',
            'status_anggota' => 'aktif',
            'tgl_daftar'     => now(),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
