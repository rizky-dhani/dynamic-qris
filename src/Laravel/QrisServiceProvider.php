<?php

declare(strict_types=1);

namespace Da1shiq\DynamicQris\Laravel;

use Da1shiq\DynamicQris\Converter;
use Da1shiq\DynamicQris\Generator;
use Da1shiq\DynamicQris\Validator;
use Illuminate\Support\ServiceProvider;

class QrisServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/qris.php', 'qris');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/config/qris.php' => $this->app->configPath('qris.php'),
            ], 'qris-config');
        }
    }
}
