<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Validar que el usuario realmente esté autenticado
        if (!$request->user()) {
            abort(403, 'No has iniciado sesión.');
        }

        // 2. Limpiar espacios y pasar a minúsculas para evitar errores de escritura en la BD
        $userRole = strtolower(trim($request->user()->role ?? ''));
        $requiredRole = strtolower(trim($role));

        // 3. Comparación tolerante a errores de formato
        if ($userRole !== $requiredRole) {
            abort(403, "Acceso denegado. Tu rol en la base de datos es [ " . ($request->user()->role ?? 'VACÍO') . " ] pero esta sección requiere el rol estricto de [ " . $role . " ].");
        }

        return $next($request);
    }
}
