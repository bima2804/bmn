<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OperatorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isOperator()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Anda tidak memiliki akses!');
    }
}