@extends('layouts.admin')

@section('title', 'Kelola Kategori Menu')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-4">
        <!-- Header & Tombol Tambah -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#552919]">Kelola Kategori Menu</h1>
                <p class="text-sm text-[#552919]/75">Daftar kategori makanan dan minuman</p>
            </div>
            <button type="button"
                    onclick="openModal('tambah')"
                    class="cursor-pointer bg-[#64120c] hover:bg-[#552919] text-[#f2ede7] font-medium px-4 py-2 rounded-lg shadow-sm transition">
            <a href="{{ route('admin.categories.create') }}"
                class="bg-[#64120c] hover:bg-[#552919] text-[#f2ede7] font-medium px-4 py-2 rounded-lg shadow-sm transition">
                + Tambah Kategori
            </button>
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
                        <tr class="bg-[#552919] text-xs font-semibold uppercase tracking-wider text-white divide-x divide-white/15">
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

                                {{-- 2. Nama Kategori --}}
                                {{-- 2. Nama Kategori (sesuai kolom nama_kategori) --}}
                                <td class="px-6 py-4 font-semibold text-[#552919]">
                                    {{ $category->nama_kategori }}
                                </td>

                                {{-- 3. Jumlah Menu (terhubung ke filter Kelola Menu) --}}
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.menus.index', ['category' => $category->id]) }}"
                                       class="inline-block rounded-full border border-[#e3d9cc] bg-[#f2ede7] px-3.5 py-1 text-xs font-medium text-[#552919] transition hover:bg-[#ab7843]/20">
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
                                        <span class="inline-block rounded-full bg-[#e6f7ea] px-3.5 py-1 text-xs font-medium text-[#1c7c3e]">
                                            {{ $category->available_menus_count }} / {{ $category->menus_count }} Tersedia
                                        </span>
                                    @else
                                        <span class="inline-block rounded-full bg-[#fdeaea] px-3.5 py-1 text-xs font-medium text-[#9b2c2c]">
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

                                {{-- 6. Aksi Edit & Hapus --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                                data-url="{{ route('admin.categories.update', $category->id) }}"
                                                data-name="{{ $category->nama_kategori }}"
                                                onclick="openModal('edit', this)"
                                                class="cursor-pointer rounded-md bg-[#ab7843] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:opacity-90">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                              method="POST"
                                              data-confirm="Yakin ingin menghapus kategori {{ $category->nama_kategori }}? Semua ({{ $category->menus_count }}) menu di dalamnya juga akan ikut terhapus!"
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="cursor-pointer rounded-md bg-[#64120c] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:opacity-90">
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
                        Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
                        Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }}
                        kategori
                    </p>

                    <div class="flex items-center gap-1.5">
                        @if ($categories->onFirstPage())
                            <span class="cursor-not-allowed rounded-md border border-[#e5dfd7] bg-white px-3 py-1.5 text-xs text-[#552919]/40">
                            <span
                                class="cursor-not-allowed rounded-md border border-[#e5dfd7] bg-white px-3 py-1.5 text-xs text-[#552919]/40">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $categories->previousPageUrl() }}"
                               class="rounded-md border border-[#d6cdc2] bg-white px-3 py-1.5 text-xs text-[#552919] transition hover:bg-[#f2ede7]">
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
                            <span class="cursor-not-allowed rounded-md border border-[#e5dfd7] bg-white px-3 py-1.5 text-xs text-[#552919]/40">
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

    {{-- 1 Modal Gabungan: Tambah & Edit Kategori --}}
    <div id="modalKategori"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[2px]"
         onclick="if (event.target === this) closeModal()">
        <div class="w-full max-w-lg overflow-hidden rounded-xl border border-[#e8e0d5] bg-white shadow-xl">
            {{-- Header Modal --}}
            <div class="flex items-start justify-between bg-[#552919] px-6 py-4 text-white">
                <div>
                    <h3 id="judulModal" class="text-sm font-semibold uppercase tracking-wider">
                        @if (old('form_type') === 'edit')
                            Edit Data Kategori
                        @else
                            Form Data Kategori
                        @endif
                    </h3>
                    <p id="subjudulModal" class="mt-0.5 text-xs text-[#f2ede7]/80">
                        @if (old('form_type') === 'edit')
                            Perbarui nama kategori makanan atau minuman
                        @else
                            Buat kelompok kategori untuk menu makanan atau minuman
                        @endif
                    </p>
                </div>
                <button type="button"
                        onclick="closeModal()"
                        class="cursor-pointer rounded-md px-2 py-0.5 text-lg leading-none text-[#f2ede7]/80 transition hover:bg-white/10 hover:text-white"
                        aria-label="Tutup modal">
                    &times;
                </button>
            </div>

            {{-- Form Dinamis (POST untuk Tambah, PUT untuk Edit) --}}
            <form id="formKategori"
                  action="@if (old('form_type') === 'edit'){{ old('edit_action') }}@else{{ route('admin.categories.store') }}@endif"
                  method="POST"
                  class="p-6">
                @csrf

                {{-- Penentu method PUT (hanya aktif saat mode edit) --}}
                <input type="hidden" id="formMethod" name="_method" value="PUT" @if (old('form_type') !== 'edit') disabled @endif>

                {{-- Penanda mode agar tampilan tetap sesuai jika validasi gagal --}}
                <input type="hidden" id="formType" name="form_type" value="@if (old('form_type') === 'edit'){{ 'edit' }}@else{{ 'tambah' }}@endif">
                <input type="hidden" id="editAction" name="edit_action" value="{{ old('edit_action') }}">

                <div class="mb-6">
                    <label for="nama_kategori" class="mb-2 block text-sm font-semibold text-[#552919]">
                        Nama Kategori
                    </label>
                    <input type="text"
                           id="nama_kategori"
                           name="nama_kategori"
                           value="{{ old('nama_kategori') }}"
                           placeholder="Contoh: Makanan Utama, Minuman, Camilan"
                           required
                           class="w-full rounded-lg border px-4 py-2.5 text-sm text-[#552919] placeholder-[#7c6a5c]/70 focus:outline-none focus:ring-2 focus:ring-[#ab7843]/40 @if ($errors->has('nama_kategori')) border-[#64120c] @else border-[#d6cdc2] focus:border-[#ab7843] @endif">

                    @if ($errors->has('nama_kategori'))
                        <p id="pesanError" class="mt-1.5 text-xs text-[#64120c]">{{ $errors->first('nama_kategori') }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2.5">
                    <button type="button"
                            onclick="closeModal()"
                            class="cursor-pointer rounded-lg border border-[#d6cdc2] bg-white px-4 py-2 text-sm font-medium text-[#552919] transition hover:bg-[#f2ede7]">
                        Batal
                    </button>
                    <button id="btnSubmit"
                            type="submit"
                            class="cursor-pointer rounded-lg px-5 py-2 text-sm font-semibold text-white transition hover:opacity-90 @if (old('form_type') === 'edit') bg-[#ab7843] @else bg-[#64120c] @endif">
                        @if (old('form_type') === 'edit')
                            Simpan Perubahan
                        @else
                            Simpan Kategori
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalKategori');
        const judulModal = document.getElementById('judulModal');
        const subjudulModal = document.getElementById('subjudulModal');
        const formKategori = document.getElementById('formKategori');
        const inputMethod = document.getElementById('formMethod');
        const inputFormType = document.getElementById('formType');
        const inputEditAction = document.getElementById('editAction');
        const inputNama = document.getElementById('nama_kategori');
        const btnSubmit = document.getElementById('btnSubmit');
        const pesanError = document.getElementById('pesanError');

        function openModal(mode, button = null) {
            if (mode === 'tambah') {
                judulModal.textContent = 'Form Data Kategori';
                subjudulModal.textContent = 'Buat kelompok kategori untuk menu makanan atau minuman';
                formKategori.action = "{{ route('admin.categories.store') }}";
                inputMethod.disabled = true; // dikirim sebagai POST murni
                inputFormType.value = 'tambah';
                inputEditAction.value = '';
                inputNama.value = '';
                btnSubmit.textContent = 'Simpan Kategori';
                btnSubmit.classList.remove('bg-[#ab7843]');
                btnSubmit.classList.add('bg-[#64120c]');
            } else if (mode === 'edit') {
                judulModal.textContent = 'Edit Data Kategori';
                subjudulModal.textContent = 'Perbarui nama kategori makanan atau minuman';
                formKategori.action = button.dataset.url;
                inputMethod.disabled = false; // aktifkan _method=PUT
                inputFormType.value = 'edit';
                inputEditAction.value = button.dataset.url;
                inputNama.value = button.dataset.name;
                btnSubmit.textContent = 'Simpan Perubahan';
                btnSubmit.classList.remove('bg-[#64120c]');
                btnSubmit.classList.add('bg-[#ab7843]');
            }

            // Bersihkan tampilan error lama setiap kali modal dibuka manual
            if (pesanError) {
                pesanError.classList.add('hidden');
            }
            inputNama.classList.remove('border-[#64120c]');
            inputNama.classList.add('border-[#d6cdc2]', 'focus:border-[#ab7843]');
        </div>
    </div>

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                inputNama.focus();
            }, 50);
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Tutup modal saat tombol Esc ditekan
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Buka otomatis jika validasi gagal
        @if ($errors->has('nama_kategori'))
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        @endif
    </script>
@endsection