@extends('customer.layouts')

@section('title', 'Pesanan - Resto QR')
@section('subtitle', 'Status Pesanan')

@section('content')
    <div class="mx-auto w-full max-w-md space-y-5 px-4 py-5 pb-28">

        {{-- JUDUL HALAMAN --}}
        <div>
            <h2 class="text-xl font-bold tracking-tight text-[#29211e]">
                Pesanan Saya
            </h2>
            <p class="mt-1 text-sm leading-relaxed text-[#80675b]">
                Pantau status dan lihat rincian pesanan Anda di sini.
            </p>
        </div>

        @php
            $statusInfo = [
                'menunggu_pembayaran' => [
                    'label' => 'Menunggu Pembayaran',
                    'description' => 'Pesanan telah dibuat dan menunggu pembayaran.',
                    'badge' => 'bg-white/15 text-white',
                    'dot' => 'bg-orange-200',
                ],
                'menunggu_validasi' => [
                    'label' => 'Menunggu Validasi',
                    'description' => 'Bukti pembayaran sedang menunggu pemeriksaan kasir.',
                    'badge' => 'bg-white/15 text-white',
                    'dot' => 'bg-amber-200',
                ],
                'diproses' => [
                    'label' => 'Diproses di Dapur',
                    'description' => 'Pembayaran telah dikonfirmasi dan pesanan sedang diproses.',
                    'badge' => 'bg-white/15 text-white',
                    'dot' => 'bg-purple-200',
                ],
                'selesai' => [
                    'label' => 'Pesanan Selesai',
                    'description' => 'Pesanan telah selesai. Terima kasih telah berkunjung.',
                    'badge' => 'bg-white/15 text-white',
                    'dot' => 'bg-emerald-200',
                ],
                'batal' => [
                    'label' => 'Pesanan Dibatalkan',
                    'description' => 'Pesanan ini telah dibatalkan.',
                    'badge' => 'bg-white/15 text-white',
                    'dot' => 'bg-red-200',
                ],
            ];

            $orders = $pesananHistory ?? collect();
        @endphp

        {{-- RIWAYAT PESANAN --}}
        <section class="space-y-6">
            <div class="flex items-center justify-between px-1">
                <h3 class="text-base font-bold text-[#29211e]">
                    Riwayat Pesanan
                </h3>
                <span class="rounded-full bg-[#fff0e8] px-3 py-1 text-[11px] font-semibold text-[#a93800]">
                    {{ $orders->count() }} pesanan
                </span>
            </div>

            @forelse ($orders as $pesanan)
                @php
                    $currentStatus = $statusInfo[$pesanan->status] ?? [
                        'label' => 'Status Pesanan',
                        'description' => 'Status pesanan belum tersedia.',
                        'badge' => 'bg-white/15 text-white',
                        'dot' => 'bg-white',
                    ];

                    $subtotalItems = (int) $pesanan->detailPesanans->sum('subtotal');
                    $totalPorsi = (int) $pesanan->detailPesanans->sum('qty');
                    $tax = (int) round($subtotalItems * 0.1);
                    $kodeNominalTransfer = max(0, (int) $pesanan->total_tagihan - $subtotalItems - $tax);

                    $isPaid =
                        $pesanan->total_dibayar !== null &&
                        (int) $pesanan->total_dibayar >= (int) $pesanan->total_tagihan;
                @endphp

                <article class="overflow-hidden rounded-2xl border border-[#f1e6e0] bg-white shadow-sm">

                    {{-- HEADER KOMPAK --}}
                    <div class="bg-gradient-to-br from-[#b94705] to-[#873006] px-3.5 py-3 text-white">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[9px] font-semibold uppercase tracking-widest text-white/70">Kode Pesanan</p>
                                <h3 class="break-all text-base font-bold tracking-wide">{{ $pesanan->kode_unik }}</h3>
                            </div>
                            <div class="shrink-0 text-right text-[11px] leading-tight text-white/85">
                                <p>Meja {{ $pesanan->no_meja }}</p>
                                <p>{{ $pesanan->created_at->format('d/m/y · H:i') }}</p>
                            </div>
                        </div>

                        <div class="mt-2.5 flex items-start gap-2 rounded-lg bg-black/10 px-2.5 py-2">
                            <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full {{ $currentStatus['dot'] }}"></span>
                            <p class="text-[11px] leading-snug text-white/90">
                                <span class="font-semibold text-white">{{ $currentStatus['label'] }}</span>
                                · {{ $currentStatus['description'] }}
                            </p>
                        </div>
                    </div>

                    {{-- INFO PELANGGAN (satu baris) --}}
                    <div class="flex items-center justify-between gap-3 border-b border-[#f1e6e0] px-3.5 py-2.5 text-xs">
                        <p class="min-w-0 truncate text-[#29211e]">
                            <span class="text-[#8a756b]">Atas nama</span>
                            <span class="font-semibold">{{ $pesanan->nama_pelanggan }}</span>
                        </p>
                        <span
                            class="shrink-0 rounded-full bg-[#fff0e8] px-2 py-0.5 text-[10px] font-semibold text-[#a93800]">
                            {{ $pesanan->metode_bayar === 'tunai' ? 'Tunai di Kasir' : 'Transfer' }}
                        </span>
                    </div>

                    {{-- DAFTAR MENU (gaya list) --}}
                    <div class="px-3.5 pt-3">
                        <div class="mb-1 flex items-center justify-between">
                            <h3 class="text-sm font-bold text-[#29211e]">Menu Pesananmu</h3>
                            <span class="text-[10px] font-medium text-[#8a756b]">
                                {{ $pesanan->detailPesanans->count() }} macam menu
                            </span>
                        </div>

                        <ul class="divide-y divide-[#f4ebe6]">
                            @foreach ($pesanan->detailPesanans as $detail)
                                <li class="flex items-center gap-2.5 py-2">
                                    <div class="h-11 w-11 shrink-0 overflow-hidden rounded-lg bg-[#f7eee8]">
                                        @if ($detail->menu?->gambar)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($detail->menu->gambar) }}"
                                                alt="{{ $detail->menu->nama_menu }}" loading="lazy"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-lg"
                                                aria-label="Gambar menu tidak tersedia">🍽️</div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <h4 class="truncate text-[13px] font-semibold text-[#29211e]">
                                            {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                                        </h4>
                                        <p class="text-[11px] text-[#8a756b]">
                                            {{ $detail->qty }}x · Rp
                                            {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <p class="shrink-0 text-[13px] font-bold text-[#a93800]">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>

                        {{-- CATATAN DAPUR --}}
                        @if ($pesanan->catatan_dapur)
                            <div class="mt-2 flex gap-2 rounded-lg bg-[#faf3ef] px-2.5 py-2">
                                <span class="text-sm">🍴</span>
                                <p class="text-xs leading-snug text-[#382a25]">
                                    <span class="font-semibold text-[#76594e]">Catatan:</span>
                                    {{ $pesanan->catatan_dapur }}
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- RINGKASAN PEMBAYARAN --}}
                    <div class="mt-3 border-t border-dashed border-[#e5d7cf] bg-[#faf3ef] px-3.5 py-3">
                        <div class="space-y-1 text-[11px] text-[#705b52]">
                            <div class="flex justify-between">
                                <span>Subtotal ({{ $totalPorsi }} porsi)</span>
                                <span class="font-medium text-[#382a25]">Rp
                                    {{ number_format($subtotalItems, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pajak Restoran (10%)</span>
                                <span class="font-medium text-[#382a25]">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                            </div>
                            @if ($pesanan->metode_bayar === 'non-tunai' && $kodeNominalTransfer > 0)
                                <div class="flex justify-between">
                                    <span>Kode Nominal Transfer</span>
                                    <span class="font-medium text-[#382a25]">Rp
                                        {{ number_format($kodeNominalTransfer, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-2 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-[#29211e]">Total Pembayaran</p>
                                @if ($isPaid)
                                    <p class="text-[10px] font-semibold text-emerald-700">✓ Telah Dibayar Lunas</p>
                                @elseif ($pesanan->status === 'menunggu_validasi')
                                    <p class="text-[10px] font-semibold text-amber-700">Menunggu Validasi Pembayaran</p>
                                @elseif ($pesanan->status === 'menunggu_pembayaran')
                                    <p class="text-[10px] font-semibold text-orange-700">Menunggu Pembayaran</p>
                                @endif
                            </div>
                            <p class="shrink-0 text-lg font-extrabold text-[#a93800]">
                                Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#e5d7cf] bg-white p-6 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#fff0e8] text-xl">
                        🧾
                    </div>
                    <p class="mt-3 text-sm font-semibold text-[#29211e]">
                        Belum ada riwayat pesanan
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-[#80675b]">
                        Pesanan yang Anda buat akan ditampilkan di halaman ini.
                    </p>
                </div>
            @endforelse
        </section>


        {{-- HASIL PENCARIAN --}}
        @isset($pesanan)

            @php
                $statusInfo = [
                    'menunggu_pembayaran' => [
                        'label' => 'Menunggu Pembayaran',
                        'description' => 'Pesanan Anda telah dibuat dan menunggu pembayaran.',
                        'class' => 'bg-orange-100 text-orange-700',
                    ],

                    'menunggu_validasi' => [
                        'label' => 'Menunggu Validasi',
                        'description' => 'Bukti pembayaran sedang menunggu pemeriksaan kasir.',
                        'class' => 'bg-amber-100 text-amber-700',
                    ],

                    'diproses' => [
                        'label' => 'Diproses di Dapur',
                        'description' => 'Pembayaran telah dikonfirmasi dan pesanan sedang diproses.',
                        'class' => 'bg-purple-100 text-purple-700',
                    ],

                    'selesai' => [
                        'label' => 'Pesanan Selesai',
                        'description' => 'Pesanan Anda telah selesai. Terima kasih telah berkunjung.',
                        'class' => 'bg-green-100 text-green-700',
                    ],

                    'batal' => [
                        'label' => 'Pesanan Dibatalkan',
                        'description' => 'Pesanan ini telah dibatalkan.',
                        'class' => 'bg-red-100 text-red-700',
                    ],
                ];

                $currentStatus = $statusInfo[$pesanan->status];
            @endphp
        @endisset
        {{-- SATU TOMBOL AKSI --}}
        <a href="{{ route('customer.menu.default') }}"
            class="flex w-full items-center justify-center gap-2 rounded-full bg-[#a93800] px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#913100] active:scale-[.99]">
            <span aria-hidden="true" class="text-base">＋</span>
            Buat Pesanan Baru
        </a>

    </div>
@endsection
