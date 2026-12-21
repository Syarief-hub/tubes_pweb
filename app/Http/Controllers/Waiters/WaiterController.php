<?php

namespace App\Http\Controllers\Waiters;

use App\Http\Controllers\Controller;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WaiterController extends Controller
{
    /**
     * Menampilkan seluruh pesanan yang siap diantarkan.
     */
    public function index()
    {
        $pesanans = Pesanan::with(['details.menu'])
            ->where('status', 'diproses')
            ->oldest('created_at')
            ->get();

        // Menghitung jumlah macam menu dan total porsi.
        $pesanans->each(function ($pesanan) {
            $pesanan->total_macam_menu = $pesanan->details->count();

            $pesanan->total_porsi = $pesanan->details->sum('qty');
        });

        $totalPesananAktif = $pesanans->count();

        return view('waiters.pesanan-aktif', compact(
            'pesanans',
            'totalPesananAktif'
        ));
    }

    /**
     * Mengubah status pesanan menjadi selesai.
     */
    public function selesaikan($id)
    {
        DB::transaction(function () use ($id) {
            $pesanan = Pesanan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan belum diselesaikan.
            abort_unless(
                $pesanan->status === 'diproses',
                403,
                'Pesanan ini sudah tidak aktif.'
            );

            $pesanan->update([
                'status' => 'selesai',
            ]);
        });

        return redirect()
            ->route('waiter.pesanan-aktif')
            ->with('success', 'Pesanan berhasil ditandai selesai.');
    }

    public function riwayat(Request $request)
    {
        // Tanggal default adalah hari ini.
        $tanggal = $request->input('tanggal', now()->toDateString());

        // Pencarian berdasarkan kode pesanan atau nomor meja.
        $keyword = $request->input('search');

        $query = Pesanan::with(['details.menu'])
            ->where('status', 'selesai')
            ->whereDate('updated_at', $tanggal);

        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('kode_unik', 'like', "%{$keyword}%")
                    ->orWhere('no_meja', 'like', "%{$keyword}%");
            });
        }

        $pesanans = $query
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $pesanans->getCollection()->each(function ($pesanan) {
            $pesanan->total_macam_menu = $pesanan->details->count();

            $pesanan->total_porsi = $pesanan->details->sum('qty');
        });

        // Jumlah seluruh pesanan selesai pada tanggal yang dipilih.
        $totalPesananSelesai = Pesanan::where('status', 'selesai')
            ->whereDate('updated_at', $tanggal)
            ->count();

        return view('waiters.riwayat', compact(
            'pesanans',
            'tanggal',
            'keyword',
            'totalPesananSelesai'
        ));
    }

    public function detailRiwayat(Pesanan $pesanan)
    {
        // Hanya pesanan yang sudah selesai boleh dilihat melalui halaman ini.
        abort_unless($pesanan->status === 'selesai', 404);

        $pesanan->load(['details.menu']);

        $totalMacamMenu = $pesanan->details->count();

        $totalPorsi = $pesanan->details->sum('qty');

        return view('waiters.detail-riwayat', compact(
            'pesanan',
            'totalMacamMenu',
            'totalPorsi'
        ));
    }
}
