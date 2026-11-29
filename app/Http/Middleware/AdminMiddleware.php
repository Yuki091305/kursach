<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            // Если не админ — редирект на главную
            return redirect('/')->with('error', 'У вас нет прав администратора');
        }

        return $next($request);
    }
}
