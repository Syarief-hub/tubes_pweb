@extends('kasir.layout')

@section('title', 'Antrean Kasir')

@section('konten')

    {{-- Pesan Sukses / Notifikasi --}}
    @if (session('pesan'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg px-4 py-3 mb-6">
            {{ session('pesan') }}
        </div>
    @endif

    {{-- Pesan error validasi (misal uang kurang) --}}
    @if ($errors->any() || session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg px-4 py-3 mb-6">
            {{ $errors->first() ?? session('error') }}
        </div>
    @endif

    {{-- 1. ANTREAN VALIDASI TRANSFER --}}
    <h2 class="text-2xl font-bold mb-6">Antrean Validasi Transfer</h2>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm mb-10">
        <table class="min-w-[760px] w-full text-left text-sm">
            <thead class="bg-caramel/20 font-semibold">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Meja</th>
                    <th class="px-4 py-3">Total Tagihan</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr class="border-b border-almond hover:bg-almond/50">
                        <td class="px-4 py-3 font-mono font-semibold">{{ $pesanan->kode_unik }}</td>
                        <td class="px-4 py-3">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $pesanan->no_meja }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $pesanan->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 space-x-2 whitespace-nowrap">
                            <button type="button"
                                onclick="document.getElementById('modal-transfer-{{ $pesanan->id }}').showModal()"
                                class="rounded-lg bg-chestnut px-3 py-1.5 text-white hover:bg-chestnut/90">
                                Lihat Bukti
                            </button>
                            <a href="/kasir/{{ $pesanan->id }}/edit"
                               class="inline-block rounded-lg border border-caramel px-3 py-1.5 text-caramel hover:bg-caramel hover:text-white">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada pesanan menunggu validasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 2. ANTREAN BAYAR TUNAI (DI KASIR) --}}
    <h2 class="text-2xl font-bold mb-6">Bayar di Kasir (Tunai)</h2>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-caramel/20 font-semibold">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Meja</th>
                    <th class="px-4 py-3">Total Tagihan</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tunais as $pesanan)
                    <tr class="border-b border-almond hover:bg-almond/50">
                        <td class="px-4 py-3 font-mono font-semibold">{{ $pesanan->kode_unik }}</td>
                        <td class="px-4 py-3">{{ $pesanan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $pesanan->no_meja }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $pesanan->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 space-x-2 whitespace-nowrap">
                            <button type="button"
                                    onclick="document.getElementById('modal-tunai-{{ $pesanan->id }}').showModal()"
                                    class="bg-chestnut text-white rounded-lg px-3 py-1.5 hover:bg-chestnut/90">
                                Terima Bayar
                            </button>
                            <a href="/kasir/{{ $pesanan->id }}/edit"
                               class="inline-block border border-caramel text-caramel rounded-lg px-3 py-1.5 hover:bg-caramel hover:text-white">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-espresso/60">
                            Tidak ada pesanan tunai menunggu pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL MODAL --}}

    {{-- A. Modal Bukti Transfer --}}
    @foreach ($pesanans as $pesanan)
        <dialog id="modal-transfer-{{ $pesanan->id }}" class="m-auto w-full max-w-md rounded-xl backdrop:bg-espresso/70">
            <div class="bg-espresso text-almond flex justify-between px-5 py-3 items-center">
                <h3 class="font-semibold text-white">Bukti Transfer — {{ $pesanan->kode_unik }}</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl text-white hover:text-caramel">&times;</button>
            </div>

            <div class="p-5 space-y-3 bg-white">
                <p class="text-gray-700">{{ $pesanan->nama_pelanggan }} · Meja {{ $pesanan->no_meja }}</p>
                <p class="text-gray-700">
                    Total tagihan:
                    <span class="font-bold text-chestnut">
                        Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                    </span>
                </p>

                <img src="{{ asset('storage/' . $pesanan->bukti_transfer) }}"
                     alt="Bukti transfer {{ $pesanan->kode_unik }}"
                     class="w-full max-h-[400px] object-contain rounded-lg bg-almond">

                <div class="flex justify-end gap-3 pt-2">
                    <form action="/kasir/{{ $pesanan->id }}/tolak" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="border border-caramel text-caramel rounded-lg px-4 py-2 hover:bg-caramel hover:text-white">
                            Tolak
                        </button>
                    </form>

                    <form action="/kasir/{{ $pesanan->id }}/konfirmasi" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="bg-chestnut text-white rounded-lg px-4 py-2 hover:bg-chestnut/90">
                            Konfirmasi
                        </button>
                    </form>
                </div>
            </div>
        </dialog>
    @endforeach

    {{-- B. Modal Input Pembayaran Tunai --}}
    @foreach ($tunais as $pesanan)
        <dialog id="modal-tunai-{{ $pesanan->id }}" class="m-auto w-full max-w-md rounded-xl backdrop:bg-espresso/70">
            <div class="bg-espresso text-almond flex justify-between px-5 py-3 items-center">
                <h3 class="font-semibold text-white">Pembayaran Tunai — {{ $pesanan->kode_unik }}</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-xl text-white hover:text-caramel">&times;</button>
            </div>

            <form action="/kasir/{{ $pesanan->id }}/bayar-tunai" method="POST" class="p-5 space-y-4 bg-white">
                @csrf
                @method('PATCH')

                <div class="text-gray-700 text-sm space-y-1">
                    <p><strong>Pelanggan:</strong> {{ $pesanan->nama_pelanggan }} (Meja {{ $pesanan->no_meja }})</p>
                    <p><strong>Total Tagihan:</strong> <span class="text-base font-bold text-chestnut">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</span></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Uang yang Diterima (Rp)</label>
                    <input type="number" 
                           name="uang_diterima" 
                           min="{{ $pesanan->total_tagihan }}" 
                           placeholder="Masukkan nominal uang tunai..."
                           required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:border-chestnut text-base">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="this.closest('dialog').close()" class="border border-gray-300 rounded-lg px-4 py-2 hover:bg-gray-100">
                        Batal
                    </button>
                    <button type="submit" class="bg-green-600 text-white rounded-lg px-4 py-2 hover:bg-green-700">
                        Bayar Lunas
                    </button>
                </div>
            </form>
        </dialog>
    @endforeach

@endsection
