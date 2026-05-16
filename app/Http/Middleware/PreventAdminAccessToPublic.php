<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreventAdminAccessToPublic
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard')->with('error', 'Admins are not allowed on public pages.');
        }

        return $next($request);
    }
}

