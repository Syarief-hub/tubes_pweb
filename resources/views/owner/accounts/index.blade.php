<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    @vite('resources/css/app.css')

    <title>Kelola Akun - Nafil Cafe</title>
</head>

<body class="min-h-screen bg-[#f2ede7] text-[#552919] antialiased">
    <div class="min-h-screen md:flex">
        <x-app-sidebar />

        <main class="min-w-0 flex-1 md:ml-64">
            <header class="flex items-center justify-between border-b border-[#ab7843]/20 bg-white px-5 py-4 sm:px-8">
                <div>
                    <p class="text-xs font-medium text-[#ab7843]">Owner / Kelola akun</p>
                    <p class="mt-1 font-semibold">{{ auth()->user()->name }}</p>
                </div>

                <span class="rounded-full bg-[#f2ede7] px-3 py-1.5 text-xs font-bold tracking-wide text-[#64120c]">
                    OWNER
                </span>
            </header>

            <div class="mx-auto max-w-[1600px] space-y-6 px-5 py-7 sm:px-8">
                <section
                    class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#64120c] to-[#ab7843] px-6 py-7 text-white shadow-lg sm:px-8">
                    <p class="text-sm font-medium text-white/75">Pengaturan staf</p>
                    <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Kelola akun</h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-white/80">
                        Buat dan kelola akun Admin serta Kasir Nafil Cafe.
                    </p>
                </section>

                @if (session('success'))
                    <dialog id="account-success-modal" aria-labelledby="account-success-title"
                        aria-describedby="account-success-message"
                        class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-transparent p-0 backdrop:bg-[#552919]/60">
                        <div class="rounded-2xl border border-[#ab7843]/20 bg-white p-6 text-center shadow-xl">
                            <span
                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-green-100 text-green-700">
                                <span class="material-symbols-outlined text-3xl" aria-hidden="true">
                                    check_circle
                                </span>
                            </span>

                            <h2 id="account-success-title" class="mt-4 text-xl font-bold text-[#552919]">
                                Berhasil
                            </h2>
                            <p id="account-success-message" class="mt-2 text-sm text-[#552919]/70">
                                {{ session('success') }}
                            </p>

                            <button type="button" onclick="document.getElementById('account-success-modal').close()"
                                class="mt-6 w-full rounded-xl bg-[#64120c] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#552919] focus:outline-none focus:ring-4 focus:ring-[#64120c]/20">
                                Tutup
                            </button>
                        </div>
                    </dialog>

                    <script>
                        const successModal = document.getElementById('account-success-modal');

                        if (successModal instanceof HTMLDialogElement) {
                            successModal.showModal();
                        }
                    </script>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid items-stretch gap-6 lg:grid-cols-[minmax(300px,0.85fr)_minmax(0,1.5fr)]">
                    <section id="buat-akun"
                        class="h-full rounded-2xl border border-[#ab7843]/20 bg-white p-5 shadow-sm sm:p-6">
                        <div class="mb-6 flex items-start gap-3">
                            <span
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#f2ede7] text-[#64120c]">
                                <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
                            </span>

                            <div>
                                <h2 class="font-bold">Buat akun staf</h2>
                                <p class="mt-1 text-sm text-[#552919]/60">
                                    Isi informasi untuk akun baru.
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('owner.accounts.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold">
                                    Nama lengkap
                                </label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name"
                                    required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                    class="w-full rounded-xl border border-[#ab7843]/30 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#552919]/40 focus:border-[#64120c] focus:ring-4 focus:ring-[#64120c]/10"
                                    placeholder="Contoh: Siti Aminah">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold">
                                    Email
                                </label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    autocomplete="email" required
                                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                    class="w-full rounded-xl border border-[#ab7843]/30 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#552919]/40 focus:border-[#64120c] focus:ring-4 focus:ring-[#64120c]/10"
                                    placeholder="nama@email.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="role" class="mb-1.5 block text-sm font-semibold">
                                    Peran akun
                                </label>

                                <div class="relative">
                                    <select id="role" name="role" required
                                        class="h-12 w-full appearance-none rounded-xl border border-[#ab7843]/30 bg-white px-4 pr-11 text-left text-sm leading-5 outline-none transition focus:border-[#64120c] focus:ring-4 focus:ring-[#64120c]/10">
                                        <option value="kasir" @selected(old('role', 'kasir') === 'kasir')>Kasir</option>
                                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                        <option value="witers" @selected(old('role') === 'witers')>Waiter</option>
                                    </select>

                                    <span
                                        class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xl leading-none text-[#552919]/70">
                                        expand_more
                                    </span>
                                </div>

                                @error('role')
                                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-semibold">
                                    Password
                                </label>

                                <div class="relative">
                                    <input id="password" type="password" name="password" autocomplete="new-password"
                                        minlength="8" required
                                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                        class="w-full rounded-xl border border-[#ab7843]/30 bg-white px-4 py-3 pr-12 text-sm outline-none transition placeholder:text-[#552919]/40 focus:border-[#64120c] focus:ring-4 focus:ring-[#64120c]/10"
                                        placeholder="Minimal 8 karakter">

                                    <button type="button" data-password-toggle="password" hidden
                                        aria-label="Tampilkan password" aria-pressed="false"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#552919]/60">
                                        <span class="material-symbols-outlined" data-password-icon
                                            aria-hidden="true">remove_red_eye</span>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">
                                    Konfirmasi password
                                </label>

                                <div class="relative">
                                    <input id="password_confirmation" type="password" name="password_confirmation"
                                        autocomplete="new-password" minlength="8" required
                                        class="w-full rounded-xl border border-[#ab7843]/30 bg-white px-4 py-3 pr-12 text-sm outline-none transition placeholder:text-[#552919]/40 focus:border-[#64120c] focus:ring-4 focus:ring-[#64120c]/10"
                                        placeholder="Ulangi password">

                                    <button type="button" data-password-toggle="password_confirmation" hidden
                                        aria-label="Tampilkan password" aria-pressed="false"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#552919]/60">
                                        <span class="material-symbols-outlined" data-password-icon
                                            aria-hidden="true">remove_red_eye</span>
                                    </button>
                                </div>
                            </div>

                            <button type="submit"
                                class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#64120c] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#552919] focus:outline-none focus:ring-4 focus:ring-[#64120c]/20">
                                <span class="material-symbols-outlined text-xl" aria-hidden="true">add</span>
                                Buat akun
                            </button>
                        </form>
                    </section>

                    <section class="min-w-0 overflow-hidden rounded-2xl border border-[#ab7843]/20 bg-white shadow-sm">
                        <div
                            class="flex flex-col gap-3 border-b border-[#ab7843]/15 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                            <div>
                                <h2 class="font-bold">Daftar akun staf</h2>
                                <p class="mt-1 text-sm text-[#552919]/60">
                                    Akun Admin dan Kasir yang terdaftar.
                                </p>
                            </div>

                            <span
                                class="w-fit rounded-full bg-[#f2ede7] px-3 py-1.5 text-xs font-semibold text-[#64120c]">
                                {{ number_format($users->total(), 0, ',', '.') }} akun
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full table-fixed text-left text-xs sm:text-sm">
                                <thead class="bg-[#f2ede7] text-xs uppercase tracking-wide text-[#552919]/70">
                                    <tr>
                                        <th class="w-[30%] px-2 py-3 font-semibold sm:px-5">Nama staf</th>
                                        <th class="w-[28%] px-2 py-3 font-semibold sm:px-5">Email</th>
                                        <th class="w-[18%] px-2 py-3 font-semibold sm:px-5">Peran</th>
                                        <th class="w-[24%] px-2 py-3 text-right font-semibold sm:px-5">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#ab7843]/15">
                                    @forelse ($users as $user)
                                        <tr class="transition hover:bg-[#f2ede7]/60">
                                            <td class="px-2 py-4 sm:px-5">
                                                <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                                                    <span
                                                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#64120c]/10 font-bold text-[#64120c] sm:h-10 sm:w-10">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </span>
                                                    <span class="truncate font-semibold text-[#552919]">
                                                        {{ $user->name }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="break-all px-2 py-4 text-[#552919]/70 sm:px-5">
                                                {{ $user->email }}
                                            </td>

                                            <td class="px-2 py-4 sm:px-5">
                                                @if ($user->role === 'admin')
                                                    <span
                                                        class="inline-flex rounded-full bg-[#64120c]/10 px-2 py-1 text-xs font-semibold text-[#64120c]">
                                                        Admin
                                                    </span>
                                                @elseif ($user->role === 'kasir')
                                                    <span
                                                        class="inline-flex rounded-full bg-[#ab7843]/15 px-2 py-1 text-xs font-semibold text-[#552919]">
                                                        Kasir
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex rounded-full bg-[#64120c]/10 px-2 py-1 text-xs font-semibold text-[#64120c]">
                                                        Witers
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-2 py-4 sm:px-5">
                                                <div class="flex flex-row items-center justify-end gap-2">
                                                    <button type="button" aria-label="Reset password {{ $user->name }}"
                                                        title="Reset password"
                                                        onclick="document.getElementById('reset-password-{{ $user->id }}').showModal()"
                                                        class="cursor-pointer inline-flex h-9 w-9 items-center justify-center rounded-md text-[#552919] hover:bg-[#f2ede7]">
                                                        <span class="material-symbols-outlined"
                                                            aria-hidden="true">lock_reset</span>
                                                    </button>

                                                    <dialog id="reset-password-{{ $user->id }}"
                                                        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-transparent p-0 backdrop:bg-[#552919]/60">
                                                        <form method="POST"
                                                            action="{{ route('owner.accounts.reset-password', $user->id) }}"
                                                            class="space-y-4 rounded-2xl bg-white p-6 shadow-xl">
                                                            @csrf
                                                            @method('PUT')

                                                            <h2 class="text-lg font-bold">
                                                                Reset password: {{ $user->name }}
                                                            </h2>

                                                            <div>
                                                                <label for="password-{{ $user->id }}"
                                                                    class="mb-1 block text-sm font-semibold">
                                                                    Password baru
                                                                </label>
                                                                <input id="password-{{ $user->id }}" name="password"
                                                                    type="password" minlength="8"
                                                                    autocomplete="new-password" required
                                                                    class="w-full rounded-xl border border-[#ab7843]/30 px-4 py-3 text-sm">
                                                            </div>

                                                            <div>
                                                                <label for="password-confirmation-{{ $user->id }}"
                                                                    class="mb-1 block text-sm font-semibold">
                                                                    Konfirmasi password
                                                                </label>
                                                                <input id="password-confirmation-{{ $user->id }}"
                                                                    name="password_confirmation" type="password"
                                                                    minlength="8" autocomplete="new-password" required
                                                                    class="w-full rounded-xl border border-[#ab7843]/30 px-4 py-3 text-sm">
                                                            </div>

                                                            <div class="flex justify-end gap-2">
                                                                <button type="button"
                                                                    onclick="this.closest('dialog').close()"
                                                                    class="rounded-lg border px-4 py-2 text-sm">
                                                                    Batal
                                                                </button>
                                                                <button type="submit"
                                                                    class="rounded-lg bg-[#64120c] px-4 py-2 text-sm font-semibold text-white">
                                                                    Simpan password
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </dialog>

                                                    <form method="POST"
                                                        action="{{ route('owner.accounts.destroy', $user->id) }}"
                                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" aria-label="Hapus akun {{ $user->name }}"
                                                            title="Hapus akun"
                                                            class="cursor-pointer inline-flex h-9 w-9 items-center justify-center rounded-md text-red-700 hover:bg-red-50">
                                                            <span class="material-symbols-outlined"
                                                                aria-hidden="true">delete</span>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-2 py-12 text-center sm:px-5">
                                                <span class="material-symbols-outlined text-4xl text-[#ab7843]/60"
                                                    aria-hidden="true">group</span>
                                                <p class="mt-2 font-semibold">Belum ada akun staf</p>
                                                <p class="mt-1 text-sm text-[#552919]/60">
                                                    Akun yang dibuat akan muncul di daftar ini.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($users->hasPages())
                            <div class="border-t border-[#ab7843]/15 px-5 py-4 sm:px-6">
                                {{ $users->links() }}
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const icon = button.querySelector('[data-password-icon]');

            button.addEventListener('click', () => {
                const tampilkan = input.type === 'password';
                input.type = tampilkan ? 'text' : 'password';
                button.setAttribute('aria-label', tampilkan ? 'Sembunyikan password' : 'Tampilkan password');
                button.setAttribute('aria-pressed', String(tampilkan));
                icon.textContent = tampilkan ? 'visibility_off' : 'visibility';
            });
            function perbaruiIkon() {
                button.hidden = input.value.length === 0;

                if (button.hidden) {
                    input.type = 'password';
                    button.setAttribute('aria-label', 'Tampilkan password');
                    button.setAttribute('aria-pressed', 'false');
                    icon.textContent = 'remove_red_eye';
                }
            }

            input.addEventListener('input', perbaruiIkon);
            perbaruiIkon();
        });
    </script>
</body>

</html>