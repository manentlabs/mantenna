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

class AnggotaExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithTitle,
    WithEvents
{
    protected $anggota;
    protected $rowNumber = 0;

    public function __construct($anggota)
    {
        $this->anggota = $anggota;
    }

    public function title(): string
    {
        return 'Data Anggota';
    }

    public function collection()
    {
        return $this->anggota;
    }

    public function headings(): array
    {
        return [
            'No',
            'No Anggota',
            'Nama',
            'Alamat',
            'Desa',
            'Kecamatan',            
            'Tanggal Masuk',
			'Tanggal Keluar',
			'No HP',
        ];
    }

    public function map($anggota): array
	{
		$this->rowNumber++;

		// Pastikan tanggal digenerate aman
		$tanggal = $anggota->tanggal_gabung ? \Carbon\Carbon::parse($anggota->tanggal_gabung)->format('d-m-Y') : '-';
		$tanggal_keluar = $anggota->tanggal_keluar ? \Carbon\Carbon::parse($anggota->tanggal_keluar)->format('d-m-Y') : '-';
		
		return [
			$this->rowNumber,
			$anggota->no_anggota,
			$anggota->nama,
			$anggota->alamat,
			$anggota->desa ?? '-',      // langsung dari kolom
			$anggota->kecamatan ?? '-', // langsung dari kolom
			$anggota->tanggal ?? '-',
			$anggota->tanggal_keluar ?? '-',
			$anggota->no_hp,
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

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 18,
            'C' => 25,
            'D' => 35,
            'E' => 18,
            'F' => 18,
            'G' => 18,
			'H' => 18,
            'I' => 15,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // Border semua cell
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Center align nomor & tanggal
                $sheet->getStyle('A2:A' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('H2:H' . $highestRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Wrap text alamat
                $sheet->getStyle('D2:D' . $highestRow)
                    ->getAlignment()
                    ->setWrapText(true);
            },
        ];
    }
}
