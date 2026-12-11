<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard Restoran</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f2ede7] text-[#552919] antialiased">

    <!-- Navigasi Atas Admin -->
    <nav class="bg-[#552919] text-[#f2ede7] shadow-sm">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex justify-between items-center">
            <span class="font-bold tracking-wide text-lg">Admin Restoran</span>
            <div class="space-x-2 sm:space-x-3 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-3 py-1.5 rounded-md bg-[#64120c] text-[#f2ede7]">
                    Dashboard
                </a>
                <a href="{{ route('categories.index') }}"
                   class="px-3 py-1.5 rounded-md hover:bg-[#ab7843]/30 transition">
                    Kelola Kategori
                </a>
                <a href="{{ route('menus.index') }}"
                   class="px-3 py-1.5 rounded-md hover:bg-[#ab7843]/30 transition">
                    Kelola Menu
                </a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Dashboard -->
    <div class="max-w-6xl mx-auto py-8 px-4 sm:px-6">

        <!-- Header & Aksi Cepat -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-[#552919]">Dashboard Admin</h1>
                <p class="text-sm text-[#552919]/75 mt-1">
                    Ringkasan katalog menu, kategori, dan status ketersediaan stok restoran.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('categories.create') }}"
                   class="px-4 py-2.5 rounded-xl bg-white border border-stone-200 text-[#552919] hover:bg-stone-50 text-sm font-semibold shadow-xs transition">
                    + Tambah Kategori
                </a>
                <a href="{{ route('menus.create') }}"
                   class="px-5 py-2.5 rounded-xl bg-[#64120c] hover:bg-[#552919] text-white text-sm font-semibold shadow-sm transition">
                    + Tambah Menu
                </a>
            </div>
        </div>

        <!-- 4 Kartu Statistik Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <!-- Total Menu -->
            <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Menu</span>
                    <span class="w-9 h-9 rounded-xl bg-[#f6e8dc] text-[#ab7843] flex items-center justify-center font-bold">
                        M
                    </span>
                </div>
                <p class="text-3xl font-bold text-[#552919] mt-3">{{ $totalMenus }}</p>
                <p class="text-xs text-stone-500 mt-1">Item terdaftar di katalog</p>
            </div>

            <!-- Total Kategori -->
            <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Kategori</span>
                    <span class="w-9 h-9 rounded-xl bg-[#f6e8dc] text-[#552919] flex items-center justify-center font-bold">
                        K
                    </span>
                </div>
                <p class="text-3xl font-bold text-[#552919] mt-3">{{ $totalCategories }}</p>
                <p class="text-xs text-stone-500 mt-1">Kelompok jenis hidangan</p>
            </div>

            <!-- Menu Tersedia -->
            <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Menu Tersedia</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                        ✓
                    </span>
                </div>
                <p class="text-3xl font-bold text-emerald-700 mt-3">{{ $availableMenus }}</p>
                <p class="text-xs text-stone-500 mt-1">Siap dipesan pelanggan</p>
            </div>

            <!-- Menu Habis -->
            <div class="bg-white rounded-2xl p-5 shadow-xs border border-stone-200/60">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-400">Stok Habis</span>
                    <span class="w-9 h-9 rounded-xl bg-rose-100 text-[#64120c] flex items-center justify-center font-bold">
                        !
                    </span>
                </div>
                <p class="text-3xl font-bold text-[#64120c] mt-3">{{ $outOfStockMenus }}</p>
                <p class="text-xs text-stone-500 mt-1">Perlu restock atau update</p>
            </div>
        </div>

        <!-- Grid Bawah: Tabel Menu Terbaru & Ringkasan per Kategori -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Kiri (2/3): 5 Menu Terbaru -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-xs border border-stone-200/60 overflow-hidden">
                <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                    <h2 class="font-bold text-base text-[#552919]">Menu Terbaru Ditambahkan</h2>
                    <a href="{{ route('menus.index') }}" class="text-xs font-semibold text-[#64120c] hover:underline">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                                <th class="py-3.5 px-6">Menu</th>
                                <th class="py-3.5 px-6">Kategori</th>
                                <th class="py-3.5 px-6">Harga</th>
                                <th class="py-3.5 px-6 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-sm">
                            @forelse ($recentMenus as $menu)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="py-3.5 px-6">
                                        <div class="flex items-center gap-3">
                                            @if ($menu->gambar)
                                                <img src="{{ asset('storage/' . $menu->gambar) }}"
                                                     alt="{{ $menu->nama_menu }}"
                                                     class="w-10 h-10 rounded-lg object-cover shrink-0">
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-stone-200 flex items-center justify-center text-[10px] text-stone-400 shrink-0">
                                                    No Img
                                                </div>
                                            @endif
                                            <span class="font-semibold text-[#552919]">{{ $menu->nama_menu }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-6">
                                        <span class="inline-block px-3 py-0.5 rounded-full text-xs font-medium bg-[#f6e8dc] text-[#ab7843]">
                                            {{ $menu->category->nama_kategori ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-stone-700 font-medium">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-6 text-right">
                                        @if ($menu->is_available)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100/80 text-emerald-700">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100/80 text-rose-600">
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

            <!-- Kolom Kanan (1/3): Jumlah Menu per Kategori -->
            <div class="bg-white rounded-2xl shadow-xs border border-stone-200/60 p-6">
                <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                    <h2 class="font-bold text-base text-[#552919]">Ringkasan Kategori</h2>
                    <a href="{{ route('categories.index') }}" class="text-xs font-semibold text-[#64120c] hover:underline">
                        Kelola &rarr;
                    </a>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($categories as $category)
                        <a href="{{ route('menus.index', ['category' => $category->id]) }}"
                           class="flex items-center justify-between p-3 rounded-xl bg-[#f2ede7]/60 hover:bg-[#f6e8dc] transition">
                            <span class="text-sm font-semibold text-[#552919]">
                                {{ $category->nama_kategori }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-[#64120c] shadow-2xs">
                                {{ $category->menus_count }} menu
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-stone-400 text-center py-6">
                            Belum ada kategori.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</body>
</html>