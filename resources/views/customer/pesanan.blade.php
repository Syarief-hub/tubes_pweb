@extends('customer.layouts')

@section('title', 'Pesanan - Resto QR')
@section('subtitle', 'Status Pesanan')

@section('content')

    <div class="space-y-5 px-4 py-5 pb-28">

        {{-- JUDUL HALAMAN --}}
        <div>
            <h2 class="text-xl font-bold text-[#29211e]">
                Lacak Pesanan
            </h2>

            <p class="mt-1 text-sm text-[#80675b]">
                Masukkan kode unik untuk melihat perkembangan pesanan Anda.
            </p>
        </div>


        {{-- FORM PENCARIAN --}}
        <section class="rounded-2xl border border-[#f1e6e0] bg-white p-4">

            <form action="{{ route('customer.pesanan.search') }}" method="POST">
                @csrf

                <label for="kode_unik" class="mb-2 block text-sm font-semibold text-[#29211e]">
                    Kode Unik Pesanan
                </label>

                <input type="text" id="kode_unik" name="kode_unik" value="{{ old('kode_unik') }}"
                    placeholder="Contoh: RQR-8K4M2X9P" maxlength="12" required
                    class="w-full rounded-xl border border-[#eaded7] px-4 py-3 text-sm uppercase tracking-wider outline-none focus:border-[#b33d00] focus:ring-1 focus:ring-[#b33d00]">

                @error('kode_unik')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @if (session('error'))
                    <p class="mt-2 text-xs text-red-600">
                        {{ session('error') }}
                    </p>
                @endif

                <button type="submit"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-[#a93800] px-4 py-3 text-sm font-semibold text-white hover:bg-[#913100]">
                    Cari Pesanan
                    <span>→</span>
                </button>

            </form>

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


            {{-- INFORMASI STATUS --}}
            <section class="rounded-2xl border border-[#f1e6e0] bg-white p-4">

                <div class="flex items-center justify-between gap-2">

                    <div>
                        <p class="text-xs text-[#80675b]">
                            Kode Pesanan
                        </p>

                        <h3 class="mt-1 text-lg font-extrabold text-[#a93800]">
                            {{ $pesanan->kode_unik }}
                        </h3>
                    </div>

                    <span class="rounded-full px-3 py-1.5 text-[10px] font-semibold {{ $currentStatus['class'] }}">
                        {{ $currentStatus['label'] }}
                    </span>

                </div>

                <div class="mt-4 rounded-xl bg-[#faf3ef] p-3">

                    <p class="text-sm font-semibold text-[#29211e]">
                        {{ $currentStatus['label'] }}
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-[#80675b]">
                        {{ $currentStatus['description'] }}
                    </p>

                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">

                    <div>
                        <p class="text-xs text-[#80675b]">
                            Nama Pelanggan
                        </p>

                        <p class="mt-1 text-sm font-semibold text-[#29211e]">
                            {{ $pesanan->nama_pelanggan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#80675b]">
                            Nomor Meja
                        </p>

                        <p class="mt-1 text-sm font-semibold text-[#29211e]">
                            Meja {{ $pesanan->no_meja }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#80675b]">
                            Metode Pembayaran
                        </p>

                        <p class="mt-1 text-sm font-semibold text-[#29211e]">
                            {{ $pesanan->metode_bayar === 'tunai' ? 'Tunai di Kasir' : 'Non-Tunai / Transfer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#80675b]">
                            Waktu Pesanan
                        </p>

                        <p class="mt-1 text-sm font-semibold text-[#29211e]">
                            {{ $pesanan->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                </div>

            </section>


            {{-- RINCIAN MENU --}}
            <section class="rounded-2xl border border-[#f1e6e0] bg-white p-4">

                <h3 class="text-base font-bold text-[#29211e]">
                    Menu Pesanan
                </h3>

                <div class="mt-4 space-y-4">

                    @foreach ($pesanan->detailPesanans as $detail)
                        <div class="flex items-center justify-between gap-3">

                            <div class="min-w-0">

                                <p class="text-sm font-semibold text-[#29211e]">
                                    {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-[#80675b]">
                                    {{ $detail->qty }} ×
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                </p>

                            </div>

                            <p class="shrink-0 text-sm font-semibold text-[#a93800]">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </p>

                        </div>
                    @endforeach

                </div>

                {{-- CATATAN DAPUR --}}
                @if ($pesanan->catatan_dapur)
                    <div class="mt-4 rounded-xl bg-[#faf3ef] p-3">

                        <p class="text-xs font-semibold text-[#76594e]">
                            Catatan Dapur
                        </p>

                        <p class="mt-1 text-sm text-[#382a25]">
                            {{ $pesanan->catatan_dapur }}
                        </p>

                    </div>
                @endif

                {{-- TOTAL --}}
                <div class="mt-4 flex items-center justify-between border-t border-dashed border-[#e5d7cf] pt-4">

                    <span class="text-sm font-semibold text-[#29211e]">
                        Total Tagihan
                    </span>

                    <span class="text-xl font-bold text-[#a93800]">
                        Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                    </span>

                </div>

            </section>

        @endisset

    </div>

@endsection
