@php
use Carbon\Carbon;
use Illuminate\Support\Str;

$pengaturan = \App\Models\Pengaturan::first();

// Ambil Logo
$logoKoperasi = $pengaturan && $pengaturan->logo_koperasi 
                ? public_path($pengaturan->logo_koperasi) 
                : null;
$base64Logo = '';
if ($logoKoperasi && file_exists($logoKoperasi)) {
    $type = pathinfo($logoKoperasi, PATHINFO_EXTENSION);
    $data = file_get_contents($logoKoperasi);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);
}

$user     = auth()->user();
$roleName = \App\Models\Role::where('id', $user->role_id ?? null)->value('name');

if (!function_exists('fmtAkuntansi')) {
    function fmtAkuntansi($angka) {
        $val = (float) $angka;
        if ($val == 0) return '-';
        return $val < 0
            ? '(' . number_format(abs($val), 0, ',', '.') . ')'
            : number_format($val, 0, ',', '.');
    }
}

$buildSide = function ($grups, $abs = false) {
    $out = [];
    foreach ($grups as $group) {
        $rows = [];
        $no   = 1;

        foreach ($group['rows'] as $row) {
            if (!empty($row['is_parent'])) {
                $rows[] = ['type' => 'parent', 'nama' => $row['nama_akun'], 'depth' => $row['depth'] ?? 0];
            } else {
                $b = $abs ? abs($row['total'] ?? 0) : ($row['total'] ?? 0);
                $s = $abs ? abs($row['total_awal'] ?? 0) : ($row['total_awal'] ?? 0);

                // Skip leaf yang keduanya nol
                if ($b == 0 && $s == 0) continue;

                $rows[] = [
                    'type'  => 'row',
                    'no'    => $no++,
                    'nama'  => $row['nama_akun'],
                    'depth' => $row['depth'] ?? 0,
                    'b'     => $b,
                    's'     => $s,
                ];
            }
        }

        // Hapus parent heading yang tidak diikuti baris data
        $cleaned = [];
        foreach ($rows as $i => $r) {
            if ($r['type'] === 'parent') {
                $hasChild = false;
                for ($j = $i + 1; $j < count($rows); $j++) {
                    if ($rows[$j]['type'] === 'row' && ($rows[$j]['depth'] ?? 0) > ($r['depth'] ?? 0)) {
                        $hasChild = true;
                        break;
                    }
                    if ($rows[$j]['type'] === 'parent' && ($rows[$j]['depth'] ?? 0) <= ($r['depth'] ?? 0)) {
                        break;
                    }
                }
                if (!$hasChild) continue;
            }
            $cleaned[] = $r;
        }

        $tb = $abs ? abs($group['total'] ?? 0) : ($group['total'] ?? 0);
        $ts = $abs ? abs($group['total_awal'] ?? 0) : ($group['total_awal'] ?? 0);

        // Skip seluruh group jika kosong
        if (empty($cleaned) && $tb == 0 && $ts == 0) continue;

        $out[] = ['type' => 'group', 'label' => $group['label']];
        $out   = array_merge($out, $cleaned);
        $out[] = ['type' => 'subtotal', 'label' => 'Jumlah ' . $group['label'], 'b' => $tb, 's' => $ts];
    }
    return $out;
};

$sideA = $buildSide($berjalan['aset'], false);
$sideP = $buildSide($berjalan['kewajiban'], true);
$sideP = array_merge($sideP, $buildSide($berjalan['grupModal'], true));
$sideP[] = ['type' => 'shu', 'b' => $berjalan['shu'], 's' => $berjalan['shuAwal']];
$sideP[] = [
    'type'  => 'grandtotal',
    'label' => 'TOTAL PASIVA',
    'b'     => $berjalan['totalKewajibanModal'],
    's'     => $berjalan['totalKewajibanModalAwal'],
];

$sideA[] = [
    'type'  => 'grandtotal',
    'label' => 'TOTAL AKTIVA',
    'b'     => $berjalan['totalAset'],
    's'     => $berjalan['totalAsetAwal'],
];

$maxRows       = max(count($sideA), count($sideP));
// Menggunakan Carbon untuk memformat tanggal filter
$tglDari   = \Carbon\Carbon::parse($dari)->translatedFormat('d F Y');
$tglSampai = \Carbon\Carbon::parse($sampai)->translatedFormat('d F Y');

