<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\UserToken;

class ApiTokenAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('X-API-TOKEN') ?? $request->query('api_token');

        if (!$token) {
            return response()->json(['message' => 'API Token required'], 401);
        }

        $userToken = UserToken::where('token', hash('sha256', $token))
            ->where('is_active', true)
            ->first();

        if (!$userToken || ($userToken->expires_at && $userToken->expires_at->isPast())) {
            return response()->json(['message' => 'Invalid or expired API Token'], 401);
        }

        // Optional: Update last used timestamp
        $userToken->update(['last_used_at' => now()]);

        // Authenticate the user for this request
        auth()->login($userToken->user);

        return $next($request);
    }
}
