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

class PiutangAwalExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected $piutang;
    protected $kolomPiutang;
    protected $labelKolom;
    protected $rowNumber = 0;

    public function __construct($piutang, array $kolomPiutang = [], array $labelKolom = [])
    {
        $this->piutang      = $piutang;
        $this->kolomPiutang = $kolomPiutang;
        $this->labelKolom   = $labelKolom;
    }

    public function title(): string
    {
        return 'Piutang Awal - ' . Carbon::now()->isoFormat('MMMM YYYY');
    }

    public function collection()
    {
        return $this->piutang;
    }

    public function headings(): array
    {
        $fixed = ['No', 'No Anggota', 'Nama Anggota'];

        $dynamic = array_map(
            fn($kolom) => ($this->labelKolom[$kolom] ?? ucwords(str_replace('_', ' ', $kolom))) . ' (Rp)',
            $this->kolomPiutang
        );

        return array_merge($fixed, $dynamic, ['Total Piutang (Rp)']);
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
            $this->kolomPiutang
        );

        return array_merge($fixed, $dynamic, [$item['total_piutang'] ?? 0]);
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
                    'startColor' => ['rgb' => 'FCE4EC'],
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
        $widths = ['A' => 6, 'B' => 16, 'C' => 30];

        $startIndex = 3; // D
        foreach ($this->kolomPiutang as $i => $kolom) {
            $widths[$this->indexToColumn($startIndex + $i)] = 26;
        }

        // Kolom Total
        $widths[$this->indexToColumn($startIndex + count($this->kolomPiutang))] = 26;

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

                // Center kolom nomor urut
                $sheet->getStyle("A2:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom currency dinamis: D dst sampai kolom Total
                $startIndex    = 3; // D
                $jumlahDinamis = count($this->kolomPiutang);
                $currencyCols  = [];

                for ($i = 0; $i <= $jumlahDinamis; $i++) {
                    $currencyCols[] = $this->indexToColumn($startIndex + $i);
                }

                foreach ($currencyCols as $col) {
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Row total
                $totalRow = $highestRow + 1;
                $lastCol  = $this->indexToColumn($startIndex + $jumlahDinamis);

                $sheet->setCellValue("C{$totalRow}", 'TOTAL:');

                foreach ($currencyCols as $col) {
                    $sheet->setCellValue(
                        "{$col}{$totalRow}",
                        "=SUM({$col}2:{$col}{$highestRow})"
                    );
                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("{$col}{$totalRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Styling total row
                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getFont()->setBold(true);
                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8BBD9');
                $sheet->getStyle("C{$totalRow}:{$lastCol}{$totalRow}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle("C{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            },
        ];
    }

    /**
     * Convert zero-based index ke nama kolom Excel (0=A, 1=B, 26=AA, dst)
     */
    private function indexToColumn(int $index): string
    {
        $col = '';
        $index++;
        while ($index > 0) {
            $index--;
            $col   = chr(65 + ($index % 26)) . $col;
            $index = intdiv($index, 26);
        }
        return $col;
    }
}