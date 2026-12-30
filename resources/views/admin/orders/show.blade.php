@extends('admin.layout')

@section('title', 'Commande '.$order->number)

@section('content')
    <h1>Commande {{ $order->number }}</h1>
    <section class="admin-panel">
        <p><strong>Client :</strong> {{ $order->customer_name }} — {{ $order->customer_email }} — {{ $order->customer_phone }}</p>
        <p><strong>Mode :</strong> {{ $order->fulfillment === 'delivery' ? 'Livraison' : 'Retrait' }} ({{ $order->payment_method === 'cash_on_delivery' ? 'paiement à la livraison' : 'paiement au retrait' }})</p>
        @if ($order->delivery_address)<p><strong>Adresse :</strong> {{ $order->delivery_address }}</p>@endif
        <table class="admin-table">
            <thead><tr><th>Plat</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr></thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr><td>{{ $item->name }}</td><td>{{ number_format((float) $item->unit_price, 2, ',', ' ') }} $</td><td>{{ $item->quantity }}</td><td>{{ number_format((float) $item->unit_price * $item->quantity, 2, ',', ' ') }} $</td></tr>
                @endforeach
            </tbody>
        </table>
        <p><strong>Total :</strong> {{ number_format((float) $order->total, 2, ',', ' ') }} $</p>
    </section>
    <section class="admin-panel">
        <h2>Mettre à jour la commande</h2>
        <form class="admin-form" action="{{ route('admin.orders.update', $order) }}" method="POST">
            @csrf
            @method('PATCH')
            <label for="status">État</label>
            <select id="status" name="status">
                @foreach (['pending' => 'En attente', 'confirmed' => 'Confirmée', 'completed' => 'Terminée', 'cancelled' => 'Annulée'] as $value => $label)
                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label for="payment-status">Paiement</label>
            <select id="payment-status" name="payment_status">
                <option value="unpaid" @selected($order->payment_status === 'unpaid')>À payer</option>
                <option value="paid" @selected($order->payment_status === 'paid')>Payé</option>
            </select>
            <div class="admin-actions"><button class="admin-button" type="submit">Enregistrer</button><a href="{{ route('admin.orders.index') }}">Retour</a></div>
        </form>
    </section>
@endsection
