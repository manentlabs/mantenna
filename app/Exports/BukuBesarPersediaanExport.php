<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class BukuBesarPersediaanExport implements FromCollection, WithEvents
{
    protected Collection $items;
    protected float $totalSaldoAwal;
    protected float $totalPembelian;
    protected float $totalHpp;
    protected float $totalPenjualan;
    protected float $totalSaldoAkhir;
    protected float $totalKeuntungan;
    protected float $totalKerugian;

    public function __construct(
        Collection $items,
        float $totalSaldoAwal,
        float $totalPembelian,
        float $totalHpp,
        float $totalPenjualan,
        float $totalSaldoAkhir,
        float $totalKeuntungan,
        float $totalKerugian,
    ) {
        $this->items          = $items;
        $this->totalSaldoAwal  = $totalSaldoAwal;
        $this->totalPembelian  = $totalPembelian;
        $this->totalHpp        = $totalHpp;
        $this->totalPenjualan  = $totalPenjualan;
        $this->totalSaldoAkhir = $totalSaldoAkhir;
        $this->totalKeuntungan = $totalKeuntungan;
        $this->totalKerugian   = $totalKerugian;
    }

    public function collection(): Collection
    {
        return collect();   // data diisi manual via AfterSheet
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // ── Kolom widths ──────────────────────────────────────────
                $widths = [
                    'A' => 4,   // No
                    'B' => 11,  // Tanggal
                    'C' => 16,  // Nama Barang
                    'D' => 8,   // Kode
                    'E' => 6,   // Satuan
                    // Stok Awal
                    'F' => 7,   'G' => 12,  'H' => 14,
                    // Pembelian
                    'I' => 7,   'J' => 12,  'K' => 14,
                    // Persediaan Siap Jual
                    'L' => 7,   'M' => 12,  'N' => 14,
                    // Penjualan
                    'O' => 7,   'P' => 12,  'Q' => 14,
                    // Saldo Akhir
                    'R' => 7,   'S' => 12,  'T' => 14,
                    // Laba/Rugi
                    'U' => 14,  'V' => 14,
                ];
                foreach ($widths as $col => $w) {
                    $sheet->getColumnDimension($col)->setWidth($w);
                }

                // ── Warna group ───────────────────────────────────────────
                $colors = [
                    'stok'      => 'D1ECF1',
                    'beli'      => 'D4EDDA',
                    'persediaan'=> 'FFF3CD',
                    'jual'      => 'F8D7DA',
                    'akhir'     => 'E2D9F3',
                    'labarugi'  => 'FDE8D8',
                    'header'    => '4A5568',
                    'subhead'   => 'ADB5BD',
                    'total'     => 'CED4DA',
                ];

                // ════════════════════════════════════════════════════════
                // ROW 1 — Judul
                // ════════════════════════════════════════════════════════
                $sheet->mergeCells('A1:V1');
                $sheet->setCellValue('A1', 'BUKU BESAR PERSEDIAAN BARANG DAGANG');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 13],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(22);

                // ════════════════════════════════════════════════════════
                // ROW 2 — Group Header (baris 2)
                // ════════════════════════════════════════════════════════
                $sheet->getRowDimension(2)->setRowHeight(18);

                // Kolom identitas (rowspan 3 → merge baris 2-4)
                foreach (['A' => 'No', 'B' => 'Tanggal', 'C' => 'Nama Barang', 'D' => 'Kode', 'E' => 'Satuan'] as $col => $label) {
                    $sheet->mergeCells("{$col}2:{$col}4");
                    $sheet->setCellValue("{$col}2", $label);
                }

                // Group headers
                $groups = [
                    'F:H' => ['label' => 'STOK AWAL',           'color' => $colors['stok']],
                    'I:K' => ['label' => 'PEMBELIAN',            'color' => $colors['beli']],
                    'L:N' => ['label' => 'PERSEDIAAN SIAP JUAL', 'color' => $colors['persediaan']],
                    'O:Q' => ['label' => 'PENJUALAN',            'color' => $colors['jual']],
                    'R:T' => ['label' => 'SALDO AKHIR',          'color' => $colors['akhir']],
                    'U:V' => ['label' => 'LABA / RUGI',          'color' => $colors['labarugi']],
                ];

                foreach ($groups as $range => $g) {
                    [$start, $end] = explode(':', $range);
                    $sheet->mergeCells("{$start}2:{$end}2");
                    $sheet->setCellValue("{$start}2", $g['label']);
                    $sheet->getStyle("{$start}2:{$end}2")->applyFromArray([
                        'font'      => ['bold' => true, 'color' => ['rgb' => '000000']],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $g['color']]],
                    ]);
                }

                // ════════════════════════════════════════════════════════
                // ROW 3 — Sub-header label
                // ════════════════════════════════════════════════════════
                $sheet->getRowDimension(3)->setRowHeight(16);

                $subHeaders = [
                    'F' => 'Stok (Pcs)', 'G' => 'Harga/Pcs', 'H' => 'Saldo Awal',
                    'I' => 'Pcs',        'J' => 'Harga/Pcs', 'K' => 'Total',
                    'L' => 'Pcs',        'M' => 'HPP/Pcs',   'N' => 'Jumlah',
                    'O' => 'Pcs',        'P' => 'Harga/Pcs', 'Q' => 'Total',
                    'R' => 'Stok',       'S' => 'Harga/Pcs', 'T' => 'Saldo Akhir',
                    'U' => 'Keuntungan', 'V' => 'Kerugian',
                ];

                $groupColor = [
                    'F' => $colors['stok'],      'G' => $colors['stok'],      'H' => $colors['stok'],
                    'I' => $colors['beli'],      'J' => $colors['beli'],      'K' => $colors['beli'],
                    'L' => $colors['persediaan'],'M' => $colors['persediaan'],'N' => $colors['persediaan'],
                    'O' => $colors['jual'],      'P' => $colors['jual'],      'Q' => $colors['jual'],
                    'R' => $colors['akhir'],     'S' => $colors['akhir'],     'T' => $colors['akhir'],
                    'U' => $colors['labarugi'],  'V' => $colors['labarugi'],
                ];

                foreach ($subHeaders as $col => $label) {
                    $sheet->mergeCells("{$col}3:{$col}3");
                    $sheet->setCellValue("{$col}3", $label);
                    $sheet->getStyle("{$col}3")->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 8],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $groupColor[$col]]],
                    ]);
                }

                // ════════════════════════════════════════════════════════
                // ROW 4 — Nomor kolom
                // ════════════════════════════════════════════════════════
                $sheet->getRowDimension(4)->setRowHeight(14);
                foreach (range('F', 'V') as $i => $col) {
                    $sheet->setCellValue("{$col}4", $i + 1);
                    $sheet->getStyle("{$col}4")->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 8],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DEE2E6']],
                    ]);
                }

                // Style identitas header (A-E rows 2-4)
                $sheet->getStyle('A2:E4')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colors['header']]],
                ]);

                // ════════════════════════════════════════════════════════
                // ROW 5+ — Data
                // ════════════════════════════════════════════════════════
                $startRow = 5;
                $no = 0;

                foreach ($this->items as $item) {
                    $no++;
                    $row = $startRow + $no - 1;

                    $persediaanPcs  = ($item->stok_awal ?? 0) + ($item->pembelian_pcs ?? 0);
                    $totalHppBaris  = $persediaanPcs * ($item->hpp_per_pcs ?? 0);
                    $totalJual      = ($item->penjualan_pcs ?? 0) * ($item->harga_penjualan ?? 0);

                    $sheet->getRowDimension($row)->setRowHeight(15);

                    $sheet->setCellValue("A{$row}", $no);
                    $sheet->setCellValue("B{$row}", $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y') : '-');
                    $sheet->setCellValue("C{$row}", $item->nama_barang);
                    $sheet->setCellValue("D{$row}", $item->kode_barang);
                    $sheet->setCellValue("E{$row}", $item->satuan);

                    // Stok Awal
                    $sheet->setCellValue("F{$row}", $item->stok_awal ?? 0);
                    $sheet->setCellValue("G{$row}", $item->harga_awal ?? 0);
                    $sheet->setCellValue("H{$row}", $item->saldo_awal ?? 0);

                    // Pembelian
                    $sheet->setCellValue("I{$row}", $item->pembelian_pcs ?? 0);
                    $sheet->setCellValue("J{$row}", $item->harga_pembelian ?? 0);
                    $sheet->setCellValue("K{$row}", $item->total_pembelian ?? 0);

                    // Persediaan Siap Jual
                    $sheet->setCellValue("L{$row}", $persediaanPcs);
                    $sheet->setCellValue("M{$row}", $item->hpp_per_pcs ?? 0);
                    $sheet->setCellValue("N{$row}", $totalHppBaris);

                    // Penjualan
                    $sheet->setCellValue("O{$row}", $item->penjualan_pcs ?? 0);
                    $sheet->setCellValue("P{$row}", $item->harga_penjualan ?? 0);
                    $sheet->setCellValue("Q{$row}", $totalJual);

                    // Saldo Akhir
                    $sheet->setCellValue("R{$row}", $item->stok_akhir ?? 0);
                    $sheet->setCellValue("S{$row}", $item->hpp_per_pcs ?? 0);
                    $sheet->setCellValue("T{$row}", $item->saldo_akhir ?? 0);

                    // Laba/Rugi
                    $sheet->setCellValue("U{$row}", $item->keuntungan ?? 0);
                    $sheet->setCellValue("V{$row}", $item->kerugian ?? 0);

                    // Format angka
                    $sheet->getStyle("G{$row}:H{$row}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("J{$row}:K{$row}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("M{$row}:N{$row}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("P{$row}:Q{$row}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("S{$row}:T{$row}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("U{$row}:V{$row}")->getNumberFormat()->setFormatCode('#,##0');

                    // Alignment
                    $sheet->getStyle("A{$row}:B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$row}:F{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("L{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("O{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("R{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                    // Zebra stripe
                    if ($no % 2 === 0) {
                        $sheet->getStyle("A{$row}:V{$row}")->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('F8F9FA');
                    }
                }

                // ════════════════════════════════════════════════════════
                // TOTAL ROW
                // ════════════════════════════════════════════════════════
                $totalRow = $startRow + $no;
                $sheet->getRowDimension($totalRow)->setRowHeight(18);

                $sheet->mergeCells("A{$totalRow}:G{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL');

                $sheet->setCellValue("H{$totalRow}", $this->totalSaldoAwal);
                $sheet->mergeCells("I{$totalRow}:J{$totalRow}");
                $sheet->setCellValue("I{$totalRow}", 'Pembelian');
                $sheet->setCellValue("K{$totalRow}", $this->totalPembelian);
                $sheet->mergeCells("L{$totalRow}:M{$totalRow}");
                $sheet->setCellValue("L{$totalRow}", 'HPP Total');
                $sheet->setCellValue("N{$totalRow}", $this->totalHpp);
                $sheet->mergeCells("O{$totalRow}:P{$totalRow}");
                $sheet->setCellValue("O{$totalRow}", 'Penjualan');
                $sheet->setCellValue("Q{$totalRow}", $this->totalPenjualan);
                $sheet->mergeCells("R{$totalRow}:S{$totalRow}");
                $sheet->setCellValue("R{$totalRow}", 'Persediaan Akhir');
                $sheet->setCellValue("T{$totalRow}", $this->totalSaldoAkhir);
                $sheet->setCellValue("U{$totalRow}", $this->totalKeuntungan);
                $sheet->setCellValue("V{$totalRow}", $this->totalKerugian);

                // Format & style total row
                $sheet->getStyle("A{$totalRow}:V{$totalRow}")->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 9],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $colors['total']]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);

                foreach (['H', 'K', 'N', 'Q', 'T', 'U', 'V'] as $col) {
                    $sheet->getStyle("{$col}{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle("{$col}{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // ════════════════════════════════════════════════════════
                // BORDER seluruh tabel (baris 2 s/d total)
                // ════════════════════════════════════════════════════════
                $sheet->getStyle("A2:V{$totalRow}")->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Outer border lebih tebal
                $sheet->getStyle("A2:V{$totalRow}")->getBorders()
                    ->getOutline()
                    ->setBorderStyle(Border::BORDER_MEDIUM);

                // Freeze panes di baris 5 (setelah header)
                $sheet->freezePane('F5');
            },
        ];
    }
}