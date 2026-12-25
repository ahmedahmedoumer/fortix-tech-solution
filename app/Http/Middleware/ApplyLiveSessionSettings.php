<?php

namespace App\Http\Middleware;

use App\Support\LiveSessionSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyLiveSessionSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        LiveSessionSettings::apply();

        return $next($request);
    }
}
