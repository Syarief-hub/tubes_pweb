<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pesanan | Resto QR</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#fffaf6] text-[#29231f]">

    {{-- NAVBAR --}}
    <nav class="border-b border-[#eee3dc] bg-[#fff5ef]">
        <div class="mx-auto flex min-h-[70px] max-w-[1500px] items-center justify-between px-6 lg:px-8">

            <div class="flex items-center gap-12">

                <a href="{{ route('waiter.pesanan-aktif') }}" class="text-2xl font-bold tracking-tight text-[#a43d08]">
                    <span class="mr-2">✣</span>
                    Resto QR
                </a>

                <div class="flex h-[70px] items-center gap-8">

                    <a href="{{ route('waiter.pesanan-aktif') }}"
                        class="flex h-full items-center px-1 font-medium text-[#554941] hover:text-[#a43d08]">
                        Pesanan Aktif
                    </a>

                    <a href="{{ route('waiter.riwayat') }}"
                        class="flex h-full items-center border-b-2 border-[#a43d08] px-1 font-semibold text-[#a43d08]">
                        Riwayat Selesai
                    </a>

                </div>
            </div>

            <div class="flex items-center gap-8">

                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-[#ffe0d1] font-bold text-[#963900]">
                        W
                    </div>

                    <div class="hidden sm:block">
                        <p class="font-semibold">Waiter</p>
                        <p class="text-sm text-[#76675e]">Waiter • Pintu Dapur</p>
                    </div>
                </div>

                <div class="h-9 w-px bg-[#e8d7ce]"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="font-semibold text-[#554941] hover:text-red-600">
                        ↪ Keluar
                    </button>
                </form>

            </div>
        </div>
    </nav>


    {{-- KONTEN --}}
    <main class="mx-auto max-w-[1500px] px-6 py-9 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-9 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Riwayat Pesanan Selesai
                </h1>

                <p class="mt-1 text-[#76675e]">
                    Daftar pesanan yang telah selesai diantarkan ke meja pelanggan.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-[#eaded7] bg-white px-5 py-3 shadow-sm">
                <span class="text-lg text-[#a43d08]">✓</span>

                <span class="font-semibold">
                    {{ $totalPesananSelesai }} Pesanan Selesai Hari Ini
                </span>
            </div>

        </div>


        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('waiter.riwayat') }}" method="GET"
            class="mb-7 flex flex-col gap-3 rounded-2xl border border-[#eaded7] bg-white p-4 sm:flex-row sm:items-center">

            <div class="relative flex-1">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#76675e]">
                    ⌕
                </span>

                <input type="text" name="search" value="{{ $keyword }}"
                    placeholder="Cari kode pesanan atau nomor meja..."
                    class="w-full rounded-xl border border-[#e8d8ce] bg-[#fbf3ee] py-3 pl-11 pr-4 outline-none transition focus:border-[#a43d08] focus:ring-2 focus:ring-[#a43d08]/10">
            </div>

            <div class="flex items-center gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    class="rounded-xl border border-[#e8d8ce] bg-[#fbf3ee] px-4 py-3 outline-none focus:border-[#a43d08]">

                <button type="submit"
                    class="rounded-xl bg-[#a43d08] px-5 py-3 font-semibold text-white transition hover:bg-[#873306]">
                    Cari
                </button>
            </div>

        </form>


        {{-- TABEL RIWAYAT --}}
        <div class="overflow-hidden rounded-2xl border border-[#eaded7] bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead class="bg-[#fbf3ee] text-[#554941]">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Kode Pesanan</th>
                            <th class="px-5 py-4 font-semibold">Meja</th>
                            <th class="px-5 py-4 font-semibold">Pelanggan</th>
                            <th class="px-5 py-4 font-semibold">Item Pesanan</th>
                            <th class="px-5 py-4 font-semibold">Waktu Selesai</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#eee8e3]">

                        @forelse ($pesanans as $pesanan)
                            <tr class="transition hover:bg-[#fffaf6]">

                                <td class="whitespace-nowrap px-5 py-5 font-semibold">
                                    {{ $pesanan->kode_unik }}
                                </td>

                                <td class="px-5 py-5">
                                    <span class="rounded-lg bg-[#ffe0d1] px-3 py-2 font-bold text-[#963900]">
                                        MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-5">
                                    {{ $pesanan->nama_pelanggan }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-5">
                                    {{ $pesanan->total_macam_menu }} Macam
                                    <span class="text-[#a99a91]">•</span>
                                    {{ $pesanan->total_porsi }} Porsi
                                </td>

                                <td class="whitespace-nowrap px-5 py-5">
                                    {{ $pesanan->updated_at->format('H:i') }} WIB
                                </td>

                                <td class="px-5 py-5">
                                    <span
                                        class="rounded-full bg-[#e9fbf3] px-3 py-1.5 text-xs font-semibold text-[#087d59]">
                                        ● Selesai
                                    </span>
                                </td>

                                <td class="px-5 py-5 text-center">
                                    <a href="{{ route('waiter.riwayat.detail', $pesanan->id) }}"
                                        class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-[#d9c6ba] px-4 py-2 font-medium transition hover:border-[#a43d08] hover:text-[#a43d08]">
                                        Lihat Detail
                                        <span>›</span>
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">

                                    <div class="text-4xl text-[#c5b5aa]">✓</div>

                                    <h3 class="mt-3 text-lg font-bold">
                                        Tidak Ada Riwayat Pesanan
                                    </h3>

                                    <p class="mt-1 text-[#76675e]">
                                        Tidak ditemukan pesanan selesai pada tanggal tersebut.
                                    </p>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            @if ($pesanans->hasPages())
                <div class="border-t border-[#eee8e3] px-5 py-4">
                    {{ $pesanans->links() }}
                </div>
            @endif

        </div>

    </main>

</body>

</html>
