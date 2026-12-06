<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateVault
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('vault_authenticated')) {
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
