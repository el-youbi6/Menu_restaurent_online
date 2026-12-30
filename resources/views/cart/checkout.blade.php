@extends('layouts.store')
@section('title', 'Finaliser la commande')
@section('content')
<section class="page-heading"><div class="shell"><p class="eyebrow">Dernière étape</p><h1>Finaliser votre commande</h1><p>Vérifiez votre commande et indiquez comment la recevoir.</p></div></section>
<div class="shell section narrow">@if($errors->any())<div class="error" role="alert"><p>Vérifiez les informations ci-dessous.</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="order-summary"><h2>Votre commande</h2>@foreach($rows as $row)<p><span>{{ $row['quantity'] }} × {{ $row['item']->name }}</span><strong>{{ number_format((float)$row['item']->price * $row['quantity'], 2, ',', ' ') }} $</strong></p>@endforeach<p class="summary-total">Total <strong>{{ number_format((float)$total, 2, ',', ' ') }} $</strong></p></div>
<form class="form-card" action="{{ route('checkout.place') }}" method="post">@csrf<h2>Vos coordonnées</h2>
<label for="customer_name">Nom complet</label><input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" required>
<label for="customer_email">Adresse e-mail</label><input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" autocomplete="email" required>
<label for="customer_phone">Téléphone</label><input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}" autocomplete="tel" required>
<label for="fulfillment">Réception de la commande</label><select id="fulfillment" name="fulfillment" required><option value="delivery" @selected(old('fulfillment', 'delivery') === 'delivery')>Livraison · paiement en espèces à la livraison</option><option value="pickup" @selected(old('fulfillment') === 'pickup')>Retrait au restaurant · paiement au retrait</option></select>
<div id="address-field"><label for="delivery_address">Adresse de livraison</label><textarea id="delivery_address" name="delivery_address" autocomplete="street-address" rows="3">{{ old('delivery_address') }}</textarea></div>
<div class="form-actions"><button class="button" type="submit">Confirmer la commande</button><a href="{{ route('cart.index') }}">Modifier le panier</a></div></form></div>
<script>const fulfillment = document.getElementById('fulfillment'); const addressField = document.getElementById('address-field'); const deliveryAddress = document.getElementById('delivery_address'); function updateAddress(){const delivery = fulfillment.value === 'delivery'; addressField.hidden = !delivery; deliveryAddress.required = delivery; deliveryAddress.disabled = !delivery;} fulfillment.addEventListener('change', updateAddress); updateAddress();</script>
@endsection
