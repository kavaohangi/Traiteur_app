@extends('layouts.app')

@section('title', $label)

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Gestion : {{ $label }}</h1>
    <a href="{{ route($routePrefix . '.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">+ Ajouter</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left">
            <tr>
                <th class="px-5 py-3 font-medium">Nom</th>
                <th class="px-5 py-3 font-medium">Email</th>
                <th class="px-5 py-3 font-medium">Téléphone</th>
                <th class="px-5 py-3 font-medium">Statut</th>
                <th class="px-5 py-3 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($members as $member)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 font-medium">{{ $member->name }}</td>
                    <td class="px-5 py-3">{{ $member->email }}</td>
                    <td class="px-5 py-3">{{ $member->phone ?? '' }}</td>
                    <td class="px-5 py-3">
                        @if ($member->is_active)
                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">Actif</span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">Inactif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route($routePrefix . '.edit', $member) }}" class="text-amber-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route($routePrefix . '.destroy', $member) }}" onsubmit="return confirm('Supprimer ce compte ?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Aucun enregistrement.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $members->links() }}</div>
@endsection
