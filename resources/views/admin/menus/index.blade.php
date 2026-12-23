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

                <button type="button"
                    onclick="openModal('tambah')"
                    class="cursor-pointer rounded-lg bg-[#64120c] px-4 py-2 font-medium text-[#f2ede7] shadow-sm transition hover:bg-[#552919]">
                    + Tambah Menu
                </button>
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
                                            <button type="button"
                                                data-url="{{ route('admin.menus.update', $menu->id) }}"
                                                data-category="{{ $menu->category_id }}"
                                                data-nama="{{ $menu->nama_menu }}"
                                                data-harga="{{ (int) $menu->harga }}"
                                                data-available="{{ $menu->is_available ? '1' : '0' }}"
                                                data-gambar="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : '' }}"
                                                onclick="openModal('edit', this)"
                                                title="Edit Menu"
                                                class="inline-flex h-8 cursor-pointer items-center justify-center rounded-md bg-[#b88a55] px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-[#9f7544] focus:outline-none focus:ring-2 focus:ring-[#b88a55]/50">
                                                Edit
                                            </button>

                                            <form action="{{ route('admin.menus.destroy', $menu->id) }}"
                                                method="POST"
                                                data-confirm="Yakin ingin menghapus menu {{ $menu->nama_menu }}?"
                                                onsubmit="return confirm(this.dataset.confirm)">
                                                @csrf
                                                @method('DELETE')

                                               <button type="submit"
                                                title="Hapus Menu"
                                                class="inline-flex h-8 cursor-pointer items-center justify-center rounded-md bg-[#64120c] px-4F0 text-sm font-semibold text-white shadow-sm transition hover:bg-[#4d0d08] focus:outline-none focus:ring-2 focus:ring-[#64120c]/40">
                                                Hapus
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

    {{-- 1 Modal Gabungan: Tambah & Edit Menu --}}
    <div id="modalMenu"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4 backdrop-blur-[2px]"
        onclick="if (event.target === this) closeModal()">
        <div class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-[#e8e0d5] bg-white shadow-xl">
            {{-- Header Modal (tetap diam saat form di-scroll) --}}
            <div class="flex shrink-0 items-start justify-between bg-[#552919] px-6 py-4 text-white">
                <div>
                    <h3 id="judulModal" class="text-sm font-semibold uppercase tracking-wider">
                        @if (old('form_type') === 'edit')
                            Edit Data Menu
                        @else
                            Form Data Menu
                        @endif
                    </h3>
                    <p id="subjudulModal" class="mt-0.5 text-xs text-[#f2ede7]/80">
                        @if (old('form_type') === 'edit')
                            Perbarui informasi, harga, foto, atau ketersediaan menu
                        @else
                            Tambahkan menu makanan atau minuman baru ke katalog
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

            {{-- Form Dinamis (wajib enctype untuk upload file gambar) --}}
            <form id="formMenu"
                action="@if (old('form_type') === 'edit'){{ old('edit_action') }}@else{{ route('admin.menus.store') }}@endif"
                method="POST"
                enctype="multipart/form-data"
                class="overflow-y-auto p-6">
                @csrf

                {{-- Penentu method PUT (hanya aktif saat mode edit) --}}
                <input type="hidden" id="formMethod" name="_method" value="PUT" @if (old('form_type') !== 'edit') disabled @endif>

                {{-- Penanda mode & data lama agar tetap sesuai jika validasi gagal --}}
                <input type="hidden" id="formType" name="form_type" value="@if (old('form_type') === 'edit'){{ 'edit' }}@else{{ 'tambah' }}@endif">
                <input type="hidden" id="editAction" name="edit_action" value="{{ old('edit_action') }}">
                <input type="hidden" id="editGambar" name="edit_gambar" value="{{ old('edit_gambar') }}">

                {{-- Nama Menu --}}
                <div class="mb-4">
                    <label for="nama_menu" class="mb-1.5 block text-sm font-semibold text-[#552919]">
                        Nama Menu
                    </label>
                    <input type="text"
                        id="nama_menu"
                        name="nama_menu"
                        value="{{ old('nama_menu') }}"
                        placeholder="Contoh: Nasi Goreng Spesial, Es Kopi Susu"
                        required
                        class="input-menu w-full rounded-lg border px-4 py-2.5 text-sm text-[#552919] placeholder-[#7c6a5c]/70 focus:outline-none focus:ring-2 focus:ring-[#ab7843]/40 @if ($errors->has('nama_menu')) border-[#64120c] @else border-[#d6cdc2] focus:border-[#ab7843] @endif">
                    @if ($errors->has('nama_menu'))
                        <p class="pesan-error-menu mt-1 text-xs text-[#64120c]">{{ $errors->first('nama_menu') }}</p>
                    @endif
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label for="category_id" class="mb-1.5 block text-sm font-semibold text-[#552919]">
                        Kategori
                    </label>
                    <select id="category_id"
                        name="category_id"
                        required
                        class="input-menu w-full rounded-lg border bg-white px-4 py-2.5 text-sm text-[#552919] focus:outline-none focus:ring-2 focus:ring-[#ab7843]/40 @if ($errors->has('category_id')) border-[#64120c] @else border-[#d6cdc2] focus:border-[#ab7843] @endif">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @if (old('category_id') == $category->id) selected @endif>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->has('category_id'))
                        <p class="pesan-error-menu mt-1 text-xs text-[#64120c]">{{ $errors->first('category_id') }}</p>
                    @endif
                </div>

                {{-- Harga --}}
                <div class="mb-4">
                    <label for="harga" class="mb-1.5 block text-sm font-semibold text-[#552919]">
                        Harga
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-medium text-[#7c6a5c]">
                            Rp
                        </span>
                        <input type="text"
                            id="harga"
                            name="harga"
                            inputmode="numeric"
                            autocomplete="off"
                            value="{{ old('harga') }}"
                            placeholder="15.000"
                            required
                            class="input-menu w-full rounded-lg border py-2.5 pl-11 pr-4 text-sm text-[#552919] placeholder-[#7c6a5c]/70 focus:outline-none focus:ring-2 focus:ring-[#ab7843]/40 @if ($errors->has('harga')) border-[#64120c] @else border-[#d6cdc2] focus:border-[#ab7843] @endif">
                    </div>
                    @if ($errors->has('harga'))
                        <p class="pesan-error-menu mt-1 text-xs text-[#64120c]">{{ $errors->first('harga') }}</p>
                    @endif
                </div>

                {{-- Foto Menu + Preview --}}
                <div class="mb-4">
                    <label for="gambar" class="mb-1.5 block text-sm font-semibold text-[#552919]">
                        Foto Menu
                    </label>
                    <div id="previewContainer"
                        class="mb-2.5 items-center gap-3 rounded-xl border border-[#e8e0d5] bg-[#f2ede7]/50 p-2.5 @if (old('form_type') === 'edit' && old('edit_gambar')) flex @else hidden @endif">
                        <img id="previewGambar"
                            src="@if (old('form_type') === 'edit' && old('edit_gambar')){{ old('edit_gambar') }}@endif"
                            alt="Preview Foto Menu"
                            class="h-14 w-14 rounded-lg border border-[#e8e0d5] object-cover">
                        <span id="previewText" class="text-xs text-[#6d5345]">Foto saat ini</span>
                    </div>
                    <input type="file"
                        id="gambar"
                        name="gambar"
                        accept="image/*"
                        class="input-menu w-full cursor-pointer rounded-lg border bg-white text-sm text-[#552919] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#f2ede7] file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-[#552919] hover:file:bg-[#e8e0d5] focus:outline-none @if ($errors->has('gambar')) border-[#64120c] @else border-[#d6cdc2] focus:border-[#ab7843] @endif">
                    <p id="helpGambar" class="mt-1 text-xs text-[#7c6a5c]">
                        @if (old('form_type') === 'edit')
                            Kosongkan jika tidak ingin mengganti foto.
                        @else
                            Format yang disarankan: JPG, PNG, atau WEBP.
                        @endif
                    </p>
                    @if ($errors->has('gambar'))
                        <p class="pesan-error-menu mt-1 text-xs text-[#64120c]">{{ $errors->first('gambar') }}</p>
                    @endif
                </div>

                {{-- Status Ketersediaan --}}
                <div class="mb-6">
                    <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-medium text-[#552919]">
                        <input type="checkbox"
                            id="is_available"
                            name="is_available"
                            value="1"
                            @if (old('form_type') === null || old('is_available')) checked @endif
                            class="h-4 w-4 rounded border-[#d6cdc2] accent-[#ab7843]">
                        Menu tersedia (stok ada)
                    </label>
                    @if ($errors->has('is_available'))
                        <p class="pesan-error-menu mt-1 text-xs text-[#64120c]">{{ $errors->first('is_available') }}</p>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex items-center justify-end gap-2.5 border-t border-[#eee7de] pt-4">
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
                            Simpan Menu
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalMenu');
        const judulModal = document.getElementById('judulModal');
        const subjudulModal = document.getElementById('subjudulModal');
        const formMenu = document.getElementById('formMenu');
        const inputMethod = document.getElementById('formMethod');
        const inputFormType = document.getElementById('formType');
        const inputEditAction = document.getElementById('editAction');
        const inputEditGambar = document.getElementById('editGambar');
        const inputNama = document.getElementById('nama_menu');
        const selectKategori = document.getElementById('category_id');
        const inputHarga = document.getElementById('harga');
        const inputGambar = document.getElementById('gambar');
        const helpGambar = document.getElementById('helpGambar');
        const previewContainer = document.getElementById('previewContainer');
        const previewGambar = document.getElementById('previewGambar');
        const previewText = document.getElementById('previewText');
        const inputAvailable = document.getElementById('is_available');
        const btnSubmit = document.getElementById('btnSubmit');

        function formatRupiah(value) {
            const angka = String(value ?? '')
                .replace(/\D/g, '')
                .replace(/^0+(?=\d)/, '');

            return angka ? Number(angka).toLocaleString('id-ID') : '';
        }

        // Format otomatis saat admin mengetik
        inputHarga.addEventListener('input', function () {
            this.value = formatRupiah(this.value);
        });

        // Format nilai lama jika validasi gagal
        inputHarga.value = formatRupiah(inputHarga.value);

        // Sebelum dikirim, hilangkan titik: 15.000 -> 15000
        formMenu.addEventListener('submit', function () {
            inputHarga.value = inputHarga.value.replace(/\D/g, '');
        });

        let objectUrlAktif = null;

        function bersihkanObjectUrl() {
            if (objectUrlAktif) {
                URL.revokeObjectURL(objectUrlAktif);
                objectUrlAktif = null;
            }
        }

        function tampilkanPreview(src, label) {
            if (src) {
                previewGambar.src = src;
                previewText.textContent = label;
                previewContainer.classList.remove('hidden');
                previewContainer.classList.add('flex');
            } else {
                previewGambar.src = '';
                previewContainer.classList.add('hidden');
                previewContainer.classList.remove('flex');
            }
        }

        function openModal(mode, button = null) {
            bersihkanObjectUrl();
            inputGambar.value = '';

            if (mode === 'tambah') {
                judulModal.textContent = 'Form Data Menu';
                subjudulModal.textContent = 'Tambahkan menu makanan atau minuman baru ke katalog';
                formMenu.action = "{{ route('admin.menus.store') }}";
                inputMethod.disabled = true; // dikirim sebagai POST murni
                inputFormType.value = 'tambah';
                inputEditAction.value = '';
                inputEditGambar.value = '';
                inputNama.value = '';
                selectKategori.value = '';
                inputHarga.value = '';
                inputAvailable.checked = true;
                helpGambar.textContent = 'Format yang disarankan: JPG, PNG, atau WEBP.';
                tampilkanPreview('', '');
                btnSubmit.textContent = 'Simpan Menu';
                btnSubmit.classList.remove('bg-[#ab7843]');
                btnSubmit.classList.add('bg-[#64120c]');
            } else if (mode === 'edit') {
                judulModal.textContent = 'Edit Data Menu';
                subjudulModal.textContent = 'Perbarui informasi, harga, foto, atau ketersediaan menu';
                formMenu.action = button.dataset.url;
                inputMethod.disabled = false; // aktifkan _method=PUT
                inputFormType.value = 'edit';
                inputEditAction.value = button.dataset.url;
                inputEditGambar.value = button.dataset.gambar || '';
                inputNama.value = button.dataset.nama;
                selectKategori.value = button.dataset.category;
                inputHarga.value = formatRupiah(button.dataset.harga);
                inputAvailable.checked = button.dataset.available === '1';
                helpGambar.textContent = 'Kosongkan jika tidak ingin mengganti foto.';
                tampilkanPreview(button.dataset.gambar, 'Foto saat ini');
                btnSubmit.textContent = 'Simpan Perubahan';
                btnSubmit.classList.remove('bg-[#64120c]');
                btnSubmit.classList.add('bg-[#ab7843]');
            }

            // Bersihkan tampilan error lama setiap kali modal dibuka manual
            document.querySelectorAll('.pesan-error-menu').forEach(function (el) {
                el.classList.add('hidden');
            });
            document.querySelectorAll('.input-menu').forEach(function (el) {
                el.classList.remove('border-[#64120c]');
                el.classList.add('border-[#d6cdc2]', 'focus:border-[#ab7843]');
            });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                inputNama.focus();
                if (mode === 'edit') {
                }
            }, 50);
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Preview otomatis saat file foto baru dipilih
        inputGambar.addEventListener('change', function () {
            bersihkanObjectUrl();
            const file = this.files[0];

            if (file) {
                objectUrlAktif = URL.createObjectURL(file);
                tampilkanPreview(objectUrlAktif, 'Foto baru dipilih');
            } else if (inputFormType.value === 'edit' && inputEditGambar.value) {
                tampilkanPreview(inputEditGambar.value, 'Foto saat ini');
            } else {
                tampilkanPreview('', '');
            }
        });

        // Tutup modal saat tombol Esc ditekan
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        // Buka otomatis jika validasi gagal
        @if ($errors->any())
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        @endif
    </script>
@endsection