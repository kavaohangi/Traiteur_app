<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion · {{ config('company.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }</style>
</head>
<body class="h-full bg-white text-[#1F2937] antialiased">
<div class="min-h-screen flex">
    {{-- ============ COLONNE GAUCHE 60% (image immersive) ============ --}}
    <div class="hidden lg:block relative w-3/5">
        <img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1600&q=80"
             alt="Traiteurs en plein service"
             class="absolute inset-0 h-full w-full object-cover">
        {{-- Overlay noir 20% --}}
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="absolute inset-0 flex items-center justify-center p-12">
            <h2 class="text-white text-center text-4xl xl:text-5xl font-bold leading-tight max-w-xl drop-shadow">
                Le traiteur de référence à {{ config('company.city') }}
            </h2>
        </div>
    </div>

    {{-- ============ COLONNE DROITE 40% (formulaire) ============ --}}
    <div class="w-full lg:w-2/5 flex items-center justify-center px-6 py-10 bg-white">
        <div class="w-full max-w-[400px] flex flex-col gap-5">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#F97316] text-white text-xl font-extrabold">{{ \Illuminate\Support\Str::substr(config('company.name'), 0, 1) }}</span>
                <span class="text-xl font-bold text-[#1F2937]">{{ config('company.name') }}</span>
            </a>

            {{-- Titres --}}
            <div>
                <h1 class="text-3xl font-bold text-[#1F2937]">Connexion</h1>
                <p class="mt-1 text-[#6B7280]">Accédez à votre espace</p>
            </div>

            {{-- Erreurs --}}
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-medium text-[#1F2937]">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="vous@exemple.com"
                           class="w-full h-12 rounded-lg border border-[#E5E7EB] px-4 text-[#1F2937] placeholder-[#9CA3AF] focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/30 outline-none transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-sm font-medium text-[#1F2937]">Mot de passe</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full h-12 rounded-lg border border-[#E5E7EB] px-4 text-[#1F2937] placeholder-[#9CA3AF] focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/30 outline-none transition">
                </div>

                <label class="flex items-center gap-2 text-sm text-[#374151] select-none">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#E5E7EB] text-[#F97316] focus:ring-[#F97316]/40">
                    Se souvenir de moi
                </label>

                <button type="submit"
                        class="w-full h-12 rounded-lg bg-[#F97316] text-white font-semibold hover:bg-[#EA6A0C] transition">
                    Se connecter
                </button>
            </form>

            <p class="text-center text-sm text-[#6B7280]">
                Pas de compte ?
                <a href="{{ route('register') }}" class="font-semibold text-[#F97316] hover:underline">Créer un compte</a>
            </p>

            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center gap-2 text-sm font-medium text-[#6B7280] hover:text-[#F97316] transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Retour à l'accueil
            </a>
        </div>
    </div>
</div>
</body>
</html>
