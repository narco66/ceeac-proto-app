<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFonctionnaire
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->fonctionnaire) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être enregistré comme fonctionnaire pour accéder à cette page.');
        }

        return $next($request);
    }
}
