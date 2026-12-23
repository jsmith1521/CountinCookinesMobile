<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsTwoStepFactorEnabled
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->skip_two_factor_auth == 0 && !$request->user()->hasEnabledTwoFactorAuthentication()) {
            return redirect('/settings/setup-two-factor');
        }
        return $next($request);
    }
}
