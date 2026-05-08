<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BukuPersediaan;
use App\Models\Transaksi;
use App\Models\Akun;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BukuBesarPersediaanExport;

class BukuBesarPersediaanController extends Controller
{

    public function index(Request $request)
    {
        $tanggalMulai   = $request->input('tanggal_mulai',   now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->endOfMonth()->toDateString());

        $items = $this->getItems($tanggalMulai, $tanggalSelesai);
        $totals = $this->hitungTotals($items);

        return view('bendahara.buku-besar-persediaan.index',
            array_merge(compact('items', 'tanggalMulai', 'tanggalSelesai'), $totals)
        );
    }

    public function create()
    {
        [$transaksiPembelian, $transaksiPenjualan] = $this->getTransaksiPersediaan();

        return view('bendahara.buku-besar-persediaan.create', compact(
            'transaksiPembelian',
            'transaksiPenjualan',
        ));
    }

    public function store(Request $request)
	{
		$validated = $this->validateData($request);

		// Cek duplikat kode_barang + periode
		$duplikat = BukuPersediaan::where('kode_barang', $validated['kode_barang'])
			->where('periode', $validated['periode'])
			->exists();

		if ($duplikat) {
			return back()
				->withInput()
				->withErrors(['kode_barang' => "Barang {$validated['kode_barang']} sudah ada di periode {$validated['periode']}. Gunakan tombol Edit."]);
		}

		// FIX: hapus assignment — hitungLabaRugi modifikasi by reference (&$data)
		$this->hitungLabaRugi($validated);

		BukuPersediaan::create($validated);

		return redirect()->route('bendahara.buku-besar-persediaan.index')
			->with('success', "Data persediaan {$validated['nama_barang']} berhasil ditambahkan.");
	}

    public function show(BukuPersediaan $bukuPersediaan)
    {
        $bukuPersediaan->load(['transaksiPembelian', 'transaksiPenjualan']);
        return view('bendahara.buku-besar-persediaan.show', compact('bukuPersediaan'));
    }

	public function edit(BukuPersediaan $bukuPersediaan)
	{
		[$transaksiPembelian, $transaksiPenjualan] = $this->getTransaksiPersediaan();

		return view('bendahara.buku-besar-persediaan.create', [
			'bukuPersediaan' => $bukuPersediaan,
			'transaksiPembelian' => $transaksiPembelian,
			'transaksiPenjualan' => $transaksiPenjualan,
		]);
	}

    public function update(Request $request, BukuPersediaan $bukuPersediaan)
	{
		$validated = $this->validateData($request);

		$duplikat = BukuPersediaan::where('kode_barang', $validated['kode_barang'])
			->where('periode', $validated['periode'])
			->where('id', '!=', $bukuPersediaan->id)
			->exists();

		if ($duplikat) {
			return redirect()
				->back()
				->withInput()
				->withErrors([
					'kode_barang' => "Barang {$validated['kode_barang']} sudah ada pada periode {$validated['periode']}."
				]);
		}

		// FIX: hapus assignment — hitungLabaRugi modifikasi by reference
		$this->hitungLabaRugi($validated);

		$bukuPersediaan->update($validated);

		return redirect()
			->route('bendahara.buku-besar-persediaan.index')
			->with('success', "Data persediaan {$validated['nama_barang']} berhasil diperbarui.");
	}

    public function destroy(BukuPersediaan $bukuPersediaan)
    {
        $nama = $bukuPersediaan->nama_barang;
        $bukuPersediaan->delete();

        return redirect()->route('bendahara.buku-besar-persediaan.index')
            ->with('success', "Data persediaan {$nama} berhasil dihapus.");
    }

