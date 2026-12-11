<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class DuitkuService
{
    private string $merchantCode;
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->merchantCode = (string) config('duitku.merchant_code');
        $this->apiKey       = (string) config('duitku.api_key');
        $this->baseUrl      = rtrim((string) config('duitku.base_url'), '/');
    }

    public function terkonfigurasi(): bool
    {
        return $this->merchantCode !== '' && $this->apiKey !== '';
    }

    /** Daftar metode pembayaran yang aktif di proyek Duitku. */
    public function daftarMetode(int $nominal = 10000): array
    {
        $datetime = now('Asia/Jakarta')->format('Y-m-d H:i:s');

        $data = $this->kirim('/webapi/api/merchant/paymentmethod/getpaymentmethod', [
            'merchantcode' => $this->merchantCode,
            'amount'       => $nominal,
            'datetime'     => $datetime,
            'signature'    => hash('sha256', $this->merchantCode . $nominal . $datetime . $this->apiKey),
        ]);

        if (($data['responseCode'] ?? null) !== '00') {
            throw new RuntimeException('Duitku menolak: ' . ($data['responseMessage'] ?? 'tidak ada pesan'));
        }

        return $data['paymentFee'] ?? [];
    }

    /**
     * Minta transaksi baru ke Duitku.
     * Untuk QRIS, hasilnya berisi reference, paymentUrl, dan qrString.
     *
     * @param array $items daftar [['name'=>..., 'price'=>..., 'quantity'=>...]]; total harus sama dengan $nominal
     */
    public function buatTransaksi(
        string $orderId,
        int $nominal,
        string $metode,
        string $deskripsi,
        string $email,
        string $nama,
        string $callbackUrl,
        string $returnUrl,
        array $items = [],
        int $expiryMenit = 10
    ): array {
        $params = [
            'merchantCode'    => $this->merchantCode,
            'paymentAmount'   => $nominal,
            'paymentMethod'   => $metode,
            'merchantOrderId' => $orderId,
            'productDetails'  => mb_substr($deskripsi, 0, 255),
            'email'           => $email,
            'customerVaName'  => mb_substr($nama, 0, 20),
            'callbackUrl'     => $callbackUrl,
            'returnUrl'       => $returnUrl,
            'signature'       => md5($this->merchantCode . $orderId . $nominal . $this->apiKey),
            'expiryPeriod'    => $expiryMenit,
        ];

        if ($items) {
            $params['itemDetails'] = $items;
        }

        $data = $this->kirim('/webapi/api/merchant/v2/inquiry', $params);

        if (($data['statusCode'] ?? null) !== '00') {
            throw new RuntimeException('Duitku menolak: ' . ($data['statusMessage'] ?? 'tidak ada pesan'));
        }

        return $data;
    }

    /**
     * Cek status transaksi ke Duitku.
     * statusCode: 00 = berhasil, 01 = menunggu, 02 = gagal / kedaluwarsa.
     */
    public function cekStatus(string $orderId): array
    {
        return $this->kirim('/webapi/api/merchant/transactionStatus', [
            'merchantCode'    => $this->merchantCode,
            'merchantOrderId' => $orderId,
            'signature'       => md5($this->merchantCode . $orderId . $this->apiKey),
        ]);
    }

    /** Verifikasi tanda tangan callback dari Duitku. */
    public function signatureCallbackValid(?string $amount, ?string $orderId, ?string $signature): bool
    {
        if ($amount === null || $orderId === null || $signature === null) {
            return false;
        }

        $hitung = md5($this->merchantCode . $amount . $orderId . $this->apiKey);

        return hash_equals($hitung, $signature);
    }

    public function merchantCode(): string
    {
        return $this->merchantCode;
    }

    /** Kirim permintaan JSON ke Duitku dan kembalikan hasilnya sebagai array. */
    private function kirim(string $path, array $body): array
    {
        $res = Http::acceptJson()->asJson()->timeout(20)->post($this->baseUrl . $path, $body);

        if (! $res->successful()) {
            $pesan = $res->json('Message') ?? $res->json('message') ?? $res->body();

            throw new RuntimeException('Duitku HTTP ' . $res->status() . ': ' . mb_substr((string) $pesan, 0, 200));
        }

        return (array) $res->json();
    }
}