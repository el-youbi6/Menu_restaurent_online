@extends('layouts.store')
@section('title', $category?->name ?? 'La carte')
@section('content')
<div class="shell catalog">
    <div class="catalog-intro"><p class="eyebrow">FAITES-VOUS PLAISIR</p><h1>{{ $category?->name ?? 'Toute la carte' }}</h1><p>Choisissez vos plats. On s’occupe de la suite.</p></div>
    @include('partials.catalog', ['heading' => $search !== '' ? 'Résultats pour « '.$search.' »' : 'Nos plats'])
</div>
@endsection
