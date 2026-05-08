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

class AlokasISHUExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected array  $data;
    protected string $labelBerjalan;

    public function __construct(array $data, string $labelBerjalan)
    {
        $this->data          = $data;
        $this->labelBerjalan = $labelBerjalan;
    }

    public function title(): string
    {
        return 'Alokasi SHU';
    }

    public function styles(Worksheet $sheet): array
    {
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 32,
            'C' => 14,
            'D' => 5,
            'E' => 22,
            'F' => 5,
            'G' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet  = $event->sheet->getDelegate();
                $rupiah = '#,##0';
                $shu    = $this->data['shu'];

                // ── JUDUL ────────────────────────────────────────────────
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'ALOKASI SISA HASIL USAHA');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A2', 'PERIODE ' . strtoupper($this->labelBerjalan));
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // ── HEADER KOLOM ─────────────────────────────────────────
                $row = 4;
                $sheet->setCellValue("A{$row}", 'NO.');
                $sheet->setCellValue("B{$row}", 'Keterangan');
                $sheet->setCellValue("C{$row}", 'Persentase');
                $sheet->mergeCells("D{$row}:E{$row}");
                $sheet->setCellValue("D{$row}", 'PHU');
                $sheet->mergeCells("F{$row}:G{$row}");
                $sheet->setCellValue("F{$row}", 'Jumlah');

                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCE8F0']],
                    'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
                ]);
                $row++;

                // ── BARIS ITEM ───────────────────────────────────────────
                foreach ($this->data['items'] as $i => $item) {
                    $sheet->setCellValue("A{$row}", $i + 1);
                    $sheet->setCellValue("B{$row}", $item['keterangan']);
                    $sheet->setCellValue("C{$row}", $item['persentase'] / 100);
                    $sheet->setCellValue("D{$row}", 'Rp');
                    $sheet->setCellValue("E{$row}", $shu);
                    $sheet->setCellValue("F{$row}", 'Rp');
                    $sheet->setCellValue("G{$row}", $item['jumlah']);

                    $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('0%');
                    $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode($rupiah);
                    $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($rupiah);

                    $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                    $sheet->getStyle("A{$row}:G{$row}")->getBorders()
                          ->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                    $row++;
                }

                // ── TOTAL AKTIVA ─────────────────────────────────────────
                $sheet->mergeCells("A{$row}:B{$row}");
                $sheet->setCellValue("A{$row}", 'TOTAL  AKTIVA');
                $sheet->setCellValue("C{$row}", $this->data['totalPersentase'] / 100);
                $sheet->setCellValue("D{$row}", 'Rp');
                $sheet->setCellValue("E{$row}", $shu);
                $sheet->setCellValue("F{$row}", 'Rp');
                $sheet->setCellValue("G{$row}", $this->data['totalJumlah']);

                $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('0%');
                $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode($rupiah);
                $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($rupiah);

                $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E8F5E9']],
                    'borders' => [
                        'top'    => ['borderStyle' => Border::BORDER_MEDIUM],
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                        'left'   => ['borderStyle' => Border::BORDER_MEDIUM],
                        'right'  => ['borderStyle' => Border::BORDER_MEDIUM],
                    ],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;

                // ── ALOKASI SHU ANGGOTA ──────────────────────────────────
                if ($this->data['shuAnggota'] > 0 && count($this->data['alokasiJasa']) > 0) {
                    $row++; // gap

                    $sheet->mergeCells("A{$row}:G{$row}");
                    $sheet->setCellValue("A{$row}", 'Alokasi SHU Anggota');
                    $row++;

                    foreach ($this->data['alokasiJasa'] as $item) {
                        $sheet->setCellValue("A{$row}", '');
                        $sheet->setCellValue("B{$row}", '    ' . $item['keterangan']);
                        $sheet->setCellValue("C{$row}", $item['persentase'] / 100);
                        $sheet->setCellValue("D{$row}", 'Rp');
                        $sheet->setCellValue("E{$row}", $this->data['shuAnggota']);
                        $sheet->setCellValue("F{$row}", 'Rp');
                        $sheet->setCellValue("G{$row}", $item['jumlah']);

                        $sheet->getStyle("C{$row}")->getNumberFormat()->setFormatCode('0%');
                        $sheet->getStyle("E{$row}")->getNumberFormat()->setFormatCode($rupiah);
                        $sheet->getStyle("G{$row}")->getNumberFormat()->setFormatCode($rupiah);

                        $sheet->getStyle("C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("D{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $sheet->getStyle("F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                        $sheet->getStyle("G{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                        $row++;
                    }
                }
            },
        ];
    }
}