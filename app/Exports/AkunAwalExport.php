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

class AkunAwalExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $akuns;
    protected $rowNumber = 0;

    public function __construct($akuns)
    {
        $this->akuns = $akuns;
    }

    public function title(): string
    {
        return 'Saldo Awal Akun - ' . Carbon::now()->isoFormat('D MMMM YYYY');
    }

    public function collection()
    {
        return $this->akuns;
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Akun',
            'Nama Akun',
            'Tipe Akun',
            'Saldo Awal (Rp)',
            'Pajak (%)',
        ];
    }

    public function map($akun): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $akun->kode_akun,
            $akun->nama_akun,
            ucfirst($akun->tipe_akun),
            $akun->saldo_awal ?? 0,
            $akun->pajak      ?? 0,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DDEBF7'],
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
        return [
            'A' => 6,
            'B' => 16,
            'C' => 35,
            'D' => 16,
            'E' => 22,
            'F' => 12,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet      = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Semua border
                $sheet->getStyle("A1:F{$highestRow}")
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Kolom No (A) center
                $sheet->getStyle("A2:A{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom Kode Akun (B) center
                $sheet->getStyle("B2:B{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom Tipe Akun (D) center
                $sheet->getStyle("D2:D{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Kolom Saldo Awal (E) format currency & right
                $sheet->getStyle("E2:E{$highestRow}")
                    ->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("E2:E{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Kolom Pajak (F) format desimal & right
                $sheet->getStyle("F2:F{$highestRow}")
                    ->getNumberFormat()->setFormatCode('0.00"%"');
                $sheet->getStyle("F2:F{$highestRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // ===== ROW TOTAL =====
                $totalRow = $highestRow + 1;

                $sheet->setCellValue("D{$totalRow}", 'TOTAL:');
                $sheet->setCellValue("E{$totalRow}", "=SUM(E2:E{$highestRow})");
                $sheet->setCellValue("F{$totalRow}", "=SUM(F2:F{$highestRow})");

                // Format total
                $sheet->getStyle("E{$totalRow}")
                    ->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle("F{$totalRow}")
                    ->getNumberFormat()->setFormatCode('0.00"%"');

                // Alignment total
                $sheet->getStyle("D{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("E{$totalRow}:F{$totalRow}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Styling total row
                $sheet->getStyle("D{$totalRow}:F{$totalRow}")
                    ->getFont()->setBold(true);
                $sheet->getStyle("D{$totalRow}:F{$totalRow}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('E8F5E9');
                $sheet->getStyle("D{$totalRow}:F{$totalRow}")
                    ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Wrap text kolom Nama Akun (C)
                $sheet->getStyle("C2:C{$highestRow}")
                    ->getAlignment()->setWrapText(true);

                // Row height header
                $sheet->getRowDimension(1)->setRowHeight(20);

                // Freeze baris header
                $sheet->freezePane('A2');
            },
        ];
    }
}