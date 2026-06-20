@extends('layouts.app')

@section('title', 'Modifier ' . $label)

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-6">Modifier : {{ $label }}</h1>

    <form method="POST" action="{{ route($routePrefix . '.update', $member) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf @method('PUT')
        @include('admin.staff._fields')
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" {{ old('is_active', $member->is_active) ? 'checked' : '' }}>
            Compte actif
        </label>
        <div class="flex items-center gap-3 pt-2">
            <button class="rounded-lg bg-amber-500 px-4 py-2 font-semibold text-white hover:bg-amber-600">Mettre à jour</button>
            <a href="{{ route($routePrefix . '.index') }}" class="text-slate-500 hover:underline">Annuler</a>
        </div>
    </form>
</div>
@endsection
