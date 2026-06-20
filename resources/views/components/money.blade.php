@props([
    'amount' => 0,
    'usd' => false,
])
{{--
    Affiche un montant (stocké en USD) en FC, avec équivalent USD optionnel.
    <x-money :amount="$order->total" /> => "3 800 FC"
    <x-money :amount="$order->total" usd /> => "3 800 FC (1.35 $)"
--}}
<span {{ $attributes }}>{{ money($amount) }}@if ($usd) <span class="text-slate-400 text-xs font-normal">({{ money_usd($amount) }})</span>@endif</span>
