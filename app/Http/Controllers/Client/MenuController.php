<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;

class MenuController extends Controller
{
    public function index()
    {
        $services = Service::active()->where('is_available', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('client.menus.index', compact('services'));
    }
}
