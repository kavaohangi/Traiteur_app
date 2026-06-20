@extends('layouts.app')

@section('title', 'Numéros Mobile Money')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Numéros Mobile Money</h1>
    <a href="{{ route('admin.payment-numbers.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">+ Ajouter un numéro</a>
</div>

<p class="text-sm text-slate-500 mb-4">Ces numéros sont affichés au client lorsqu'il choisit de payer par Mobile Money.</p>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">Opérateur</th>
                <th class="px-5 py-3 font-medium">Numéro</th>
                <th class="px-5 py-3 font-medium">Titulaire</th>
                <th class="px-5 py-3 font-medium">Statut</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($numbers as $number)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">{{ $number->provider }}</td>
                    <td class="px-5 py-3 font-mono">{{ $number->number }}</td>
                    <td class="px-5 py-3">{{ $number->holder_name }}</td>
                    <td class="px-5 py-3">
                        @if ($number->is_active)
                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs text-green-800">Actif</span>
                        @else
                            <span class="inline-flex rounded-full bg-slate-200 px-2.5 py-0.5 text-xs text-slate-600">Inactif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.payment-numbers.edit', $number) }}" class="text-amber-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.payment-numbers.destroy', $number) }}" onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Aucun numéro enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $numbers->links() }}</div>
@endsection
