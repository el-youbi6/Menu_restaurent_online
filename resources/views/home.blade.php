@extends('layouts.store')
@section('title', 'Accueil')
@section('content')
<div class="shell catalog">
    <section class="welcome-banner">
        <div><p class="eyebrow">RESTAURANT RS · À VOTRE GOÛT</p><h1>Une envie ?<br>On a de quoi vous régaler.</h1><p>Vos plats préférés, à emporter ou à recevoir chez vous.</p><a class="button" href="{{ route('menu.index') }}">Découvrir la carte <span aria-hidden="true">→</span></a></div>
        <img src="{{ asset('image/food princiapl/1720077646561-6bbb894d-3f58-4eb7-90b6-42c3b410ee25.jpg') }}" alt="Un plat de notre carte" width="640" height="480" fetchpriority="high">
    </section>
    @include('partials.catalog', ['heading' => 'À découvrir chez RS'])
    <div class="browse-more"><a class="button button-light" href="{{ route('menu.index') }}">Voir toute la carte →</a></div>
</div>
@endsection
