@extends('layouts.app')

@section('title', 'Nouveau type d\'événement')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Nouveau type d'événement</h1>
    <form method="POST" action="{{ route('admin.event-types.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        @include('admin.event_types._fields', ['eventType' => null])
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-lg bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600">Enregistrer</button>
            <a href="{{ route('admin.event-types.index') }}" class="text-slate-500 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
