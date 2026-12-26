<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Host-relative Vite assets: the same build must load from
        // Laragon, an ngrok tunnel, or production without baking
        // APP_URL (e.g. http://alecz-dev.test) into the HTML.
        Vite::createAssetPathsUsing(
            fn (string $path, ?bool $secure = null): string => '/'.ltrim($path, '/')
        );
    }
}
