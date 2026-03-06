<?php

namespace Yebto\HoroscopeAPI;

use Illuminate\Support\ServiceProvider;

class HoroscopeAPIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yebto-horoscope.php', 'yebto-horoscope');

        $this->app->singleton('yebto-horoscope', function () {
            return new HoroscopeAPI(config('yebto-horoscope'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/yebto-horoscope.php' => config_path('yebto-horoscope.php'),
        ], 'yebto-horoscope-config');
    }
}
