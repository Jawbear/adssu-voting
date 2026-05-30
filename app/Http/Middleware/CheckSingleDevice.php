<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckSingleDevice
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $sessionToken = session('session_token');

            if (!$sessionToken || $user->session_token !== $sessionToken) {
                Auth::logout();
                session()->flush();
                return redirect()->route('login')->withErrors([
                    'login' => 'Your session has expired because you logged in on another device.',
                ]);
            }
        }

        return $next($request);
    }
}
