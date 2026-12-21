<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_LOGIN_URI'),
        'review_url' => env('GOOGLE_REVIEW_URL', 'https://maps.app.goo.gl/7eWofigTwTfLXbxX6'),
        'site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    ],
    // Redes sociales del salón (se muestran en el pie de página y se le avisan a Google)
    'redes' => array_filter([
        'instagram' => env('REDES_INSTAGRAM', 'https://www.instagram.com/beautybonita_studio/'),
        'facebook'  => env('REDES_FACEBOOK'),
        'tiktok'    => env('REDES_TIKTOK'),
        'whatsapp'  => env('REDES_WHATSAPP', 'https://wa.me/524494049194'),
    ]),
    'stripe' => [
        'secret' => env('STRIPE_SECRET'),
        'key' => env('STRIPE_KEY'), // opcional (pk_)
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'), // opcional
    ],


];
