@extends('layouts.admin')

@section('title', 'Judul halaman')

@section('content')

    <div class="max-w-4xl mx-auto py-10 px-4">
        <!-- Header & Tombol Tambah -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#552919]">Kelola Kategori Menu</h1>
                <p class="text-sm text-[#552919]/75">Daftar kategori makanan dan minuman</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
                class="bg-[#64120c] hover:bg-[#552919] text-[#f2ede7] font-medium px-4 py-2 rounded-lg shadow-sm transition">
                + Tambah Kategori
            </a>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-4 p-4 bg-white border-l-4 border-[#ab7843] text-[#552919] rounded-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Kategori -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-[#e8e0d5]">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr
                            class="bg-[#552919] text-xs font-semibold uppercase tracking-wider text-white divide-x divide-white/15">
                            <th class="w-16 px-6 py-4">No</th>
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4 text-center">Jumlah Menu</th>
                            <th class="px-6 py-4 text-center">Stok Tersedia</th>
                            <th class="px-6 py-4 text-center">Diperbarui</th>
                            <th class="w-44 px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#eee7de] text-sm text-[#552919]">
                        @forelse ($categories as $index => $category)
                            <tr class="transition hover:bg-[#f2ede7]/40">
                                {{-- 1. Nomor urut mengikuti halaman paginasi --}}
                                <td class="px-6 py-4 text-[#6d5345]">
                                    {{ $categories->firstItem() + $index }}
                                </td>

                                {{-- 2. Nama Kategori (sesuai kolom nama_kategori) --}}
                                <td class="px-6 py-4 font-semibold text-[#552919]">
                                    {{ $category->nama_kategori }}
                                </td>

                                {{-- 3. Jumlah Menu (pakai admin.menus.index) --}}
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.menus.index', ['category' => $category->id]) }}"
                                        class="inline-block rounded-full border border-[#e3d9cc] bg-[#f2ede7] px-3.5 py-1 text-xs font-medium text-[#552919] transition hover:bg-[#ab7843]/20">
                                        {{ $category->menus_count }} Menu
                                    </a>
                                </td>

                                {{-- 4. Status Stok Tersedia (3 kondisi) --}}
                                <td class="px-6 py-4 text-center">
                                    @if ($category->menus_count == 0)
                                        <span class="text-xs text-[#7c6a5c]">Belum ada menu</span>
                                    @elseif ($category->available_menus_count > 0)
                                        <span
                                            class="inline-block rounded-full bg-[#e6f7ea] px-3.5 py-1 text-xs font-medium text-[#1c7c3e]">
                                            {{ $category->available_menus_count }} / {{ $category->menus_count }} Tersedia
                                        </span>
                                    @else
                                        <span
                                            class="inline-block rounded-full bg-[#fdeaea] px-3.5 py-1 text-xs font-medium text-[#9b2c2c]">
                                            Semua Habis
                                        </span>
                                    @endif
                                </td>

                                {{-- 5. Tanggal Terakhir Diperbarui --}}
                                <td class="px-6 py-4 text-center text-xs text-[#6d5345]">
                                    {{ $category->updated_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </td>

                                {{-- 6. Aksi Edit & Hapus (pakai awalan admin.) --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="rounded-md bg-[#ab7843] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:opacity-90">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->nama_kategori }}? Semua ({{ $category->menus_count }}) menu di dalamnya juga akan ikut terhapus!')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="page" value="{{ $categories->currentPage() }}">
                                            <button type="submit"
                                                class="rounded-md border border-[#d6cdc2] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#552919] transition hover:border-[#64120c] hover:bg-[#64120c] hover:text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-[#7c6a5c]">
                                    Belum ada data kategori. Klik tombol <strong>+ Tambah Kategori</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer Paginasi Kustom --}}
            @if ($categories->total() > 0)
                <div class="flex flex-col items-center justify-between gap-3 border-t border-[#eee7de] px-6 py-3.5 sm:flex-row">
                    <p class="text-xs text-[#6d5345]">
                        Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }}
                        kategori
                    </p>

                    <div class="flex items-center gap-1.5">
                        @if ($categories->onFirstPage())
                            <span
                                class="cursor-not-allowed rounded-md border border-[#e5dfd7] bg-white px-3 py-1.5 text-xs text-[#552919]/40">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $categories->previousPageUrl() }}"
                                class="rounded-md border border-[#d6cdc2] bg-white px-3 py-1.5 text-xs text-[#552919] transition hover:bg-[#f2ede7]">
                                Sebelumnya
                            </a>
                        @endif

                        @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                            @if ($page == $categories->currentPage())
                                <span class="rounded-md bg-[#552919] px-3 py-1.5 text-xs font-semibold text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="rounded-md border border-[#d6cdc2] bg-white px-3 py-1.5 text-xs text-[#552919] transition hover:bg-[#f2ede7]">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($categories->hasMorePages())
                            <a href="{{ $categories->nextPageUrl() }}"
                                class="rounded-md border border-[#d6cdc2] bg-white px-3 py-1.5 text-xs text-[#552919] transition hover:bg-[#f2ede7]">
                                Berikutnya
                            </a>
                        @else
                            <span
                                class="cursor-not-allowed rounded-md border border-[#e5dfd7] bg-white px-3 py-1.5 text-xs text-[#552919]/40">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection