<?php

namespace App\Exports;

use App\Models\DanaShu;
use App\Models\PersentaseSHU;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DanaShuExport implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(
        private PersentaseSHU $persentase,
        private Collection    $rows,
        private float         $saldoAwal,
        private float         $totalDebet,
        private float         $totalKredit,
        private float         $saldoAkhir,
        private string        $label,
    ) {}

    public function title(): string
    {
        return substr($this->persentase->keterangan, 0, 31); // max 31 chars for sheet name
    }

    public function array(): array
    {
        $data = [];

        // ── Header info ──────────────────────────────────────────────────
        $data[] = ['BUKU KAS ' . strtoupper($this->persentase->keterangan)];
        $data[] = ['Periode: ' . $this->label];
        $data[] = [];

        // ── Column headers ───────────────────────────────────────────────
        $data[] = ['No', 'Tanggal', 'Keterangan', 'Debet', 'Kredit', 'Saldo'];

        // ── Saldo awal ───────────────────────────────────────────────────
        $data[] = ['-', '-', 'Jumlah Bulan Lalu', '-', '-', $this->saldoAwal];

        // ── Rows ─────────────────────────────────────────────────────────
        foreach ($this->rows as $i => $row) {
            $data[] = [
                $i + 1,
                \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y'),
                $row->keterangan,
                $row->debet  > 0 ? $row->debet  : '',
                $row->kredit > 0 ? $row->kredit : '',
                $row->saldo,
            ];
        }

        // ── Total ────────────────────────────────────────────────────────
        $data[] = ['TOTAL', '', '', $this->totalDebet, $this->totalKredit, $this->saldoAkhir];

        return $data;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 14,
            'C' => 40,
            'D' => 18,
            'E' => 18,
            'F' => 20,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = 5 + $this->rows->count() + 1; // header(4) + saldoAwal(1) + rows + total

        // Judul
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');

        // Format angka rupiah untuk kolom D, E, F (mulai baris 5)
        $rupiahFormat = '#,##0';
        $sheet->getStyle("D5:F{$lastRow}")->getNumberFormat()->setFormatCode($rupiahFormat);

        // Saldo awal baris 5 — kolom D & E tetap teks "-"
        $sheet->getStyle('D5:E5')->getNumberFormat()->setFormatCode('@');

        return [
            // Judul
            1 => [
                'font'      => ['bold' => true, 'size' => 13],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            2 => [
                'font'      => ['italic' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // Header kolom
            4 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2C3E50']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            // Saldo awal
            5 => [
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF8FAFB']],
                'font' => ['bold' => true],
            ],
            // Baris total
            $lastRow => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2C3E50']],
            ],
            // Border seluruh tabel
            "A4:F{$lastRow}" => [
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