// Untuk header kolom tahun
$tahunBerjalan = \Carbon\Carbon::parse($sampai)->format('Y');
$tahunSebelum  = \Carbon\Carbon::parse($sampai)->subYear()->format('Y');
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 1.5cm 1cm; size: A4 landscape; }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            color: #000;
        }

        /* ===== KOP ===== */
        .kop-container { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px; }
        .kop-logo { width: 70px; float: left; }
        .kop-text { text-align: center; margin-right: 70px; }
        .kop-text h2 { margin: 0; font-size: 14px; text-transform: uppercase; }
        .kop-text p { margin: 2px 0; font-size: 9px; }

        /* ===== JUDUL LAPORAN ===== */
        .report-title { text-align: center; margin-top: 15px; margin-bottom: 20px; }
        .report-title h3 { margin: 0; font-size: 12px; text-transform: uppercase; text-decoration: underline; }
        .report-title p { margin: 2px 0; font-weight: bold; }

        /* ===== TABEL UTAMA ===== */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .main-table td,
        .main-table th {
            border: 1px solid #000;
            padding: 2px 5px;
            vertical-align: middle;
            height: 17px;
            overflow: hidden;
            word-wrap: break-word;
        }

        .th-side {
            font-weight: bold;
            font-size: 10px;
            text-align: left;
            padding: 3px 5px;
            border: none;
            border-bottom: 1px solid #000;
        }

        .th-col {
            font-weight: bold;
            text-align: center;
            font-size: 9px;
            text-transform: uppercase;
            background: #fff;
            border: 1px solid #000;
        }
        .th-col-uraian {
            font-weight: bold;
            text-align: center;
            font-size: 9px;
            text-transform: uppercase;
            border: 1px solid #000;
        }

        .row-group td {
            font-weight: bold;
            background: #fff;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-top: 1px solid #000;
            border-bottom: none;
        }

        .row-data td {
            background: #fff;
        }

        .row-subtotal td {
            font-weight: bold;
            background: #fff;
            border-top: 1px solid #000;
        }

        .row-grandtotal td {
            font-weight: bold;
            background: #fff;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        .row-shu td {
            font-weight: bold;
            background: #fff;
        }

        .text-right  { text-align: right; }
        .text-center { text-align: center; }
        .text-left   { text-align: left; }
        .mono        { font-family: Arial, sans-serif; }
        .bold        { font-weight: bold; }

        .col-sep {
            border: none !important;
            border-left: 1px solid #000 !important;
            border-right: 1px solid #000 !important;
            background: #fff;
            padding: 0 !important;
        }

        /* ===== TANDA TANGAN ===== */
        .ttd-table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .ttd-table td { border: none; text-align: center; padding: 6px 10px; vertical-align: top; }
    </style>
</head>
<body>

<!-- ===== KOP ===== -->
<div class="kop-container">
    @if($base64Logo)
        <img src="{{ $base64Logo }}" class="kop-logo">
    @endif
    <div class="kop-text">
        <h2>{{ $pengaturan->nama_koperasi ?? 'KOPERASI' }}</h2>
        <p>Nomor : {{ $pengaturan->no_badan_hukum ?? '-' }}</p>
        <p>Tanggal : {{ $pengaturan->tgl_badan_hukum ?? '-' }}</p>
        <p>{{ $pengaturan->alamat_koperasi ?? '-' }}</p>
    </div>
    <div style="clear: both;"></div>
</div>

<!-- ===== JUDUL ===== -->
<div class="report-title">
    <h3>NERACA KOMPERATIF</h3>
	<p>Periode: {{ $tglDari }} s/d {{ $tglSampai }}</p>
</div>

