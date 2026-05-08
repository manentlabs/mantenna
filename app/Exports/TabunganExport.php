<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TabunganExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected Collection $tabungan;
    protected array      $jenisTabungan;
    protected int        $rowNumber = 0;

    public function __construct($tabungan, array $jenisTabungan)
    {
        $this->tabungan      = collect($tabungan);
        $this->jenisTabungan = $jenisTabungan;
    }

    public function title(): string
    {
        return 'Tabungan Akhir - ' . Carbon::now()->isoFormat('MMMM YYYY');
    }

    public function collection(): Collection
    {
        return $this->tabungan;
    }

    public function headings(): array
    {
        $heads = ['No', 'No Anggota', 'Nama Anggota'];

        foreach ($this->jenisTabungan as $kolom) {
            $label  = ucwords(str_replace(['tabungan_', '_'], ['', ' '], $kolom));
            $heads[] = $label . ' (Rp)';
        }

        $heads[] = 'Total Tabungan (Rp)';

        return [$heads];
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $row = [
            $this->rowNumber,
            $item['no_anggota'] ?? '-',
            $item['nama']       ?? '-',
        ];

        foreach ($this->jenisTabungan as $kolom) {
            $row[] = $item[$kolom] ?? 0;
        }

        $row[] = $item['total_tabungan'] ?? 0;

        return $row;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'size' => 12],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'fill'      => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFF3CD'],
                ],
                'borders'   => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        // A=No, B=No Anggota, C=Nama — sisanya dinamis
        $widths = ['A' => 6, 'B' => 16, 'C' => 28];

        $colIndex = 3; // D = index ke-3 (0-based: A=0)
        foreach ($this->jenisTabungan as $kolom) {
            $widths[$this->indexToColumn($colIndex)] = 22;
            $colIndex++;
        }

        // Kolom Total
        $widths[$this->indexToColumn($colIndex)] = 24;

        return $widths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet         = $event->sheet->getDelegate();
                $highestRow    = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Border semua tabel
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Center kolom A–B
                $sheet->getStyle("A2:B{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom currency: D sampai kolom terakhir (dinamis)
                $startColIndex = 3; // D
                $endColIndex   = 3 + count($this->jenisTabungan); // termasuk kolom Total

                $currencyCols = [];
                for ($i = $startColIndex; $i <= $endColIndex; $i++) {
                    $currencyCols[] = $this->indexToColumn($i);
                }

                foreach ($currencyCols as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // TOTAL ROW
                $totalRow     = $highestRow + 1;
                $lastColLetter = $this->indexToColumn($endColIndex);

                $sheet->setCellValue("C{$totalRow}", 'TOTAL:');

                foreach ($currencyCols as $col) {
                    $sheet->setCellValue("{$col}{$totalRow}", "=SUM({$col}2:{$col}{$highestRow})");
                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                $sheet->getStyle("C{$totalRow}:{$lastColLetter}{$totalRow}")
                    ->getFont()->setBold(true);
                $sheet->getStyle("C{$totalRow}:{$lastColLetter}{$totalRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFF9C4');
                $sheet->getStyle("C{$totalRow}:{$lastColLetter}{$totalRow}")
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle("C{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }

    private function indexToColumn(int $index): string
    {
        $column = '';
        $index++;
        while ($index > 0) {
            $index--;
            $column = chr(65 + ($index % 26)) . $column;
            $index  = intdiv($index, 26);
        }
        return $column;
    }
}