@extends('kasir.layout')

@section('konten')
    <a href="/kasir" class="text-caramel hover:underline">&larr; Kembali ke antrean</a>

    <h2 class="text-2xl font-bold mt-4">Edit Pesanan {{ $pesanan->kode_unik }}</h2>
    <p class="mb-6 text-espresso/70">
        {{ $pesanan->nama_pelanggan }} · Meja {{ $pesanan->no_meja }} · {{ $pesanan->metode_bayar }}
    </p>

    <div class="flex gap-6 items-start">

        {{-- ===== Kiri: tab kategori + grid menu ===== --}}
        <div class="flex-1">

            {{-- Tab kategori: link biasa dengan ?kategori= --}}
            <div class="flex gap-2 mb-4">
                <a href="/kasir/{{ $pesanan->id }}/edit"
                   class="rounded-lg px-3 py-1.5 {{ request('kategori') ? 'border border-caramel text-caramel' : 'bg-chestnut text-white' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a href="/kasir/{{ $pesanan->id }}/edit?kategori={{ $category->id }}"
                       class="rounded-lg px-3 py-1.5 {{ request('kategori') == $category->id ? 'bg-chestnut text-white' : 'border border-caramel text-caramel' }}">
                        {{ $category->nama_kategori }}
                    </a>
                @endforeach
            </div>

            {{-- Grid kartu menu: tekan kartu = tambah 1 --}}
            <div class="grid grid-cols-4 gap-4">
                @foreach ($menus as $menu)
                    <form action="/kasir/{{ $pesanan->id }}/item" method="POST">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                        <button @disabled(! $menu->is_available)
                                class="relative w-full text-left bg-white rounded-xl shadow-sm overflow-hidden
                                       disabled:opacity-50
                                       {{ isset($jumlah[$menu->id]) ? 'ring-2 ring-chestnut' : '' }}">

                            {{-- Foto menu, atau placeholder kalau belum ada --}}
                            @if ($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}"
                                     class="w-full h-28 object-cover">
                            @else
                                <div class="w-full h-28 bg-caramel/15 flex items-center justify-center text-3xl">☕</div>
                            @endif

                            {{-- Badge jumlah di pesanan --}}
                            @isset($jumlah[$menu->id])
                                <span class="absolute top-2 right-2 bg-chestnut text-white text-xs font-bold rounded-full px-2 py-0.5">
                                    ×{{ $jumlah[$menu->id] }}
                                </span>
                            @endisset

                            @if (! $menu->is_available)
                                <span class="absolute top-2 left-2 bg-espresso text-almond text-xs font-bold rounded-full px-2 py-0.5">
                                    Habis
                                </span>
                            @endif

                            <div class="p-3">
                                <p class="font-semibold">{{ $menu->nama_menu }}</p>
                                <p class="text-sm text-chestnut">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        {{-- ===== Kanan: panel pesanan ===== --}}
        <div class="w-[360px] bg-white rounded-xl shadow-sm p-4 space-y-3 text-sm">
            <h3 class="text-base font-bold">Pesanan {{ $pesanan->kode_unik }}</h3>

            @forelse ($pesanan->details as $detail)
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $detail->menu->nama_menu }}</p>
                        <p class="text-xs text-espresso/60">
                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }} ·
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        {{-- Tombol −: qty 1 berarti hapus --}}
                        <form action="/kasir/{{ $pesanan->id }}/item/{{ $detail->id }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="w-7 h-7 border border-caramel text-caramel rounded-lg font-bold">−</button>
                        </form>

                        <span class="font-semibold w-4 text-center">{{ $detail->qty }}</span>

                        {{-- Tombol +: sama dengan menekan kartu menu --}}
                        <form action="/kasir/{{ $pesanan->id }}/item" method="POST">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $detail->menu_id }}">
                            <button class="w-7 h-7 bg-chestnut text-white rounded-lg font-bold">+</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-espresso/60">Belum ada item.</p>
            @endforelse

            <p class="text-xs text-espresso/60">Tekan foto menu untuk menambah. Tombol − pada qty 1 menghapus item.</p>

            {{-- Ringkasan --}}
            <div class="border-t border-caramel/20 pt-2 space-y-1">
                <div class="flex justify-between">
                    <span>Total item</span>
                    <span>Rp {{ number_format($totalItem, 0, ',', '.') }}</span>
                </div>

                @if ($pesanan->metode_bayar == 'non-tunai')
                    <div class="flex justify-between">
                        <span>Kode transfer</span>
                        <span>+{{ $kodeTransfer }}</span>
                    </div>
                @endif

                <div class="flex justify-between font-semibold border-t border-caramel/20 pt-1">
                    <span>Total tagihan baru</span>
                    <span>Rp {{ number_format($totalBaru, 0, ',', '.') }}</span>
                </div>

                @if ($dibayar === null)
                    <p class="text-espresso/60 pt-1">Belum dibayar. Pelanggan membayar total di atas di kasir.</p>
                @else
                    <div class="flex justify-between">
                        <span>Dibayar pelanggan</span>
                        <span>Rp {{ number_format($dibayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-base border-t border-caramel/20 pt-1
                                {{ $selisih >= 0 ? 'text-green-700' : 'text-chestnut' }}">
                        <span>{{ $selisih >= 0 ? 'Kelebihan Bayar' : 'Kurang Bayar' }}</span>
                        <span>Rp {{ number_format(abs($selisih), 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection