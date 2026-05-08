<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class NeracaExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle, WithEvents
{
    protected $berjalan;
    protected $tahunBerjalan;
    protected $tahunSebelumnya;

    public function __construct($berjalan, $tahunBerjalan, $tahunSebelumnya)
    {
        // Sesuaikan dengan struktur PDF yang menggunakan variabel $berjalan
        $this->berjalan = $berjalan;
        $this->tahunBerjalan = $tahunBerjalan;
        $this->tahunSebelumnya = $tahunSebelumnya;
    }

    public function title(): string
    {
        return 'Neraca Komparatif';
    }

    private function toRoman($n) {
        $map = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X'];
        return $map[$n] ?? $n;
    }

    public function collection()
    {
        $rows = collect();

        // 1. Header Tabel (Sesuai PDF)
        $rows->push(['AKTIVA', '', '', '', '', 'PASIVA', '', '', '']);
        $rows->push([
            'NO', 'URAIAN', $this->tahunBerjalan, $this->tahunSebelumnya, 
            '', 
            'NO', 'URAIAN', 'TAHUN ' . $this->tahunBerjalan, 'TAHUN ' . $this->tahunSebelumnya
        ]);

        // 2. Persiapkan Data Sisi Aktiva (Side A) & Pasiva (Side P) mirip logic PDF
        $sideA = $this->buildSideData($this->berjalan['aset'], false);
        $sideP = $this->buildSideData($this->berjalan['kewajiban'], true);
        $sideP = array_merge($sideP, $this->buildSideData($this->berjalan['grupModal'], true));
        
        // Tambahkan SHU ke Side P
        $sideP[] = ['type' => 'shu', 'label' => 'SHU', 'b' => $this->berjalan['shu'], 's' => $this->berjalan['shuAwal']];
        
        // Grand Totals
        $sideA[] = ['type' => 'grandtotal', 'label' => 'TOTAL AKTIVA', 'b' => $this->berjalan['totalAset'], 's' => $this->berjalan['totalAsetAwal']];
        $sideP[] = ['type' => 'grandtotal', 'label' => 'TOTAL PASIVA', 'b' => $this->berjalan['totalKewajibanModal'], 's' => $this->berjalan['totalKewajibanModalAwal']];

        $maxRows = max(count($sideA), count($sideP));
        $groupA = 0; $groupP = 0;

        for ($i = 0; $i < $maxRows; $i++) {
            $ra = $sideA[$i] ?? null;
            $rp = $sideP[$i] ?? null;

            $rowPush = [];

            // --- Bagian Aktiva ---
            if ($ra) {
                if ($ra['type'] == 'group') {
                    $groupA++;
                    $rowPush[] = $this->toRoman($groupA);
                    $rowPush[] = $ra['label'];
                } elseif ($ra['type'] == 'parent') {
                    $rowPush[] = '';
                    $rowPush[] = str_repeat('  ', $ra['depth']) . $ra['nama'];
                } else {
                    $rowPush[] = $ra['no'] ?? '';
                    $rowPush[] = str_repeat('  ', ($ra['depth'] ?? 0)) . ($ra['nama'] ?? $ra['label']);
                }
                $rowPush[] = $ra['b'] ?? 0;
                $rowPush[] = $ra['s'] ?? 0;
            } else {
                $rowPush = array_merge($rowPush, ['', '', '', '']);
            }

            $rowPush[] = ''; // Separator (Kolom E)

            // --- Bagian Pasiva ---
            if ($rp) {
                if ($rp['type'] == 'group') {
                    $groupP++;
                    $rowPush[] = $this->toRoman($groupP);
                    $rowPush[] = $rp['label'];
                } elseif ($rp['type'] == 'parent') {
                    $rowPush[] = '';
                    $rowPush[] = str_repeat('  ', $rp['depth']) . $rp['nama'];
                } else {
                    $rowPush[] = $rp['no'] ?? '';
                    $rowPush[] = str_repeat('  ', ($rp['depth'] ?? 0)) . ($rp['nama'] ?? $rp['label']);
                }
                $rowPush[] = $rp['b'] ?? 0;
                $rowPush[] = $rp['s'] ?? 0;
            } else {
                $rowPush = array_merge($rowPush, ['', '', '', '']);
            }

            $rows->push($rowPush);
        }

        return $rows;
    }

    // Helper untuk memproses grup (mirip closure $buildSide di PDF)
    private function buildSideData($grups, $abs = false) {
        $out = [];
        foreach ($grups as $group) {
            $rows = []; $no = 1;
            foreach ($group['rows'] as $row) {
                if (!empty($row['is_parent'])) {
                    $rows[] = ['type' => 'parent', 'nama' => $row['nama_akun'], 'depth' => $row['depth'] ?? 0];
                } else {
                    $b = $abs ? abs($row['total'] ?? 0) : ($row['total'] ?? 0);
                    $s = $abs ? abs($row['total_awal'] ?? 0) : ($row['total_awal'] ?? 0);
                    if ($b == 0 && $s == 0) continue;
                    $rows[] = ['type' => 'row', 'no' => $no++, 'nama' => $row['nama_akun'], 'depth' => $row['depth'] ?? 0, 'b' => $b, 's' => $s];
                }
            }
            if (empty($rows)) continue;
            $out[] = ['type' => 'group', 'label' => $group['label']];
            $out = array_merge($out, $rows);
            $out[] = ['type' => 'subtotal', 'label' => 'Jumlah ' . $group['label'], 'b' => ($abs ? abs($group['total']) : $group['total']), 's' => ($abs ? abs($group['total_awal']) : $group['total_awal'])];
        }
        return $out;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            2 => ['font' => ['bold' => true], 'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5, 'B' => 35, 'C' => 18, 'D' => 18, 'E' => 2,
            'F' => 5, 'G' => 35, 'H' => 18, 'I' => 18,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();

                // Format Ribuan
                $sheet->getStyle('C3:D' . $highestRow)->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle('H3:I' . $highestRow)->getNumberFormat()->setFormatCode('#,##0');

                // Styling Baris (Bold untuk Group & Totals)
                for ($i = 3; $i <= $highestRow; $i++) {
                    $cellB = $sheet->getCell('B' . $i)->getValue();
                    $cellG = $sheet->getCell('G' . $i)->getValue();

                    // Jika mengandung kata "Jumlah", "TOTAL", atau SHU maka Bold
                    if (preg_match('/TOTAL|Jumlah|SHU/i', $cellB . $cellG)) {
                        $sheet->getStyle('A' . $i . ':I' . $i)->getFont()->setBold(true);
                    }
                }

                // Border
                $sheet->getStyle('A1:I' . $highestRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}