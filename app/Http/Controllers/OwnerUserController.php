<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;

class OwnerUserController extends Controller
{
    public function index(): View {
        $users = User::query()
            ->whereIn('role', ['admin', 'kasir', 'witers'])
            ->latest()
            ->paginate(10);

        return view('owner.accounts.index', compact('users'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,kasir,witers'],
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

    public function resetPassword(Request $request, int $userId)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::query()
            ->whereIn('role', ['admin', 'kasir', 'witers'])
            ->findOrFail($userId);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('owner.accounts.index')
            ->with('success', "Password akun {$user->name} berhasil direset.");
    }

    public function destroy(int $userId) {
        $user = User::query()
            ->whereIn('role', ['admin', 'kasir', 'witers'])
            ->findOrFail($userId);

        $user->delete();

        return redirect()
            ->route('owner.accounts.index')
            ->with('success', 'Akun berhasil dihapus');
    }
}
