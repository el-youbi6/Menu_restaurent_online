@extends('admin.layout')

@section('title', 'Message')

@section('content')
    <h1>Message de {{ $message->name }}</h1>
    <section class="admin-panel">
        <p><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
        <p>Reçu le {{ $message->created_at->format('d/m/Y H:i') }}</p>
        <p style="white-space: pre-wrap;">{{ $message->message }}</p>
        <div class="admin-actions">
            <a class="admin-button" href="{{ route('admin.messages.index') }}">Retour</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                @csrf
                @method('DELETE')
                <button class="admin-button admin-danger" type="submit">Supprimer</button>
            </form>
        </div>
    </section>
@endsection
