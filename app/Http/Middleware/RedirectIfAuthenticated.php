<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
		error_log(sprintf('>>> Entering handle($request=%s,$next=%s,$guards=%s)', is_scalar($request) ? $request : gettype($request), is_scalar($next) ? $next : gettype($next), is_scalar($guards) ? $guards : gettype($guards)));
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect(RouteServiceProvider::HOME);
            }
        }

		error_log(sprintf('<<< Exiting handle($request=%s,$next=%s,$guards=%s)', is_scalar($request) ? $request : gettype($request), is_scalar($next) ? $next : gettype($next), is_scalar($guards) ? $guards : gettype($guards)));
        return $next($request);
    }
}
