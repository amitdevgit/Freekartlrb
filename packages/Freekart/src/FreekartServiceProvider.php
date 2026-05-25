<?php

namespace Freekart\Freekart;

use Illuminate\Support\ServiceProvider;

class FreekartServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('freekart', function () {
            return new Freekart();
        });
    }

    public function boot()
    {

    }
}