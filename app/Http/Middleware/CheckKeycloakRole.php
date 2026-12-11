<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckKeycloakRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $guard = auth('api');

        if (!$guard->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Беремо декодований токен прямо з guard
        // Там є realm_access.roles
        $tokenJson = $guard->token(); // це JSON рядок
        $decoded = json_decode($tokenJson, true) ?? [];

        $roles = $decoded['realm_access']['roles'] ?? [];

        if (!in_array($role, (array) $roles)) {
            return response()->json([
                'message' => 'Forbidden - missing role: ' . $role,
                'your_roles' => array_values((array) $roles),
            ], 403);
        }

        return $next($request);
    }
}