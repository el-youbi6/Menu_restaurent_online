<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administration') — Menu de Restaurant</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>

<body class="admin-body">
    <a class="admin-skip-link" href="#admin-main">Aller au contenu</a>
    <header class="admin-header">
        <a href="{{ route('admin.dashboard') }}"><strong>Administration RS</strong></a>
        @auth
            <nav aria-label="Administration">
                <a href="{{ route('admin.dashboard') }}">Tableau de bord</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.menu-items.index') }}">Plats</a>
                    <a href="{{ route('admin.categories.index') }}">Catégories</a>
                    <a href="{{ route('admin.users.index') }}">Comptes</a>
                @endif
                <a href="{{ route('admin.orders.index') }}">Commandes</a>
                <a href="{{ route('admin.messages.index') }}">Messages</a>
            </nav>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        @endauth
    </header>

    <main id="admin-main" class="admin-main">
        @if (session('success'))
            <p class="admin-notice" role="status">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="admin-panel admin-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
