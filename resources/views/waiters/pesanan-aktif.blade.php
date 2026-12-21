<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <title>Pesanan Aktif | Resto QR</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#fffaf6] text-[#29231f] md:flex">

    {{-- NAVBAR --}}
    <x-app-sidebar />


    {{-- KONTEN --}}
    <main class="min-w-0 flex-1 px-6 py-9 md:ml-64 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-9 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold tracking-tight">
                    Pesanan Aktif
                </h1>

                <p class="mt-1 text-[#76675e]">
                    Pesanan yang siap diantarkan kepada pelanggan.
                </p>
            </div>

            <div class="rounded-full bg-[#ffe0d1] px-5 py-2.5 font-semibold text-[#963900]">
                <span class="mr-1">●</span>
                {{ $totalPesananAktif }} Pesanan Aktif
            </div>

        </div>


        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm font-medium text-green-700">
                {{ session('success') }}
            </div>
        @endif


        {{-- DAFTAR PESANAN --}}
        @if ($pesanans->isNotEmpty())

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($pesanans as $pesanan)
                    <div class="flex flex-col rounded-2xl border border-[#e9ded7] bg-white p-5 shadow-sm">

                        {{-- NOMOR MEJA DAN STATUS --}}
                        <div class="flex items-start justify-between gap-3">

                            <div>
                                <h2 class="text-3xl font-bold tracking-tight">
                                    MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                                </h2>

                                <p class="mt-1 text-sm font-semibold text-[#65554b]">
                                    {{ $pesanan->kode_unik }}
                                </p>
                            </div>

                            <span class="shrink-0 rounded-full bg-[#e9fbf3] px-3 py-1.5 text-xs font-semibold text-[#087d59]">
                                ✓ Pembayaran Terverifikasi
                            </span>

                        </div>


                        <div class="my-4 border-t border-[#eee8e3]"></div>


                        {{-- INFORMASI PELANGGAN --}}
                        <div class="flex items-center justify-between gap-3 text-sm">

                            <p class="flex items-center gap-2">
                                <span class="text-[#76675e]">♙</span>
                                {{ $pesanan->nama_pelanggan }}
                            </p>

                            <p class="flex items-center gap-2 text-[#65554b]">
                                <span>◷</span>
                                {{ $pesanan->created_at->format('H:i') }} WITA
                            </p>

                        </div>


                        {{-- JUMLAH MENU --}}
                        <div class="mt-5 flex items-center gap-2 text-sm font-semibold">
                            <span class="text-[#8d3a12]">♜</span>

                            {{ $pesanan->total_macam_menu }} Macam Menu
                            <span class="text-[#a99a91]">•</span>
                            {{ $pesanan->total_porsi }} Porsi
                        </div>


                        {{-- DAFTAR MENU --}}
                        <div class="mt-4 rounded-xl bg-[#fbf3ee] p-4">

                            <div class="space-y-2">

                                @foreach ($pesanan->details as $detail)
                                    <div class="flex items-start gap-2 text-sm">

                                        <span class="font-bold text-[#a43d08]">
                                            {{ $detail->qty }}x
                                        </span>

                                        <span class="text-[#554941]">
                                            {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                                        </span>

                                    </div>
                                @endforeach

                            </div>

                        </div>

                        {{-- CATATAN DAPUR --}}
                        <div class="mt-4 rounded-xl border border-[#f0c9a8] bg-[#fff3e6] px-4 py-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-[#a43d08]">
                                Catatan Dapur
                            </p>
                            <p class="mt-1 text-sm font-medium text-[#554941]">
                                {{ $pesanan->catatan_dapur ?: '-' }}
                            </p>
                        </div>

                        <div class="my-4 border-t border-[#eee8e3]"></div>


                        {{-- TOMBOL SELESAI --}}
                        <form action="{{ route('waiter.pesanan.selesai', $pesanan->id) }}" method="POST" class="mt-auto"
                            onsubmit="return confirm('Pastikan nama pelanggan dan nomor meja sudah sesuai, serta pesanan telah diserahkan. Tandai pesanan ini selesai?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-full bg-[#07996c] px-5 py-3.5 font-bold text-white transition hover:bg-[#087d59]">

                                <span class="text-lg">✓</span>
                                Tandai Selesai

                            </button>

                        </form>

                    </div>
                @endforeach

            </div>
        @else
            {{-- KETIKA TIDAK ADA PESANAN --}}
            <div class="rounded-2xl border border-[#e9ded7] bg-white px-6 py-20 text-center">

                <div class="mb-4 text-5xl text-[#c5b5aa]">
                    ✓
                </div>

                <h2 class="text-xl font-bold">
                    Tidak Ada Pesanan Aktif
                </h2>

                <p class="mt-2 text-sm text-[#76675e]">
                    Saat ini belum ada pesanan yang perlu diantarkan.
                </p>

            </div>

        @endif

    </main>

</body>

</html>