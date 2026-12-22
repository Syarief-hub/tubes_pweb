<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', 'in:diproses,selesai,batal'],
        ]);

        $total = Pesanan::query()
            ->whereIn('status', ['diproses', 'selesai'])
            ->sum('total_tagihan');

        $selesai = Pesanan::query()
            ->where('status', 'selesai')
            ->count();

        $totalTransaksi = Pesanan::query()
            ->whereIn('status', ['diproses', 'selesai', 'batal'])
            ->count();

        $transactionQuery = Pesanan::query()
            ->whereIn('status', ['diproses', 'selesai', 'batal'])
            ->with('kasir');
            
        if ($search = $filters['q'] ?? null) {
            $transactionQuery->where(function ($query) use ($search) {
                $query->where('kode_unik', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhereHas('kasir', function ($kasirQuery) use ($search) {
                        $kasirQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($dari = $filters['dari'] ?? null) {
            $transactionQuery->whereDate('created_at', '>=', $dari);
        }

        if ($sampai = $filters['sampai'] ?? null) {
            $transactionQuery->whereDate('created_at', '<=', $sampai);
        }

        if ($status = $filters['status'] ?? null) {
            $transactionQuery->where('status', $status);
        }

        $transactions = $transactionQuery
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $kasirs = User::query()
            ->where('role', 'kasir')
            ->withCount([
                'pesanans' => function ($query) {
                    $query->whereIn('status', ['diproses', 'selesai']);
                },
            ])
            ->withSum([
                'pesanans as total_dibayar_sum' => function ($query) {
                    $query->whereIn('status', ['diproses', 'selesai']);
                },
            ], 'total_tagihan')
            ->orderByDesc('pesanans_count')
            ->orderBy('name')
            ->get();

        return view('owner.dashboard', compact(
            'total',
            'selesai',
            'totalTransaksi',
            'transactions',
            'kasirs',
        ));
    }
}
