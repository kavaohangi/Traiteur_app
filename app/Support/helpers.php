<?php

use App\Models\Setting;

if (! function_exists('exchange_rate')) {
    /** Taux de change courant défini par l'admin (1 USD = X FC). */
    function exchange_rate(): float
    {
        return Setting::exchangeRate();
    }
}

if (! function_exists('to_fc')) {
    /** Convertit un montant exprimé en devise de base (USD) en FC. */
    function to_fc(float|int|string|null $amount): float
    {
        return (float) $amount * exchange_rate();
    }
}

if (! function_exists('money')) {
    /**
     * Formate un montant (stocké en USD) pour affichage en FC.
     * Ex: money(1.35) => "3 800 FC".
     */
    function money(float|int|string|null $amount): string
    {
        $fc = to_fc($amount);
        $currency = config('company.currency', 'FC');

        return number_format($fc, 0, ',', ' ') . ' ' . $currency;
    }
}

if (! function_exists('money_usd')) {
    /** Formate un montant en devise de base (USD) : "1.35 $". */
    function money_usd(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, '.', ' ') . ' $';
    }
}

if (! function_exists('catering_image')) {
    /**
     * Renvoie une image traiteur réelle (Unsplash), choisie de manière
     * déterministe à partir d'une graine (id/nom) pour éviter les placeholders vides.
     */
    function catering_image(mixed $seed = null): string
    {
        $images = [
            'https://images.unsplash.com/photo-1555244162-803834f70033',
            'https://images.unsplash.com/photo-1414235077428-338989a2e8c0',
            'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4',
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836',
            'https://images.unsplash.com/photo-1467003909585-2f8a72700288',
            'https://images.unsplash.com/photo-1555939594-58d7cb561ad1',
            'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38',
            'https://images.unsplash.com/photo-1432139555190-58524dae6a55',
        ];

        $index = $seed === null ? 0 : abs(crc32((string) $seed)) % count($images);

        return $images[$index] . '?auto=format&fit=crop&w=800&q=70';
    }
}

if (! function_exists('service_image')) {
    /** Image d'une prestation : image stockée sinon image traiteur par défaut. */
    function service_image($service): string
    {
        if ($service && ! empty($service->image)) {
            return asset('storage/' . $service->image);
        }

        return catering_image($service->id ?? $service->name ?? null);
    }
}
