<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user() ?: Auth::user();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        // Superadmin always has full access
        if ($user->role === 'superadmin') {
            return $next($request);
        }

        // Check if user's role is in the allowed roles list
        if (!empty($roles) && in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Denied: Redirect to dashboard with an error alert, or abort with 403
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Anda tidak memiliki hak akses untuk fitur ini.'], 403);
        }

        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak: Anda tidak memiliki izin untuk membuka halaman tersebut.');
    }
}
