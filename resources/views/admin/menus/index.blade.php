<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Menu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f2ede7] text-[#552919] antialiased">

    <!-- Navigasi Atas Admin -->
    <nav class="bg-[#552919] text-[#f2ede7] shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex justify-between items-center">
            <span class="font-bold tracking-wide text-lg">Admin Restoran</span>
            <div class="space-x-3 text-sm font-medium">
                <a href="{{ route('categories.index') }}" 
                   class="px-3 py-1.5 rounded-md hover:bg-[#ab7843]/30 transition">
                    Kelola Kategori
                </a>
                <a href="{{ route('menus.index') }}" 
                   class="px-3 py-1.5 rounded-md bg-[#64120c] text-[#f2ede7]">
                    Kelola Menu
                </a>
            </div>
        </div>
    </nav>

    <div class="min-h-screen bg-[#f2ede7] py-8 px-4 sm:px-8">
    <div class="max-w-6xl mx-auto">

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-emerald-100 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- Baris Atas: Filter Pill Kategori & Tombol Tambah Menu --}}
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            
            {{-- Filter Kategori --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('menus.index') }}"
                   class="px-5 py-2 rounded-full text-sm font-medium transition
                          {{ !request('category') ? 'bg-[#64120c] text-white shadow-sm' : 'bg-white text-[#552919] hover:bg-stone-100' }}">
                    Semua
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('menus.index', ['category' => $category->id]) }}"
                       class="px-5 py-2 rounded-full text-sm font-medium transition
                              {{ request('category') == $category->id ? 'bg-[#64120c] text-white shadow-sm' : 'bg-white text-[#552919] hover:bg-stone-100' }}">
                        {{ $category->nama_kategori }}
                    </a>
                @endforeach
            </div>

            {{-- Tombol Tambah Menu --}}
            <a href="{{ route('menus.create') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#64120c] hover:bg-[#552919] text-white text-sm font-semibold shadow-sm transition">
                <span class="text-lg leading-none">+</span>
                <span>Tambah Menu</span>
            </a>
        </div>

        {{-- Card Tabel Menu --}}
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            <th class="py-4 px-6">Foto</th>
                            <th class="py-4 px-6">Nama Menu</th>
                            <th class="py-4 px-6">Kategori</th>
                            <th class="py-4 px-6">Harga</th>
                            <th class="py-4 px-6">Ketersediaan</th>
                            <th class="py-4 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-sm">
                        @forelse ($menus as $menu)
                            <tr class="hover:bg-stone-50/70 transition">
                                {{-- Foto --}}
                                <td class="py-4 px-6">
                                    @if ($menu->gambar)
                                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                                             alt="{{ $menu->nama_menu }}"
                                             class="w-12 h-12 rounded-xl object-cover shadow-xs">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-stone-200 flex items-center justify-center text-xs text-stone-400">
                                            No Img
                                        </div>
                                    @endif
                                </td>

                                {{-- Nama Menu --}}
                                <td class="py-4 px-6 font-bold text-[#552919]">
                                    {{ $menu->nama_menu }}
                                </td>

                                {{-- Badge Kategori --}}
                                <td class="py-4 px-6">
                                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-medium bg-[#f6e8dc] text-[#ab7843]">
                                        {{ $menu->category->nama_kategori ?? '-' }}
                                    </span>
                                </td>

                                {{-- Harga --}}
                                <td class="py-4 px-6 font-medium text-stone-700">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </td>

                                {{-- Toggle Ketersediaan --}}
                                <td class="py-4 px-6">
                                    <form action="{{ route('menus.toggleStock', $menu->id) }}" method="POST" class="inline-flex items-center gap-3">
                                        @csrf
                                        @method('PATCH')

                                        {{-- Tombol Switch --}}
                                        <button type="submit"
                                                title="Klik untuk ubah status stok"
                                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none
                                                       {{ $menu->is_available ? 'bg-[#ab7843]' : 'bg-stone-200' }}">
                                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200 ease-in-out
                                                         {{ $menu->is_available ? 'translate-x-5' : 'translate-x-0' }}">
                                            </span>
                                        </button>

                                        {{-- Label Status --}}
                                        @if ($menu->is_available)
                                            <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-emerald-100/80 text-emerald-700">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="px-3 py-0.5 rounded-full text-xs font-semibold bg-rose-100/80 text-rose-600">
                                                Habis
                                            </span>
                                        @endif
                                    </form>
                                </td>

                                {{-- Aksi Edit & Hapus --}}
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center justify-end gap-3">
                                        {{-- Ikon Edit --}}
                                        <a href="{{ route('menus.edit', $menu->id) }}"
                                           title="Edit Menu"
                                           class="text-stone-600 hover:text-[#64120c] transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>

                                        {{-- Ikon Hapus --}}
                                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus menu {{ $menu->nama_menu }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Menu"
                                                    class="text-[#64120c] hover:text-red-700 transition cursor-pointer">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-stone-400">
                                    Belum ada data menu pada kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Tabel: Info Jumlah & Pagination Custom --}}
            <div class="px-6 py-4 border-t border-stone-100 flex flex-wrap items-center justify-between gap-4 text-xs text-stone-500">
                <div>
                    Menampilkan {{ $menus->firstItem() ?? 0 }}–{{ $menus->lastItem() ?? 0 }} dari {{ $menus->total() }} menu
                </div>

                @if ($menus->hasPages())
                    <div class="flex items-center gap-1.5">
                        {{-- Tombol Sebelumnya --}}
                        @if ($menus->onFirstPage())
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-stone-200 text-stone-300 cursor-not-allowed">
                                &lsaquo;
                            </span>
                        @else
                            <a href="{{ $menus->previousPageUrl() }}"
                               class="w-8 h-8 flex items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                &lsaquo;
                            </a>
                        @endif

                        {{-- Nomor Halaman --}}
                        @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                            @if ($page == $menus->currentPage())
                                <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-[#64120c] text-white font-semibold">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Tombol Berikutnya --}}
                        @if ($menus->hasMorePages())
                            <a href="{{ $menus->nextPageUrl() }}"
                               class="w-8 h-8 flex items-center justify-center rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50">
                                &rsaquo;
                            </a>
                        @else
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-stone-200 text-stone-300 cursor-not-allowed">
                                &rsaquo;
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

</body>
</html>