<?php
// app/Http/Middleware/CheckStudentAccess.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStudentAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If user is deactivated student, restrict to view-only
        if ($user && $user->role === 'student' && !$user->is_active) {
            // Block create/store routes for research submission
            if ($request->routeIs('research.create', 'research.store')) {
                return redirect()->route('dashboard')
                    ->with('error', 'Your account has been deactivated. You can only view research papers.');
            }
        }

        return $next($request);
    }
}