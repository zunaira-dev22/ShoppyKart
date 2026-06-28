<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminPasswordCheck
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('admin_verified')) {
            return redirect()->route('admin.password.form');
        }

        return $next($request);
    }
}