<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * Forces HTTPS in production to protect medical/payment data in transit.
 */
class ForceHttps
{
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('production')) {
            if (! $request->secure()) {
                return redirect()->secure($request->getRequestUri());
            }

            URL::forceScheme('https');
        }

        return $next($request);
    }
}
