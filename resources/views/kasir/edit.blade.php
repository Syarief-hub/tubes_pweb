@extends('kasir.layout')

@section('konten')
    <div class="space-y-6">
        <div>
            <a href="{{ route('kasir.index') }}" class="text-caramel hover:underline">
                &larr; Kembali ke antrean
            </a>

            <h2 class="mt-4 text-2xl font-bold">
                Edit Pesanan {{ $pesanan->kode_unik }}
            </h2>

            <p class="text-espresso/70">
                {{ $pesanan->nama_pelanggan }}
                · Meja {{ $pesanan->no_meja }}
                · {{ $pesanan->metode_bayar }}
            </p>
        </div>

        @if (session('pesan'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('pesan') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-lg border-l-4 border-chestnut bg-white px-4 py-3">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            <section class="space-y-4">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('kasir.edit', $pesanan) }}"
                        class="rounded-lg px-3 py-1.5 {{ request('kategori') ? 'border border-caramel text-caramel' : 'bg-chestnut text-white' }}">
                        Semua
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('kasir.edit', ['pesanan' => $pesanan->id, 'kategori' => $category->id]) }}"
                            class="rounded-lg px-3 py-1.5 {{ request('kategori') == $category->id ? 'bg-chestnut text-white' : 'border border-caramel text-caramel' }}">
                            {{ $category->nama_kategori }}
                        </a>
                    @endforeach
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                    @forelse ($menus as $menu)
                        <form action="{{ route('kasir.tambah-item', $pesanan) }}" method="POST" class="min-w-0">
                            @csrf
                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                            <button type="submit" @disabled(!$menu->is_available)
                                class="relative w-full overflow-hidden rounded-xl bg-white text-left shadow-sm transition hover:shadow-md disabled:cursor-not-allowed disabled:opacity-50 {{ isset($jumlah[$menu->id]) ? 'ring-2 ring-chestnut' : '' }}">
                                @if ($menu->gambar)
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}"
                                        class="h-28 w-full object-cover">
                                @else
                                    <div class="flex h-28 w-full items-center justify-center bg-caramel/15 text-3xl">
                                        ☕
                                    </div>
                                @endif

                                @if (isset($jumlah[$menu->id]))
                                    <span
                                        class="absolute right-2 top-2 rounded-full bg-chestnut px-2 py-0.5 text-xs font-bold text-white">
                                        ×{{ $jumlah[$menu->id] }}
                                    </span>
                                @endif

                                @unless ($menu->is_available)
                                    <span
                                        class="absolute left-2 top-2 rounded-full bg-espresso px-2 py-0.5 text-xs font-bold text-white">
                                        Habis
                                    </span>
                                @endunless

                                <div class="p-3">
                                    <p class="font-semibold">{{ $menu->nama_menu }}</p>
                                    <p class="text-sm text-chestnut">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                            </button>
                        </form>
                    @empty
                        <p class="col-span-full rounded-lg bg-white p-6 text-center text-espresso/60">
                            Tidak ada menu pada kategori ini.
                        </p>
                    @endforelse
                </div>
            </section>

            <aside class="space-y-4 rounded-xl bg-white p-4 text-sm shadow-sm">
                <h3 class="text-base font-bold">
                    Pesanan {{ $pesanan->kode_unik }}
                </h3>

                <div class="space-y-3">
                    @forelse ($pesanan->details as $detail)
                        <div class="flex items-center justify-between gap-3 border-b border-almond pb-3">
                            <div class="min-w-0">
                                <p class="font-medium">{{ $detail->menu->nama_menu }}</p>
                                {{-- Harga satuan · subtotal --}}
                                <p class="text-xs text-espresso/60">
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                    · Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-3">
                                {{-- Tombol −: kurangi 1, kalau qty tinggal 1 item dihapus (minta konfirmasi dulu) --}}
                                <form action="{{ route('kasir.kurang-item', [$pesanan, $detail]) }}" method="POST"
                                    @if ($detail->qty == 1) onsubmit="return confirm('Hapus menu ini dari pesanan?')" @endif>
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" aria-label="Kurangi {{ $detail->menu->nama_menu }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-caramel text-lg font-bold text-caramel hover:bg-caramel/10">
                                        −
                                    </button>
                                </form>

                                <span class="w-5 text-center font-semibold">{{ $detail->qty }}</span>

                                {{-- Tombol +: tambah 1, pakai route tambah-item yang sama dengan kartu menu --}}
                                <form action="{{ route('kasir.tambah-item', $pesanan) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $detail->menu_id }}">
                                    <button type="submit" aria-label="Tambah {{ $detail->menu->nama_menu }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg bg-chestnut text-lg font-bold text-white hover:bg-chestnut/90">
                                        +
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-espresso/60">Belum ada item dalam pesanan.</p>
                    @endforelse
                </div>

                <p class="text-xs text-espresso/60">
                    Tekan foto menu untuk menambah. Tombol − pada qty 1 menghapus item.
                </p>

                <div class="space-y-2 border-t border-caramel/20 pt-3">
                    <div class="flex justify-between">
                        <span>Total item</span>
                        <span>Rp {{ number_format($totalItem, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Pajak 10%</span>
                        <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                    </div>

                    <!-- {{-- @if ($pesanan->metode_bayar === 'non-tunai')
                        <div class="flex justify-between">
                            <span>Kode transfer</span>
                            <span>+{{ $kodeTransfer }}</span>
                        </div>
                    @endif --}} -->

                    <div class="flex justify-between border-t border-caramel/20 pt-2 font-semibold">
                        <span>Total tagihan baru</span>
                        <span>Rp {{ number_format($totalBaru, 0, ',', '.') }}</span>
                    </div>

                    @if ($dibayar === null)
                        <p class="pt-1 text-espresso/60">
                            @if ($pesanan->metode_bayar === 'non-tunai')
                                Cocokkan total tagihan baru dengan nominal di bukti transfer.
                            @else
                                Belum dibayar. Pelanggan membayar total tagihan di kasir.
                            @endif
                        </p>
                    @else
                        <div class="flex justify-between">
                            <span>Dibayar pelanggan</span>
                            <span>Rp {{ number_format($dibayar, 0, ',', '.') }}</span>
                        </div>

                        <div
                            class="flex justify-between border-t border-caramel/20 pt-2 font-bold {{ $selisih >= 0 ? 'text-green-700' : 'text-chestnut' }}">
                            <span>{{ $selisih >= 0 ? 'Kelebihan bayar' : 'Kurang bayar' }}</span>
                            <span>Rp {{ number_format(abs($selisih), 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection