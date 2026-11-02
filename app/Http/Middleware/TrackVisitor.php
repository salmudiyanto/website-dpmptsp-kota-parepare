<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\VisitorLog;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Hanya lacak request HTTP GET halaman publik (bukan POST/API/Admin/AJAX)
        if ($request->isMethod('GET') && !$request->expectsJson() && !$request->ajax()) {
            if (!$request->is('admin*') && !$request->is('api*')) {
                VisitorLog::recordVisit($request);
            }
        }

        return $next($request);
    }
}

