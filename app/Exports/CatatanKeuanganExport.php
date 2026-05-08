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

class CatatanKeuanganExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array   $catatan;
    protected string  $labelBerjalan;
    protected string  $tahunBuku;
    protected ?string $unit;

    public function __construct(array $catatan, string $labelBerjalan, string $tahunBuku, ?string $unit = null)
    {
        $this->catatan       = $catatan;
        $this->labelBerjalan = $labelBerjalan;
        $this->tahunBuku     = $tahunBuku;
        $this->unit          = $unit;
    }

    public function title(): string { return 'Catatan Keuangan'; }
    public function styles(Worksheet $sheet): array { return []; }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 52,  // Uraian
            'C' => 6,   // Rp
            'D' => 24,  // Jumlah
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet     = $event->sheet->getDelegate();
                $fmt       = '#,##0';
                $judulUnit = $this->unit ? strtoupper($this->unit) : 'GABUNGAN';

                // ── JUDUL ────────────────────────────────────────────────
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'CATATAN ATAS LAPORAN KEUANGAN');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                $sheet->mergeCells('A2:D2');
                $sheet->setCellValue('A2', $judulUnit . ' — TAHUN BUKU ' . $this->tahunBuku);
                $sheet->getStyle('A2')->getFont()->setSize(10);

                // ── HEADER KOLOM ─────────────────────────────────────────
                $row = 4;
                $sheet->setCellValue("A{$row}", 'No');
                $sheet->setCellValue("B{$row}", 'Uraian');
                $sheet->setCellValue("C{$row}", '');
                $sheet->setCellValue("D{$row}", 'Jumlah');
                $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']],
                    'borders'   => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                    ],
                ]);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;

                // ── ISI CATATAN ──────────────────────────────────────────
                foreach ($this->catatan as $cat) {

                    // Baris judul per nomor
                    $sheet->setCellValue("A{$row}", $cat['nomor']);
                    $sheet->setCellValue("B{$row}", $cat['judul']);
                    $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                        'font'    => ['bold' => true],
                        'borders' => ['top' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                    $row++;

                    foreach ($cat['blok'] as $blok) {

                        // Saldo Awal
                        $sheet->setCellValue("B{$row}", '    ' . $blok['labelSaldoAwal']);
                        $sheet->setCellValue("C{$row}", 'Rp');
                        $sheet->setCellValue("D{$row}", $blok['saldoAwal']);
                        $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("A{$row}:D{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                        $row++;

                        // Penambahan
                        $sheet->setCellValue("B{$row}", '    ' . $blok['labelPenambahan']);
                        $sheet->setCellValue("C{$row}", 'Rp');
                        if ($blok['penambahan'] == 0) {
                            $sheet->setCellValue("D{$row}", '-');
                        } else {
                            $sheet->setCellValue("D{$row}", $blok['penambahan']);
                            $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                            if ($blok['penambahan'] < 0) {
                                $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                            }
                        }
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("A{$row}:D{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                        $row++;

                        // Jumlah
                        $sheet->setCellValue("B{$row}", '    Jumlah');
                        $sheet->setCellValue("C{$row}", 'Rp');
                        $sheet->setCellValue("D{$row}", $blok['jumlah']);
                        $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                            'font'    => ['bold' => true],
                            'borders' => [
                                'top'    => ['borderStyle' => Border::BORDER_THIN],
                                'bottom' => ['borderStyle' => Border::BORDER_THIN],
                            ],
                        ]);
                        $row++;

                        // Pengurangan
                        $sheet->setCellValue("B{$row}", '    ' . $blok['labelPengurangan']);
                        $sheet->setCellValue("C{$row}", 'Rp');
                        if ($blok['pengurangan'] == 0) {
                            $sheet->setCellValue("D{$row}", '-');
                        } else {
                            $sheet->setCellValue("D{$row}", $blok['pengurangan']);
                            $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode($fmt);
                            if ($blok['pengurangan'] < 0) {
                                $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                            }
                        }
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("A{$row}:D{$row}")->getBorders()->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                        $row++;

                        // Saldo Akhir
                        $sheet->setCellValue("B{$row}", '    ' . $blok['labelSaldoAkhir']);
                        $sheet->setCellValue("C{$row}", 'Rp');
                        $nilaiAkhir = $blok['saldoAkhir'];
                        $sheet->setCellValue("D{$row}", $nilaiAkhir);
                        $sheet->getStyle("D{$row}")->getNumberFormat()->setFormatCode(
                            $nilaiAkhir < 0 ? '(#,##0)' : $fmt
                        );
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                            'font'    => ['bold' => true],
                            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_DOUBLE]],
                        ]);
                        if ($nilaiAkhir < 0) {
                            $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB('C0392B');
                        }
                        $row++;

                        // Gap antar blok
                        $row++;
                    }
                }

                // ── Kolom C center ────────────────────────────────────────
                $last = $sheet->getHighestRow();
                $sheet->getStyle("C4:C{$last}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B4:B{$last}")->getAlignment()->setWrapText(true);
            },
        ];
    }
}