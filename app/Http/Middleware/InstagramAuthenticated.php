<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class InstagramAuthenticated
{
    /**
     * Handle an incoming request.
     * Redirects to the login page if no Instagram access token is found in session.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Session::has('instagram_access_token')) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated. Please log in with Instagram.'], 401);
            }

            return redirect('/')->with('error', 'Please connect your Instagram account to continue.');
        }

        // Check if token has expired
        $expiry = Session::get('instagram_token_expiry');
        if ($expiry && now()->isAfter($expiry)) {
            Session::forget(['instagram_access_token', 'instagram_user_id', 'instagram_token_expiry']);

            if ($request->expectsJson()) {
                return response()->json(['error' => 'Session expired. Please log in again.'], 401);
            }

            return redirect('/')->with('error', 'Your session has expired. Please reconnect your Instagram account.');
        }

        return $next($request);
    }
}
