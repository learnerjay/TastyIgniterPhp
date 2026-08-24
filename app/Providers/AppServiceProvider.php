<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
		error_log(sprintf('>>> Entering register()'));
        //
		error_log(sprintf('<<< Exiting register()'));
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
		error_log(sprintf('>>> Entering boot()'));
        //
		error_log(sprintf('<<< Exiting boot()'));
    }
}
