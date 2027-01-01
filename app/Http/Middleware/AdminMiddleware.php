<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        if ($user->role !== 'admin' || strtolower($user->email) !== 'fnaro0000@gmail.com') {
            abort(403, 'Anda tidak memiliki akses ke halaman Admin.');
        }

        return $next($request);
    }
}