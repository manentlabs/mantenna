<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;

class WilayahController extends Controller
{
    // Fungsi ini khusus melayani request AJAX dari JavaScript
    public function getDesa($kecamatan)
	{
		try {
			$namaKec = urldecode($kecamatan);
			// Pastikan tabel 'wilayah' punya kolom 'kecamatan' dan 'desa'
			$desas = \App\Models\Wilayah::daftarDesa($namaKec);
			return response()->json($desas);
		} catch (\Exception $e) {
			// Ini akan membantu Anda melihat error di tab 'Preview' pada Network Tab
			return response()->json(['error' => $e->getMessage()], 500);
		}
	}
}