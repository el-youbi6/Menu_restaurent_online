@extends('admin.layout')

@section('title', 'Comptes')

@section('content')
    <h1>Comptes d’administration</h1>
    <section class="admin-panel">
        <h2>Créer un compte</h2>
        <form class="admin-form" action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <label for="new-name">Nom</label>
            <input id="new-name" name="name" value="{{ old('name') }}" required>
            <label for="new-email">E-mail</label>
            <input id="new-email" name="email" type="email" value="{{ old('email') }}" required>
            <label for="new-role">Rôle</label>
            <select id="new-role" name="role"><option value="staff">Équipe (commandes et messages)</option><option value="admin">Administrateur</option></select>
            <label for="new-password">Mot de passe (12 caractères minimum)</label>
            <input id="new-password" name="password" type="password" autocomplete="new-password" required>
            <label for="new-password-confirmation">Confirmer le mot de passe</label>
            <input id="new-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
            <div class="admin-actions"><button class="admin-button" type="submit">Créer le compte</button></div>
        </form>
    </section>
    <section class="admin-panel">
        <table class="admin-table">
            <thead><tr><th>Compte</th><th>Rôle</th><th>Nouveau mot de passe (facultatif)</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td colspan="4">
                            <form id="user-{{ $user->id }}" class="admin-form" action="{{ route('admin.users.update', $user) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="admin-actions">
                                    <input aria-label="Nom" name="name" value="{{ $user->name }}" required>
                                    <input aria-label="E-mail" name="email" type="email" value="{{ $user->email }}" required>
                                    <select aria-label="Rôle" name="role">
                                        <option value="staff" @selected($user->role === 'staff')>Équipe</option>
                                        <option value="admin" @selected($user->role === 'admin')>Administrateur</option>
                                    </select>
                                    <input aria-label="Nouveau mot de passe" name="password" type="password" autocomplete="new-password" placeholder="Nouveau mot de passe">
                                    <input aria-label="Confirmer le mot de passe" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirmation">
                                    <button class="admin-button" type="submit">Enregistrer</button>
                                </div>
                            </form>
                            @if (! $user->is(auth()->user()))
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Supprimer ce compte ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="admin-button admin-danger" type="submit">Supprimer {{ $user->email }}</button>
                                </form>
                            @else
                                <small>Votre compte</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="admin-pagination">{{ $users->links() }}</div>
    </section>
@endsection
