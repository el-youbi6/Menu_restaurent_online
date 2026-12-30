@extends('admin.layout')

@section('title', $item->exists ? 'Modifier un plat' : 'Ajouter un plat')

@section('content')
    <h1>{{ $item->exists ? 'Modifier un plat' : 'Ajouter un plat' }}</h1>
    <section class="admin-panel">
        <form class="admin-form" action="{{ $item->exists ? route('admin.menu-items.update', $item) : route('admin.menu-items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif
            <label for="name">Nom</label>
            <input id="name" name="name" value="{{ old('name', $item->name) }}" maxlength="150" required>
            <label for="description">Description (facultative)</label>
            <textarea id="description" name="description" maxlength="2000">{{ old('description', $item->description) }}</textarea>
            <label for="price">Prix ($)</label>
            <input id="price" name="price" type="number" step="0.01" min="0" max="999999.99" value="{{ old('price', $item->price) }}" required>
            <label for="category">Catégorie</label>
            <select id="category" name="category" required>
                <option value="">Choisir une catégorie</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(old('category', $item->category) === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <label for="rating">Note affichée</label>
            <select id="rating" name="rating" required>
                @for ($rating = 1; $rating <= 5; $rating++)
                    <option value="{{ $rating }}" @selected((int) old('rating', $item->rating ?? 5) === $rating)>{{ $rating }} étoile(s)</option>
                @endfor
            </select>
            @if ($item->exists)
                <p>Image actuelle : <img src="{{ $item->image_url }}" alt="" width="100"></p>
            @endif
            <label for="image">{{ $item->exists ? 'Nouvelle image (facultative)' : 'Image' }}</label>
            <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,.avif" @required(!$item->exists)>
            <p>Images JPG, PNG, WebP ou AVIF, maximum 5 Mo.</p>
            <div class="admin-actions">
                <button class="admin-button" type="submit">Enregistrer</button>
                <a class="admin-button" href="{{ route('admin.menu-items.index') }}">Annuler</a>
            </div>
        </form>
    </section>
@endsection
