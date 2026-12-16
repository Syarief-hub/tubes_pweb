@extends('kasir.layout')

@section('title', 'Riwayat Pesanan')

@section('konten')

    <h2 class="text-2xl font-bold mb-6">Riwayat Pesanan</h2>

    {{-- Form filter: dikirim lewat GET, jadi muncul di URL --}}
    <form method="GET" action="{{ route('kasir.riwayat') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="date" name="tanggal" value="{{ $tanggal }}"
               class="rounded-lg border border-caramel/40 bg-white px-3 py-2 text-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode / nama pelanggan"
               class="rounded-lg border border-caramel/40 bg-white px-3 py-2 text-sm">
        <button type="submit" class="bg-chestnut text-white rounded-lg px-4 py-2 text-sm">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-[900px] w-full text-left text-sm">
            <thead class="bg-caramel/20 font-semibold">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Meja</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Kasir</th>
                    <th class="px-4 py-3">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr class="border-b border-almond align-top">
                        <td class="px-4 py-3 font-mono font-semibold">{{ $pesanan->kode_unik }}</td>
                        <td class="px-4 py-3">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $pesanan->no_meja }}</td>
                        <td class="px-4 py-3">
                            @foreach ($pesanan->details as $detail)
                                <div>{{ $detail->qty }}x {{ $detail->menu->nama_menu }}</div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ ucfirst($pesanan->metode_bayar) }}</td>
                        <td class="px-4 py-3">{{ ucfirst($pesanan->status) }}</td>
                        <td class="px-4 py-3">{{ $pesanan->kasir->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $pesanan->created_at->timezone('Asia/Jakarta')->format('H:i') }} WIB</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada riwayat pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
