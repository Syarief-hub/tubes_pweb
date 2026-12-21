<?php

namespace App\Http\Controllers\witers;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WitersController extends Controller
{
    public function dashboard(): View
    {
        $pesanans = Pesanan::with('details.menu')
            ->where('status', 'diproses')
            ->oldest()
            ->get();

        return view('witers.dashboard', compact('pesanans'));
    }

    public function history(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $tanggal = $filters['tanggal'] ?? now('Asia/Makassar')->toDateString();

        $query = Pesanan::with('details.menu')
            ->where('status', 'selesai')
            ->whereDate('updated_at', $tanggal);

        if (! empty($filters['q'])) {
            $cari = $filters['q'];

            $query->where(function ($subQuery) use ($cari) {
                $subQuery->where('kode_unik', 'like', "%{$cari}%")
                    ->orWhere('no_meja', 'like', "%{$cari}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$cari}%");
            });
        }

        $pesanans = $query->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $jumlahSelesai = Pesanan::query()
            ->where('status', 'selesai')
            ->whereDate('updated_at', now('Asia/Makassar')->toDateString())
            ->count();

        return view('witers.history', compact(
            'pesanans',
            'tanggal',
            'jumlahSelesai',
        ));
    }

    public function show(Pesanan $pesanan): View
    {
        abort_unless(
            in_array($pesanan->status, ['diproses', 'selesai'], true),
            404
        );

        $pesanan->load('details.menu', 'kasir');

        return view('witers.detail', compact('pesanan'));
    }

    public function selesai(Pesanan $pesanan): RedirectResponse
    {
        $updated = Pesanan::query()
            ->whereKey($pesanan->id)
            ->where('status', 'diproses')
            ->update(['status' => 'selesai']);

        if ($updated === 0) {
            return back()->with('error', 'Pesanan ini sudah tidak aktif.');
        }

        return redirect()
            ->route('witers.dashboard')
            ->with('success', "Pesanan {$pesanan->kode_unik} berhasil ditandai selesai.");
    }
}
