@props(['status'])

@php
    $map = [
        'pending'    => 'bg-amber-100 text-amber-800',
        'confirmed'  => 'bg-blue-100 text-blue-800',
        'preparing'  => 'bg-indigo-100 text-indigo-800',
        'ready'      => 'bg-cyan-100 text-cyan-800',
        'delivering' => 'bg-purple-100 text-purple-800',
        'delivered'  => 'bg-teal-100 text-teal-800',
        'completed'  => 'bg-green-100 text-green-800',
        'cancelled'  => 'bg-red-100 text-red-800',
        'approved'   => 'bg-green-100 text-green-800',
        'rejected'   => 'bg-red-100 text-red-800',
    ];
    $labels = \App\Models\Order::$statusLabels;
    $paymentLabels = ['pending' => 'En attente', 'approved' => 'Approuvé', 'rejected' => 'Rejeté'];
    $classes = $map[$status] ?? 'bg-slate-100 text-slate-700';
    $text = $labels[$status] ?? ($paymentLabels[$status] ?? $status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium $classes"]) }}>
    {{ $text }}
</span>
