<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\ActiveSessionService;

class TrackActiveSessionMiddleware
{
    /**
     * Handle an incoming request and update active session activity
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            ActiveSessionService::updateActivity($request);
        } catch (\Throwable $e) {
            // Silently ignore tracking exceptions so app functionality is never disrupted
        }

        return $response;
    }
}

