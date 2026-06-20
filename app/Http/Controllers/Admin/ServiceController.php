<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index()
    {
        // Actifs d'abord, puis archivés.
        $services = Service::orderByRaw('archived_at IS NOT NULL')
            ->latest()
            ->paginate(12);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('services', 'public');
        }
        $data['is_available'] = $request->boolean('is_available');

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service créé.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }
        $data['is_available'] = $request->boolean('is_available');

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service supprimé.');
    }

    /** Crée une copie du service (brouillon non disponible). */
    public function duplicate(Service $service)
    {
        $copy = $service->replicate(['archived_at']);
        $copy->name = $service->name . ' (copie)';
        $copy->is_available = false;
        $copy->archived_at = null;
        $copy->save();

        return back()->with('success', 'Service dupliqué. Modifiez la copie avant de la publier.');
    }

    /** Archive le service : masqué du catalogue client, conservé pour l'historique. */
    public function archive(Service $service)
    {
        $service->update(['archived_at' => now(), 'is_available' => false]);

        return back()->with('success', 'Service archivé.');
    }

    /** Restaure un service archivé (reste indisponible tant que non publié). */
    public function restore(Service $service)
    {
        $service->update(['archived_at' => null]);

        return back()->with('success', 'Service restauré.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
