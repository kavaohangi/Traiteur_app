@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <div class="mx-auto h-12 w-12 rounded-xl bg-amber-500 text-white flex items-center justify-center text-2xl font-bold">{{ \Illuminate\Support\Str::substr(config('company.name'), 0, 1) }}</div>
            <h1 class="mt-3 text-2xl font-bold">Créer un compte client</h1>
            <p class="text-sm text-slate-500">Commandez vos services traiteur en quelques clics</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nom complet</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full rounded-lg border-slate-300 border px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border-slate-300 border px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Téléphone <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required
                           placeholder="Ex : 0991234567"
                           class="w-full rounded-lg border-slate-300 border px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                    @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mot de passe</label>
                    <input type="password" name="password" required
                           class="w-full rounded-lg border-slate-300 border px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full rounded-lg border-slate-300 border px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
                </div>
                <button class="w-full rounded-lg bg-amber-500 py-2.5 font-semibold text-white hover:bg-amber-600">Créer mon compte</button>
            </form>
            <p class="mt-4 text-center text-sm text-slate-500">
                Déjà inscrit ?
                <a href="{{ route('login') }}" class="font-semibold text-amber-600 hover:underline">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
