<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
            'role' => ['required', 'in:admin,staff'],
        ]);

        User::query()->create($validated);

        return to_route('admin.users.index')->with('success', 'Compte créé.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'role' => ['required', 'in:admin,staff'],
        ]);

        if ($user->isAdmin() && $validated['role'] !== 'admin' && User::query()->where('role', 'admin')->count() === 1) {
            return back()->withErrors(['role' => 'Le dernier administrateur doit rester administrateur.'])->withInput();
        }

        if ($user->isAdmin() && $validated['role'] !== 'admin' && $user->is(Auth::user())) {
            return back()->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre accès administrateur.'])->withInput();
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return to_route('admin.users.index')->with('success', 'Compte modifié.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return back()->withErrors(['account' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        if ($user->isAdmin() && User::query()->where('role', 'admin')->count() === 1) {
            return back()->withErrors(['account' => 'Le dernier administrateur ne peut pas être supprimé.']);
        }

        $user->delete();

        return to_route('admin.users.index')->with('success', 'Compte supprimé.');
    }
}
