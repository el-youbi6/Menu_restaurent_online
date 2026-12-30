<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Administration RS</title>
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>

<body class="admin-body">
    <main class="admin-panel admin-login">
        <h1>Administration RS</h1>
        <p>Connectez-vous pour gérer le restaurant.</p>
        @if ($errors->any())
            <div class="admin-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form class="admin-form" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <div class="admin-actions">
                <button class="admin-button" type="submit">Se connecter</button>
                <a class="admin-button" href="{{ route('home') }}">Retour au site</a>
            </div>
        </form>
    </main>
</body>

</html>
