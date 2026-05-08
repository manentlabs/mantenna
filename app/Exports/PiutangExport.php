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

class PiutangExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $piutang;
    protected array $jenisPiutang;
    protected int $rowNumber = 0;

    public function __construct($piutang, array $jenisPiutang = [])
    {
        $this->piutang      = $piutang;
        $this->jenisPiutang = $jenisPiutang;
    }

    public function title(): string
    {
        return 'Piutang - ' . Carbon::now()->isoFormat('MMMM YYYY');
    }

    public function collection()
    {
        return collect($this->piutang);
    }

    /*
    |--------------------------------------------------------------------------
    | Headings dinamis:
    | No | No Anggota | Nama Anggota | [per jenis piutang] | Total Piutang
    |--------------------------------------------------------------------------
    */
    public function headings(): array
    {
        $heads = ['No', 'No Anggota', 'Nama Anggota'];

        foreach ($this->jenisPiutang as $kolom) {
            $key     = str_replace('piutang_', '', $kolom);
            $label   = ucwords(str_replace('_', ' ', $key));
            $heads[] = 'Piutang ' . $label . ' (Rp)';
        }

        $heads[] = 'Total Piutang (Rp)';

        return $heads;
    }

    /*
    |--------------------------------------------------------------------------
    | Map dinamis: ambil nilai tiap kolom piutang dari item array
    |--------------------------------------------------------------------------
    */
    public function map($item): array
    {
        $this->rowNumber++;

        $row = [
            $this->rowNumber,
            $item['no_anggota'] ?? '-',
            $item['nama']       ?? '-',
        ];

        foreach ($this->jenisPiutang as $kolom) {
            $row[] = (float) ($item[$kolom] ?? 0);
        }

        $row[] = (float) ($item['total_piutang'] ?? 0);

        return $row;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold'  => true,
                    'size'  => 11,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '6C757D'],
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

    /*
    |--------------------------------------------------------------------------
    | Lebar kolom dinamis:
    | A=No, B=No Anggota, C=Nama, [D..N]=per jenis, last=Total
    |--------------------------------------------------------------------------
    */
    public function columnWidths(): array
    {
        $widths = ['A' => 6, 'B' => 16, 'C' => 32];

        // Kolom D dst untuk setiap jenis piutang + 1 kolom total
        $colIndex = ord('D');
        $count    = count($this->jenisPiutang) + 1; // +1 untuk total

        for ($i = 0; $i < $count; $i++) {
            $widths[chr($colIndex + $i)] = 24;
        }

        return $widths;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet          = $event->sheet->getDelegate();
                $currencyFormat = '#,##0';

                $highestRow    = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Kolom currency: mulai dari D sampai kolom terakhir (dinamis)
                $startColIndex = ord('D');
                $endColIndex   = ord('D') + count($this->jenisPiutang); // +0-based, termasuk total
                $lastCol       = chr($endColIndex);

                // --- ALL BORDERS ---
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")
                      ->getBorders()->getAllBorders()
                      ->setBorderStyle(Border::BORDER_THIN);

                // --- HEADER ROW ---
                $sheet->getRowDimension(1)->setRowHeight(20);

                // --- ALIGNMENT NOMOR ---
                $sheet->getStyle("A2:A{$highestRow}")
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // --- FORMAT CURRENCY & ALIGNMENT semua kolom angka ---
                for ($i = $startColIndex; $i <= $endColIndex; $i++) {
                    $col = chr($i);
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                          ->getNumberFormat()->setFormatCode($currencyFormat);
                    $sheet->getStyle("{$col}2:{$col}{$highestRow}")
                          ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // --- BARIS TOTAL ---
                $totalRow = $highestRow + 1;

                $sheet->setCellValue("A{$totalRow}", '');
                $sheet->setCellValue("B{$totalRow}", '');
                $sheet->setCellValue("C{$totalRow}", 'TOTAL');

                for ($i = $startColIndex; $i <= $endColIndex; $i++) {
                    $col = chr($i);
                    $sheet->setCellValue("{$col}{$totalRow}", "=SUM({$col}2:{$col}{$highestRow})");
                    $sheet->getStyle("{$col}{$totalRow}")
                          ->getNumberFormat()->setFormatCode($currencyFormat);
                    $sheet->getStyle("{$col}{$totalRow}")
                          ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Styling baris total
                $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")
                      ->getFont()->setBold(true);
                $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")
                      ->getFill()->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('EEEEEE');
                $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")
                      ->getBorders()->getAllBorders()
                      ->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")
                      ->getBorders()->getTop()
                      ->setBorderStyle(Border::BORDER_DOUBLE);
                $sheet->getStyle("C{$totalRow}")
                      ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Wrap text kolom nama
                $sheet->getStyle("C2:C{$totalRow}")
                      ->getAlignment()->setWrapText(true);

                $sheet->freezePane('A2');
            },
        ];
    }
}