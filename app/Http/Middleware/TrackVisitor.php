<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
use App\Models\VisitorLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            return $next($request);
        }

        $ip = $request->ip();
        $now = Carbon::now();

        $alreadyLogged = VisitorLog::where('ip_address', $ip)
            ->where('created_at', '>=', $now->subDay())
            ->exists();

        if (!$alreadyLogged) {
            $agent = new Agent();

            VisitorLog::create([
                'ip_address' => $ip,
                'browser'    => $agent->browser(),
                'platform'   => $agent->platform(),
                'device'     => $agent->device(),
                'is_mobile'  => $agent->isMobile(),
                'created_at' => $now,
            ]);
        }

        return $next($request);
    }
}
