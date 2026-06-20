@extends('layouts.app')

@section('title', 'Modifier numéro Mobile Money')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Modifier : {{ $paymentNumber->provider }}</h1>
    <form method="POST" action="{{ route('admin.payment-numbers.update', $paymentNumber) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf @method('PUT')
        @include('admin.payment_numbers._fields')
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-lg bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600">Mettre à jour</button>
            <a href="{{ route('admin.payment-numbers.index') }}" class="text-slate-500 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
