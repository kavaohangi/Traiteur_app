<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Traiteur') · {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">
@auth
    @php
        $u = auth()->user();
        $role = $u->role;

        // Onglet "Détail Livraison" : livraison en cours sinon la plus récente.
        $detailUrl = $role === 'livreur' ? route('livreur.deliveries.index') : null;
        if ($role === 'livreur') {
            $d = \App\Models\Order::where('livreur_id', $u->id)
                ->orderByRaw("CASE WHEN status = 'delivering' THEN 0 ELSE 1 END")
                ->latest()->first();
            if ($d) { $detailUrl = route('livreur.deliveries.show', $d); }
        }

        // [label, url, icon] — onglets de la barre inférieure selon le rôle.
        $bottomNav = match ($role) {
            'admin' => [
                ['Dashboard', route('dashboard'), 'dashboard'],
                ['Commandes', route('admin.orders.index'), 'bag'],
                ['Catalogue', route('admin.services.index'), 'book'],
            ],
            'equipe' => [
                ['Planning', route('equipe.orders.index'), 'calendar'],
                ['Fiche Cuisine', route('equipe.fiches'), 'chef'],
                ['Liste des Courses', route('equipe.shopping'), 'list'],
            ],
            'livreur' => [
                ['Ma Tournée', route('livreur.deliveries.index'), 'truck'],
                ['Détail Livraison', $detailUrl, 'doc'],
            ],
            'client' => [
                ['Formules', route('client.menus.index'), 'home'],
                ['Mes Commandes', route('client.orders.index'), 'bag'],
            ],
            default => [],
        };

        // Liens secondaires accessibles depuis le menu déroulant du badge de rôle.
        $menuLinks = match ($role) {
            'admin' => [
                ['Paiements', route('admin.payments.index'), 'card'],
                ['Événements', route('admin.event-types.index'), 'calendar'],
                ['Équipe', route('admin.equipe.index'), 'users'],
                ['Livreurs', route('admin.livreurs.index'), 'truck'],
                ['Mobile Money', route('admin.payment-numbers.index'), 'phone'],
            ],
            'client' => [
                ['Accueil', route('home'), 'home'],
                ['Nouvelle commande', route('client.orders.create'), 'plus'],
            ],
            default => [],
        };

        $roleBadges = ['admin' => 'Admin / Traiteur', 'client' => 'Client', 'equipe' => 'Équipe Cuisine', 'livreur' => 'Livreur'];
        $roleColors = ['admin' => 'bg-amber-500', 'client' => 'bg-emerald-500', 'equipe' => 'bg-emerald-500', 'livreur' => 'bg-sky-500'];
        $isActive = fn ($url) => $url && url()->current() === $url;
        $homeUrl = $role === 'client' ? route('home') : route('dashboard');
    @endphp

    {{-- ============ STRUCTURE VERTICALE : top / contenu / bottom ============ --}}
    <div class="min-h-screen flex flex-col">
        {{-- Bandeau supérieur (bleu nuit) --}}
        <header class="sticky top-0 z-40 bg-slate-900 text-white">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ $homeUrl }}" class="flex items-center gap-2.5">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500 text-white"><x-icon name="chef" class="h-5 w-5" /></span>
                        <span class="font-bold text-lg tracking-tight">{{ config('company.name') }}</span>
                    </a>

                    <div class="flex items-center gap-2 sm:gap-3">
                        {{-- Badge de rôle + menu déroulant (liens secondaires + déconnexion) --}}
                        <details class="relative group">
                            <summary class="list-none cursor-pointer inline-flex items-center gap-1 rounded-full {{ $roleColors[$role] ?? 'bg-slate-700' }} text-white pl-3 pr-2 py-1.5 text-sm font-semibold shadow-sm hover:opacity-90">
                                {{ $roleBadges[$role] ?? $role }}
                                <x-icon name="chevron-right" class="h-4 w-4 transition group-open:rotate-90" />
                            </summary>
                            <div class="absolute right-0 mt-2 w-60 rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-xl z-50 overflow-hidden">
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <div class="font-semibold text-slate-800 truncate">{{ $u->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $roleBadges[$role] ?? $role }}</div>
                                </div>
                                <div class="py-1">
                                    @if ($menuLinks)
                                        @foreach ($menuLinks as [$label, $url, $icon])
                                            <a href="{{ $url }}" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-slate-50 {{ $isActive($url) ? 'text-amber-600 font-medium' : '' }}">
                                                <x-icon :name="$icon" class="h-4 w-4 text-slate-400" /> {{ $label }}
                                            </a>
                                        @endforeach
                                    @endif
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm hover:bg-slate-50 {{ $isActive(route('profile.edit')) ? 'text-amber-600 font-medium' : '' }}">
                                        <x-icon name="users" class="h-4 w-4 text-slate-400" /> Mon profil
                                    </a>
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">
                                    @csrf
                                    <button class="flex w-full items-center gap-3 px-4 py-2.5 text-sm font-medium text-rose-600 hover:bg-rose-50">
                                        <x-icon name="logout" class="h-4 w-4" /> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </details>

                        <x-notifications-menu tone="dark" />
                    </div>
                </div>
            </div>
        </header>

        {{-- Zone de contenu central (pleine largeur, centrée) --}}
        <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-6 pb-28">
            <x-flash />
            @yield('content')
        </main>

        {{-- Bandeau inférieur fixe (tous écrans) --}}
        <nav class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 pb-[env(safe-area-inset-bottom)] shadow-[0_-1px_3px_rgba(0,0,0,0.04)]">
            <div class="mx-auto max-w-md flex">
                @foreach ($bottomNav as [$label, $url, $icon])
                    <a href="{{ $url }}" class="flex-1 flex flex-col items-center justify-center gap-0.5 py-2.5 text-[11px] font-medium transition {{ $isActive($url) ? 'text-amber-600' : 'text-slate-500 hover:text-slate-700' }}">
                        <x-icon :name="$icon" class="h-6 w-6" />
                        <span class="truncate max-w-full px-1">{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
@endauth

@guest
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-slate-900">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500 text-white">{{ \Illuminate\Support\Str::substr(config('company.name'), 0, 1) }}</span>
                    {{ config('company.name') }}
                </a>
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-sm font-medium text-slate-600 hover:bg-slate-100">Connexion</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 rounded-md text-sm font-semibold bg-amber-500 text-white hover:bg-amber-600">Créer un compte</a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <x-flash />
        @yield('content')
    </main>
@endguest
</body>
</html>
