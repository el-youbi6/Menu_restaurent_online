@extends('admin.layout')

@section('title', 'Messages')

@section('content')
    <h1>Messages de contact</h1>
    <section class="admin-panel">
        <table class="admin-table">
            <thead><tr><th>État</th><th>Expéditeur</th><th>Message</th><th>Reçu</th></tr></thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>{{ $message->read_at ? 'Lu' : 'Nouveau' }}</td>
                        <td>{{ $message->name }}<br><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                        <td><a href="{{ route('admin.messages.show', $message) }}">{{ \Illuminate\Support\Str::limit($message->message, 120) }}</a></td>
                        <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Aucun message.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $messages->links() }}</div>
    </section>
@endsection
