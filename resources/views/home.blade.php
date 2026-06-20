@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
@php
    $u = auth()->user();
    // Aplatit le catalogue groupé en une seule liste + catégories disponibles.
    $allServices = collect($services)->flatMap(fn ($items) => $items);
    $categories = collect($services)->keys()->map(fn ($c) => $c ?: 'Autres')->filter()->values();
    $count = $allServices->count();
    $greeting = $u ? 'Bienvenue, ' . \Illuminate\Support\Str::of($u->name)->before(' ') . ' 👋' : 'Bienvenue 👋';
@endphp

{{-- En-tête gradient (style mobile-first) --}}
<x-page-header :eyebrow="$greeting" title="Nos Prestations"
    :subtitle="$count . ' prestation' . ($count > 1 ? 's' : '') . ' disponible' . ($count > 1 ? 's' : '') . ' · ' . config('company.city')">
    <div class="relative max-w-xl">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3-3"/></svg>
        </span>
        <input type="text" id="service-search" placeholder="Rechercher une prestation..."
               class="w-full rounded-xl border-0 bg-white/10 text-white placeholder-slate-400 pl-10 pr-4 py-3 focus:ring-2 focus:ring-emerald-400 outline-none">
    </div>
</x-page-header>

{{-- Chips de catégories --}}
<div class="flex items-center gap-2 overflow-x-auto pb-2 mb-5 -mx-1 px-1">
    <button type="button" data-cat="all"
            class="cat-chip shrink-0 rounded-full px-4 py-2 text-sm font-semibold bg-slate-900 text-white">Tous</button>
    @foreach ($categories as $cat)
        <button type="button" data-cat="{{ $cat }}"
                class="cat-chip shrink-0 rounded-full px-4 py-2 text-sm font-medium bg-white border border-slate-200 text-slate-600 hover:bg-slate-50">{{ $cat }}</button>
    @endforeach
</div>

<p id="result-count" class="text-sm text-slate-500 mb-4">{{ $count }} prestation{{ $count > 1 ? 's' : '' }} trouvée{{ $count > 1 ? 's' : '' }}</p>

{{-- Catalogue (grille filtrable) --}}
<div id="catalog" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse ($allServices as $service)
        @php $cat = $service->category ?: 'Autres'; @endphp
        <article class="service-card group bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col hover:shadow-lg transition"
                 data-category="{{ $cat }}" data-name="{{ \Illuminate\Support\Str::lower($service->name) }}">
            <div class="relative h-44 bg-slate-100">
                <img src="{{ service_image($service) }}" alt="{{ $service->name }}" loading="lazy" class="h-full w-full object-cover">
                <span class="absolute bottom-3 right-3 rounded-lg bg-slate-900/80 backdrop-blur px-3 py-1.5 text-white text-sm font-bold">
                    {{ money($service->price) }}
                </span>
                @if ($cat)
                    <span class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700">{{ $cat }}</span>
                @endif
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <h4 class="font-semibold">{{ $service->name }}</h4>
                <p class="text-sm text-slate-500 mt-1 flex-1 line-clamp-2">{{ $service->description }}</p>
                @auth
                    @if ($u->role === \App\Models\User::ROLE_CLIENT)
                        <a href="{{ route('client.orders.create') }}" class="mt-3 inline-flex items-center justify-center rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600">Commander</a>
                    @endif
                @endauth
            </div>
        </article>
    @empty
        <p class="text-slate-400">Le catalogue sera bientôt disponible.</p>
    @endforelse
</div>
<p id="empty-state" class="hidden text-center text-slate-400 py-10">Aucune prestation ne correspond à votre recherche.</p>

{{-- Types d'événements --}}
@if ($eventTypes->isNotEmpty())
    <section class="mt-12">
        <h2 class="text-xl font-bold mb-4">Nos prestations événementielles</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($eventTypes as $type)
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="h-10 w-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">{{ strtoupper(substr($type->name, 0, 1)) }}</div>
                    <h3 class="mt-3 font-semibold">{{ $type->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $type->description }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endif

@guest
    <section class="mt-12 rounded-2xl bg-slate-900 text-white px-6 py-10 text-center">
        <h2 class="text-2xl font-bold">Prêt à commander ?</h2>
        <p class="text-slate-300 mt-2">Créez votre compte client en quelques secondes.</p>
        <a href="{{ route('register') }}" class="inline-block mt-5 rounded-lg bg-amber-500 px-6 py-2.5 font-semibold hover:bg-amber-600">Créer un compte</a>
    </section>
@endguest

<script>
    (function () {
        const search = document.getElementById('service-search');
        const chips = document.querySelectorAll('.cat-chip');
        const cards = document.querySelectorAll('.service-card');
        const empty = document.getElementById('empty-state');
        const counter = document.getElementById('result-count');
        let activeCat = 'all';

        function apply() {
            const q = (search?.value || '').toLowerCase().trim();
            let visible = 0;
            cards.forEach(card => {
                const matchCat = activeCat === 'all' || card.dataset.category === activeCat;
                const matchName = !q || card.dataset.name.includes(q);
                const show = matchCat && matchName;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (empty) empty.classList.toggle('hidden', visible !== 0);
            if (counter) counter.textContent = visible + ' prestation' + (visible > 1 ? 's' : '') + ' trouvée' + (visible > 1 ? 's' : '');
        }

        chips.forEach(chip => chip.addEventListener('click', () => {
            activeCat = chip.dataset.cat;
            chips.forEach(c => {
                const on = c === chip;
                c.classList.toggle('bg-slate-900', on);
                c.classList.toggle('text-white', on);
                c.classList.toggle('bg-white', !on);
                c.classList.toggle('text-slate-600', !on);
                c.classList.toggle('border', !on);
                c.classList.toggle('border-slate-200', !on);
            });
            apply();
        }));
        search?.addEventListener('input', apply);
    })();
</script>
@endsection
