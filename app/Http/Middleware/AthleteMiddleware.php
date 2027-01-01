<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AthleteMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'atlet') {
            abort(403, 'Halaman ini hanya dapat diakses oleh Atlet.');
        }

        return $next($request);
    }
}
