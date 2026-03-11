<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ApiToken;
use Symfony\Component\HttpFoundation\Response;

class ApiAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('Authorization');

        if (!$token || !str_starts_with($token, 'Bearer ')) {
            return response()->json(['message' => 'Token tidak valid'], 401);
        }

        $token = substr($token, 7); // Hapus 'Bearer '

        $apiToken = ApiToken::where('token', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();

        if (!$apiToken) {
            return response()->json(['message' => 'Token tidak valid atau expired'], 401);
        }

        $request->merge(['user' => $apiToken->user]);

        return $next($request);
    }
}
