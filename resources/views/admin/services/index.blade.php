@extends('layouts.app')

@section('title', 'Services')

@section('content')
<x-page-header eyebrow="Espace Admin · Traiteur" title="Mes Prestations"
    subtitle="Gérez votre catalogue : modifier, dupliquer, archiver.">
    <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
        <x-icon name="plus" class="h-4 w-4" /> Nouvelle prestation
    </a>
</x-page-header>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($services as $service)
        @php $archived = $service->isArchived(); @endphp
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col {{ $archived ? 'opacity-70' : '' }}">
            <div class="relative h-40 bg-slate-100">
                <img src="{{ service_image($service) }}" alt="{{ $service->name }}" loading="lazy" class="h-full w-full object-cover {{ $archived ? 'grayscale' : '' }}">
                <div class="absolute top-3 left-3 flex gap-2">
                    @if ($archived)
                        <span class="inline-flex rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-semibold text-white">Archivé</span>
                    @elseif ($service->is_available)
                        <span class="inline-flex rounded-full bg-green-500 px-2.5 py-0.5 text-xs font-semibold text-white">Disponible</span>
                    @else
                        <span class="inline-flex rounded-full bg-slate-400 px-2.5 py-0.5 text-xs font-semibold text-white">Indisponible</span>
                    @endif
                </div>
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <h3 class="font-semibold">{{ $service->name }}</h3>
                @if ($service->category)<p class="text-xs text-amber-600 mt-0.5">{{ $service->category }}</p>@endif
                <p class="text-sm text-slate-500 mt-2 line-clamp-2 flex-1">{{ $service->description }}</p>
                <div class="mt-3 font-bold text-lg"><x-money :amount="$service->price" usd /></div>

                <div class="mt-3 flex flex-wrap items-center gap-2 text-sm border-t border-slate-100 pt-3">
                    <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-50">Modifier</a>

                    <form method="POST" action="{{ route('admin.services.duplicate', $service) }}">
                        @csrf
                        <button class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-3 py-1.5 font-medium hover:bg-slate-50">Dupliquer</button>
                    </form>

                    @if ($archived)
                        <form method="POST" action="{{ route('admin.services.restore', $service) }}">
                            @csrf
                            <button class="inline-flex items-center gap-1 rounded-lg border border-emerald-300 text-emerald-700 px-3 py-1.5 font-medium hover:bg-emerald-50">Restaurer</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.services.archive', $service) }}">
                            @csrf
                            <button class="inline-flex items-center gap-1 rounded-lg border border-amber-300 text-amber-700 px-3 py-1.5 font-medium hover:bg-amber-50">Archiver</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Supprimer définitivement ce service ?')" class="ml-auto">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-slate-400">Aucune prestation. Créez-en une.</p>
    @endforelse
</div>

<div class="mt-6">{{ $services->links() }}</div>
@endsection
