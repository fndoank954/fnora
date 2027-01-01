<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CoachMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->role !== 'pelatih') {
            abort(403, 'Halaman ini hanya dapat diakses oleh Coach / Pelatih.');
        }

        return $next($request);
    }
}
