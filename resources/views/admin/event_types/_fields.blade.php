@php $eventType = $eventType ?? null; @endphp

<div>
    <label class="block text-sm font-medium mb-1">Nom</label>
    <input type="text" name="name" value="{{ old('name', $eventType?->name) }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div>
    <label class="block text-sm font-medium mb-1">Description</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">{{ old('description', $eventType?->description) }}</textarea>
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" {{ old('is_active', $eventType?->is_active ?? true) ? 'checked' : '' }}>
    Actif (proposé aux clients)
</label>
