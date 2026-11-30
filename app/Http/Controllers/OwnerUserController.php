<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class OwnerUserController extends Controller
{
    public function index(): View {
        $users = User::query()
            ->whereIn('role', ['admin', 'kasir'])
            ->latest()
            ->paginate(10);

        return view('owner.accounts.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,kasir'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('owner.accounts.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function destroy(int $userId): RedirectResponse {
        $user = User::query()
            ->whereIn('role', ['admin', 'kasir'])
            ->findOrFail($userId);

        $user->delete();

        return redirect()
            ->route('owner.accounts.index')
            ->with('success', 'Akun berhasil dihapus');
    }
}
