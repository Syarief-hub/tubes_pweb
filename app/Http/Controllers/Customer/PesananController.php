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
        // Mengambil waktu kedaluwarsa riwayat pesanan
        $expiresAt = (int) session(
            'history_exp',
            0
        );

        // Menghapus riwayat jika sudah melewati 12 jam
        if ($expiresAt > 0 && $expiresAt <= now()->timestamp) {
            session()->forget([
                'customer_order_ids',
                'history_exp',
            ]);
        }

        // Mengambil array ID pesanan dari session
        $orderIds = session('customer_order_ids', []);

        if (!is_array($orderIds)) {
            $orderIds = [];
        }

        // Memastikan seluruh ID berupa integer positif
        $orderIds = array_values(array_unique(
            array_filter(
                array_map('intval', $orderIds),
                fn($id) => $id > 0
            )
        ));

        // Mengambil pesanan beserta detail menu
        $pesananHistory = Pesanan::with([
            'details.menu',
        ])
            ->whereIn('id', $orderIds)
            ->latest('created_at')
            ->get();

        return view(
            'customer.pesanan',
            compact('pesananHistory')
        );
    }

    // Mencari pesanan berdasarkan kode unik
    // public function search(Request $request)
    // {
    //     // 1. Validasi kode unik
    //     $validated = $request->validate([
    //         'kode_unik' => [
    //             'required',
    //             'string',
    //             'regex:/^RQR-[A-Za-z0-9]{8}$/',
    //         ],
    //     ], [
    //         'kode_unik.required' => 'Masukkan kode unik pesanan.',
    //         'kode_unik.regex' => 'Format kode tidak sesuai. Contoh: RQR-8K4M2X9P.',
    //     ]);

    //     // 2. Membersihkan dan menyeragamkan kode
    //     $kodeUnik = Str::upper(trim($validated['kode_unik']));

    //     // 3. Mencari pesanan beserta detail dan menu
    //     $pesanan = Pesanan::with([
    //         'details.menu'
    //     ])
    //         ->where('kode_unik', $kodeUnik)
    //         ->first();

    //     // 4. Memeriksa apakah pesanan ditemukan
    //     if (!$pesanan) {
    //         return redirect()
    //             ->route('customer.pesanan')
    //             ->withInput()
    //             ->with('error', 'Pesanan tidak ditemukan. Periksa kembali kode unik Anda.');
    //     }

    //     // 5. Mengirim data pesanan ke View
    //     return view('customer.pesanan', compact('pesanan'));
    // }
}
