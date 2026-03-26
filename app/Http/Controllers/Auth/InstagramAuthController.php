<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class InstagramAuthController extends Controller
{
    /**
     * Redirect user to Instagram's login/authorization page.
     */
    public function redirect()
    {
        // Generate a random state token to protect against CSRF attacks
        $state = Str::random(40);
        Session::put('instagram_oauth_state', $state);

        // Build the Instagram OAuth URL with required parameters
        $query = http_build_query([
            'client_id'     => config('instagram.app_id'),
            'redirect_uri'  => config('instagram.redirect_uri'),
            'scope'         => config('instagram.scopes'),
            'response_type' => 'code',
            'state'         => $state,
        ]);

        return redirect(config('instagram.oauth_url') . '?' . $query);
    }

    /**
     * Handle the callback after the user authorizes the app on Instagram.
     */
    public function callback(Request $request)
    {
        // Make sure the state matches to prevent CSRF
        if ($request->state !== Session::get('instagram_oauth_state')) {
            return redirect('/')->with('error', 'Invalid OAuth state. Please try again.');
        }

        // Check if the user denied access on Instagram
        if ($request->has('error')) {
            return redirect('/')->with('error', 'Instagram login was denied: ' . $request->error_description);
        }

        // Make sure we received an authorization code from Instagram
        if (!$request->has('code')) {
            return redirect('/')->with('error', 'No authorization code received from Instagram.');
        }

        try {
            $accessToken = $this->exchangeCodeForToken($request->code);

            // Save the token and user info to the session
            Session::put('instagram_access_token', $accessToken['token']);
            Session::put('instagram_user_id',       $accessToken['user_id']);
            Session::put('instagram_token_expiry',  $accessToken['expires_at']);

            return redirect('/dashboard')->with('success', 'Successfully connected to Instagram!');

        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Authentication error: ' . $e->getMessage());
        }
    }

    /**
     * Log the user out by clearing all Instagram session data.
     */
    public function logout()
    {
        Session::forget(['instagram_access_token', 'instagram_user_id', 'instagram_token_expiry']);

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    /**
     * Exchange the short-lived authorization code for a long-lived access token.
     *
     * Instagram tokens expire after ~60 days, so we upgrade from the
     * short-lived code token right away.
     *
     * @return array{ token: string, user_id: string, expires_at: \Carbon\Carbon }
     * @throws \Exception if either API request fails
     */
    private function exchangeCodeForToken(string $code): array
    {
        // Step 1: Get a short-lived token using the authorization code
        $shortTokenResponse = Http::asForm()->post(config('instagram.token_url'), [
            'client_id'     => config('instagram.app_id'),
            'client_secret' => config('instagram.app_secret'),
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => config('instagram.redirect_uri'),
            'code'          => $code,
        ]);

        if ($shortTokenResponse->failed()) {
            throw new \Exception('Failed to exchange authorization code: ' . $shortTokenResponse->body());
        }

        $shortToken = $shortTokenResponse->json('access_token');
        $userId     = $shortTokenResponse->json('user_id');

        // Step 2: Upgrade the short-lived token to a long-lived token (valid ~60 days)
        $longTokenResponse = Http::get(config('instagram.long_lived_token_url'), [
            'grant_type'    => 'ig_exchange_token',
            'client_secret' => config('instagram.app_secret'),
            'access_token'  => $shortToken,
        ]);

        if ($longTokenResponse->failed()) {
            throw new \Exception('Failed to get long-lived token: ' . $longTokenResponse->body());
        }

        return [
            'token'      => $longTokenResponse->json('access_token'),
            'user_id'    => $userId,
            'expires_at' => now()->addSeconds($longTokenResponse->json('expires_in', 5184000)),
        ];
    }
}
