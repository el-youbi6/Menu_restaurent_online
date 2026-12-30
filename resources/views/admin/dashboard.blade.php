@extends('admin.layout')

@section('title', 'Tableau de bord')

@section('content')
    <h1>Tableau de bord</h1>
    <p>Bienvenue, {{ auth()->user()->name }}.</p>
    <div class="admin-grid">
        @if (auth()->user()->isAdmin())
            <div class="admin-card"><span>Plats</span><strong>{{ $itemsCount }}</strong><a href="{{ route('admin.menu-items.index') }}">Gérer les plats</a></div>
            <div class="admin-card"><span>Catégories</span><strong>{{ $categoriesCount }}</strong><a href="{{ route('admin.categories.index') }}">Gérer les catégories</a></div>
        @endif
        <div class="admin-card"><span>Commandes en attente</span><strong>{{ $pendingOrdersCount }}</strong><a href="{{ route('admin.orders.index') }}">Voir les commandes</a></div>
        <div class="admin-card"><span>Messages non lus</span><strong>{{ $unreadMessagesCount }}</strong><a href="{{ route('admin.messages.index') }}">Lire les messages</a></div>
    </div>
@endsection
