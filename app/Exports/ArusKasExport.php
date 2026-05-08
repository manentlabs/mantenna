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

class ArusKasExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array   $data;
    protected string  $labelBerjalan;
    protected ?string $unit;

    public function __construct(array $data, string $labelBerjalan, ?string $unit = null)
    {
        $this->data          = $data;
        $this->labelBerjalan = $labelBerjalan;
        $this->unit          = $unit;
    }

    public function title(): string { return 'Arus Kas'; }
    public function styles(Worksheet $sheet): array { return []; }

    public function columnWidths(): array
    {
        return [
            'A' => 52,
            'B' => 6,
            'C' => 22,
            'D' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet  = $event->sheet->getDelegate();
                $fmt    = '#,##0';   // tanpa desimal, sesuai gambar
                $judulUnit = $this->unit ? strtoupper($this->unit) : 'GABUNGAN';

                // ── helper: baris header seksi ────────────────────────────
                $sectionRow = function (int $row, string $label) use ($sheet) {
                    $sheet->mergeCells("A{$row}:D{$row}");
                    $sheet->setCellValue("A{$row}", $label);
                    $sheet->getStyle("A{$row}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F2F2F2']],
                        'borders' => [
                            'bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '888888']],
                        ],
                    ]);
                };

                // ── helper: baris item biasa ──────────────────────────────
                $itemRow = function (int $row, string $nama, float $nilai) use ($sheet, $fmt) {
                    $sheet->setCellValue("A{$row}", '    ' . $nama);
                    $sheet->setCellValue("B{$row}", 'Rp');
                    $sheet->setCellValue("C{$row}", $nilai);
                    $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode($fmt);
                    $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("A{$row}:D{$row}")->getBorders()
                          ->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                    if ($nilai < 0) {
                        $sheet->getStyle("C{$row}")->getFont()->getColor()->setRGB('C0392B');
                    }
                };

                // ── helper: baris total per seksi ─────────────────────────
                $totalRow = function (int $row, string $label, float $nilai) use ($sheet, $fmt) {
                    $sheet->setCellValue("A{$row}", $label);
                    $sheet->setCellValue("D{$row}", $nilai);
                    $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                    $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                        'font' => ['bold' => true],
                        'borders' => [
                            'top'    => ['borderStyle' => Border::BORDER_THIN],
                            'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                        ],
                    ]);
                    if ($nilai < 0) {
                        $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                    }
                };

                // ================================================================
                // HEADER JUDUL
                // ================================================================
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'IV. LAPORAN ARUS KAS');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                $sheet->mergeCells('A2:D2');
                $sheet->setCellValue('A2', $judulUnit . ' — PERIODE ' . strtoupper($this->labelBerjalan));
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 10],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                // ── baris kosong pemisah ──
                $row = 4;

                // ── header kolom tabel ──
                $sheet->setCellValue("A{$row}", 'Uraian');
                $sheet->setCellValue("B{$row}", '');
                $sheet->setCellValue("C{$row}", 'Jumlah');
                $sheet->setCellValue("D{$row}", 'Total');
                $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'borders'   => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $row++;

                // ================================================================
                // A. AKTIVITAS OPERASI
                // ================================================================
                $sectionRow($row, 'Arus Kas dari Aktivitas Operasi');
                $row++;

                foreach ($this->data['penyesuaian'] as $item) {
                    $itemRow($row, $item['nama'], $item['nilai']);
                    $row++;
                }

                $itemRow($row, 'Sisa Hasil Usaha Periode Berjalan', $this->data['shu']);
                $row++;

                $totalRow($row, 'Jumlah Arus Kas Operasi', $this->data['totalOperasi']);
                $row++;
                $row++; // gap

                // ================================================================
                // B. AKTIVITAS INVESTASI
                // ================================================================
                if (count($this->data['investasi']) > 0) {
                    $sectionRow($row, 'Arus Kas dari Aktivitas Investasi');
                    $row++;

                    foreach ($this->data['investasi'] as $item) {
                        $itemRow($row, $item['nama'], $item['nilai']);
                        $row++;
                    }

                    $totalRow($row, 'Jumlah Arus Kas Investasi', $this->data['totalInvestasi']);
                    $row++;
                    $row++; // gap
                }

                // ================================================================
                // C. AKTIVITAS PENDANAAN
                // ================================================================
                if (count($this->data['pendanaan']) > 0) {
                    $sectionRow($row, 'Arus Kas dari Aktivitas Pendanaan');
                    $row++;

                    foreach ($this->data['pendanaan'] as $item) {
                        $itemRow($row, $item['nama'], $item['nilai']);
                        $row++;
                    }

                    $totalRow($row, 'Jumlah Arus Kas Pendanaan', $this->data['totalPendanaan']);
                    $row++;
                    $row++; // gap
                }

                // ================================================================
                // KENAIKAN (PENURUNAN) KAS BERSIH
                // ================================================================
                $kenaikan = $this->data['totalOperasi'] + $this->data['totalInvestasi'] + $this->data['totalPendanaan'];
                $sheet->setCellValue("A{$row}", 'KENAIKAN (PENURUNAN) KAS BERSIH');
                $sheet->setCellValue("D{$row}", $kenaikan);
                $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                    'font'    => ['bold' => true],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM]],
                ]);
                if ($kenaikan < 0) {
                    $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                }
                $row++;

                // ================================================================
                // SALDO KAS AWAL
                // ================================================================
                $sheet->setCellValue("A{$row}", 'Saldo Kas Awal Periode');
                $sheet->setCellValue("B{$row}", 'Rp');
                $sheet->setCellValue("D{$row}", $this->data['kasAwal']);
                $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("A{$row}:D{$row}")->getBorders()
                      ->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                $row++;

                // ================================================================
                // SALDO KAS AKHIR
                // ================================================================
                $sheet->setCellValue("A{$row}", 'SALDO KAS AKHIR PERIODE');
                $sheet->setCellValue("D{$row}", $this->data['kasAkhir']);
                $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                ]);
                $sheet->getStyle("D{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOUBLE);
                if ($this->data['kasAkhir'] < 0) {
                    $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                }

                // ── kolom B center untuk semua baris ─────────────────────
                $last = $sheet->getHighestRow();
                $sheet->getStyle("B4:B{$last}")
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // ── wrap text kolom A ─────────────────────────────────────
                $sheet->getStyle("A4:A{$last}")
                      ->getAlignment()->setWrapText(true);
            },
        ];
    }
}