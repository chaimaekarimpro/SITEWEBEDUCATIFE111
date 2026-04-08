<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de gestion des rôles.
 * Usage : Route::middleware('role:admin') ou 'role:teacher,admin' (multi-rôles)
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Vérification du statut du compte
        if (! $user->isActive()) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['account' => 'Votre compte a été suspendu. Contactez un administrateur.']);
        }

        // Vérification du rôle parmi ceux autorisés
        if (! in_array($user->role, $roles)) {
            abort(403, 'Vous n\'avez pas accès à cette section.');
        }

        return $next($request);
    }
}
