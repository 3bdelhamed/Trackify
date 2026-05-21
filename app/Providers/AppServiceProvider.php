<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureWritableTemporaryDirectory();
    }

    private function configureWritableTemporaryDirectory(): void
    {
        $path = storage_path('app/tmp');

        if (! is_dir($path) && ! mkdir($path, 0775, true) && ! is_dir($path)) {
            return;
        }

        if (! is_writable($path)) {
            return;
        }

        foreach (['TMPDIR', 'TMP', 'TEMP'] as $variable) {
            putenv("{$variable}={$path}");
            $_ENV[$variable] = $path;
            $_SERVER[$variable] = $path;
        }
    }
}
