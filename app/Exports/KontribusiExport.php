<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class KontribusiExport implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(
        private Collection $transaksi,
        private string     $label,
        private string     $namaAnggota,
        private string     $labelPeriode,
    ) {}

    public function title(): string
    {
        return substr($this->label, 0, 31);
    }

    public function array(): array
    {
        $data = [];

        // Info header
        $data[] = [strtoupper($this->label)];
        $data[] = ['Anggota  : ' . $this->namaAnggota];
        $data[] = ['Periode  : ' . $this->labelPeriode];
        $data[] = [];

        // Kolom header
        $data[] = ['No', 'Tanggal', 'No. Transaksi', 'Keterangan', 'Jumlah'];

        // Rows
        foreach ($this->transaksi as $i => $trx) {
            $data[] = [
                $i + 1,
                \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y'),
                $trx->no_transaksi ?? '-',
                $trx->keterangan   ?? '-',
                (float) $trx->jumlah,
            ];
        }

        // Total
        $data[] = ['TOTAL', '', '', '', $this->transaksi->sum('jumlah')];

        return $data;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 14,
            'C' => 18,
            'D' => 45,
            'E' => 20,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = 5 + $this->transaksi->count() + 1;

        // Merge judul
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');

        // Format angka rupiah kolom E
        $sheet->getStyle("E5:E{$lastRow}")
              ->getNumberFormat()
              ->setFormatCode('#,##0');

        return [
            1 => [
                'font'      => ['bold' => true, 'size' => 13],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            2 => ['font' => ['bold' => true]],
            3 => ['font' => ['italic' => true, 'color' => ['argb' => 'FF6B7280']]],

            // Header kolom
            5 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2C3E50']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],

            // Baris total
            $lastRow => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2C3E50']],
            ],

            // Border tabel
            "A5:E{$lastRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['argb' => 'FFD1D5DB'],
                    ],
                ],
            ],
        ];
    }
}