    public function export(Request $request)
    {
        $type           = $request->query('export', 'pdf');
        $tanggalMulai   = $request->query('tanggal_mulai',   now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->query('tanggal_selesai', now()->endOfMonth()->toDateString());

        // FIX #3: Tambah orderBy('tanggal') agar konsisten dengan index
        $items  = $this->getItems($tanggalMulai, $tanggalSelesai);
        $totals = $this->hitungTotals($items);

        if ($type === 'pdf') {
            $pdf = Pdf::loadView(
                'bendahara.buku-besar-persediaan.export-pdf',
                array_merge(compact('items', 'tanggalMulai', 'tanggalSelesai'), $totals)
            )->setPaper('a4', 'landscape');

            return $pdf->download('buku-besar-persediaan.pdf');
        }

        if ($type === 'excel') {
            return Excel::download(
                new BukuBesarPersediaanExport(
                    $items,
                    $totals['totalSaldoAwal'],
                    $totals['totalPembelian'],
                    $totals['totalHpp'],
                    $totals['totalPenjualan'],
                    $totals['totalSaldoAkhir'],
                    $totals['totalKeuntungan'],
                    $totals['totalKerugian'],
                ),
                'buku-besar-persediaan.xlsx'
            );
        }

        abort(404);
    }

    private function getItems(string $mulai, string $selesai)
    {
        return BukuPersediaan::with(['transaksiPembelian', 'transaksiPenjualan'])
            ->whereBetween('tanggal', [$mulai, $selesai])
            ->orderBy('kode_barang')
            ->orderBy('tanggal')   // FIX #3: konsisten di index & export
            ->get();
    }

    private function hitungTotals($items): array
    {
        return [
            'totalSaldoAwal'  => $items->sum(fn ($i) => $i->saldo_awal),
            'totalPembelian'  => $items->sum(fn ($i) => $i->total_pembelian),
            'totalHpp'        => $items->sum(fn ($i) => $i->total_hpp),
            'totalPenjualan'  => $items->sum(fn ($i) => $i->total_penjualan),
            'totalSaldoAkhir' => $items->sum(fn ($i) => $i->saldo_akhir),
            'totalKeuntungan' => $items->sum('keuntungan'),
            'totalKerugian'   => $items->sum('kerugian'),
        ];
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_barang'            => 'required|string|max:255',
            'kode_barang'            => 'required|string|max:50',
            'satuan'                 => 'required|string|max:20',
            'periode'                => ['required', 'string', 'max:7', 'regex:/^\d{4}-\d{2}$/'],
            'tanggal'                => 'required|date',

            'stok_awal'              => 'required|integer|min:0',
            'harga_awal'             => 'required|numeric|min:0',

            'transaksi_pembelian_id' => 'nullable|exists:transaksis,id',
            'pembelian_pcs'          => 'nullable|integer|min:0',
            'harga_pembelian'        => 'nullable|numeric|min:0',

            'hpp_per_pcs'            => 'nullable|numeric|min:0',

            'transaksi_penjualan_id' => 'nullable|exists:transaksis,id',
            'penjualan_pcs'          => 'nullable|integer|min:0',
            'harga_penjualan'        => 'nullable|numeric|min:0',

            // FIX #2: min tidak di-set supaya nilai 0 bisa masuk
            'keuntungan'             => 'nullable|numeric',
            'kerugian'               => 'nullable|numeric',

            'keterangan'             => 'nullable|string|max:1000',
        ]);
    }

    private function hitungLabaRugi(array &$data): void
    {
        $hargaJual = (float) ($data['harga_penjualan'] ?? 0);
        $hpp       = (float) ($data['hpp_per_pcs']     ?? 0);
        $qty       = (int)   ($data['penjualan_pcs']   ?? 0);
        $selisih   = $hargaJual - $hpp;

        if ($data['keuntungan'] === null && $data['kerugian'] === null) {
            if ($selisih > 0) {
                $data['keuntungan'] = $selisih * $qty;
                $data['kerugian']   = 0;
            } elseif ($selisih < 0) {
                $data['kerugian']   = abs($selisih) * $qty;
                $data['keuntungan'] = 0;
            } else {
                $data['keuntungan'] = 0;
                $data['kerugian']   = 0;
            }
        }
    }

    private function getTransaksiPersediaan(): array
    {
        $akunPersediaan = Akun::where('nama_akun', 'LIKE', '%persediaan%')
            ->pluck('id');

        $transaksiPembelian = Transaksi::with(['akunDebet', 'akunKredit'])  // FIX #4
            ->whereIn('akun_debet_id', $akunPersediaan)
            ->orderBy('tanggal', 'desc')
            ->get();

        $transaksiPenjualan = Transaksi::with(['akunDebet', 'akunKredit'])  // FIX #4
            ->whereIn('akun_kredit_id', $akunPersediaan)
            ->orderBy('tanggal', 'desc')
            ->get();

        return [$transaksiPembelian, $transaksiPenjualan];
    }
}