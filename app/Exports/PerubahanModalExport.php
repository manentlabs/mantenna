<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PerubahanModalExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array   $data;
    protected string  $labelBerjalan;
    protected string  $tahunBuku;
    protected ?string $unit;

    // Kolom ekuitas: key => header label
    protected array $cols = [
        'sp_pokok' => 'Sp. Pokok',
        'sp_wajib' => 'Sp. Wajib',
        'shu'      => 'SHU',
        'cadangan' => 'Cadangan',
        'ekuitas'  => 'Ekuitas Lain',
    ];

    // Map kolom ekuitas ke kolom spreadsheet (B–F)
    protected array $colMap = [
        'sp_pokok' => 'B',
        'sp_wajib' => 'C',
        'shu'      => 'D',
        'cadangan' => 'E',
        'ekuitas'  => 'F',
    ];

    public function __construct(array $data, string $labelBerjalan, string $tahunBuku, ?string $unit = null)
    {
        $this->data          = $data;
        $this->labelBerjalan = $labelBerjalan;
        $this->tahunBuku     = $tahunBuku;
        $this->unit          = $unit;
    }

    public function title(): string { return 'Perubahan Modal'; }
    public function styles(Worksheet $sheet): array { return []; }

    public function columnWidths(): array
    {
        return [
            'A' => 36,
            'B' => 18,
            'C' => 18,
            'D' => 18,
            'E' => 18,
            'F' => 18,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet     = $event->sheet->getDelegate();
                $fmt       = '#,##0';
                $judulUnit = $this->unit ? strtoupper($this->unit) : 'GABUNGAN';
                $lastCol   = 'F';

                // ── JUDUL ────────────────────────────────────────────────
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'III. LAPORAN PERUBAHAN EKUITAS');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                $sheet->mergeCells("A2:{$lastCol}2");
                $sheet->setCellValue('A2', $judulUnit . ' — PERIODE ' . strtoupper($this->labelBerjalan));
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                // ── HEADER KOLOM ─────────────────────────────────────────
                $row = 4;
                $sheet->setCellValue("A{$row}", 'Uraian');
                foreach ($this->cols as $key => $label) {
                    $sheet->setCellValue("{$this->colMap[$key]}{$row}", $label);
                }
                $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'borders'   => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                    ],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $row++;

                // ── helper: tulis satu baris nilai ───────────────────────
                $writeRow = function (int $row, string $label, array $values, bool $indent = false) use ($sheet, $fmt, $lastCol) {
                    $sheet->setCellValue("A{$row}", ($indent ? '    ' : '') . $label);
                    foreach ($this->colMap as $key => $col) {
                        $val = $values[$key] ?? 0;
                        $sheet->setCellValue("{$col}{$row}", $val);
                        $sheet->getStyle("{$col}{$row}")->getNumberFormat()->setFormatCode($fmt);
                        $sheet->getStyle("{$col}{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        if ($val < 0) {
                            $sheet->getStyle("{$col}{$row}")->getFont()->getColor()->setRGB('C0392B');
                        }
                    }
                };

                // ── SALDO AWAL ───────────────────────────────────────────
                $writeRow($row, 'Saldo Awal', $this->data['saldoAwal']);
                $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                    'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN]],
                ]);
                $row++;

                // ── SUB HEADER PERUBAHAN ─────────────────────────────────
                $sheet->mergeCells("A{$row}:{$lastCol}{$row}");
                $sheet->setCellValue("A{$row}", 'Perubahan ekuitas di Tahun Buku ' . $this->tahunBuku . ':');
                $sheet->getStyle("A{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                ]);
                $row++;

                // ── BARIS PERUBAHAN ──────────────────────────────────────
                foreach ($this->data['perubahan'] as $item) {
                    $writeRow($row, $item['label'], $item, true);
                    $sheet->getStyle("A{$row}:{$lastCol}{$row}")->getBorders()
                          ->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                    $row++;
                }

                // ── SALDO AKHIR ──────────────────────────────────────────
                $writeRow($row, 'Saldo Akhir', $this->data['saldoAkhir']);
                $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_DOUBLE],
                    ],
                ]);

                // ── wrap text kolom A ─────────────────────────────────────
                $last = $sheet->getHighestRow();
                $sheet->getStyle("A4:A{$last}")->getAlignment()->setWrapText(true);
            },
        ];
    }
}