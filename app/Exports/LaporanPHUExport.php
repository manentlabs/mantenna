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

class LaporanPHUExport implements WithTitle, WithEvents, WithStyles, WithColumnWidths
{
    protected $berjalan;
    protected $labelBerjalan;
    protected $unit;

    public function __construct($berjalan, $sebelumnya, $labelBerjalan, $labelSebelumnya, $unit = null)
    {
        $this->berjalan      = $berjalan;
        $this->labelBerjalan = $labelBerjalan;
        $this->unit          = $unit;
    }

    public function title(): string
    {
        return 'Laporan PHU';
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 45,
            'B' => 5,
            'C' => 22,
            'D' => 22,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet   = $event->sheet->getDelegate();
                $rupiah  = '#,##0.00';
                $judulUnit = $this->unit ? strtoupper($this->unit) : 'GABUNGAN';

                $styleSection = [
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'E3F2FD'],
                    ],
                ];

                $styleTotal = fn($rgb) => [
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $rgb],
                    ],
                ];

                $row = 1;

                /*
                |------------------------------------------------------------------
                | HEADER
                |------------------------------------------------------------------
                */
                $sheet->mergeCells('A1:D1');
                $sheet->setCellValue('A1', 'LAPORAN PERHITUNGAN HASIL USAHA');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $row++;

                $sheet->mergeCells('A2:D2');
                $sheet->setCellValue('A2', $judulUnit);
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $row++;

                $sheet->mergeCells('A3:D3');
                $sheet->setCellValue('A3', 'PERIODE ' . strtoupper($this->labelBerjalan));
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $row++; // row = 4

                /*
                |------------------------------------------------------------------
                | HEADER KOLOM TABEL
                |------------------------------------------------------------------
                */
                $sheet->setCellValue('A' . $row, 'URAIAN');
                $sheet->setCellValue('B' . $row, '');
                $sheet->setCellValue('C' . $row, 'JUMLAH');
                $sheet->setCellValue('D' . $row, 'TOTAL');

                $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                    'font'      => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'fill'      => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'CFD8DC'],
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
                $row++;

                /*
                |------------------------------------------------------------------
                | PENDAPATAN
                |------------------------------------------------------------------
                */
                if (count($this->berjalan['pendapatan']) > 0) {

                    $sheet->mergeCells('A' . $row . ':D' . $row);
                    $sheet->setCellValue('A' . $row, 'PENDAPATAN');
                    $sheet->getStyle('A' . $row)->applyFromArray($styleSection);
                    $row++;

                    foreach ($this->berjalan['pendapatan'] as $akun) {
                        $sheet->setCellValue('A' . $row, '    ' . $akun['nama_akun']);
                        $sheet->setCellValue('B' . $row, 'Rp.');
                        $sheet->setCellValue('C' . $row, $akun['total']);
                        $sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode($rupiah);
                        $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $row++;
                    }

                    // Total Pendapatan → kolom D
                    $sheet->setCellValue('A' . $row, 'Total Pendapatan');
                    $sheet->setCellValue('D' . $row, $this->berjalan['totalPendapatan']);
                    $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode($rupiah);
                    $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray($styleTotal('E8F5E9'));
                    $sheet->getStyle('D' . $row)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
                    $row++;

                    $row++; // gap
                }

                /*
                |------------------------------------------------------------------
                | PENGELUARAN / BEBAN
                |------------------------------------------------------------------
                */
                if (count($this->berjalan['beban']) > 0) {

                    $sheet->mergeCells('A' . $row . ':D' . $row);
                    $sheet->setCellValue('A' . $row, 'PENGELUARAN');
                    $sheet->getStyle('A' . $row)->applyFromArray($styleSection);
                    $row++;

                    foreach ($this->berjalan['beban'] as $akun) {
                        $sheet->setCellValue('A' . $row, '    ' . $akun['nama_akun']);
                        $sheet->setCellValue('B' . $row, 'Rp.');
                        $sheet->setCellValue('C' . $row, $akun['total']);
                        $sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode($rupiah);
                        $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        $row++;
                    }

                    // Total Biaya → kolom C
                    $sheet->setCellValue('A' . $row, '    Total Biaya');
                    $sheet->setCellValue('B' . $row, 'Rp.');
                    $sheet->setCellValue('C' . $row, $this->berjalan['totalBeban']);
                    $sheet->getStyle('C' . $row)->getNumberFormat()->setFormatCode($rupiah);
                    $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray($styleTotal('FFEBEE'));
                    $sheet->getStyle('B' . $row . ':C' . $row)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
                    $row++;

                    $row++; // gap
                }

                /*
                |------------------------------------------------------------------
                | SISA HASIL USAHA
                |------------------------------------------------------------------
                */
                $sheet->setCellValue('A' . $row, 'SISA HASIL USAHA');
                $sheet->setCellValue('D' . $row, $this->berjalan['sisaHasilUsaha']);
                $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode($rupiah);
                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFF9C4'],
                    ],
                ]);
                $sheet->getStyle('D' . $row)->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOUBLE);

                /*
                |------------------------------------------------------------------
                | BORDER KESELURUHAN TABEL
                |------------------------------------------------------------------
                */
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle('A4:D' . $highestRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('B4:B' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}