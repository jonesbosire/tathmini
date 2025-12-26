<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasOrganization
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->currentOrganization()) {
            if (!$request->routeIs('onboarding.*')) {
                return redirect()->route('onboarding.show');
            }
        }

        return $next($request);
    }
}
