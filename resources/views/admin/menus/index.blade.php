@extends('layouts.admin')

@section('title', 'Kelola Menu')

@section('content')
    <div class="min-h-screen bg-[#f2ede7] px-4 py-8 sm:px-8">
        <div class="mx-auto max-w-6xl">
            {{-- Header --}}
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-[#552919]">Kelola Daftar Menu</h1>
                    <p class="text-sm text-[#552919]/75">
                        Atur katalog makanan, minuman, foto produk, dan ketersediaan stok
                    </p>
                </div>

                <a href="{{ route('admin.menus.create') }}"
                    class="rounded-lg bg-[#64120c] px-4 py-2 font-medium text-[#f2ede7] shadow-sm transition hover:bg-[#552919]">
                    + Tambah Menu
                </a>
            </div>

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filter kategori --}}
            <div class="mb-6 flex min-w-0 flex-nowrap items-center gap-2.5 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <a href="{{ route('admin.menus.index') }}"
                    class="shrink-0 whitespace-nowrap rounded-full px-5 py-2 text-sm font-medium transition
                    {{ !request('category') ? 'bg-[#64120c] text-white shadow-sm' : 'bg-white text-[#552919] hover:bg-stone-100' }}">
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('admin.menus.index', ['category' => $category->id]) }}"
                        class="shrink-0 whitespace-nowrap rounded-full px-5 py-2 text-sm font-medium transition
                        {{ request('category') == $category->id ? 'bg-[#64120c] text-white shadow-sm' : 'bg-white text-[#552919] hover:bg-stone-100' }}">
                        {{ $category->nama_kategori }}
                    </a>
                @endforeach
            </div>

            {{-- Tabel menu --}}
            <div class="overflow-hidden rounded-2xl border border-stone-200/60 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                                <th class="px-6 py-4">Foto</th>
                                <th class="px-6 py-4">Nama Menu</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Ketersediaan</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-stone-100 text-sm">
                            @forelse ($menus as $menu)
                                <tr class="transition hover:bg-stone-50/70">
                                    <td class="px-6 py-4">
                                        @if ($menu->gambar)
                                            <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                alt="{{ $menu->nama_menu }}"
                                                class="h-12 w-12 rounded-xl object-cover shadow-sm">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-stone-200 text-xs text-stone-400">
                                                No Img
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 font-bold text-[#552919]">
                                        {{ $menu->nama_menu }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-block rounded-full bg-[#f6e8dc] px-3.5 py-1 text-xs font-medium text-[#ab7843]">
                                            {{ $menu->category?->nama_kategori ?? '-' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 font-medium text-stone-700">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <form action="{{ route('admin.menus.toggleStock', $menu->id) }}"
                                            method="POST" class="inline-flex items-center gap-3">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                title="Klik untuk mengubah status stok"
                                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors focus:outline-none
                                                {{ $menu->is_available ? 'bg-[#ab7843]' : 'bg-stone-200' }}">
                                                <span
                                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition
                                                    {{ $menu->is_available ? 'translate-x-5' : 'translate-x-0' }}">
                                                </span>
                                            </button>

                                            @if ($menu->is_available)
                                                <span class="rounded-full bg-emerald-100/80 px-3 py-0.5 text-xs font-semibold text-emerald-700">
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="rounded-full bg-rose-100/80 px-3 py-0.5 text-xs font-semibold text-rose-600">
                                                    Habis
                                                </span>
                                            @endif
                                        </form>
                                    </td>

                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-3">
                                            <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                                title="Edit Menu"
                                                class="text-stone-600 transition hover:text-[#64120c]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </a>

                                            <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus menu {{ $menu->nama_menu }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" title="Hapus Menu"
                                                    class="cursor-pointer text-[#64120c] transition hover:text-red-700">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-stone-400">
                                        Belum ada data menu pada kategori ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Informasi jumlah dan pagination --}}
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-stone-100 px-6 py-4 text-xs text-stone-500">
                    <div>
                        Menampilkan {{ $menus->firstItem() ?? 0 }}–{{ $menus->lastItem() ?? 0 }}
                        dari {{ $menus->total() }} menu
                    </div>

                    @if ($menus->hasPages())
                        <div class="flex items-center gap-1.5">
                            @if ($menus->onFirstPage())
                                <span class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg border border-stone-200 text-stone-300">
                                    &lsaquo;
                                </span>
                            @else
                                <a href="{{ $menus->previousPageUrl() }}"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                    &lsaquo;
                                </a>
                            @endif

                            @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                                @if ($page == $menus->currentPage())
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#64120c] font-semibold text-white">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($menus->hasMorePages())
                                <a href="{{ $menus->nextPageUrl() }}"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                    &rsaquo;
                                </a>
                            @else
                                <span class="flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg border border-stone-200 text-stone-300">
                                    &rsaquo;
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection