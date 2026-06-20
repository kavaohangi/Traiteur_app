<?php

namespace App\Http\Controllers;

use App\Models\EventType;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->where('is_available', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $eventTypes = EventType::where('is_active', true)->orderBy('name')->get();

        return view('home', compact('services', 'eventTypes'));
    }
}
