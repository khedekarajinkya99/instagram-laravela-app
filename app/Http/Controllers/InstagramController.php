<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class InstagramController extends Controller
{
    /** Base URL for all Instagram Graph API requests */
    private string $graphUrl;

    public function __construct()
    {
        $this->graphUrl = config('instagram.graph_url');
    }

    // ─── Pages ─────────────────────────────────────────────────────────────────

    /**
     * Show the welcome/login page.
     * Redirect to dashboard if already logged in.
     */
    public function welcome()
    {
        if (Session::has('instagram_access_token')) {
            return redirect('/dashboard');
        }

        return view('welcome');
    }

    /**
     * Show the main dashboard with profile info and media feed.
     */
    public function dashboard()
    {
        $token = Session::get('instagram_access_token');

        if (!$token) {
            return redirect('/')->with('error', 'Please connect your Instagram account first.');
        }

        // Fetch profile and media in parallel (each returns [data, error])
        [$profile, $profileError] = $this->fetchProfile($token);
        [$media,   $mediaError]   = $this->fetchMedia($token);

        return view('dashboard', compact('profile', 'media', 'profileError', 'mediaError'));
    }

    // ─── AJAX API Endpoints ────────────────────────────────────────────────────

    /**
     * GET /api/comments/{mediaId}
     * Returns comments (with nested replies) for a specific media post.
     */
    public function getComments(string $mediaId)
    {
        $token = $this->getTokenOrFail();
        if (!$token) return $this->unauthenticated();

        $response = Http::get("{$this->graphUrl}/{$mediaId}/comments", [
            'fields'       => 'id,text,username,timestamp,replies{id,text,username,timestamp}',
            'access_token' => $token,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to fetch comments', 'details' => $response->json()], 500);
        }

        return response()->json($response->json());
    }

    /**
     * POST /api/comments/{commentId}/reply
     * Post a reply to an existing comment.
     */
    public function replyToComment(Request $request, string $commentId)
    {
        $token = $this->getTokenOrFail();
        if (!$token) return $this->unauthenticated();

        $message = $request->validate(['message' => 'required|string|max:2200'])['message'];

        $response = Http::asForm()->post("{$this->graphUrl}/{$commentId}/replies", [
            'message'      => $message,
            'access_token' => $token,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to post reply', 'details' => $response->json()], 500);
        }

        return response()->json([
            'success' => true,
            'id'      => $response->json('id'),
            'message' => 'Reply posted successfully!',
        ]);
    }

    /**
     * POST /api/comments/{mediaId}/add
     * Post a new top-level comment on a media post.
     */
    public function addComment(Request $request, string $mediaId)
    {
        $token = $this->getTokenOrFail();
        if (!$token) return $this->unauthenticated();

        $message = $request->validate(['message' => 'required|string|max:2200'])['message'];

        $response = Http::asForm()->post("{$this->graphUrl}/{$mediaId}/comments", [
            'message'      => $message,
            'access_token' => $token,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Failed to post comment', 'details' => $response->json()], 500);
        }

        return response()->json([
            'success' => true,
            'id'      => $response->json('id'),
            'message' => 'Comment posted successfully!',
        ]);
    }

    /**
     * GET /api/media?after={cursor}
     * Load the next page of media posts (used by the "Load More" button).
     */
    public function loadMoreMedia(Request $request)
    {
        $token = $this->getTokenOrFail();
        if (!$token) return $this->unauthenticated();

        [$media, $error] = $this->fetchMedia($token, $request->query('after'));

        if ($error) {
            return response()->json(['error' => $error], 500);
        }

        return response()->json($media);
    }

    // ─── Private Helpers ───────────────────────────────────────────────────────

    /**
     * Fetch the logged-in user's Instagram profile.
     *
     * @return array{0: array|null, 1: string|null}  [profileData, errorMessage]
     */
    private function fetchProfile(string $token): array
    {
        $response = Http::get("{$this->graphUrl}/me", [
            'fields'       => config('instagram.profile_fields'),
            'access_token' => $token,
        ]);

        if ($response->failed()) {
            $error = $response->json('error.message') ?? 'Unknown error';
            return [null, "Could not load profile: {$error}"];
        }

        return [$response->json(), null];
    }

    /**
     * Fetch a page of the user's media posts.
     *
     * @param  string|null $after  Pagination cursor for the next page
     * @return array{0: array|null, 1: string|null}  [mediaData, errorMessage]
     */
    private function fetchMedia(string $token, ?string $after = null): array
    {
        $params = [
            'fields'       => config('instagram.media_fields'),
            'limit'        => 12,
            'access_token' => $token,
        ];

        // Only add the cursor if we're loading a subsequent page
        if ($after) {
            $params['after'] = $after;
        }

        $response = Http::get("{$this->graphUrl}/me/media", $params);

        if ($response->failed()) {
            $error = $response->json('error.message') ?? 'Unknown error';
            return [null, "Could not load media: {$error}"];
        }

        return [$response->json(), null];
    }

    /**
     * Return the access token from the session, or null if missing.
     */
    private function getTokenOrFail(): ?string
    {
        return Session::get('instagram_access_token');
    }

    /**
     * Return a standard 401 JSON response for unauthenticated requests.
     */
    private function unauthenticated()
    {
        return response()->json(['error' => 'Not authenticated'], 401);
    }
}
