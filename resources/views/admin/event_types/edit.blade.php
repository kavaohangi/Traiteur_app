@extends('layouts.app')

@section('title', 'Modifier type d\'événement')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Modifier : {{ $eventType->name }}</h1>
    <form method="POST" action="{{ route('admin.event-types.update', $eventType) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf @method('PUT')
        @include('admin.event_types._fields')
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-lg bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600">Mettre à jour</button>
            <a href="{{ route('admin.event-types.index') }}" class="text-slate-500 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
