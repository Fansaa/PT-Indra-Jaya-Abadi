<?php
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string {
        $all = Cache::rememberForever('settings.all', fn () =>
            Setting::pluck('value', 'key')->toArray());
        return $all[$key] ?? $default;
    }
}
