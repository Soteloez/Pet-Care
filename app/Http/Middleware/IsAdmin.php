<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Valida si tiene correo de admin
        if ($user && str_ends_with($user->email, '@petcare.com')) {
            return $next($request);
        }

        return redirect('/')->withErrors([
            'error' => 'No tienes acceso al panel de administrador.'
        ]);
    }
}
