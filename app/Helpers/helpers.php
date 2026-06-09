<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

if (! function_exists('site_settings')) {
    function site_settings(): ?Setting
    {
        if (! Schema::hasTable('settings')) {
            return null;
        }

        return Cache::remember('kimchi.site_settings', 60, function () {
            return Setting::query()->first();
        });
    }
}

if (! function_exists('site_setting')) {
    function site_setting(string $key, mixed $default = null): mixed
    {
        $settings = site_settings();

        if ($settings && isset($settings->{$key}) && $settings->{$key} !== null && $settings->{$key} !== '') {
            return $settings->{$key};
        }

        return config('kimchi.' . $key, $default);
    }
}

if (! function_exists('site_logo')) {
    function site_logo(): string
    {
        $logo = site_setting('logo', config('kimchi.logo'));

        return str_starts_with($logo, 'http') ? $logo : asset($logo);
    }
}

if (! function_exists('whatsapp_link')) {
    function whatsapp_link(?string $message = null): string
    {
        $number = preg_replace('/\D+/', '', (string) site_setting('whatsapp', config('kimchi.whatsapp')));
        $text = $message ?: 'Hola, quiero hacer un pedido en Kimchi Foods.';

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
    }
}

if (! function_exists('currency_format')) {
    function currency_format(float|int|string $value): string
    {
        return 'CLP $' . number_format((float) $value, 0, '.', '.');
    }
}
