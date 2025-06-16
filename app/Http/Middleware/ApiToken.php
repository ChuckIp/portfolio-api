<?php

namespace App\Http\Middleware;

// Laravel
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check bearer token is correct.
        if ($request->bearerToken() !== config('api.api_bearer_token')) {
            return response()->json(
                ['message' => 'Unauthorized bearer token. Please check the token you are using.'],
                401
            );
        }

        return $next($request);
    }
}
