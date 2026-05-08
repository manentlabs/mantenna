<?php

namespace App\Exports;

use Illuminate\Support\Collection;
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

class TabunganAnggotaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected int   $rowNumber    = 0;
    protected float $runningSaldo;
    protected float $saldoAwalFix;

    public function __construct(protected Collection $transaksi, float $saldoAwal = 0)
    {
        $this->saldoAwalFix = is_numeric($saldoAwal) ? (float) $saldoAwal : 0;
        $this->runningSaldo = $this->saldoAwalFix;
    }

    public function title(): string
    {
        return 'Laporan Tabungan';
    }

    public function collection(): Collection
    {
        return $this->transaksi;
    }

    public function headings(): array
    {
        return [
            ['No', 'Tanggal', 'No. Bukti', 'Uraian Transaksi', 'Tambah (Rp)', 'Kurang (Rp)', 'Saldo (Rp)'],
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $ket    = strtolower($item->akun ?? '');
        $jumlah = (float) ($item->jumlah ?? 0);

        // Logika konsisten dengan view Blade & export PDF
        $isKeluar = str_contains($ket, 'tarik')
                 || str_contains($ket, 'keluar')
                 || str_contains($ket, 'ambil');

        $tambah = $isKeluar ? 0      : $jumlah;
        $kurang = $isKeluar ? $jumlah : 0;

        $this->runningSaldo += ($tambah - $kurang);

        return [
            $this->rowNumber,
            $item->tanggal      ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-',
            $item->no_transaksi ?? '-',
            $item->akun         ?? '-',   // konsisten dengan view & PDF
            $tambah,
            $kurang,
            $this->runningSaldo,
        ];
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
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '6C757D'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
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
            'B' => 15,
            'C' => 20,
            'D' => 45,
            'E' => 18,
            'F' => 18,
            'G' => 20,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet          = $event->sheet->getDelegate();
                $currencyFormat = '#,##0';

                // --- SISIPKAN BARIS SALDO AWAL di baris 2 ---
                $sheet->insertNewRowBefore(2, 1);

                $sheet->setCellValue('A2', '-');
                $sheet->setCellValue('B2', '-');
                $sheet->setCellValue('C2', '-');
                $sheet->setCellValue('D2', 'Saldo Awal Periode');
                $sheet->setCellValue('E2', '-');
                $sheet->setCellValue('F2', '-');
                $sheet->setCellValue('G2', $this->saldoAwalFix);

                // Style baris saldo awal
                $sheet->getStyle('A2:G2')->getFont()->setBold(true);
                $sheet->getStyle('A2:G2')->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('F2F2F2');

                $lastRow = $sheet->getHighestRow();

                // --- BARIS TOTAL di bawah data ---
                $totalRow = $lastRow + 1;
                $sheet->setCellValue("A{$totalRow}", '');
                $sheet->setCellValue("B{$totalRow}", '');
                $sheet->setCellValue("C{$totalRow}", '');
                $sheet->setCellValue("D{$totalRow}", 'MUTASI & SALDO AKHIR');

                // Hitung total tambah & kurang dari data (baris 3 s/d lastRow)
                $sheet->setCellValue("E{$totalRow}", "=SUM(E3:E{$lastRow})");
                $sheet->setCellValue("F{$totalRow}", "=SUM(F3:F{$lastRow})");
                $sheet->setCellValue("G{$totalRow}", $this->runningSaldo);

                // Style baris total
                $sheet->getStyle("A{$totalRow}:G{$totalRow}")->getFont()->setBold(true);
                $sheet->getStyle("A{$totalRow}:G{$totalRow}")->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('EEEEEE');
                $sheet->getStyle("A{$totalRow}:G{$totalRow}")->getBorders()->getTop()
                      ->setBorderStyle(Border::BORDER_DOUBLE);

                // --- FORMAT BORDERS semua data ---
                $sheet->getStyle("A1:G{$totalRow}")->getBorders()->getAllBorders()
                      ->setBorderStyle(Border::BORDER_THIN);

                // --- FORMAT CURRENCY ---
                // Kolom E, F: hanya baris data (baris 3 s/d lastRow) — baris saldo awal pakai '-'
                $sheet->getStyle("E3:F{$lastRow}")->getNumberFormat()->setFormatCode($currencyFormat);
                $sheet->getStyle("G2:G{$totalRow}")->getNumberFormat()->setFormatCode($currencyFormat);
                $sheet->getStyle("E{$totalRow}:F{$totalRow}")->getNumberFormat()->setFormatCode($currencyFormat);

                // --- ALIGNMENT ---
                $sheet->getStyle("E3:G{$totalRow}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("A2:C{$lastRow}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("D{$totalRow}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Wrap text kolom Uraian
                $sheet->getStyle("D2:D{$totalRow}")->getAlignment()->setWrapText(true);

                // Tinggi baris header
                $sheet->getRowDimension(1)->setRowHeight(20);
                $sheet->getRowDimension(2)->setRowHeight(18);

                $sheet->freezePane('A2');
            },
        ];
    }
}