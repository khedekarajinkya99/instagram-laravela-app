<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Instagram / Meta App Credentials
    |--------------------------------------------------------------------------
    | These values are pulled from your .env file.
    | Register your app at https://developers.facebook.com/apps/
    */

    'app_id'        => env('INSTAGRAM_APP_ID'),
    'app_secret'    => env('INSTAGRAM_APP_SECRET'),
    'redirect_uri'  => env('INSTAGRAM_REDIRECT_URI'),

    /*
    |--------------------------------------------------------------------------
    | OAuth Scopes
    |--------------------------------------------------------------------------
    | Required scopes for the assessment features:
    |   instagram_business_basic           → profile + media
    |   instagram_business_manage_comments → read & reply to comments
    */
    'scopes' => env(
        'INSTAGRAM_SCOPES',
        'instagram_business_basic,instagram_business_manage_comments'
    ),

    /*
    |--------------------------------------------------------------------------
    | API Base URLs
    |--------------------------------------------------------------------------
    */
    'oauth_url'  => 'https://api.instagram.com/oauth/authorize',
    'token_url'  => 'https://api.instagram.com/oauth/access_token',
    'graph_url'  => 'https://graph.instagram.com',

    /*
    |--------------------------------------------------------------------------
    | Long-lived Token Exchange
    |--------------------------------------------------------------------------
    */
    'long_lived_token_url' => 'https://graph.instagram.com/access_token',

    /*
    |--------------------------------------------------------------------------
    | Media Fields to request from /me/media
    |--------------------------------------------------------------------------
    */
    'media_fields' => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,like_count,comments_count',

    /*
    |--------------------------------------------------------------------------
    | Profile Fields to request from /me
    |--------------------------------------------------------------------------
    */
    'profile_fields' => 'id,name,username,biography,followers_count,follows_count,media_count,profile_picture_url,website',

];
