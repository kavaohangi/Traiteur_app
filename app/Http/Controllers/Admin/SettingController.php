<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'exchange_rate' => ['required', 'numeric', 'min:1'],
        ], [
            'exchange_rate.required' => 'Le taux de change est obligatoire.',
            'exchange_rate.min' => 'Le taux de change doit être supérieur à 0.',
        ]);

        Setting::put('exchange_rate', $data['exchange_rate']);

        return back()->with('success', 'Taux de change mis à jour : 1 USD = ' . number_format($data['exchange_rate'], 0, ',', ' ') . ' FC.');
    }
}
