@php
    $order = $order ?? null;
    $eventTypes = $eventTypes ?? collect();
    $selected = [];
    if ($order) {
        foreach ($order->items as $it) { $selected[$it->service_id] = $it->quantity; }
    }
    $curType = old('type', $order?->type ?? \App\Models\Order::TYPE_MENU);
    $curBilling = old('billing_mode', $order?->billing_mode ?? \App\Models\Order::BILLING_AUTO);
@endphp

{{-- Étape 1 : type de commande --}}
<div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
    <h2 class="font-semibold mb-4">1. Type de commande</h2>
    <div class="grid sm:grid-cols-2 gap-4">
        <label class="flex items-start gap-3 border rounded-xl p-4 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
            <input type="radio" name="type" value="menu" class="mt-1" {{ $curType === 'menu' ? 'checked' : '' }} onclick="document.getElementById('event-block').classList.add('hidden')">
            <span>
                <span class="block font-medium">Juste des menus</span>
                <span class="block text-sm text-slate-500">Sélectionnez vos menus, facturation automatique immédiate.</span>
            </span>
        </label>
        <label class="flex items-start gap-3 border rounded-xl p-4 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
            <input type="radio" name="type" value="event" class="mt-1" {{ $curType === 'event' ? 'checked' : '' }} onclick="document.getElementById('event-block').classList.remove('hidden')">
            <span>
                <span class="block font-medium">Service pour un événement</span>
                <span class="block text-sm text-slate-500">Type d'événement, nombre d'invités, devis possible.</span>
            </span>
        </label>
    </div>

    {{-- Champs événement --}}
    <div id="event-block" class="mt-5 grid sm:grid-cols-2 gap-4 {{ $curType === 'event' ? '' : 'hidden' }}">
        <div>
            <label class="block text-sm font-medium mb-1">Genre d'événement</label>
            <select name="event_type_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
                <option value="">-- Choisir --</option>
                @foreach ($eventTypes as $type)
                    <option value="{{ $type->id }}" {{ (int) old('event_type_id', $order?->event_type_id) === $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nombre d'invités</label>
            <input type="number" min="1" name="guests_count" value="{{ old('guests_count', $order?->guests_count) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Dont végétariens</label>
            <input type="number" min="0" name="vegetarian_count" value="{{ old('vegetarian_count', $order?->vegetarian_count) }}"
                   placeholder="0"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Allergies / intolérances</label>
            <input type="text" name="allergens" value="{{ old('allergens', $order?->allergens) }}"
                   placeholder="Ex : allergie aux noix, sans gluten…"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
            @error('allergens')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nombre de personnes allergiques</label>
            <input type="number" min="1" name="allergic_count" value="{{ old('allergic_count', $order?->allergic_count) }}"
                   placeholder="Obligatoire si allergies renseignées"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
            @error('allergic_count')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium mb-2">Mode de facturation</label>
            <div class="grid sm:grid-cols-2 gap-3">
                <label class="flex items-center gap-2 border rounded-lg px-3 py-2 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                    <input type="radio" name="billing_mode" value="auto" {{ $curBilling === 'auto' ? 'checked' : '' }}>
                    <span class="text-sm">Facturation automatique (chiffrée direct)</span>
                </label>
                <label class="flex items-center gap-2 border rounded-lg px-3 py-2 cursor-pointer has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                    <input type="radio" name="billing_mode" value="quote" {{ $curBilling === 'quote' ? 'checked' : '' }}>
                    <span class="text-sm">Demander un devis à l'admin</span>
                </label>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">2. Choisissez vos menus</h2>
        <div class="space-y-3">
            @foreach ($services as $service)
                <div class="flex items-center justify-between gap-4 border border-slate-100 rounded-lg p-3">
                    <div>
                        <div class="font-medium">{{ $service->name }}</div>
                        <div class="text-sm text-slate-500">{{ money($service->price) }} @if($service->category) {{ $service->category }}@endif</div>
                    </div>
                    <input type="number" min="0" name="items[{{ $service->id }}]"
                           value="{{ old('items.' . $service->id, $selected[$service->id] ?? 0) }}"
                           class="w-20 rounded-lg border border-slate-300 px-3 py-2 text-sm text-center focus:ring-2 focus:ring-amber-500 outline-none">
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4 h-fit">
        <h2 class="font-semibold">3. Détails</h2>
        <div>
            <label class="block text-sm font-medium mb-1">Téléphone de contact <span class="text-red-500">*</span></label>
            <input type="tel" name="contact_phone" required
                   value="{{ old('contact_phone', $order?->contact_phone ?? auth()->user()->phone) }}"
                   placeholder="Ex : 0991234567"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
            @error('contact_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Date de l'événement</label>
            <input type="datetime-local" name="event_date"
                   value="{{ old('event_date', $order?->event_date?->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Adresse de livraison</label>
            <input type="text" name="delivery_address" value="{{ old('delivery_address', $order?->delivery_address) }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Notes</label>
            <textarea name="notes" rows="3"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 outline-none">{{ old('notes', $order?->notes) }}</textarea>
        </div>
        <button class="w-full rounded-lg bg-amber-500 py-2.5 font-semibold text-white hover:bg-amber-600">{{ $submitLabel }}</button>
    </div>
</div>
