@extends('layouts.store')
@section('title', 'Contact')
@section('content')
<section class="page-heading"><div class="shell"><p class="eyebrow">Une question ?</p><h1>Contactez-nous</h1><p>Écrivez-nous et nous vous répondrons dès que possible.</p></div></section>
<div class="shell section narrow">@if(session('success'))<p class="notice" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="error" role="alert"><p>Vérifiez les champs ci-dessous.</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="form-card" action="{{ route('contact.store') }}" method="post">@csrf
<label for="name">Nom complet</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
<label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
<label for="message">Votre message</label><textarea id="message" name="message" rows="6" required>{{ old('message') }}</textarea>
<button class="button" type="submit">Envoyer le message</button></form></div>
@endsection