<table class="main-table">
    <thead>
        <tr style="visibility:collapse; height:0; line-height:0; font-size:0;">
            <th style="width:5%;  padding:0; border:none;"></th>
            <th style="width:26%; padding:0; border:none;"></th>
            <th style="width:10%; padding:0; border:none;"></th>
            <th style="width:10%; padding:0; border:none;"></th>
            <th style="width:1%;  padding:0; border:none;"></th>
            <th style="width:3%;  padding:0; border:none;"></th>
            <th style="width:26%; padding:0; border:none;"></th>
            <th style="width:10%; padding:0; border:none;"></th>
            <th style="width:10%; padding:0; border:none;"></th>
        </tr>

        <tr>
            <th colspan="4" class="th-side">AKTIVA</th>
            <th class="col-sep"></th>
            <th colspan="4" class="th-side" style="text-align:right;">PASIVA</th>
        </tr>

        <tr>
            <th class="th-col">NO.</th>
            <th class="th-col-uraian">URAIAN</th>
            <th class="th-col">TAHUN {{ $tahunBerjalan }}</th>
            <th class="th-col">TAHUN {{ $tahunSebelum }}</th>
            <th class="col-sep"></th>
            <th class="th-col"></th>
            <th class="th-col-uraian">URAIAN</th>
            <th class="th-col">TAHUN {{ $tahunBerjalan }}</th>
            <th class="th-col">TAHUN {{ $tahunSebelum }}</th>
        </tr>
    </thead>

    <tbody>
        @php
            $toRoman = function(int $n): string {
                $map = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',
                        6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X'];
                return $map[$n] ?? (string)$n;
            };
            $groupCounterA = 0;
            $groupCounterP = 0;
        @endphp

        @for ($i = 0; $i < $maxRows; $i++)
            @php
                $ra = $sideA[$i] ?? null;
                $rp = $sideP[$i] ?? null;

                $typeA = $ra['type'] ?? '';
                $typeP = $rp['type'] ?? '';

                if ($typeA === 'grandtotal' || $typeP === 'grandtotal') {
                    $trClass = 'row-grandtotal';
                } elseif ($typeA === 'subtotal' || $typeP === 'subtotal') {
                    $trClass = 'row-subtotal';
                } elseif ($typeA === 'group' || $typeP === 'group') {
                    $trClass = 'row-group';
                } elseif ($typeA === 'shu' || $typeP === 'shu') {
                    $trClass = 'row-shu';
                } else {
                    $trClass = 'row-data';
                }
            @endphp

            <tr class="{{ $trClass }}">

                {{-- ====== SISI AKTIVA ====== --}}
                @if($ra === null)
                    <td colspan="4">&nbsp;</td>

                @elseif($ra['type'] === 'group')
                    @php $groupCounterA++ @endphp
                    <td class="text-center bold">{{ $toRoman($groupCounterA) }}</td>
                    <td colspan="3" class="bold">{{ $ra['label'] }}</td>

                @elseif($ra['type'] === 'parent')
                    <td>&nbsp;</td>
                    <td colspan="3" class="bold" style="padding-left:{{ ($ra['depth'] * 12) + 5 }}px">{{ $ra['nama'] }}</td>

                @elseif($ra['type'] === 'row')
                    <td class="text-center">{{ $ra['no'] }}</td>
                    <td style="padding-left:{{ ($ra['depth'] * 12) + 5 }}px">{{ $ra['nama'] }}</td>
                    <td class="text-right mono">{{ fmtAkuntansi($ra['b']) }}</td>
                    <td class="text-right mono">{{ fmtAkuntansi($ra['s']) }}</td>

                @elseif($ra['type'] === 'subtotal')
                    <td colspan="2" class="text-left bold" style="padding-left:5px">{{ $ra['label'] }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($ra['b']) }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($ra['s']) }}</td>

                @elseif($ra['type'] === 'grandtotal')
                    <td colspan="2" class="text-center bold">{{ $ra['label'] }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($ra['b']) }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($ra['s']) }}</td>

                @else
                    <td colspan="4">&nbsp;</td>
                @endif

                {{-- ====== SEPARATOR ====== --}}
                <td class="col-sep"></td>

                {{-- ====== SISI PASIVA ====== --}}
                @if($rp === null)
                    <td colspan="4">&nbsp;</td>

                @elseif($rp['type'] === 'group')
                    @php $groupCounterP++ @endphp
                    <td class="text-center bold">{{ $toRoman($groupCounterP) }}</td>
                    <td colspan="3" class="bold">{{ $rp['label'] }}</td>

                @elseif($rp['type'] === 'parent')
                    <td>&nbsp;</td>
                    <td colspan="3" class="bold" style="padding-left:{{ ($rp['depth'] * 12) + 5 }}px">{{ $rp['nama'] }}</td>

                @elseif($rp['type'] === 'row')
                    <td class="text-center">{{ $rp['no'] }}</td>
                    <td style="padding-left:{{ ($rp['depth'] * 12) + 5 }}px">{{ $rp['nama'] }}</td>
                    <td class="text-right mono">{{ fmtAkuntansi($rp['b']) }}</td>
                    <td class="text-right mono">{{ fmtAkuntansi($rp['s']) }}</td>

                @elseif($rp['type'] === 'subtotal')
                    <td colspan="2" class="text-left bold" style="padding-left:5px">{{ $rp['label'] }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['b']) }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['s']) }}</td>

                @elseif($rp['type'] === 'shu')
                    <td colspan="2" class="bold" style="padding-left:5px">SHU</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['b']) }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['s']) }}</td>

                @elseif($rp['type'] === 'grandtotal')
                    <td colspan="2" class="text-center bold">{{ $rp['label'] }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['b']) }}</td>
                    <td class="text-right mono bold">{{ fmtAkuntansi($rp['s']) }}</td>

                @else
                    <td colspan="4">&nbsp;</td>
                @endif

            </tr>
        @endfor
    </tbody>
</table>

</body>
</html>