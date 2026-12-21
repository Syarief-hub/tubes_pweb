@extends('witers.layout')

@section('title', 'Detail Pesanan ' . $pesanan->kode_unik)

@section('konten')
    @php
        $isHistory = $pesanan->status === 'selesai';
        $jumlahMenu = $pesanan->details->count();
        $jumlahPorsi = $pesanan->details->sum('qty');
    @endphp

    <div class="space-y-5">
        <a href="{{ route($isHistory ? 'witers.history' : 'witers.dashboard') }}"
            class="inline-flex items-center gap-1 text-sm font-semibold text-[#93451f] hover:underline">
            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>
            Kembali ke {{ $isHistory ? 'Riwayat Selesai' : 'Pesanan Aktif' }}
        </a>

        <section class="flex flex-wrap items-center justify-between gap-5 rounded-xl border border-[#eaded6] bg-white p-5">
            <div class="flex flex-wrap items-center gap-4">
                <div class="rounded-xl bg-[#a93800] px-6 py-3 text-center text-white">
                    <p class="text-xs tracking-wide">NOMOR MEJA</p>
                    <p class="text-2xl font-bold">
                        MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </div>

                <div>
                    <p class="font-semibold">{{ $pesanan->nama_pelanggan }}</p>
                    <p class="mt-1 text-sm text-stone-600">
                        <span class="rounded-md bg-[#fff4ee] px-2 py-0.5 font-semibold text-[#93451f]">
                            {{ $pesanan->kode_unik }}
                        </span>
                        <span class="ml-2">
                            {{ $pesanan->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }} WITA
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <span
                    class="flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    <span class="material-symbols-outlined text-sm" aria-hidden="true">check_circle</span>
                    {{ $isHistory ? 'Selesai' : 'Pesanan Aktif' }}
                </span>
                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    Pembayaran Terverifikasi
                </span>
            </div>
        </section>

        <section
            class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#f2c5ad] bg-[#fff0e8] p-5">
            <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-[#a93800]" aria-hidden="true">verified_user</span>
                <div>
                    <h2 class="font-bold">Verifikasi Pelanggan</h2>
                    <p class="mt-1 text-sm text-stone-600">
                        Pastikan nama pelanggan dan nomor meja sesuai sebelum menyerahkan pesanan.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-5 rounded-lg border border-[#eaded6] bg-white p-4 text-sm">
                <div>
                    <p class="text-xs text-stone-500">Nama Pelanggan</p>
                    <p class="font-semibold">{{ $pesanan->nama_pelanggan }}</p>
                </div>
                <div>
                    <p class="text-xs text-stone-500">Meja</p>
                    <p class="font-semibold text-[#a93800]">
                        MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-stone-500">Kode Pesanan</p>
                    <p class="font-semibold">{{ $pesanan->kode_unik }}</p>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-3">
            <section class="overflow-hidden rounded-xl border border-[#eaded6] bg-white lg:col-span-2">
                <div class="flex items-center justify-between bg-[#fff4ee] px-5 py-4">
                    <h2 class="font-bold">Menu Pesanan</h2>
                    <span class="text-sm text-stone-600">
                        {{ $jumlahMenu }} Macam · {{ $jumlahPorsi }} Porsi
                    </span>
                </div>

                @foreach ($pesanan->details as $detail)
                    <article class="flex gap-4 border-t border-[#f0e5df] px-5 py-4">
                        <div class="relative h-14 w-14 shrink-0 overflow-hidden rounded-lg bg-[#f7eee8]">
                            <div class="flex h-full items-center justify-center text-stone-400">
                                <span class="material-symbols-outlined" aria-hidden="true">restaurant</span>
                            </div>
                            @if ($detail->menu?->gambar)
                                <img src="{{ asset('storage/' . $detail->menu->gambar) }}" alt="{{ $detail->menu->nama_menu }}"
                                    class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex justify-between gap-3">
                                <div>
                                    <h3 class="font-semibold">
                                        {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                                    </h3>
                                    <p class="mt-1 text-xs text-stone-500">
                                        {{ $detail->qty }}x · Rp
                                        {{ number_format($detail->harga_satuan, 0, ',', '.') }} / porsi
                                    </p>
                                </div>
                                <p class="shrink-0 font-semibold">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- Catatan dapur di database per pesanan, bukan per item,
                jadi ditampilkan sekali di sini. --}}
                @if ($pesanan->catatan_dapur)
                    <div class="border-t border-[#f0e5df] px-5 py-4">
                        <p class="flex items-center gap-2 text-sm font-semibold">
                            <span class="material-symbols-outlined text-lg text-[#a93800]"
                                aria-hidden="true">sticky_note_2</span>
                            Catatan Dapur
                        </p>
                        <p class="mt-2 rounded-lg bg-[#fff0e8] px-3 py-2 text-sm text-stone-700">
                            "{{ $pesanan->catatan_dapur }}"
                        </p>
                    </div>
                @endif
            </section>

            <aside class="rounded-xl border border-[#eaded6] bg-white p-5">
                <h2 class="font-bold">Ringkasan Pesanan</h2>

                <dl class="mt-4 space-y-4 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-600">Total Macam Menu</dt>
                        <dd class="font-semibold">{{ $jumlahMenu }} Macam</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-600">Total Porsi</dt>
                        <dd class="font-semibold">{{ $jumlahPorsi }} Porsi</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-600">Kasir</dt>
                        <dd class="font-semibold">{{ $pesanan->kasir?->name ?? '-' }}</dd>
                    </div>
                    @if ($isHistory)
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-600">Diantar oleh</dt>
                            <dd class="font-semibold">{{ $pesanan->witers?->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-stone-600">Waktu Selesai</dt>
                            <dd class="font-semibold">
                                {{ ($pesanan->diantar_at ?? $pesanan->updated_at)->timezone('Asia/Makassar')->format('H:i') }}
                                WITA
                            </dd>
                        </div>
                    @endif
                    <div class="flex justify-between gap-3">
                        <dt class="text-stone-600">Status Pembayaran</dt>
                        <dd>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                Pembayaran Terverifikasi
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-3 border-t border-[#eaded6] pt-4 text-base">
                        <dt class="font-semibold">Total Tagihan</dt>
                        <dd class="font-bold text-[#a93800]">
                            Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                @unless ($isHistory)
                    <form method="POST" action="{{ route('witers.selesai', $pesanan) }}" class="mt-5"
                        onsubmit="return confirm('Tandai pesanan {{ $pesanan->kode_unik }} selesai diantar ke meja {{ $pesanan->no_meja }}?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">check_circle</span>
                            Tandai Selesai
                        </button>
                    </form>
                @endunless
            </aside>
        </div>
    </div>
@endsection