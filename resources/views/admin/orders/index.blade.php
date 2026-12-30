@extends('admin.layout')

@section('title', 'Commandes')

@section('content')
    <h1>Commandes</h1>
    <section class="admin-panel">
        <table class="admin-table">
            <thead><tr><th>Référence</th><th>Client</th><th>Livraison</th><th>Total</th><th>État</th><th>Date</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
                        <td>{{ $order->customer_name }}<br>{{ $order->customer_email }}</td>
                        <td>{{ $order->fulfillment === 'delivery' ? 'Livraison' : 'Retrait' }}</td>
                        <td>{{ number_format((float) $order->total, 2, ',', ' ') }} $</td>
                        <td>{{ $order->status }}</td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucune commande.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="admin-pagination">{{ $orders->links() }}</div>
    </section>
@endsection
