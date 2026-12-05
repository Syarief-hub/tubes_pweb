<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    // Menampilkan halaman pesanan
    public function index()
    {
        return view('customer.pesanan');
    }

    // Mencari pesanan berdasarkan kode unik
    public function search(Request $request)
    {
        // 1. Validasi kode unik
        $validated = $request->validate([
            'kode_unik' => [
                'required',
                'string',
                'regex:/^RQR-[A-Za-z0-9]{8}$/',
            ],
        ], [
            'kode_unik.required' => 'Masukkan kode unik pesanan.',
            'kode_unik.regex' => 'Format kode tidak sesuai. Contoh: RQR-8K4M2X9P.',
        ]);

        // 2. Membersihkan dan menyeragamkan kode
        $kodeUnik = Str::upper(trim($validated['kode_unik']));

        // 3. Mencari pesanan beserta detail dan menu
        $pesanan = Pesanan::with([
            'detailPesanans.menu'
        ])
        ->where('kode_unik', $kodeUnik)
        ->first();

        // 4. Memeriksa apakah pesanan ditemukan
        if (!$pesanan) {
            return redirect()
                ->route('customer.pesanan')
                ->withInput()
                ->with('error', 'Pesanan tidak ditemukan. Periksa kembali kode unik Anda.');
        }

        // 5. Mengirim data pesanan ke View
        return view('customer.pesanan', compact('pesanan'));
    }
}
