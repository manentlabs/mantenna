<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class BukuBesarHPPExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithEvents
{
    protected $akun;
    protected $data;
    protected $saldoAwal;
    protected $totalDebet;
    protected $totalKredit;
    protected $saldoAkhir;
    protected $rowNumber = 0;

    public function __construct(
        $akun,
        Collection $data,
        float $saldoAwal,
        float $totalDebet,
        float $totalKredit,
        float $saldoAkhir
    ) {
        $this->akun        = $akun;
        $this->data        = $data;
        $this->saldoAwal   = $saldoAwal;
        $this->totalDebet  = $totalDebet;
        $this->totalKredit = $totalKredit;
        $this->saldoAkhir  = $saldoAkhir;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'No Bukti',
            'Uraian Transaksi',
            'Debet',
            'Kredit',
            'Saldo',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y'),
            $row->no_bukti,
            $row->keterangan,
            $row->debet,
            $row->kredit,
            $row->saldo,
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
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 15,
            'C' => 20,
            'D' => 35,
            'E' => 18,
            'F' => 18,
            'G' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Border semua tabel
                $sheet->getStyle('A1:G' . $highestRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Center kolom No & Tanggal
                $sheet->getStyle('A2:B' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Format angka Debet Kredit Saldo
                $sheet->getStyle('E2:G' . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');

                $sheet->getStyle('E2:G' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Tambah baris kosong
                $totalRow = $highestRow + 1;

                // TOTAL
                $sheet->setCellValue('D' . $totalRow, 'TOTAL');
                $sheet->setCellValue('E' . $totalRow, $this->totalDebet);
                $sheet->setCellValue('F' . $totalRow, $this->totalKredit);

                // SALDO AKHIR
                $saldoRow = $totalRow + 1;
                $sheet->setCellValue('D' . $saldoRow, 'SALDO AKHIR');
                $sheet->setCellValue('G' . $saldoRow, $this->saldoAkhir);

                // Style TOTAL & SALDO
                $sheet->getStyle('D' . $totalRow . ':G' . $saldoRow)
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle('D' . $totalRow . ':G' . $saldoRow)
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('E3F2FD');

                $sheet->getStyle('D' . $totalRow . ':G' . $saldoRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}