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

class TransaksiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $transaksi;
    protected $rowNumber = 0;

    public function __construct($transaksi)
    {
        $this->transaksi = $transaksi;
    }

    /**
     * Sheet title
     */
    public function title(): string
    {
        return 'Laporan Transaksi';
    }

    /**
     * Return collection of data
     */
    public function collection()
    {
        return $this->transaksi;
    }

    /**
     * Define column headings
     */
    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Transaksi',
            'Kode Transaksi',
            'Nama Akun',
            'Nama Anggota',
            'Uraian',
            'Jumlah (Rp)',
        ];
    }

    /**
     * Map data to columns
     */
    public function map($transaksi): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $transaksi->tanggal->format('d-m-Y'), // Format: 31-12-2024
            $transaksi->no_transaksi,
            $transaksi->label,
            $transaksi->akun,
            $transaksi->anggota ?? '-',
            $transaksi->deskripsi,
            $transaksi->jumlah, // Akan diformat sebagai currency
        ];
    }

    /**
     * Apply styles to the sheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header (baris 1)
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Define column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,   // No
            'B' => 15,  // Tanggal
            'C' => 20,  // No Transaksi
            'D' => 20,  // Kode Transaksi
            'E' => 25,  // Nama Akun
            'F' => 30,  // Nama Anggota
            'G' => 35,  // Uraian
            'H' => 18,  // Jumlah
        ];
    }

    /**
     * Register events
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Apply borders to all data cells
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Center align untuk kolom No dan Tanggal
                $sheet->getStyle('A2:B' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Format currency untuk kolom Jumlah (kolom H)
                $sheet->getStyle('H2:H' . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                // Right align untuk kolom Jumlah
                $sheet->getStyle('H2:H' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Add total row
                $totalRow = $highestRow + 1;
                $sheet->setCellValue('G' . $totalRow, 'TOTAL:');
                $sheet->setCellValue('H' . $totalRow, '=SUM(H2:H' . $highestRow . ')');

                // Style for total row
                $sheet->getStyle('G' . $totalRow . ':H' . $totalRow)
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle('G' . $totalRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                $sheet->getStyle('H' . $totalRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                $sheet->getStyle('G' . $totalRow . ':H' . $totalRow)
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('E8F5E9');

                $sheet->getStyle('G' . $totalRow . ':H' . $totalRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}