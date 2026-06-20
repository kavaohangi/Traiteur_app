@props([
    'eyebrow' => null,
    'title' => '',
    'subtitle' => null,
    'showDate' => true,
])
{{--
    En-tête de page au design "gradient navy".
    Bord à bord sur mobile, arrondi sur desktop. Le slot permet d'ajouter
    une barre de recherche, des onglets ou des actions sous le titre.
--}}
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 text-white -mx-4 sm:-mx-6 px-4 sm:px-6 py-6 sm:py-8 lg:mx-0 lg:rounded-2xl lg:px-8 mb-6']) }}>
    <div class="absolute -top-16 -right-10 h-48 w-48 rounded-full bg-emerald-500/10 blur-2xl"></div>
    <div class="absolute -bottom-20 -left-10 h-48 w-48 rounded-full bg-indigo-500/10 blur-2xl"></div>
    <div class="relative">
        @if ($showDate)
            <p class="text-xs sm:text-sm font-semibold text-emerald-400 capitalize">{{ \Illuminate\Support\Carbon::now()->locale('fr')->translatedFormat('l d F Y') }}</p>
        @endif
        @if ($eyebrow)
            <p class="text-sm font-semibold text-emerald-300/80">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-0.5 text-2xl sm:text-3xl font-bold tracking-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm sm:text-base text-slate-300">{{ $subtitle }}</p>
        @endif
        @if (! $slot->isEmpty())
            <div class="mt-4">{{ $slot }}</div>
        @endif
    </div>
</div>
