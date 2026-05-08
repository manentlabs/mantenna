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

class RencanaAnggaranExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array $data;
    protected int   $tahun;

    public function __construct(array $data, int $tahun)
    {
        $this->data  = $data;
        $this->tahun = $tahun;
    }

    public function title(): string { return 'Rencana Realisasi'; }
    public function styles(Worksheet $sheet): array { return []; }

    public function columnWidths(): array
    {
        return [
            'A' => 5,  // huruf seksi
            'B' => 5,  // no
            'C' => 32, // keterangan
            'D' => 4,  // Rp
            'E' => 20, // Rencana before
            'F' => 4,  // Rp
            'G' => 20, // Realisasi
            'H' => 4,  // Rp
            'I' => 20, // Rencana next
            'J' => 12, // Persentase
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet   = $event->sheet->getDelegate();
                $rupiah  = '#,##0';
                $persen  = '0.00"%"';
                $d       = $this->data;
                $tR      = $d['tahunRencanaBefore'];
                $tRls    = $d['tahunRealisasi'];
                $tN      = $d['tahunRencanaNext'];

                // ── JUDUL ────────────────────────────────────────────────
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue('A1', 'PENDAPATAN DAN BEBAN OPERASIONAL');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A2:J2');
                $sheet->setCellValue('A2', "Tahun Buku {$tRls}");
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // ── HEADER KOLOM ─────────────────────────────────────────
                $row = 4;
                $headers = [
                    'A' => '', 'B' => 'No', 'C' => 'Keterangan',
                    'D' => '', 'E' => "Rencana\n{$tR}",
                    'F' => '', 'G' => "Realisasi\n{$tRls}",
                    'H' => '', 'I' => "Rencana\n{$tN}",
                    'J' => 'Persentase',
                ];
                foreach ($headers as $col => $val) {
                    $sheet->setCellValue("{$col}{$row}", $val);
                    $sheet->getStyle("{$col}{$row}")->getAlignment()->setWrapText(true);
                }
                $sheet->getRowDimension($row)->setRowHeight(32);
                $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCE8F0']],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
                ]);
                $row++;

                // ── Helper closures ──────────────────────────────────────
                $writeSection = function (int $r, string $letter, string $label) use ($sheet) {
                    $sheet->setCellValue("A{$r}", $letter);
                    $sheet->mergeCells("B{$r}:J{$r}");
                    $sheet->setCellValue("B{$r}", $label);
                    $sheet->getStyle("A{$r}:J{$r}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF2FF']],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                };

                $writeItem = function (int $r, int $no, array $item) use ($sheet, $rupiah, $persen) {
                    $sheet->setCellValue("A{$r}", '');
                    $sheet->setCellValue("B{$r}", $no);
                    $sheet->setCellValue("C{$r}", $item['nama']);
                    $sheet->setCellValue("D{$r}", 'Rp');
                    $sheet->setCellValue("E{$r}", $item['rencanaBefore'] ?: null);
                    $sheet->setCellValue("F{$r}", 'Rp');
                    $sheet->setCellValue("G{$r}", $item['realisasi'] ?: null);
                    $sheet->setCellValue("H{$r}", 'Rp');
                    $sheet->setCellValue("I{$r}", $item['rencanaNext'] ?: null);
                    $sheet->setCellValue("J{$r}", $item['persentase'] / 100);

                    foreach (['E', 'G', 'I'] as $c) {
                        $sheet->getStyle("{$c}{$r}")->getNumberFormat()->setFormatCode($rupiah);
                        $sheet->getStyle("{$c}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    }
                    $sheet->getStyle("J{$r}")->getNumberFormat()->setFormatCode('0.00%');
                    $sheet->getStyle("J{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    foreach (['B', 'D', 'F', 'H'] as $c) {
                        $sheet->getStyle("{$c}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                    $sheet->getStyle("A{$r}:J{$r}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                    // Warna persentase
                    $color = $item['persentase'] < 0 ? 'C0392B' : '16a34a';
                    $sheet->getStyle("J{$r}")->getFont()->getColor()->setRGB($color);
                };

                $writeSubtotal = function (int $r, float $rb, float $rl, float $rn, float $pct, string $rgb) use ($sheet, $rupiah) {
                    $sheet->mergeCells("A{$r}:C{$r}");
                    $sheet->setCellValue("A{$r}", 'Jumlah');
                    $sheet->setCellValue("D{$r}", 'Rp');
                    $sheet->setCellValue("E{$r}", $rb);
                    $sheet->setCellValue("F{$r}", 'Rp');
                    $sheet->setCellValue("G{$r}", $rl);
                    $sheet->setCellValue("H{$r}", 'Rp');
                    $sheet->setCellValue("I{$r}", $rn);
                    $sheet->setCellValue("J{$r}", $pct / 100);

                    foreach (['E', 'G', 'I'] as $c) {
                        $sheet->getStyle("{$c}{$r}")->getNumberFormat()->setFormatCode($rupiah);
                        $sheet->getStyle("{$c}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    }
                    $sheet->getStyle("J{$r}")->getNumberFormat()->setFormatCode('0.00%');
                    $sheet->getStyle("J{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    foreach (['D', 'F', 'H'] as $c) {
                        $sheet->getStyle("{$c}{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }
                    $sheet->getStyle("A{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("A{$r}:J{$r}")->applyFromArray([
                        'font' => ['bold' => true],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $rgb]],
                        'borders' => [
                            'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                            'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                        ],
                    ]);
                };

                // ── A. PENDAPATAN ────────────────────────────────────────
                $writeSection($row, 'A.', 'PENDAPATAN');
                $row++;
                foreach ($d['pendapatan']['items'] as $i => $item) {
                    $writeItem($row, $i + 1, $item);
                    $row++;
                }
                $pctP = $d['pendapatan']['totalRealisasi'] != 0
                    ? round((($d['pendapatan']['totalRencanaNext'] - $d['pendapatan']['totalRealisasi']) / abs($d['pendapatan']['totalRealisasi'])) * 100, 2)
                    : 0;
                $writeSubtotal($row, $d['pendapatan']['totalRencanaBefore'], $d['pendapatan']['totalRealisasi'], $d['pendapatan']['totalRencanaNext'], $pctP, 'F1F5F9');
                $row += 2; // gap

                // ── B. BIAYA ─────────────────────────────────────────────
                $writeSection($row, 'B.', 'BIAYA');
                $row++;
                foreach ($d['beban']['items'] as $i => $item) {
                    $writeItem($row, $i + 1, $item);
                    $row++;
                }
                $pctB = $d['beban']['totalRealisasi'] != 0
                    ? round((($d['beban']['totalRencanaNext'] - $d['beban']['totalRealisasi']) / abs($d['beban']['totalRealisasi'])) * 100, 2)
                    : 0;
                $writeSubtotal($row, $d['beban']['totalRencanaBefore'], $d['beban']['totalRealisasi'], $d['beban']['totalRencanaNext'], $pctB, 'F1F5F9');
                $row += 2; // gap

                // ── C. SHU ───────────────────────────────────────────────
                $sheet->mergeCells("A{$row}:C{$row}");
                $sheet->setCellValue("A{$row}", 'C.  SISA HASIL USAHA (SHU)');
                $sheet->setCellValue("D{$row}", 'Rp');
                $sheet->setCellValue("E{$row}", $d['shuRencanaBefore']);
                $sheet->setCellValue("F{$row}", 'Rp');
                $sheet->setCellValue("G{$row}", $d['shuRealisasi']);
                $sheet->setCellValue("H{$row}", 'Rp');
                $sheet->setCellValue("I{$row}", $d['shuRencanaNext']);
                $sheet->setCellValue("J{$row}", $d['shuPersentase'] / 100);

                foreach (['E', 'G', 'I'] as $c) {
                    $sheet->getStyle("{$c}{$row}")->getNumberFormat()->setFormatCode($rupiah);
                    $sheet->getStyle("{$c}{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }
                $sheet->getStyle("J{$row}")->getNumberFormat()->setFormatCode('0.00%');
                $sheet->getStyle("J{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                foreach (['D', 'F', 'H'] as $c) {
                    $sheet->getStyle("{$c}{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }
                $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF9C3']],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_DOUBLE],
                    ],
                ]);
                $shuColor = $d['shuPersentase'] < 0 ? 'C0392B' : '16a34a';
                $sheet->getStyle("J{$row}")->getFont()->getColor()->setRGB($shuColor);
            },
        ];
    }
}