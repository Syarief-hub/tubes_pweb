@extends('witers.layout')

@section('title', 'Riwayat Pesanan Selesai')

@section('konten')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold">Riwayat Pesanan Selesai</h1>
            <p class="mt-1 text-sm text-stone-600">
                Daftar pesanan yang telah selesai diantarkan ke meja pelanggan.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-lg border border-[#eaded6] bg-white px-4 py-3 text-sm font-semibold">
            <span class="material-symbols-outlined text-[#a93800]" aria-hidden="true">check_circle</span>
            {{ number_format($jumlahSelesai) }} Pesanan Selesai Hari Ini
        </div>
    </div>

    <form method="GET" action="{{ route('witers.history') }}"
        class="mt-6 flex flex-col gap-3 rounded-xl border border-[#eaded6] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <label class="relative block w-full sm:max-w-md">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-lg text-stone-500"
                aria-hidden="true">search</span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode pesanan atau nomor meja..."
                class="w-full rounded-lg border border-[#eaded6] bg-[#fffaf7] py-2.5 pl-10 pr-3 text-sm outline-none focus:border-[#b45a2a]">
        </label>

        <div class="flex flex-wrap items-center gap-2">
            <label for="tanggal" class="text-sm text-stone-600">Tanggal selesai</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ $tanggal }}"
                class="rounded-lg border border-[#eaded6] bg-[#fffaf7] px-3 py-2 text-sm">
            <button type="submit"
                class="cursor-pointer rounded-lg bg-[#64120c] px-4 py-2 text-sm font-semibold text-white hover:bg-[#552919]">
                Cari
            </button>
            <a href="{{ route('witers.history') }}"
                class="rounded-lg border border-[#eaded6] px-4 py-2 text-sm font-semibold text-stone-700 hover:bg-stone-50">
                Reset
            </a>
        </div>
    </form>

    <section class="mt-6 overflow-hidden rounded-xl border border-[#eaded6] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-[#fff4ee] text-xs text-stone-700">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kode Pesanan</th>
                        <th class="px-4 py-3 font-semibold">Meja</th>
                        <th class="px-4 py-3 font-semibold">Pelanggan</th>
                        <th class="px-4 py-3 font-semibold">Item Pesanan</th>
                        <th class="px-4 py-3 font-semibold">Waktu Selesai</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesanans as $pesanan)
                        <tr class="border-t border-[#f0e5df]">
                            <td class="whitespace-nowrap px-4 py-4 font-semibold">
                                {{ $pesanan->kode_unik }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-md bg-[#ffe1d3] px-2.5 py-1 font-semibold">
                                    MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                {{ $pesanan->nama_pelanggan }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                {{ $pesanan->details->count() }} Macam
                                · {{ $pesanan->details->sum('qty') }} Porsi
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                {{ ($pesanan->diantar_at ?? $pesanan->updated_at)->timezone('Asia/Makassar')->format('H:i') }}
                                WITA
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                    ● Selesai
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('witers.show', $pesanan) }}"
                                    class="inline-flex items-center gap-1 whitespace-nowrap rounded-full border border-[#e8b9a2] px-3 py-1.5 text-xs font-semibold hover:bg-[#fff4ee]">
                                    Lihat Detail
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">chevron_right</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-stone-500">
                                Tidak ada pesanan selesai pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pesanans->hasPages())
            <div class="border-t border-[#f0e5df] px-4 py-3">
                {{ $pesanans->links() }}
            </div>
        @endif
    </section>
@endsection