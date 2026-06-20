<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use Illuminate\Http\Request;

class EventTypeController extends Controller
{
    public function index()
    {
        $eventTypes = EventType::latest()->paginate(15);

        return view('admin.event_types.index', compact('eventTypes'));
    }

    public function create()
    {
        return view('admin.event_types.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');

        EventType::create($data);

        return redirect()->route('admin.event-types.index')->with('success', 'Type d\'événement créé.');
    }

    public function edit(EventType $eventType)
    {
        return view('admin.event_types.edit', compact('eventType'));
    }

    public function update(Request $request, EventType $eventType)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');

        $eventType->update($data);

        return redirect()->route('admin.event-types.index')->with('success', 'Type d\'événement mis à jour.');
    }

    public function destroy(EventType $eventType)
    {
        $eventType->delete();

        return redirect()->route('admin.event-types.index')->with('success', 'Type d\'événement supprimé.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
