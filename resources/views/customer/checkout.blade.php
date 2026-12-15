@extends('customer.layouts')

@section('title', 'Checkout - Resto QR')
@section('subtitle', 'Pembayaran & Checkout')

@section('content')
    @if (!session('checkout_confirmation'))

        <form id="checkoutForm" action="{{ route('customer.checkout.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-4 px-4 py-5 pb-32">

                {{-- NOTIFIKASI ERROR --}}
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                
                {{-- 1. INFORMASI PELANGGAN --}}
                <section class="rounded-xl border border-[#f0e3dc] bg-white p-3">

                    {{-- Judul --}}
                    <div class="mb-3 flex items-center gap-2">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="#b33d00" class="h-5 w-5">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.7 0-5.26-.6-7.5-1.65Z" />

                        </svg>

                        <h2 class="text-sm font-bold text-[#29211e]">
                            Informasi Pelanggan
                        </h2>

                        <span class="ml-auto rounded-full bg-[#fff0e6] px-2 py-1 text-[10px] font-semibold text-[#a93800]">
                            Dine-in
                        </span>

                    </div>


                    {{-- Nama Pelanggan --}}
                    <div>

                        <label for="nama_pelanggan" class="mb-1.5 block text-xs font-medium text-[#76594e]">

                            Nama Pelanggan
                            <span class="text-red-500">*</span>

                        </label>

                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                            placeholder="Masukkan nama Anda" required maxlength="255"
                            class="h-10 w-full rounded-lg border border-[#eaded7] bg-[#fffaf7] px-3 text-sm text-[#382a25] outline-none transition placeholder:text-[#b5a197] focus:border-[#b33d00] focus:ring-1 focus:ring-[#b33d00]">

                        @error('nama_pelanggan')
                            <p class="mt-1 text-xs text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Nomor Meja --}}
                    <div class="mt-3">

                        <label class="mb-1.5 block text-xs font-medium text-[#76594e]">
                            Nomor Meja
                        </label>

                        <div class="flex h-10 items-center justify-between rounded-lg bg-[#f8f2ee] px-3">

                            <div class="flex items-center gap-2">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="#80675b" class="h-4 w-4">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 9h18M5 9V5h14v4M4 9l1 11m15-11-1 11M8 20v-5h8v5" />

                                </svg>

                                <span class="text-sm font-semibold text-[#382a25]">
                                    Meja {{ $noMeja }}
                                </span>

                            </div>

                            <span
                                class="flex items-center gap-1 rounded-full bg-white px-2 py-1 text-[10px] font-medium text-green-700">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="h-3 w-3">

                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />

                                </svg>

                                QR Terverifikasi

                            </span>

                        </div>

                    </div>

                </section>





                {{-- RINGKASAN PESANAN & PEMBAYARAN --}}
                <section class="rounded-xl border border-[#f0e3dc] bg-white p-3">

                    {{-- Header --}}
                    <div class="mb-3 flex items-center justify-between">

                        <div class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="#b33d00" class="h-5 w-5">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 3h18v18H3zM7 8h10M7 12h10M7 16h6" />

                            </svg>

                            <h2 class="text-sm font-bold text-[#29211e]">
                                Rincian Pesanan
                            </h2>
                        </div>

                        <span class="rounded-full bg-[#ffdfcf] px-2 py-1 text-[10px] font-semibold text-[#913500]">
                            {{ $cartItems->count() }} Menu
                        </span>

                    </div>


                    {{-- Daftar Menu --}}
                    <div class="space-y-3">

                        @foreach ($cartItems as $item)
                            <div class="grid grid-cols-[42px_minmax(0,1fr)_auto] items-center gap-2">

                                {{-- Gambar --}}
                                <div class="h-[42px] w-[42px] overflow-hidden rounded-lg bg-[#f6eee9]">

                                    @if ($item->gambar)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}"
                                            alt="{{ $item->nama_menu }}" class="h-full w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex h-full items-center justify-center">
                                            🍽️
                                        </div>
                                    @endif

                                </div>


                                {{-- Nama dan Harga Satuan --}}
                                <div class="min-w-0">

                                    <p class="line-clamp-1 text-xs font-semibold text-[#29211e]">
                                        {{ $item->nama_menu }}
                                    </p>

                                    <p class="mt-0.5 text-[10px] text-[#8b756b]">
                                        {{ $item->qty }} × Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </p>

                                </div>


                                {{-- Subtotal Menu --}}
                                <p class="whitespace-nowrap text-xs font-bold text-[#29211e]">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>

                            </div>
                        @endforeach

                    </div>


                    {{-- Catatan Dapur --}}
                    @if (trim($cartNote ?? '') !== '')
                        <div class="mt-3 flex items-start gap-2 border-t border-dashed border-[#f0e7e1] pt-3">

                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="#b33d00" class="mt-0.5 h-3.5 w-3.5 shrink-0">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />

                            </svg>

                            <p class="min-w-0 text-[11px] leading-relaxed text-[#76594e]">
                                <span class="font-semibold text-[#382a25]">
                                    Catatan:
                                </span>

                                {{ $cartNote }}
                            </p>

                        </div>
                    @endif


                    {{-- Rincian Pembayaran --}}
                    <div class="mt-3 space-y-2 rounded-lg bg-[#faf3ef] p-3">

                        <div class="flex items-center justify-between gap-2">

                            <span class="text-[11px] text-[#76594e]">
                                Subtotal Makanan & Minuman
                            </span>

                            <span class="text-xs font-semibold text-[#382a25]">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </span>

                        </div>


                        <div class="flex items-center justify-between gap-2">

                            <span class="text-[11px] text-[#76594e]">
                                Pajak Restoran (10%)
                            </span>

                            <span class="text-xs font-semibold text-[#382a25]">
                                Rp {{ number_format($pajak, 0, ',', '.') }}
                            </span>

                        </div>


                        <div class="border-t border-[#eaded7] pt-2">

                            <div class="flex items-center justify-between gap-2">

                                <span class="text-sm font-bold text-[#29211e]">
                                    Total Tagihan
                                </span>

                                <span class="text-lg font-extrabold text-[#b33d00]">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </section>



                {{-- 4. METODE PEMBAYARAN --}}
                <section class="rounded-2xl border border-[#f1e6e0] bg-white p-4">

                    <h2 class="text-base font-bold text-[#29211e]">
                        Metode Pembayaran
                    </h2>

                    <p class="mt-1 text-xs text-[#80675b]">
                        Pilih metode pembayaran yang Anda inginkan.
                    </p>


                    {{-- TUNAI --}}
                    <label for="metode_tunai"
                        class="mt-4 flex cursor-pointer items-center gap-3 rounded-xl border border-[#eaded7] p-3 transition has-[:checked]:border-[#b33d00] has-[:checked]:bg-[#fff5ef]">

                        <input type="radio" id="metode_tunai" name="metode_bayar" value="tunai"
                            {{ old('metode_bayar', 'tunai') == 'tunai' ? 'checked' : '' }}
                            class="h-4 w-4 accent-[#b33d00]">

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#fff0e6] text-[#b33d00]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor" class="h-5 w-5">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8h18M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm11 7h3" />

                            </svg>
                        </div>

                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#29211e]">
                                Tunai di Kasir
                            </p>

                            <p class="mt-0.5 text-xs text-[#80675b]">
                                Bayar langsung kepada kasir.
                            </p>
                        </div>

                    </label>


                    {{-- NON-TUNAI --}}
                    <label for="metode_nontunai"
                        class="mt-3 flex cursor-pointer items-center gap-3 rounded-xl border border-[#eaded7] p-3 transition has-[:checked]:border-[#b33d00] has-[:checked]:bg-[#fff5ef]">

                        <input type="radio" id="metode_nontunai" name="metode_bayar" value="non-tunai"
                            {{ old('metode_bayar') == 'non-tunai' ? 'checked' : '' }} class="h-4 w-4 accent-[#b33d00]">

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#fff0e6] text-[#b33d00]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor" class="h-5 w-5">

                                <rect x="2.5" y="5" width="19" height="14" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 10h19M6 15h4" />

                            </svg>
                        </div>

                        <div class="flex-1">
                            <p class="text-sm font-semibold text-[#29211e]">
                                Non-Tunai / Transfer
                            </p>

                            <p class="mt-0.5 text-xs text-[#80675b]">
                                Transfer bank atau pembayaran QRIS.
                            </p>
                        </div>

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" class="h-5 w-5 text-[#80675b]">

                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />

                        </svg>

                    </label>


                    {{-- DROPDOWN DETAIL NON-TUNAI --}}
                    <div id="nonCashPanel" hidden
                        class="mt-3 space-y-4 rounded-xl border border-[#f0dfd5] bg-[#fffaf7] p-3">

                        <div>
                            <h3 class="text-sm font-bold text-[#382a25]">
                                Informasi Pembayaran
                            </h3>

                            <p class="mt-1 text-xs leading-relaxed text-[#80675b]">
                                Silakan transfer sesuai total tagihan yang diberikan.
                            </p>
                        </div>



                        {{-- INFORMASI REKENING --}}
                        <div class="rounded-xl border border-[#eaded7] bg-white p-3">

                            {{-- Identitas Bank --}}
                            <div class="flex items-center gap-3">

                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#a93800] text-xs font-bold text-white">
                                    BRI
                                </div>

                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-[#382a25]">
                                        Bank Rakyat Indonesia
                                    </h4>

                                    <p class="text-[11px] text-[#80675b]">
                                        Transfer Bank
                                    </p>
                                </div>

                            </div>

                            {{-- Nomor Rekening --}}
                            <div class="mt-3 rounded-lg bg-[#faf3ef] p-3">

                                <p class="text-[10px] font-medium uppercase tracking-wide text-[#80675b]">
                                    Nomor Rekening
                                </p>

                                <div class="mt-1 flex items-center justify-between gap-2">

                                    <p id="rekeningNumber" class="text-base font-bold tracking-wide text-[#382a25]">
                                        0021 01 045892 53 1
                                    </p>

                                    <button type="button" id="copyRekening"
                                        class="shrink-0 rounded-full px-2 py-1 text-xs font-semibold text-[#b33d00] transition hover:bg-[#f5e2d7]">

                                        Salin

                                    </button>

                                </div>

                            </div>

                            {{-- Nama Pemilik --}}
                            <div class="mt-3 flex items-center justify-between gap-2">

                                <span class="text-xs text-[#80675b]">
                                    Atas Nama
                                </span>

                                <span class="text-xs font-semibold text-[#382a25]">
                                    Kasir NafilCafe
                                </span>

                            </div>

                        </div>

                        {{-- QRIS --}}
                        <div class="rounded-2xl border border-[#eaded7] bg-white p-4">

                            <div class="flex items-center justify-between">
                                <h4 class="text-base font-bold text-[#382a25]">
                                    Pembayaran QRIS
                                </h4>

                                <span class="rounded-full bg-green-50 px-3 py-1 text-[10px] font-semibold text-green-700">
                                    Scan & Bayar
                                </span>
                            </div>

                            <p class="mt-2 text-xs text-[#80675b]">
                                Gunakan aplikasi mobile banking atau e-wallet
                                yang mendukung QRIS.
                            </p>

                            <div class="mt-4 flex justify-center rounded-2xl bg-[#faf5f1] p-4">

                                @if (file_exists(public_path('img/qris-resto.png')))
                                    <img src="{{ asset('img/qris-resto.png') }}" alt="QRIS Nafil Cafe & Resto"
                                        class="h-auto w-full max-w-[230px] rounded-xl border border-[#eaded7] bg-white object-contain p-2">
                                @else
                                    <div
                                        class="flex h-52 w-full max-w-[230px] flex-col items-center justify-center rounded-xl border border-dashed border-[#d9c5b8] bg-white">

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-12 w-12 text-[#b99b8c]">

                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM19 14h2v2h-2zM19 19h2v2h-2z" />

                                        </svg>

                                        <p class="mt-2 text-xs text-[#80675b]">
                                            QRIS belum tersedia
                                        </p>

                                    </div>
                                @endif

                            </div>

                            <div class="mt-4 text-center">

                                <p class="text-sm font-semibold text-[#382a25]">
                                    Nafil Cafe & Resto
                                </p>

                                <p class="mt-1 text-xs text-[#80675b]">
                                    Scan QRIS untuk menyelesaikan pembayaran.
                                </p>

                            </div>

                        </div>



                        {{-- UPLOAD BUKTI TRANSFER --}}
                        <div>

                            <label for="bukti_transfer" class="mb-2 block text-sm font-semibold text-[#382a25]">

                                Bukti Pembayaran
                                <span class="text-red-500">*</span>

                            </label>

                            <p class="mb-2 text-xs text-[#80675b]">
                                Unggah screenshot bukti transfer Anda.
                            </p>

                            <input type="file" id="bukti_transfer" name="bukti_transfer"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full cursor-pointer rounded-xl border border-[#eaded7] bg-white text-xs text-[#76594e] file:mr-3 file:border-0 file:bg-[#fff0e6] file:px-3 file:py-3 file:text-xs file:font-semibold file:text-[#a93800]">

                            <p class="mt-2 text-[10px] text-[#80675b]">
                                Format JPG, PNG, atau WEBP. Ketentuan ukuran file akan divalidasi oleh server.
                            </p>

                            <p id="fileName" class="mt-2 hidden text-xs font-medium text-green-700">
                            </p>

                        </div>

                    </div>

                </section>


                {{-- TOMBOL KONFIRMASI --}}
                <button type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-full bg-[#a93800] px-4 py-4 text-sm font-bold text-white shadow-lg transition hover:bg-[#913100] active:scale-[0.98]">
                    Konfirmasi Pesanan
                    <span class="text-lg">→</span>
                </button>

            </div>

        </form>
    @endif



    {{-- MODAL KONFIRMASI PESANAN --}}
    @if (session('checkout_confirmation'))

        @php
            $confirmation = session('checkout_confirmation');   
            $isTunai = $confirmation['metode_bayar'] === 'tunai';
        @endphp

        <div id="confirmationModal" class="fixed inset-0 z-[100] grid place-items-center bg-black/60 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="confirmationTitle">

            <div class="w-full max-w-[340px] max-h-[85dvh] overflow-y-auto rounded-3xl bg-white p-4 shadow-2xl">

                {{-- IKON BERHASIL --}}
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-green-100">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#15803d" class="h-7 w-7">

                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />

                    </svg>

                </div>

                {{-- JUDUL --}}
                <div class="mt-3 text-center">

                    <h2 id="confirmationTitle" class="text-lg font-bold text-[#29211e]">

                        Pesanan Berhasil!

                    </h2>

                    <p class="mt-1 text-xs text-[#80675b]">
                        Pesanan Anda berhasil dibuat.
                    </p>

                </div>

                {{-- STATUS --}}
                <div class="mt-3 text-center">

                    @if ($isTunai)
                        <span
                            class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-[11px] font-semibold text-orange-700">
                            Menunggu Pembayaran
                        </span>
                    @else
                        <span
                            class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-[11px] font-semibold text-amber-700">
                            Menunggu Validasi Kasir
                        </span>
                    @endif

                </div>

                {{-- KODE UNIK --}}
                <div class="mt-4 rounded-2xl border border-dashed border-[#d9a17f] bg-[#fff5ee] p-3 text-center">

                    <p class="text-[10px] font-semibold uppercase tracking-wider text-[#80675b]">
                        Kode Unik Pesanan
                    </p>

                    <p id="orderCode" class="mt-2 break-all text-xl font-extrabold tracking-wider text-[#a93800]">

                        {{ $confirmation['kode_unik'] }}

                    </p>

                    <button type="button" id="copyOrderCode"
                        class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-[#a93800] shadow-sm">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" class="h-3.5 w-3.5">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-2M5 7h9a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z" />

                        </svg>

                        <span id="copyOrderText">Salin Kode</span>

                    </button>

                </div>

                {{-- TOTAL TAGIHAN --}}
                <div class="mt-4 flex items-center justify-between gap-2">

                    <span class="text-xs text-[#80675b]">
                        Total Tagihan
                    </span>

                    <span class="text-lg font-bold text-[#a93800]">
                        Rp {{ number_format($confirmation['total_tagihan'], 0, ',', '.') }}
                    </span>

                </div>

                {{-- INSTRUKSI --}}
                <div class="mt-3 rounded-xl bg-[#f8f4f1] p-3 text-center">

                    @if ($isTunai)
                        <p class="text-xs leading-relaxed text-[#76594e]">
                            Tunjukkan kode unik ini kepada kasir untuk melakukan pembayaran.
                        </p>
                    @else
                        <p class="text-xs leading-relaxed text-[#76594e]">
                            Bukti pembayaran berhasil dikirim. Silakan menunggu validasi dari kasir.
                        </p>
                    @endif

                </div>

                {{-- KEMBALI KE MENU --}}
                <a href="{{ route('customer.menu', ['no_meja' => $confirmation['no_meja']]) }}"
                    class="mt-4 flex w-full items-center justify-center rounded-full bg-[#a93800] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#913100] active:scale-[0.98]">

                    Kembali ke Menu
                    <span class="ml-2">→</span>

                </a>

            </div>

        </div>

    @endif


    {{-- JAVASCRIPT SALIN KODE --}}
    @if (session('checkout_confirmation'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const copyButton = document.getElementById('copyOrderCode');
                const orderCode = document.getElementById('orderCode');
                const copyText = document.getElementById('copyOrderText');

                if (copyButton && orderCode) {

                    copyButton.addEventListener('click', async function() {

                        try {
                            await navigator.clipboard.writeText(
                                orderCode.textContent.trim()
                            );
                            copyText.textContent = 'Berhasil Disalin!';
                        } catch (error) {
                            copyText.textContent = 'Gagal Menyalin';
                        }
                    });
                }
            });
        </script>
    @endif


    {{-- JAVASCRIPT METODE PEMBAYARAN --}}
    <script>
        const tunaiRadio = document.getElementById('metode_tunai');
        const nonTunaiRadio = document.getElementById('metode_nontunai');

        const nonCashPanel = document.getElementById('nonCashPanel');
        const buktiTransfer = document.getElementById('bukti_transfer');

        const fileName = document.getElementById('fileName');

        function togglePaymentPanel() {

            const isNonTunai = nonTunaiRadio.checked;

            // Menampilkan atau menyembunyikan panel non-tunai
            nonCashPanel.hidden = !isNonTunai;

            // Bukti transfer wajib hanya ketika memilih non-tunai
            buktiTransfer.required = isNonTunai;

            // Hapus file ketika pelanggan mengganti metode menjadi tunai
            if (!isNonTunai) {
                buktiTransfer.value = '';
                fileName.classList.add('hidden');
            }
        }

        tunaiRadio.addEventListener('change', togglePaymentPanel);
        nonTunaiRadio.addEventListener('change', togglePaymentPanel);

        // Mempertahankan tampilan jika validasi sebelumnya gagal
        togglePaymentPanel();


        // Menampilkan nama file yang dipilih
        buktiTransfer.addEventListener('change', function() {

            if (this.files.length > 0) {

                fileName.textContent = 'File dipilih: ' + this.files[0].name;

                fileName.classList.remove('hidden');

            } else {

                fileName.classList.add('hidden');

            }

        });


        // Menyalin nomor rekening
        document.getElementById('copyRekening').addEventListener('click', async function() {

            const rekening = document.getElementById('rekeningNumber').textContent.trim();

            try {

                await navigator.clipboard.writeText(rekening);

                this.textContent = 'Tersalin!';

            } catch (error) {

                this.textContent = 'Gagal menyalin';

            }

        });
    </script>

@endsection
