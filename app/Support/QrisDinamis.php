<?php

namespace App\Support;

use InvalidArgumentException;

class QrisDinamis
{
    /**
     * Ubah teks QRIS statis menjadi QRIS dinamis dengan nominal tertentu.
     */
    public static function buat(string $statis, int $nominal): string
    {
        $statis = trim($statis);

        if ($nominal < 1) {
            throw new InvalidArgumentException('Nominal harus lebih dari 0.');
        }
        if (! str_starts_with($statis, '000201')) {
            throw new InvalidArgumentException('Teks QRIS tidak valid: harus diawali 000201.');
        }
        if (! self::crcValid($statis)) {
            throw new InvalidArgumentException('CRC teks QRIS tidak cocok. Salin ulang teksnya dengan utuh.');
        }

        $hasil = [];
        $ada01 = false;

        foreach (self::parse($statis) as $item) {
            if ($item['tag'] === '54' || $item['tag'] === '63') {
                continue;                       // buang nominal lama (kalau ada) dan CRC lama
            }
            if ($item['tag'] === '01') {
                $item['value'] = '12';          // 11 = statis, 12 = dinamis
                $ada01 = true;
            }
            $hasil[] = $item;
        }

        if (! $ada01) {
            throw new InvalidArgumentException('Tag 01 tidak ditemukan pada teks QRIS.');
        }

        // Sisipkan nominal (tag 54) pada posisi berurutan: sebelum tag pertama yang lebih besar dari 54
        $posisi = count($hasil);
        foreach ($hasil as $i => $item) {
            if ((int) $item['tag'] > 54) {
                $posisi = $i;
                break;
            }
        }
        array_splice($hasil, $posisi, 0, [['tag' => '54', 'value' => (string) $nominal]]);

        $isi = self::rakit($hasil) . '6304';

        return $isi . self::crc16($isi);
    }

    public static function crcValid(string $qris): bool
    {
        if (strlen($qris) < 8) {
            return false;
        }

        return strtoupper(substr($qris, -4)) === self::crc16(substr($qris, 0, -4));
    }

    private static function parse(string $teks): array
    {
        $hasil = [];
        $pos   = 0;
        $total = strlen($teks);

        while ($pos < $total) {
            if ($pos + 4 > $total) {
                throw new InvalidArgumentException('Struktur teks QRIS tidak valid.');
            }

            $tag        = substr($teks, $pos, 2);
            $panjangStr = substr($teks, $pos + 2, 2);

            if (! ctype_digit($tag) || ! ctype_digit($panjangStr)) {
                throw new InvalidArgumentException('Struktur teks QRIS tidak valid.');
            }

            $panjang = (int) $panjangStr;
            $nilai   = substr($teks, $pos + 4, $panjang);

            if (strlen($nilai) !== $panjang) {
                throw new InvalidArgumentException('Teks QRIS terpotong atau rusak.');
            }

            $hasil[] = ['tag' => $tag, 'value' => $nilai];
            $pos += 4 + $panjang;
        }

        return $hasil;
    }

    private static function rakit(array $items): string
    {
        $out = '';

        foreach ($items as $item) {
            $out .= $item['tag'] . str_pad((string) strlen($item['value']), 2, '0', STR_PAD_LEFT) . $item['value'];
        }

        return $out;
    }

    // CRC-16/CCITT-FALSE (polinomial 0x1021, awal 0xFFFF)
    private static function crc16(string $data): string
    {
        $crc = 0xFFFF;

        for ($i = 0, $n = strlen($data); $i < $n; $i++) {
            $crc ^= ord($data[$i]) << 8;

            for ($j = 0; $j < 8; $j++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) : ($crc << 1);
                $crc &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}