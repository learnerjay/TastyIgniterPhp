<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
		error_log(sprintf('>>> Entering redirectTo($request=%s)', is_scalar($request) ? $request : gettype($request)));
        if (! $request->expectsJson()) {
		error_log(sprintf('<<< Exiting redirectTo($request=%s)', is_scalar($request) ? $request : gettype($request)));
            return route('login');
        }
    }
}
