@php $member = $member ?? null; @endphp

<div>
    <label class="block text-sm font-medium mb-1">Nom complet</label>
    <input type="text" name="name" value="{{ old('name', $member?->name) }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Email</label>
    <input type="email" name="email" value="{{ old('email', $member?->email) }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Téléphone</label>
    <input type="text" name="phone" value="{{ old('phone', $member?->phone) }}"
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Mot de passe {{ $member ? '(laisser vide pour conserver)' : '' }}</label>
        <input type="password" name="password" {{ $member ? '' : 'required' }}
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Confirmer</label>
        <input type="password" name="password_confirmation" {{ $member ? '' : 'required' }}
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
</div>
