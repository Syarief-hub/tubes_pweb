<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    @vite('resources/css/app.css')
    <title>Kelola Akun</title>
</head>
<body class="min-h-screen bg-[#f2ede7] text-[#552919] antialiased">
    <div class="min-h-screen md:flex">
        <x-app-sidebar />

        <main class="min-w-0 flex-1 md:ml-64">
            <header class="flex items-center justify-between border-b border-[#ab7843]/20 bg-white px-5 py-4 sm:px-8">
                <div>
                    <p class="text-xs text-[#ab7843]">Owner / Kelola akun</p>
                    <p class="mt-1 font-semibold text-[#552919]">{{ auth()->user()->name }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden rounded-full bg-[#f2ede7] px-3 py-1.5 text-xs font-semibold text-[#64120c] sm:inline-flex">
                        OWNER
                    </span>
                </div>
            </header>

            <div class="mx-auto max-w-[1600px] space-y-6 px-5 py-7 sm:px-8">
                <h1 class="text-2xl font-bold">Kelola Akun Admin dan Kasir</h1>

                @if (session('success'))
                    <p class="rounded-lg bg-green-100 p-3 text-green-800" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                <section class="rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-4 font-semibold">Buat akun</h2>

                    <form method="POST" action="{{ route('owner.accounts.store') }}" class="grid gap-4 sm:grid-cols-2">
                        @csrf

                        <div>
                            <label for="name">Nama</label>
                            <input
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                class="mt-1 w-full rounded border p-2"
                            >
                            @error('name')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email">Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                class="mt-1 w-full rounded border p-2"
                            >
                            @error('email')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="role">Role</label>
                            <select id="role" name="role" required class="mt-1 w-full rounded border p-2">
                                <option value="kasir" @selected(old('role', 'kasir') === 'kasir')>Kasir</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                            @error('role')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password">Password (minimal 8 karakter)</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="mt-1 w-full rounded border p-2"
                            >
                            @error('password')
                                <p class="text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation">Konfirmasi password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="mt-1 w-full rounded border p-2"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit" class="cursor-pointer rounded bg-[#64120c] px-4 py-2 font-semibold text-white">
                                Buat akun
                            </button>
                        </div>
                    </form>
                </section>

                <section class="overflow-x-auto rounded-xl bg-white p-6 shadow">
                    <h2 class="mb-4 font-semibold">Daftar akun staf</h2>

                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr>
                                <th class="p-2">Nama</th>
                                <th class="p-2">Email</th>
                                <th class="p-2">Role</th>
                                <th class="p-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-t">
                                    <td class="p-2">{{ $user->name }}</td>
                                    <td class="p-2">{{ $user->email }}</td>
                                    <td class="p-2">{{ ucfirst($user->role) }}</td>
                                    <td class="p-2">
                                        <form
                                            method="POST"
                                            action="{{ route('owner.accounts.destroy', $user->id) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus akun ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="cursor-pointer text-red-700 hover:text-red-900">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-2 text-center">Belum ada akun staf.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>