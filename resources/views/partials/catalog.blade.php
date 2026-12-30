<section class="categories-section" aria-label="Catégories">
    <div class="section-heading"><h2>Qu’est-ce qui vous fait envie ?</h2></div>
    <nav class="category-list" aria-label="Filtrer les plats">
        <a class="category-choice" href="{{ route('menu.index', ['q' => $search]) }}" @if(!$category) aria-current="page" @endif><span class="category-symbol" aria-hidden="true">🍽️</span><span>Tous les plats</span></a>
        @foreach($categories as $menuCategory)
            <a class="category-choice" href="{{ route('menu.index', ['category' => $menuCategory->slug, 'q' => $search]) }}" @if($category?->id === $menuCategory->id) aria-current="page" @endif><span class="category-symbol" aria-hidden="true">{{ match($menuCategory->slug) { 'fast-food' => '🍔', 'juice' => '🍊', default => '🍲' } }}</span><span>{{ $menuCategory->name }}</span></a>
        @endforeach
    </nav>
</section>
<section aria-labelledby="catalog-heading">
    <div class="section-heading results-heading"><div><h2 id="catalog-heading">{{ $heading }}</h2><p>{{ $items->count() }} {{ $items->count() === 1 ? 'plat à découvrir' : 'plats à découvrir' }}</p></div>@if($search !== '')<a href="{{ route('menu.index', ['category' => $category?->slug]) }}">Effacer la recherche</a>@endif</div>
    <div class="menu-grid">
        @forelse($items as $item)
            <article class="menu-card">
                <div class="menu-image"><img src="{{ $item->image_url }}" alt="{{ $item->name }}" width="480" height="320" loading="lazy"><span class="food-tag">{{ $categories->firstWhere('slug', $item->category)?->name ?? 'La carte RS' }}</span></div>
                <div class="menu-card-body"><h3>{{ $item->name }}</h3><p>{{ $item->description ?: 'À savourer à votre façon.' }}</p><div class="menu-card-bottom"><strong>{{ number_format((float)$item->price, 2, ',', ' ') }} $</strong><form action="{{ route('cart.add', $item) }}" method="post">@csrf<button class="add-button" type="submit" aria-label="Ajouter {{ $item->name }} au panier"><span aria-hidden="true">+</span> Ajouter</button></form></div></div>
            </article>
        @empty
            <div class="empty-state"><h2>Aucun plat trouvé</h2><p>Essayez un autre nom ou explorez toute la carte.</p><a class="button" href="{{ route('menu.index') }}">Voir tous les plats</a></div>
        @endforelse
    </div>
</section>
