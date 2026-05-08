<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithMapping, WithStyles,
    WithColumnWidths, WithTitle, WithEvents
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Carbon\Carbon;

class SimpananAwalExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected $simpanan;
    protected $jenisSimpanan;
    protected $rowNumber = 0;

    public function __construct($simpanan, $jenisSimpanan = [])
    {
        $this->simpanan = $simpanan;
        $this->jenisSimpanan = array_values($jenisSimpanan);
    }

    public function title(): string
    {
        $bulanLalu = Carbon::now()->subMonth()->isoFormat('MMMM YYYY');
        return "Simpanan Awal $bulanLalu";
    }

    public function collection()
    {
        return $this->simpanan;
    }

    public function headings(): array
    {
        $heads = ['No', 'No Anggota', 'Nama Anggota'];

        foreach ($this->jenisSimpanan as $kolom) {
            $label = ucwords(str_replace(['simpanan_', '_'], ['', ' '], $kolom));
            $heads[] = $label;
        }

        $heads[] = 'Total Simpanan';

        return $heads;
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $row = [
            $this->rowNumber,
            $item['no_anggota'] ?? '-',
            $item['nama'] ?? '-',
        ];

        foreach ($this->jenisSimpanan as $kolom) {
            $row[] = $item[$kolom] ?? 0;
        }

        $row[] = $item['total_simpanan'] ?? 0;

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9E1F2'],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        $widths = [
            'A' => 6,
            'B' => 16,
            'C' => 32,
        ];

        $startIndex = 3;

        foreach ($this->jenisSimpanan as $i => $kolom) {
            $letter = $this->columnLetter($startIndex + $i);
            $widths[$letter] = 20;
        }

        $totalLetter = $this->columnLetter($startIndex + count($this->jenisSimpanan));
        $widths[$totalLetter] = 22;

        return $widths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                /*
                |---------------------------------------
                | Freeze header
                |---------------------------------------
                */
                $sheet->freezePane('A2');

                /*
                |---------------------------------------
                | Auto filter
                |---------------------------------------
                */
                $sheet->setAutoFilter("A1:{$highestColumn}1");

                /*
                |---------------------------------------
                | Border semua tabel
                |---------------------------------------
                */
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                |---------------------------------------
                | Align kolom No
                |---------------------------------------
                */
                $sheet->getStyle("A2:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                /*
                |---------------------------------------
                | Align nama kiri
                |---------------------------------------
                */
                $sheet->getStyle("C2:C{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                /*
                |---------------------------------------
                | Format currency
                |---------------------------------------
                */
                $startIndex = 3;
                $jumlah = count($this->jenisSimpanan);
                $endIndex = $startIndex + $jumlah;

                $currencyCols = [];

                for ($i = $startIndex; $i <= $endIndex; $i++) {
                    $currencyCols[] = $this->columnLetter($i);
                }

                foreach ($currencyCols as $col) {

                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                /*
                |---------------------------------------
                | Row total
                |---------------------------------------
                */
                $totalRow = $highestRow + 1;

                $sheet->setCellValue("C{$totalRow}", 'TOTAL');

                foreach ($currencyCols as $col) {

                    $sheet->setCellValue(
                        "{$col}{$totalRow}",
                        "=SUM({$col}2:{$col}{$highestRow})"
                    );
                }

                $totalEnd = end($currencyCols);

                $sheet->getStyle("C{$totalRow}:{$totalEnd}{$totalRow}")
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle("C{$totalRow}:{$totalEnd}{$totalRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('E2EFDA');

                $sheet->getStyle("C{$totalRow}:{$totalEnd}{$totalRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("C{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }

    private function columnLetter(int $index): string
    {
        $letter = '';
        $index++;

        while ($index > 0) {
            $index--;
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = (int) ($index / 26);
        }

        return $letter;
    }
}