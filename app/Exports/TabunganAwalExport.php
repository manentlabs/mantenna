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

class TabunganAwalExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected $tabungan;
    protected $jenisTabungan;
    protected $rowNumber = 0;

    public function __construct($tabungan, array $jenisTabungan = [])
    {
        $this->tabungan      = $tabungan;

        // Fallback: ambil dari key item pertama jika tidak di-inject
        if (empty($jenisTabungan) && $tabungan->isNotEmpty()) {
            $jenisTabungan = array_filter(
                array_keys($tabungan->first()->toArray()),
                fn($k) => str_starts_with($k, 'tabungan_')
            );
        }

        $this->jenisTabungan = array_values($jenisTabungan);
    }

    public function title(): string
    {
        return 'Tabungan Awal - ' . Carbon::now()->isoFormat('MMMM YYYY');
    }

    public function collection()
    {
        return $this->tabungan;
    }

    public function headings(): array
    {
        $fixed = ['No', 'No Anggota', 'Nama Anggota'];

        $dynamic = array_map(
            fn($kolom) => ucwords(str_replace('_', ' ', $kolom)) . ' (Rp)',
            $this->jenisTabungan
        );

        return array_merge($fixed, $dynamic, ['Total Tabungan (Rp)']);
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $fixed = [
            $this->rowNumber,
            $item['no_anggota'] ?? '-',
            $item['nama']       ?? '-',
        ];

        $dynamic = array_map(
            fn($kolom) => $item[$kolom] ?? 0,
            $this->jenisTabungan
        );

        return array_merge($fixed, $dynamic, [$item['total_tabungan'] ?? 0]);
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
                'fill'    => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFF3CD'],
                ],
                'borders' => [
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
        // Kolom tetap: A, B, C
        $widths = ['A' => 6, 'B' => 16, 'C' => 28];

        // Kolom dinamis tabungan_ mulai dari D
        $startIndex = 3; // D = index ke-3 (A=0, B=1, C=2)
        foreach ($this->jenisTabungan as $i => $kolom) {
            $col           = $this->indexToColumn($startIndex + $i);
            $widths[$col]  = 24;
        }

        // Kolom Total (setelah semua kolom dinamis)
        $totalCol          = $this->indexToColumn($startIndex + count($this->jenisTabungan));
        $widths[$totalCol] = 24;

        return $widths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet         = $event->sheet->getDelegate();
                $highestRow    = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Semua border
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Center kolom No
                $sheet->getStyle("A2:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom currency: D dst sampai kolom Total
                $startIndex   = 3; // D
                $jumlahDinamis = count($this->jenisTabungan);
                $currencyCols  = [];

                for ($i = 0; $i <= $jumlahDinamis; $i++) {
                    $currencyCols[] = $this->indexToColumn($startIndex + $i);
                }

                foreach ($currencyCols as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // TOTAL ROW
                $totalRow     = $highestRow + 1;
                $lastCol      = $this->indexToColumn($startIndex + $jumlahDinamis);

                $sheet->setCellValue("C{$totalRow}", 'TOTAL:');

                foreach ($currencyCols as $col) {
                    $sheet->setCellValue(
                        "{$col}{$totalRow}",
                        "=SUM({$col}2:{$col}{$highestRow})"
                    );

                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getNumberFormat()
                        ->setFormatCode('#,##0');

                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getAlignment()
                        ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Styling total row
                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getFont()->setBold(true);

                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FFF9C4');

                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $sheet->getStyle("C{$totalRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }

    /**
     * Convert zero-based index ke nama kolom Excel (0=A, 1=B, 25=Z, 26=AA, dst)
     */
    private function indexToColumn(int $index): string
    {
        $col = '';
        $index++;
        while ($index > 0) {
            $index--;
            $col    = chr(65 + ($index % 26)) . $col;
            $index  = intdiv($index, 26);
        }
        return $col;
    }
}