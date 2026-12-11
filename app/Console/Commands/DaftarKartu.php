<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DaftarKartu extends Command
{
    protected $signature = 'kartu:daftar {email : Email akun yang akan dipasangi kartu}';

    protected $description = 'Daftarkan kartu ke sebuah akun dengan men-scan kartunya';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Akun dengan email itu tidak ditemukan.');
            return self::FAILURE;
        }

        $kode = trim((string) $this->ask(
            "Scan kartu untuk {$user->name} ({$user->role}) sekarang, lalu tekan Enter kalau belum otomatis"
        ));

        if ($kode === '') {
            $this->error('Tidak ada kode yang terbaca.');
            return self::FAILURE;
        }

        $dipakai = User::where('card_uid', $kode)->where('id', '!=', $user->id)->first();

        if ($dipakai) {
            $this->error("Kartu ini sudah terdaftar atas nama {$dipakai->name} ({$dipakai->role}).");
            return self::FAILURE;
        }

        $user->card_uid = $kode;
        $user->save();

        $this->info("Berhasil: kartu {$kode} dipasang ke {$user->name} ({$user->role}).");

        return self::SUCCESS;
    }
}