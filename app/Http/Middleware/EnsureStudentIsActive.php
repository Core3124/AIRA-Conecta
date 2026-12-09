<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->isStudent() && ! $user->isActive()) {
            return redirect()->route('dashboard')->with('status', 'account-disabled');
        }

        return $next($request);
    }
}