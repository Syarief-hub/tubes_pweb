@extends('witers.layout')

@section('title', 'Pesanan Aktif')

@section('konten')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold">Pesanan Aktif</h1>
            <p class="mt-1 text-sm text-stone-600">Pesanan yang siap diantarkan kepada pelanggan.</p>
        </div>

        <span class="flex items-center gap-2 rounded-full bg-[#ffe1d3] px-4 py-2 text-sm font-semibold text-[#93451f]">
            <span class="h-2 w-2 rounded-full bg-[#a93800]"></span>
            {{ $pesanans->count() }} Pesanan Aktif
        </span>
    </div>

    @if ($pesanans->isEmpty())
        <div class="rounded-xl border border-dashed border-[#eaded6] bg-white px-6 py-14 text-center">
            <p class="font-semibold">Tidak ada pesanan aktif.</p>
            <p class="mt-1 text-sm text-stone-500">Pesanan yang sudah divalidasi kasir akan muncul di sini.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($pesanans as $pesanan)
                <article class="flex flex-col rounded-xl border border-[#eaded6] bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-3xl font-bold">
                                MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                            </h2>
                            <p class="mt-1 text-xs font-semibold tracking-wide text-stone-500">
                                {{ $pesanan->kode_unik }}
                            </p>
                        </div>

                        <span
                            class="flex shrink-0 items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">check_circle</span>
                            Pembayaran Terverifikasi
                        </span>
                    </div>

                    <div class="my-4 space-y-2 border-y border-stone-100 py-4 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-lg text-stone-500" aria-hidden="true">person</span>
                                {{ $pesanan->nama_pelanggan }}
                            </span>
                            <span class="flex items-center gap-1 text-stone-500">
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">schedule</span>
                                {{ $pesanan->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA
                            </span>
                        </div>
                        <p class="flex items-center gap-2 font-medium">
                            <span class="material-symbols-outlined text-lg text-stone-500" aria-hidden="true">restaurant</span>
                            {{ $pesanan->details->count() }} Macam Menu
                            · {{ $pesanan->details->sum('qty') }} Porsi
                        </p>
                    </div>

                    <ul class="flex-1 space-y-1.5 rounded-lg bg-[#fff4ee] px-4 py-3 text-sm text-stone-600">
                        @foreach ($pesanan->details as $detail)
                            <li>
                                <span class="font-semibold text-[#a93800]">{{ $detail->qty }}x</span>
                                {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                            </li>
                        @endforeach
                    </ul>

                    @if ($pesanan->catatan_dapur)
                        <p class="mt-3 rounded-lg bg-[#fff0e8] px-3 py-2 text-sm text-stone-700">
                            <span class="font-semibold">Catatan Dapur:</span> {{ $pesanan->catatan_dapur }}
                        </p>
                    @endif
                    
                    <form method="POST" action="{{ route('witers.selesai', $pesanan) }}" class="mt-3"
                        onsubmit="return confirm('Tandai pesanan {{ $pesanan->kode_unik }} selesai diantar ke meja {{ $pesanan->no_meja }}?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-emerald-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">check_circle</span>
                            Tandai Selesai
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
@endsection
