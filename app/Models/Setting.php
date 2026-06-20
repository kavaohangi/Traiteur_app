<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public $timestamps = true;

    /** Récupère une valeur de paramètre (avec cache), sinon $default. */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever('app_settings', function () {
            return static::query()->pluck('value', 'key')->all();
        });

        return $all[$key] ?? $default;
    }

    /** Définit/modifie une valeur de paramètre puis vide le cache. */
    public static function put(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        Cache::forget('app_settings');
    }

    /** Taux de change courant (1 USD = X FC). */
    public static function exchangeRate(): float
    {
        return (float) static::get('exchange_rate', config('company.default_exchange_rate'));
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('app_settings'));
        static::deleted(fn () => Cache::forget('app_settings'));
    }
}
