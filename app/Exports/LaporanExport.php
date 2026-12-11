<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    /**
     * @param Collection $transactions Baris tabel (sudah mengikuti filter metode dan petugas)
     * @param array      $ringkasan    totalSaldo, jumlahSaldo, totalQris, jumlahQris (semua metode pada periode)
     */
    public function __construct(private Collection $transactions, private array $ringkasan = [])
    {
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Pelanggan', 'Detail Buku', 'Metode', 'Petugas', 'Jml Buku', 'Total (Rp)'];
    }

    public function collection(): Collection
    {
        $rows = $this->transactions->values()->map(fn ($t, $i) => [
            $i + 1,
            $t->created_at->format('d/m/Y H:i'),
            $t->user->nama_tampil ?? '-',
            $t->details->map(fn ($d) => $d->qty . 'x ' . ($d->product->judul ?? '-'))->implode('; '),
            $t->payment_method === 'qris' ? 'QRIS' : 'Saldo',
            $t->petugas?->name ?? '-',
            (int) $t->details->sum('qty'),
            (int) $t->total_belanja,
        ]);

        // Baris total tabel
        $rows->push([
            '', '', '', '', 'TOTAL', '',
            (int) $this->transactions->sum(fn ($t) => $t->details->sum('qty')),
            (int) $this->transactions->sum('total_belanja'),
        ]);

        // Ringkasan pemasukan periode (semua metode)
        if ($this->ringkasan) {
            $rows->push(['', '', '', '', '', '', '', '']);
            $rows->push([
                '', '', '',
                'Pemasukan lewat Saldo (' . ($this->ringkasan['jumlahSaldo'] ?? 0) . ' transaksi)',
                '', '', '', (int) ($this->ringkasan['totalSaldo'] ?? 0),
            ]);
            $rows->push([
                '', '', '',
                'Pemasukan lewat QRIS (' . ($this->ringkasan['jumlahQris'] ?? 0) . ' transaksi)',
                '', '', '', (int) ($this->ringkasan['totalQris'] ?? 0),
            ]);
        }

        return $rows;
    }

    public function columnFormats(): array
    {
        return ['H' => '#,##0'];
    }

    public function styles(Worksheet $sheet): array
    {
        $barisTotal = $this->transactions->count() + 2;   // judul kolom + data + baris total

        $gaya = [
            1           => ['font' => ['bold' => true]],
            $barisTotal => ['font' => ['bold' => true]],
        ];

        if ($this->ringkasan) {
            $gaya[$barisTotal + 2] = ['font' => ['bold' => true]];   // pemasukan Saldo
            $gaya[$barisTotal + 3] = ['font' => ['bold' => true]];   // pemasukan QRIS
        }

        return $gaya;
    }
}