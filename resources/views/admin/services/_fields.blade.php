@php $service = $service ?? null; @endphp

<div>
    <label class="block text-sm font-medium mb-1">Nom</label>
    <input type="text" name="name" value="{{ old('name', $service?->name) }}" required
           class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
</div>
<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Prix (USD)</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $service?->price) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Catégorie</label>
        <input type="text" name="category" value="{{ old('category', $service?->category) }}" placeholder="Entrée, Plat, Dessert..."
               class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">
    </div>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Description</label>
    <textarea name="description" rows="3"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 outline-none">{{ old('description', $service?->description) }}</textarea>
</div>
<div>
    <label class="block text-sm font-medium mb-1">Image</label>
    @if ($service?->image)
        <img src="{{ asset('storage/' . $service->image) }}" class="h-24 w-24 object-cover rounded-lg mb-2">
    @endif
    <input type="file" name="image" accept="image/*"
           class="w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-50 file:px-3 file:py-2 file:text-amber-700">
</div>
<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_available" value="1" class="rounded border-slate-300" {{ old('is_available', $service?->is_available ?? true) ? 'checked' : '' }}>
    Disponible à la commande
</label>
