<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotClient
{
    public function handle(Request $request, Closure $next): Response
    # validação se quem tentar aceder a rota é um admin
    {
        if (auth('client')->check()) {
            abort(403, 'Acesso restrito a administradores.');
        }

        return $next($request);
    }
}
