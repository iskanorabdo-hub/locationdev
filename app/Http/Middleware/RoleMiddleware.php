<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user is admin (using email check as default or role attribute)
        if ($role === 'admin' && $user->email !== 'admin@locationdev.com' && (!isset($user->role) || $user->role !== 'admin')) {
            abort(403, 'Accès non autorisé : cette section est réservée aux administrateurs.');
        }

        return $next($request);
    }
}
