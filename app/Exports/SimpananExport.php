<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SimpananExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected $simpanan;
    protected $rowNumber = 0;

    public function __construct($simpanan)
    {
        $this->simpanan = $simpanan;
    }

    public function title(): string
    {
        return 'Laporan Simpanan';
    }

    public function collection()
    {
        return $this->simpanan;
    }

    public function headings(): array
    {
        return [
            'No',
            'No Anggota',
            'Nama Anggota',
            'Pokok',
            'Wajib',
            'Sukarela',
            'Lainnya',
            'Total Simpanan',
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $item['no_anggota'] ?? '-',
            $item['nama'] ?? '-',
            $item['simpanan_pokok'] ?? 0,
            $item['simpanan_wajib'] ?? 0,
            $item['simpanan_sukarela'] ?? 0,
            $item['simpanan_lainnya'] ?? 0,
            $item['total_simpanan'] ?? 0,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'wrapText'   => true,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9E1F2'], // sama dengan export lain
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 16,
            'C' => 32,
            'D' => 20,
            'E' => 20,
            'F' => 20,
            'G' => 20,
            'H' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();
                $highestCol = $sheet->getHighestColumn();

                /*
                BORDER SEMUA TABEL
                */

                $sheet->getStyle("A1:{$highestCol}{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                FREEZE HEADER
                */

                $sheet->freezePane('A2');

                /*
                AUTO FILTER
                */

                $sheet->setAutoFilter("A1:{$highestCol}1");

                /*
                ALIGNMENT
                */

                $sheet->getStyle("A2:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("C2:C{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                /*
                FORMAT ANGKA
                */

                foreach (['D','E','F','G','H'] as $col) {

                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                /*
                ZEBRA ROW
                */

                for ($row = 2; $row <= $highestRow; $row++) {

                    if ($row % 2 == 0) {

                        $sheet->getStyle("A{$row}:H{$row}")
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setRGB('F2F2F2');
                    }
                }

                /*
                ROW TOTAL
                */

                $totalRow = $highestRow + 1;

                $sheet->setCellValue("C{$totalRow}", 'TOTAL');

                foreach (['D','E','F','G','H'] as $col) {

                    $sheet->setCellValue(
                        "{$col}{$totalRow}",
                        "=SUM({$col}2:{$col}{$highestRow})"
                    );
                }

                $sheet->getStyle("A{$totalRow}:H{$totalRow}")
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle("A{$totalRow}:H{$totalRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('E2EFDA');

                $sheet->getStyle("A{$totalRow}:H{$totalRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("C{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }
}