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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-demo'),
        'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-demo'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'is_sanitized' => true,
        'is_3ds' => true,
    ],

    'llm' => [
        'provider' => env('LLM_PROVIDER', 'gemini'),
        'api_key' => env('LLM_API_KEY', ''),
        'base_url' => env('LLM_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        'model' => env('LLM_MODEL', 'gemini-3.5-flash-lite'),
        'fallback_models' => array_values(array_filter(array_map('trim', explode(',', env('LLM_FALLBACK_MODELS', 'gemini-3.1-flash-lite,gemini-3-flash-preview,gemini-3.8-flash'))))),
        'embedding_model' => env('LLM_EMBEDDING_MODEL', 'gemini-embedding-001'),
        'timeout' => (int) env('LLM_TIMEOUT', 15),
        'enable_in_testing' => false,
    ],

];
