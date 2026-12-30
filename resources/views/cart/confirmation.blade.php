@extends('layouts.store')
@section('title', 'Commande confirmée')
@section('content')
<section class="page-heading"><div class="shell"><p class="eyebrow">Commande reçue</p><h1>Merci pour votre commande !</h1><p>Conservez votre référence : <strong>{{ $order->number }}</strong>.</p></div></section>
<div class="shell section narrow"><div class="form-card"><p>Le restaurant vous contactera pour confirmer la disponibilité. Le paiement se fera {{ $order->fulfillment === 'delivery' ? 'à la livraison' : 'au retrait' }}.</p><h2>Récapitulatif</h2><ul>@foreach($order->items as $item)<li>{{ $item->quantity }} × {{ $item->name }} — {{ number_format((float)$item->unit_price * $item->quantity, 2, ',', ' ') }} $</li>@endforeach</ul><p class="summary-total">Total <strong>{{ number_format((float)$order->total, 2, ',', ' ') }} $</strong></p><a class="button" href="{{ route('menu.index') }}">Retour à la carte</a></div></div>
@endsection
