<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentNumber;
use Illuminate\Http\Request;

class PaymentNumberController extends Controller
{
    public function index()
    {
        $numbers = PaymentNumber::latest()->paginate(15);

        return view('admin.payment_numbers.index', compact('numbers'));
    }

    public function create()
    {
        return view('admin.payment_numbers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');

        PaymentNumber::create($data);

        return redirect()->route('admin.payment-numbers.index')->with('success', 'Numéro Mobile Money ajouté.');
    }

    public function edit(PaymentNumber $paymentNumber)
    {
        return view('admin.payment_numbers.edit', compact('paymentNumber'));
    }

    public function update(Request $request, PaymentNumber $paymentNumber)
    {
        $data = $this->validateData($request);
        $data['is_active'] = $request->boolean('is_active');

        $paymentNumber->update($data);

        return redirect()->route('admin.payment-numbers.index')->with('success', 'Numéro Mobile Money mis à jour.');
    }

    public function destroy(PaymentNumber $paymentNumber)
    {
        $paymentNumber->delete();

        return redirect()->route('admin.payment-numbers.index')->with('success', 'Numéro supprimé.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'provider' => ['required', 'string', 'max:255'],
            'number' => ['required', 'string', 'max:255'],
            'holder_name' => ['nullable', 'string', 'max:255'],
            'instructions' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
