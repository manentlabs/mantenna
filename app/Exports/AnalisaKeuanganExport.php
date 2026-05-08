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

class AnalisaKeuanganExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array   $data;
    protected string  $labelBerjalan;
    protected string  $tahunBuku;
    protected ?string $unit;

    public function __construct(array $data, string $labelBerjalan, string $tahunBuku, ?string $unit = null)
    {
        $this->data          = $data;
        $this->labelBerjalan = $labelBerjalan;
        $this->tahunBuku     = $tahunBuku;
        $this->unit          = $unit;
    }

    public function title(): string { return 'Analisa Keuangan'; }
    public function styles(Worksheet $sheet): array { return []; }

    public function columnWidths(): array
    {
        return [
            'A' => 32,  // Rasio / Label
            'B' => 38,  // Rumus / Nilai Posisi
            'C' => 14,  // Nilai
            'D' => 18,  // Status
            'E' => 16,  // Acuan
        ];
    }

    private function statusColor(string $status): string
    {
        return match ($status) {
            'Sangat Baik' => '198754',
            'Baik'        => '0d6efd',
            'Efisien'     => '0d6efd',
            'Cukup'       => 'fd7e14',
            'Perlu Perhatian' => 'dc3545',
            'Merugi'      => 'dc3545',
            default       => '6c757d',
        };
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet     = $event->sheet->getDelegate();
                $judulUnit = $this->unit ? strtoupper($this->unit) : 'GABUNGAN';

                // ── JUDUL ────────────────────────────────────────────────
                $sheet->mergeCells('A1:E1');
                $sheet->setCellValue('A1', 'ANALISA KINERJA KEUANGAN');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                ]);

                $sheet->mergeCells('A2:E2');
                $sheet->setCellValue('A2', $judulUnit . ' — PERIODE ' . strtoupper($this->labelBerjalan));
                $sheet->getStyle('A2')->getFont()->setSize(10);

                $row = 4;

                // ── RINGKASAN POSISI KEUANGAN ─────────────────────────────
                $sheet->mergeCells("A{$row}:E{$row}");
                $sheet->setCellValue("A{$row}", 'RINGKASAN POSISI KEUANGAN');
                $sheet->getStyle("A{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
                $row++;

                foreach ($this->data['posisi'] as $pos) {
                    $sheet->setCellValue("A{$row}", $pos['label']);
                    $sheet->setCellValue("B{$row}", $pos['nilai']);
                    $sheet->getStyle("A{$row}:E{$row}")->getBorders()
                          ->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                    $sheet->getStyle("B{$row}")->applyFromArray([
                        'font'      => ['bold' => true],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                    ]);
                    // Warna SHU
                    if (isset($pos['shu'])) {
                        $rgb = $pos['shu'] >= 0 ? '198754' : 'dc3545';
                        $sheet->getStyle("B{$row}")->getFont()->getColor()->setRGB($rgb);
                    }
                    $row++;
                }
                $row++; // gap

                // ── RASIO KEUANGAN ────────────────────────────────────────
                foreach ($this->data['rasio'] as $kelompok) {

                    // Header kelompok
                    $sheet->mergeCells("A{$row}:E{$row}");
                    $sheet->setCellValue("A{$row}", strtoupper($kelompok['kelompok']));
                    $sheet->getStyle("A{$row}")->applyFromArray([
                        'font' => ['bold' => true, 'size' => 11],
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DDDDDD']],
                        'borders' => [
                            'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                            'bottom' => ['borderStyle' => Border::BORDER_THIN],
                        ],
                    ]);
                    $row++;

                    // Deskripsi
                    $sheet->mergeCells("A{$row}:E{$row}");
                    $sheet->setCellValue("A{$row}", $kelompok['deskripsi']);
                    $sheet->getStyle("A{$row}")->applyFromArray([
                        'font'      => ['italic' => true, 'size' => 9],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT],
                    ]);
                    $sheet->getStyle("A{$row}")->getFont()->getColor()->setRGB('555555');
                    $row++;

                    // Header kolom tabel
                    $sheet->setCellValue("A{$row}", 'Rasio');
                    $sheet->setCellValue("B{$row}", 'Rumus');
                    $sheet->setCellValue("C{$row}", 'Nilai');
                    $sheet->setCellValue("D{$row}", 'Status');
                    $sheet->setCellValue("E{$row}", 'Acuan');
                    $sheet->getStyle("A{$row}:E{$row}")->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 10],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEEEEE']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                        'borders'   => ['bottom' => ['borderStyle' => Border::BORDER_THIN]],
                    ]);
                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $row++;

                    // Baris item rasio
                    foreach ($kelompok['items'] as $item) {
                        $sheet->setCellValue("A{$row}", $item['nama']);
                        $sheet->setCellValue("B{$row}", $item['rumus']);
                        $sheet->setCellValue("C{$row}", $item['nilai'] !== null ? $item['format'] : '-');
                        $sheet->setCellValue("D{$row}", $item['nilai'] !== null ? $item['status'] : '-');
                        $sheet->setCellValue("E{$row}", $item['acuan']);

                        $sheet->getStyle("A{$row}")->getFont()->setBold(true);
                        $sheet->getStyle("B{$row}")->getFont()->getColor()->setRGB('666666');
                        $sheet->getStyle("B{$row}")->getFont()->setSize(9);
                        $sheet->getStyle("C{$row}")->applyFromArray([
                            'font'      => ['bold' => true],
                            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                        ]);
                        $sheet->getStyle("D{$row}:E{$row}")->getAlignment()
                              ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("E{$row}")->getFont()->setSize(9);
                        $sheet->getStyle("E{$row}")->getFont()->getColor()->setRGB('666666');

                        // Warna status
                        if ($item['nilai'] !== null) {
                            $rgb = $this->statusColor($item['status']);
                            $sheet->getStyle("D{$row}")->getFont()->getColor()->setRGB($rgb);
                            $sheet->getStyle("D{$row}")->getFont()->setBold(true);
                        }

                        $sheet->getStyle("A{$row}:E{$row}")->getBorders()
                              ->getBottom()->setBorderStyle(Border::BORDER_HAIR);
                        $row++;
                    }
                    $row++; // gap antar kelompok
                }

                // ── Wrap text ─────────────────────────────────────────────
                $last = $sheet->getHighestRow();
                $sheet->getStyle("B4:B{$last}")->getAlignment()->setWrapText(true);
            },
        ];
    }
}