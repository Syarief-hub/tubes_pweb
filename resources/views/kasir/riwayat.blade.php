@extends('kasir.layout')

@section('title', 'Riwayat Pesanan')

@section('konten')

    <h2 class="text-2xl font-bold mb-6">Riwayat Pesanan</h2>

    <div class="flex flex-wrap gap-2 mb-4">
        <a href="{{ route('kasir.riwayat', ['status' => 'diproses']) }}"
            class="rounded-lg px-4 py-2 text-sm {{ $status === 'diproses' ? 'bg-chestnut text-white' : 'bg-white' }}">
            Sedang Diproses
        </a>
        <a href="{{ route('kasir.riwayat', ['status' => 'selesai']) }}"
            class="rounded-lg px-4 py-2 text-sm {{ $status === 'selesai' ? 'bg-chestnut text-white' : 'bg-white' }}">
            Selesai
        </a>
        <a href="{{ route('kasir.riwayat', ['status' => 'batal']) }}"
            class="rounded-lg px-4 py-2 text-sm {{ $status === 'batal' ? 'bg-chestnut text-white' : 'bg-white' }}">
            Ditolak
        </a>
    </div>

    {{-- Form filter: dikirim lewat GET, jadi muncul di URL --}}
    <form method="GET" action="{{ route('kasir.riwayat') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="hidden" name="status" value="{{ $status }}">

        @if ($status !== 'diproses')
            <input type="date" name="tanggal" value="{{ $tanggal }}"
                class="rounded-lg border border-caramel/40 bg-white px-3 py-2 text-sm">
        @endif

        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode / nama pelanggan"
            class="rounded-lg border border-caramel/40 bg-white px-3 py-2 text-sm">
        <button type="submit" class="bg-chestnut text-white rounded-lg px-4 py-2 text-sm cursor-pointer">Cari</button>

        @if ($tanggal || request('cari'))
            <a href="{{ route('kasir.riwayat', ['status' => $status]) }}"
                class="rounded-lg bg-white px-4 py-2 text-sm">Reset</a>
        @endif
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
                    {{-- Tab Selesai tidak punya aksi, jadi kolomnya disembunyikan --}}
                    @if ($status !== 'selesai')
                        <th class="px-4 py-3">Aksi</th>
                    @endif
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
                        <td class="px-4 py-3">{{ $pesanan->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA</td>
                        @if ($status !== 'selesai')
                            <td class="px-4 py-3 space-y-2">
                                @if ($pesanan->status === 'diproses')
                                    <form method="POST" action="{{ route('kasir.selesai', $pesanan) }}"
                                        onsubmit="return confirm('Tandai pesanan {{ $pesanan->kode_unik }} selesai?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" style="width: 100px"
                                            class="bg-green-700 text-white hover:bg-green-800 rounded-lg px-3 py-1.5 text-xs cursor-pointer">
                                            Tandai selesai
                                        </button>
                                    </form>
                                @endif

                                {{-- Undo: kembalikan ke antrean kalau kasir salah validasi --}}
                                <form method="POST" action="{{ route('kasir.undo', $pesanan) }}"
                                    onsubmit="return confirm('Kembalikan pesanan {{ $pesanan->kode_unik }} ke antrean?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" style="width: 100px"
                                        class="bg-red-700 text-white hover:bg-red-800 rounded-lg px-3 py-1.5 text-xs cursor-pointer">
                                        Batalkan
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $status === 'selesai' ? 9 : 10 }}" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada riwayat pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection