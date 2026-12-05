<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir') - Cafe</title>
    
    <!-- Material Symbols Outlined -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-almond text-espresso md:flex">

    <!-- Sidebar Komponen -->
    <x-app-sidebar />

    <!-- Konten Utama -->
    <main class="min-w-0 flex-1 p-6 md:ml-64 md:p-10">
        
        {{-- Flash Message Notifikasi Sukses --}}
        @if (session('pesan') || session('success'))
            <div role="status" class="mb-6 rounded-lg border-l-4 border-caramel bg-white px-4 py-3 shadow-sm text-gray-700">
                {{ session('pesan') ?? session('success') }}
            </div>
        @endif

        {{-- Flash Message Notifikasi Gagal --}}
        @if (session('error'))
            <div role="status" class="mb-6 rounded-lg border-l-4 border-red-500 bg-white px-4 py-3 shadow-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Slot Konten Pendukung Multi-Template --}}
        @yield('konten')
        @yield('content')
    </main>

</body>
</html>
