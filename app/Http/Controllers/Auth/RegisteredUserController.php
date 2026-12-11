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
    $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'alpha_dash', 'min:4', 'max:30', 'unique:'.User::class],
        'no_telp'  => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
        'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'alamat'   => ['required', 'string', 'max:500'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ], [
        'username.alpha_dash' => 'Nama pengguna hanya boleh huruf, angka, tanda minus (-) dan garis bawah (_).',
        'no_telp.regex'       => 'Format no telp tidak valid. Contoh: 081234567890.',
    ]);
       $user = User::create([
        'name'     => $request->name,
        'username' => $request->username,
        'no_telp'  => $request->no_telp,
        'email'    => $request->email,
        'alamat'   => $request->alamat,
        'password' => Hash::make($request->password),
        'role'     => 'user',   // pendaftar baru selalu jadi user
        'saldo'    => 0,
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}
