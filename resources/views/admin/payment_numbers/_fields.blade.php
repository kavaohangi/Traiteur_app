@php $paymentNumber = $paymentNumber ?? null; @endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Opérateur</label>
        <input type="text" name="provider" value="{{ old('provider', $paymentNumber?->provider) }}" required placeholder="MTN Money, Moov Money..."
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Numéro</label>
        <input type="text" name="number" value="{{ old('number', $paymentNumber?->number) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Titulaire du compte</label>
    <input type="text" name="holder_name" value="{{ old('holder_name', $paymentNumber?->holder_name) }}"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Instructions (optionnel)</label>
    <input type="text" name="instructions" value="{{ old('instructions', $paymentNumber?->instructions) }}" placeholder="Ex: Indiquez la référence de la commande"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" {{ old('is_active', $paymentNumber?->is_active ?? true) ? 'checked' : '' }}>
    Actif (affiché aux clients)
</label>
