<div>
    {{-- NOTIFIKASI TOAST --}}
    <div x-data="{
        show: false,
        message: '',
        timer: null,
    
        notify(detail) {
            this.message = detail.message || '1 menu ditambahkan ke keranjang.';
            this.show = true;
    
            clearTimeout(this.timer);
    
            this.timer = setTimeout(() => {
                this.show = false;
            }, 1000);
        }
    }" x-on:cart-updated.window="notify($event.detail)" x-show="show"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
        style="display: none;" class="fixed left-1/2 top-20 z-[80] w-[calc(100%-2rem)] max-w-[398px] -translate-x-1/2">

        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-white px-4 py-3 shadow-lg">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-green-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="h-5 w-5 text-green-600">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
            </div>

            <div class="flex-1">
                <p class="text-sm font-semibold text-[#29211e]">
                    Berhasil!
                </p>
                <p class="text-xs text-[#80675b]" x-text="message">
                </p>
            </div>
        </div>
    </div>

    {{-- FOOTER TOTAL DAN KERANJANG --}}
    @if ($totalItems > 0)
        <div class="fixed inset-x-0 bottom-[72px] z-30 mx-auto w-full max-w-[430px] px-4 py-2">
            <div
                class="flex items-center justify-between gap-3 rounded-full bg-[#292622] p-2 shadow-[0_5px_20px_rgba(0,0,0,0.18)]">
                {{-- INFORMASI KERANJANG --}}
                <div class="flex min-w-0 items-center gap-3">
                    <div class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#eb5000]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" class="h-5 w-5 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 8h12l-1 12H7L6 8Zm3 0V6a3 3 0 0 1 6 0v2" />
                        </svg>
                        <span
                            class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-[10px] font-bold text-white">
                            {{ $totalItems }}
                        </span>
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-[10px] text-gray-300">
                            {{ $totalItems }} Item dalam Pesanan
                        </p>
                        <p class="text-base font-bold text-white">
                            Rp {{ number_format($totalBayar, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- TOMBOL KERANJANG --}}
                <a href="{{ route('customer.cart') }}"
                    class="flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#a93800] px-4 py-3 text-xs font-semibold text-white transition hover:bg-[#913100] active:scale-95">
                    Lihat Keranjang
                    <span class="text-base">→</span>
                </a>
            </div>
        </div>
    @endif
</div>
