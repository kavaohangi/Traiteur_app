<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            User::ROLE_ADMIN => $this->admin(),
            User::ROLE_EQUIPE => redirect()->route('equipe.orders.index'),
            User::ROLE_LIVREUR => redirect()->route('livreur.deliveries.index'),
            default => redirect()->route('client.orders.index'),
        };
    }

    protected function admin()
    {
        $stats = [
            'orders' => Order::count(),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'services' => Service::count(),
            'clients' => User::where('role', User::ROLE_CLIENT)->count(),
            'equipe' => User::where('role', User::ROLE_EQUIPE)->count(),
            'livreurs' => User::where('role', User::ROLE_LIVREUR)->count(),
        ];

        // Actions urgentes nécessitant l'intervention de l'admin.
        $urgent = [
            'quotes' => Order::where('billing_mode', Order::BILLING_QUOTE)
                ->where('quote_status', Order::QUOTE_REQUESTED)->count(),
            'payments' => Payment::where('status', 'pending')->count(),
            'toValidate' => Order::where('status', Order::STATUS_PENDING)->count(),
        ];

        $revenue = [
            'today' => (float) Payment::where('status', 'approved')->whereDate('paid_at', today())->sum('amount'),
            'month' => (float) Payment::where('status', 'approved')
                ->whereMonth('paid_at', now()->month)
                ->whereYear('paid_at', now()->year)->sum('amount'),
        ];

        $recentOrders = Order::with('client')->latest()->take(8)->get();

        $exchangeRate = Setting::exchangeRate();

        return view('admin.dashboard', compact('stats', 'urgent', 'revenue', 'recentOrders', 'exchangeRate'));
    }
}
