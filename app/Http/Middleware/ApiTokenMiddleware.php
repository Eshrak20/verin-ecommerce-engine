<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('api_token');
        $configuredToken = config('services.api.token');

        if (! is_string($configuredToken) || $configuredToken === '' || ! hash_equals($configuredToken, (string) $token)) {
            return response()->json([
                'success' => false,
                'message' => 'Api Token Missing',
                'data' => null,
                'code' => 401,
            ], 401);
        }

        return $next($request);
    }
}
