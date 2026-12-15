@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        {{-- Judul dan aksi cepat --}}
        <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#552919]">Dashboard Admin</h1>
                <p class="mt-1 text-sm text-[#552919]/75">
                    Ringkasan katalog menu, kategori, dan status ketersediaan stok restoran.
                </p>
            </div>
        </div>

        {{-- Statistik ringkasan --}}
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Menu</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#f6e8dc] font-bold text-[#ab7843]">M</span>
                </div>
                <p class="mt-3 text-3xl font-bold text-[#552919]">{{ $totalMenus }}</p>
                <p class="mt-1 text-xs text-stone-500">Item terdaftar di katalog</p>
            </div>

            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Kategori</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#f6e8dc] font-bold text-[#552919]">K</span>
                </div>
                <p class="mt-3 text-3xl font-bold text-[#552919]">{{ $totalCategories }}</p>
                <p class="mt-1 text-xs text-stone-500">Kelompok jenis hidangan</p>
            </div>

            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Menu Tersedia</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 font-bold text-emerald-700">✓</span>
                </div>
                <p class="mt-3 text-3xl font-bold text-emerald-700">{{ $availableMenus }}</p>
                <p class="mt-1 text-xs text-stone-500">Siap dipesan pelanggan</p>
            </div>

            <div class="rounded-2xl border border-stone-200/60 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Stok Habis</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100 font-bold text-[#64120c]">!</span>
                </div>
                <p class="mt-3 text-3xl font-bold text-[#64120c]">{{ $outOfStockMenus }}</p>
                <p class="mt-1 text-xs text-stone-500">Perlu restock atau update</p>
            </div>
        </div>

        {{-- Menu terbaru dan ringkasan kategori --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="overflow-hidden rounded-2xl border border-stone-200/60 bg-white shadow-sm lg:col-span-2">
                <div class="flex items-center justify-between border-b border-stone-100 px-6 py-4">
                    <h2 class="text-base font-bold text-[#552919]">Menu Terbaru Ditambahkan</h2>
                    <a href="{{ route('admin.menus.index') }}"
                        class="text-xs font-semibold text-[#64120c] hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                                <th class="px-6 py-3.5">Menu</th>
                                <th class="px-6 py-3.5">Kategori</th>
                                <th class="px-6 py-3.5">Harga</th>
                                <th class="px-6 py-3.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-sm">
                            @forelse ($recentMenus as $menu)
                                <tr class="transition hover:bg-stone-50/70">
                                    <td class="px-6 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($menu->gambar)
                                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                    alt="{{ $menu->nama_menu }}"
                                                    class="h-10 w-10 shrink-0 rounded-lg object-cover">
                                            @else
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-stone-200 text-[10px] text-stone-400">
                                                    No Img
                                                </div>
                                            @endif
                                            <span class="font-semibold text-[#552919]">{{ $menu->nama_menu }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-block rounded-full bg-[#f6e8dc] px-3 py-0.5 text-xs font-medium text-[#ab7843]">
                                            {{ $menu->category?->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 font-medium text-stone-700">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-3.5 text-right">
                                        @if ($menu->is_available)
                                            <span class="rounded-full bg-emerald-100/80 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="rounded-full bg-rose-100/80 px-2.5 py-0.5 text-xs font-semibold text-rose-600">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-stone-400">
                                        Belum ada data menu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/60 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                    <h2 class="text-base font-bold text-[#552919]">Ringkasan Kategori</h2>
                    <a href="{{ route('admin.categories.index') }}"
                        class="text-xs font-semibold text-[#64120c] hover:underline">
                        Kelola &rarr;
                    </a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($categories as $category)
                        <a href="{{ route('admin.menus.index', ['category' => $category->id]) }}"
                            class="flex items-center justify-between rounded-xl bg-[#f2ede7]/60 p-3 transition hover:bg-[#f6e8dc]">
                            <span class="text-sm font-semibold text-[#552919]">
                                {{ $category->nama_kategori }}
                            </span>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-[#64120c] shadow-sm">
                                {{ $category->menus_count }} menu
                            </span>
                        </a>
                    @empty
                        <p class="py-6 text-center text-sm text-stone-400">
                            Belum ada kategori.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection