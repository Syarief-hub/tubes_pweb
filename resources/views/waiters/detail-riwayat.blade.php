<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | Resto QR</title>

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
    <main class="mx-auto max-w-[1500px] px-6 py-8 lg:px-8">

        {{-- KEMBALI --}}
        <a href="{{ route('waiter.riwayat', request()->query()) }}"
            class="mb-7 inline-flex items-center gap-2 font-semibold text-[#65554b] transition hover:text-[#a43d08]">
            <span class="text-xl">←</span>
            Kembali ke Riwayat Selesai
        </a>


        {{-- HEADER DETAIL PESANAN --}}
        <section
            class="mb-7 flex flex-col gap-5 rounded-2xl border border-[#eaded7] bg-white p-5 shadow-sm md:flex-row md:items-center md:justify-between md:p-6">

            <div class="flex items-center gap-5">

                <div
                    class="flex min-w-[180px] flex-col items-center justify-center rounded-2xl bg-[#a43d08] px-6 py-5 text-white">
                    <span class="text-xs font-bold uppercase tracking-wider">
                        Nomor Meja
                    </span>

                    <span class="mt-1 text-4xl font-bold">
                        MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <div class="min-w-0">

                    <span class="inline-block rounded-lg bg-[#f5ebe5] px-3 py-1.5 text-sm font-bold text-[#554941]">
                        {{ $pesanan->kode_unik }}
                    </span>

                    <h1 class="mt-2 text-2xl font-bold">
                        {{ $pesanan->nama_pelanggan }}
                    </h1>

                    <p class="mt-1 text-sm text-[#76675e]">
                        Selesai pada
                        {{ $pesanan->updated_at->format('d M Y, H:i') }} WIB
                    </p>

                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <span class="rounded-full bg-[#e9fbf3] px-4 py-2 text-sm font-semibold text-[#087d59]">
                    ✓ Selesai
                </span>

                <span class="rounded-full bg-[#e9fbf3] px-4 py-2 text-sm font-semibold text-[#087d59]">
                    Pembayaran Terverifikasi
                </span>

            </div>

        </section>


        {{-- VERIFIKASI PELANGGAN --}}
        <section
            class="mb-7 flex flex-col gap-5 rounded-2xl border border-[#e9c9b8] bg-[#fff0e8] p-5 lg:flex-row lg:items-center lg:justify-between">

            <div class="flex items-start gap-4">

                <div
                    class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#a43d08] text-xl text-white">
                    ✓
                </div>

                <div>
                    <h2 class="text-lg font-bold">
                        Verifikasi Pelanggan
                    </h2>

                    <p class="mt-1 text-sm text-[#65554b]">
                        Pastikan nama pelanggan dan nomor meja sesuai sebelum menyerahkan pesanan.
                    </p>
                </div>

            </div>

            <div
                class="grid grid-cols-1 gap-5 rounded-xl border border-[#eaded7] bg-white p-4 sm:grid-cols-3 lg:min-w-[500px]">

                <div>
                    <p class="text-xs font-semibold text-[#76675e]">
                        Nama Pelanggan
                    </p>
                    <p class="mt-1 font-bold">
                        {{ $pesanan->nama_pelanggan }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#76675e]">
                        Meja
                    </p>
                    <p class="mt-1 font-bold text-[#a43d08]">
                        MEJA {{ str_pad($pesanan->no_meja, 2, '0', STR_PAD_LEFT) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold text-[#76675e]">
                        Kode Pesanan
                    </p>
                    <p class="mt-1 break-all font-bold">
                        {{ $pesanan->kode_unik }}
                    </p>
                </div>

            </div>

        </section>


        {{-- DAFTAR MENU DAN RINGKASAN --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1.8fr)_minmax(300px,0.9fr)]">

            {{-- MENU PESANAN --}}
            <section class="overflow-hidden rounded-2xl border border-[#eaded7] bg-white shadow-sm">

                <div class="flex items-center justify-between bg-[#fbf3ee] px-6 py-5">

                    <h2 class="text-xl font-bold">
                        Menu Pesanan
                    </h2>

                    <span class="text-sm font-semibold text-[#65554b]">
                        {{ $totalMacamMenu }} Macam • {{ $totalPorsi }} Porsi
                    </span>

                </div>


                <div class="divide-y divide-[#eee8e3]">

                    @foreach ($pesanan->detailPesanans as $detail)
                        <div class="flex flex-col gap-4 px-6 py-5 sm:flex-row sm:items-start">

                            {{-- GAMBAR MENU --}}
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-[#f5ebe5]">

                                @if ($detail->menu?->gambar)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($detail->menu->gambar) }}"
                                        alt="{{ $detail->menu->nama_menu }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-2xl">
                                        🍽️
                                    </div>
                                @endif

                            </div>


                            {{-- INFORMASI MENU --}}
                            <div class="min-w-0 flex-1">

                                <h3 class="font-bold">
                                    {{ $detail->menu?->nama_menu ?? 'Menu tidak tersedia' }}
                                </h3>

                                <p class="mt-1 text-sm text-[#76675e]">
                                    {{ $detail->qty }}x
                                    •
                                    Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }} / porsi
                                </p>

                            </div>


                            {{-- SUBTOTAL --}}
                            <div class="shrink-0 font-bold sm:text-right">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </div>

                        </div>
                    @endforeach

                </div>

                {{-- CATATAN DAPUR JIKA ADA --}}
                @if ($pesanan->catatan_dapur)
                    <div class="border-t border-[#eee8e3] bg-[#fffaf6] px-6 py-4">
                        <p class="text-sm font-semibold text-[#8d3a12]">
                            Catatan Dapur
                        </p>

                        <p class="mt-1 text-sm text-[#65554b]">
                            {{ $pesanan->catatan_dapur }}
                        </p>
                    </div>
                @endif

            </section>


            {{-- RINGKASAN PESANAN --}}
            <section class="rounded-2xl border border-[#eaded7] bg-white p-6 shadow-sm">

                <h2 class="mb-6 text-xl font-bold">
                    Ringkasan Pesanan
                </h2>

                <div class="space-y-5">

                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-[#65554b]">
                            Total Macam Menu
                        </span>

                        <span class="font-bold">
                            {{ $totalMacamMenu }} Macam
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-[#65554b]">
                            Total Porsi
                        </span>

                        <span class="font-bold">
                            {{ $totalPorsi }} Porsi
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="text-[#65554b]">
                            Status Pembayaran
                        </span>

                        <span class="rounded-full bg-[#e9fbf3] px-3 py-1.5 text-xs font-semibold text-[#087d59]">
                            Pembayaran Terverifikasi
                        </span>
                    </div>

                </div>


                <div class="my-6 border-t border-[#eee8e3]"></div>


                <div class="flex items-center justify-between gap-3">

                    <span class="font-bold">
                        Total Tagihan
                    </span>

                    <span class="text-2xl font-bold text-[#a43d08]">
                        Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}
                    </span>

                </div>

            </section>

        </div>

    </main>

</body>

</html>
