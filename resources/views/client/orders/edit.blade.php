@extends('layouts.app')

@section('title', 'Modifier la commande')

@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier {{ $order->reference }}</h1>

<form method="POST" action="{{ route('client.orders.update', $order) }}">
    @csrf @method('PUT')
    @include('client.orders._form', ['submitLabel' => 'Enregistrer les modifications'])
</form>
@endsection
