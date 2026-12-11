<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'alpha_dash', 'min:4', 'max:30',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'no_telp'  => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'email'    => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'alamat'   => ['required', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.alpha_dash' => 'Nama pengguna hanya boleh huruf, angka, tanda minus (-) dan garis bawah (_).',
            'username.unique'     => 'Nama pengguna sudah dipakai orang lain.',
            'no_telp.regex'       => 'Format no. telp tidak valid. Contoh: 081234567890.',
            'email.unique'        => 'Email sudah dipakai akun lain.',
        ];
    }
}