<?php

return [
    // Dibaca dari .env. Di dalam env() isi NAMA variabel, bukan nilainya.
    'merchant_code' => env('DUITKU_MERCHANT_CODE'),
    'api_key'       => env('DUITKU_API_KEY'),

    // sandbox = uji coba (uang percobaan), production = uang sungguhan
    'env'           => env('DUITKU_ENV', 'sandbox'),

    // Kode metode QRIS: SP (ShopeePay), NQ (Nobu). Cek dengan: php artisan duitku:metode
    'qris_method'    => env('DUITKU_QRIS_METHOD', 'SP'),

    // Masa berlaku QR (menit). ShopeePay maks 60, Nobu maks 1440.
    'expiry_minutes' => (int) env('DUITKU_EXPIRY', 10),

    // Alamat callback. Kosongkan untuk memakai alamat otomatis dari route.
    // Saat uji dengan ngrok, isi: https://xxxx.ngrok-free.app/duitku/callback
    'callback_url'   => env('DUITKU_CALLBACK_URL'),

    'base_url' => env('DUITKU_ENV', 'sandbox') === 'production'
        ? 'https://passport.duitku.com'
        : 'https://sandbox.duitku.com',
];