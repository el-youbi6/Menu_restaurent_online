@extends('admin.layout')

@section('title', 'Catégories')

@section('content')
    <h1>Catégories</h1>
    <section class="admin-panel">
        <h2>Ajouter une catégorie</h2>
        <form class="admin-form" action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <label for="name">Nom de catégorie</label>
            <input id="name" name="name" value="{{ old('name') }}" maxlength="80" required>
            <div class="admin-actions"><button class="admin-button" type="submit">Créer</button></div>
        </form>
    </section>
    <section class="admin-panel">
        <table class="admin-table">
            <thead><tr><th>Catégorie</th><th>Plats</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <form id="category-{{ $category->id }}" class="admin-form" action="{{ route('admin.categories.update', $category) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input name="name" aria-label="Nom de catégorie" value="{{ $category->name }}" maxlength="80" required>
                            </form>
                        </td>
                        <td>{{ $category->menu_items_count }}</td>
                        <td class="admin-actions">
                            <button class="admin-button" form="category-{{ $category->id }}" type="submit">Renommer</button>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                                @csrf
                                @method('DELETE')
                                <button class="admin-button admin-danger" type="submit" @disabled($category->menu_items_count > 0)>Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Aucune catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $categories->links() }}</div>
    </section>
@endsection
