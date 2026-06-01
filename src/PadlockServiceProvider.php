<?php

declare(strict_types=1);

namespace Lelectrolux\Padlock;

use Illuminate\Support\ServiceProvider;

class PadlockServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $configPath = __DIR__.'/../config/padlock.php';
        $viewsPath = __DIR__.'/../config/padlock.php';

        $this->mergeConfigFrom($configPath, 'padlock');

        $this->loadViewsFrom(__DIR__.'/../views', 'padlock');

        $this->publishes([
            $configPath => config_path('padlock.php'),
            $viewsPath => resource_path('views/vendor/padlock'),
        ]);
    }
}
