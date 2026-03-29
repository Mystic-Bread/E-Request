<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SessionRecoveryMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Check if session is properly started
            if (!session()->isStarted()) {
                session()->start();
            }
            
            // Check if session is valid
            if (!session()->has('_token')) {
                session()->regenerateToken();
            }
            
            return $next($request);
        } catch (\Exception $e) {
            Log::warning('Session recovery middleware: ' . $e->getMessage());
            
            // Try to recover session
            try {
                session()->flush();
                session()->start();
                session()->regenerateToken();
            } catch (\Exception $recoveryError) {
                Log::error('Session recovery failed: ' . $recoveryError->getMessage());
            }
            
            return $next($request);
        }
    }
}
