@extends('layouts.app')

@section('title', 'Menus')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Nos menus & services</h1>
    <a href="{{ route('client.orders.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Passer une commande</a>
</div>

@forelse ($services as $category => $items)
    <section class="mb-8">
        <h2 class="text-lg font-semibold mb-3 text-slate-700">{{ $category ?: 'Autres' }}</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($items as $service)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                    <div class="h-40 bg-slate-100">
                        <img src="{{ service_image($service) }}" alt="{{ $service->name }}" loading="lazy" class="h-full w-full object-cover">
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-semibold">{{ $service->name }}</h3>
                        <p class="text-sm text-slate-500 mt-1 flex-1">{{ $service->description }}</p>
                        <div class="mt-3 font-bold text-lg text-amber-600">{{ money($service->price) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@empty
    <p class="text-slate-400">Aucun service disponible pour le moment.</p>
@endforelse
@endsection
