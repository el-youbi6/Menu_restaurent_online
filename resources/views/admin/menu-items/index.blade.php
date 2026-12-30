@extends('admin.layout')

@section('title', 'Plats')

@section('content')
    <div class="admin-actions">
        <h1 style="flex: 1;">Plats</h1>
        <a class="admin-button" href="{{ route('admin.menu-items.create') }}">Ajouter un plat</a>
    </div>
    <section class="admin-panel">
        <table class="admin-table">
            <thead>
                <tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><img src="{{ $item->image_url }}" alt="" width="64" height="48" style="object-fit: cover;"></td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->menuCategory?->name ?? $item->category }}</td>
                        <td>{{ number_format((float) $item->price, 2, ',', ' ') }} $</td>
                        <td>
                            <a href="{{ route('admin.menu-items.edit', $item) }}">Modifier</a>
                            <form class="admin-inline" action="{{ route('admin.menu-items.destroy', $item) }}" method="POST" onsubmit="return confirm('Supprimer ce plat ?')">
                                @csrf
                                @method('DELETE')
                                <button class="admin-button admin-danger" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucun plat enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $items->links() }}</div>
    </section>
@endsection
