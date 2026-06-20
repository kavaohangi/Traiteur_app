@extends('layouts.app')

@section('title', 'Nouveau numéro Mobile Money')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Nouveau numéro Mobile Money</h1>
    <form method="POST" action="{{ route('admin.payment-numbers.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        @include('admin.payment_numbers._fields', ['paymentNumber' => null])
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-lg bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600">Enregistrer</button>
            <a href="{{ route('admin.payment-numbers.index') }}" class="text-slate-500 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
