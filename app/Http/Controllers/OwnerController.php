<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;

class OwnerController extends Controller
{
    public function index()
    {
        $orders = Pesanan::query()
            ->whereIn('status', ['diproses', 'selesai']);

        $total = (clone $orders)->sum('total_tagihan');
        $selesai = (clone $orders)->where('status', 'selesai')->count();

        $transactions = (clone $orders)
            ->latest('created_at')
            ->paginate(10);

        $kasirs = User::query()
            ->where('role', 'kasir')
            ->withCount('pesanans')
            ->orderByDesc('pesanans_count')
            ->orderBy('name')
            ->get();

        return view('owner.dashboard', compact(
            'total',
            'selesai',
            'transactions',
            'kasirs',
        ));
    }
}