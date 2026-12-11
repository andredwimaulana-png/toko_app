<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KartuLoginController extends Controller
{
    /**
     * Login dengan kartu: kode kartu dibaca alat scan (mode keyboard)
     * lalu dikirim dari halaman login.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:50'],
        ]);

        $kode = trim($data['kode']);

        $user = User::where('card_uid', $kode)->first();

        if (! $user) {
            return response()->json([
                'message' => "Kartu belum terdaftar (kode: {$kode}).",
            ], 422);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = match ($user->role) {
            'admin'   => '/admin',
            'petugas' => '/petugas',
            default   => '/user',
        };

        return response()->json([
            'nama'     => $user->name,
            'redirect' => $redirect,
        ]);
    }
}