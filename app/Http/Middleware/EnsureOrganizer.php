<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isOrganizer()) {
            abort(403, 'Acesso negado. Esta área é exclusiva para organizadores.');
        }

        return $next($request);
    }
}
