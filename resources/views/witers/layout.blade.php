<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Witers') - Resto QR</title>
</head>
<body class="min-h-screen bg-[#fff8f5] text-[#30251f]">
    <header class="border-b border-[#f0dfd7] bg-[#fff8f5]">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4">
            <div class="flex flex-wrap items-center gap-x-10 gap-y-3">
                <a href="{{ route('witers.dashboard') }}"
                    class="flex items-center gap-2 text-lg font-bold text-[#9b4c20]">
                    <span class="material-symbols-outlined" aria-hidden="true">restaurant</span>
                    Resto QR
                </a>

                <nav class="flex items-center gap-6 text-sm">
                    <a href="{{ route('witers.dashboard') }}"
                        class="py-2 {{ request()->routeIs('witers.dashboard') ? 'border-b-2 border-[#b45a2a] font-semibold text-[#9b4c20]' : 'text-stone-600 hover:text-[#9b4c20]' }}">
                        Pesanan Aktif
                    </a>
                    <a href="{{ route('witers.history') }}"
                        class="py-2 {{ request()->routeIs('witers.history') ? 'border-b-2 border-[#b45a2a] font-semibold text-[#9b4c20]' : 'text-stone-600 hover:text-[#9b4c20]' }}">
                        Riwayat Selesai
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4 text-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f4d8ca] font-bold text-[#9b4c20]">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="hidden text-right sm:block">
                    <span class="block font-semibold">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-stone-500">Witers • Pintu Dapur</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center gap-1 font-semibold text-stone-600 hover:text-[#9b4c20]">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-7">
        @if (session('success') || session('pesan'))
            <div role="status" class="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') ?? session('pesan') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('konten')
    </main>
</body>
</html>