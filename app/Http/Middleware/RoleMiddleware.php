<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (auth()->user()->role !== $role) {
            // Redirect to their own dashboard
            if (auth()->user()->isAdmin()) {
                return redirect('/admin/dashboard');
            }
            return redirect('/home');
        }

        return $next($request);
    }
}
