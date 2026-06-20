@extends('layouts.app')

@section('title', 'Nouvelle commande')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nouvelle commande</h1>

<form method="POST" action="{{ route('client.orders.store') }}">
    @csrf
    @include('client.orders._form', ['submitLabel' => 'Créer la commande'])
</form>
@endsection
