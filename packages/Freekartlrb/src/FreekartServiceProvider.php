<?php

namespace Freekart\Freekart;

use Illuminate\Support\ServiceProvider;

class FreekartServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('freekart', function () {
            return new Freekart();
        });
    }

    public function boot(): void
    {
        // Package boot logic can be added here.
    }
}
