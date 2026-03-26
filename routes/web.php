<?php

use App\Http\Controllers\Auth\InstagramAuthController;
use App\Http\Controllers\InstagramController;
use App\Http\Middleware\InstagramAuthenticated;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────────────

Route::get('/', [InstagramController::class, 'welcome'])->name('welcome');

// ─── Instagram OAuth ──────────────────────────────────────────────────────────

Route::prefix('auth/instagram')->name('instagram.auth.')->group(function () {
    Route::get('/redirect', [InstagramAuthController::class, 'redirect'])->name('redirect');
    Route::get('/callback', [InstagramAuthController::class, 'callback'])->name('callback');
    Route::post('/logout', [InstagramAuthController::class, 'logout'])->name('logout');
});

// ─── Protected Routes (require Instagram session) ─────────────────────────────

Route::middleware([InstagramAuthenticated::class])->group(function () {

    // Dashboard page
    Route::get('/dashboard', [InstagramController::class, 'dashboard'])->name('dashboard');

    // AJAX / API endpoints
    Route::prefix('api')->name('api.')->group(function () {
        // Get comments for a media post
        Route::get('/comments/{mediaId}', [InstagramController::class, 'getComments'])->name('comments');

        // Post a reply to an existing comment
        Route::post('/comments/{commentId}/reply', [InstagramController::class, 'replyToComment'])->name('reply');

        // Post a new comment on a media post
        Route::post('/comments/{mediaId}/add', [InstagramController::class, 'addComment'])->name('add-comment');

        // Load more media (pagination)
        Route::get('/media', [InstagramController::class, 'loadMoreMedia'])->name('media');
    });
});
