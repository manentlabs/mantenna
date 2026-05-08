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

class SimpananAnggotaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected int   $rowNumber  = 0;
    protected float $runningSaldo;
    protected float $saldoAwalFix;

    public function __construct(protected Collection $transaksi, $saldoAwal = 0)
    {
        $this->saldoAwalFix = is_numeric($saldoAwal) ? (float) $saldoAwal : 0;
        $this->runningSaldo = $this->saldoAwalFix;
    }

    public function title(): string
    {
        return 'Laporan Simpanan';
    }

    public function collection(): Collection
    {
        return $this->transaksi;
    }

    public function headings(): array
    {
        return [
            ['No', 'Tanggal', 'No. Bukti', 'Uraian', 'Tambah (Rp)', 'Kurang (Rp)', 'Saldo (Rp)'],
        ];
    }

    public function map($item): array
    {
        $this->rowNumber++;

        $jumlah = (float) ($item->jumlah ?? 0);
        $ket    = strtolower($item->akun ?? '');

        // Tarik/keluar → kurang, selainnya → tambah
        $isKeluar = str_contains($ket, 'tarik')
                 || str_contains($ket, 'keluar')
                 || str_contains($ket, 'ambil');

        $tambah = $isKeluar ? 0       : $jumlah;
        $kurang = $isKeluar ? $jumlah : 0;

        $this->runningSaldo += ($tambah - $kurang);

        return [
            $this->rowNumber,
            $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') : '-',
            $item->no_transaksi ?? '-',
            $item->akun         ?? '-',
            $tambah,
            $kurang,
            $this->runningSaldo,
        ];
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
        return ['A' => 6, 'B' => 15, 'C' => 20, 'D' => 45, 'E' => 18, 'F' => 18, 'G' => 20];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet         = $event->sheet->getDelegate();
                $currencyFormat = '#,##0';

                // Sisipkan baris saldo awal
                $sheet->insertNewRowBefore(2, 1);

                $sheet->setCellValue('A2', '-');
                $sheet->setCellValue('B2', '-');
                $sheet->setCellValue('C2', '-');
                $sheet->setCellValue('D2', 'Saldo Awal Periode');
                $sheet->setCellValue('E2', 0);
                $sheet->setCellValue('F2', 0);
                $sheet->setCellValue('G2', $this->saldoAwalFix);

                $sheet->getStyle('A2:G2')->getFont()->setBold(true);
                $sheet->getStyle('A2:G2')->getFill()
                      ->setFillType(Fill::FILL_SOLID)
                      ->getStartColor()->setRGB('F2F2F2');

                $lastRow = $sheet->getHighestRow();

                // Border semua sel
                $sheet->getStyle("A1:G{$lastRow}")->getBorders()
                      ->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                // Format currency kolom E–G
                $sheet->getStyle("E2:G{$lastRow}")->getNumberFormat()
                      ->setFormatCode($currencyFormat);

                // Alignment
                $sheet->getStyle("E2:G{$lastRow}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("A2:C{$lastRow}")->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->freezePane('A2');
            },
        ];
    }
}