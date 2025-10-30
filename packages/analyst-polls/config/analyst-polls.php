<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Broadcast Configuration
    |--------------------------------------------------------------------------
    |
    | Enable real-time broadcasting of poll vote updates via Laravel Echo/Pusher.
    | If disabled, the frontend will fall back to polling every 10 seconds.
    |
    */
    'broadcast_enabled' => env('ANALYST_POLLS_BROADCAST_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Guest Voting
    |--------------------------------------------------------------------------
    |
    | Allow non-authenticated users to vote on polls using fingerprinting
    | (signed cookie + IP hash) for deduplication.
    |
    */
    'guest_voting_enabled' => env('ANALYST_POLLS_GUEST_VOTING_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Gamification Points
    |--------------------------------------------------------------------------
    |
    | Points awarded per vote for future gamification features.
    |
    */
    'points_per_vote' => env('ANALYST_POLLS_POINTS_PER_VOTE', 10),

    /*
    |--------------------------------------------------------------------------
    | Poll Sync Configuration
    |--------------------------------------------------------------------------
    |
    | Maximum number of active polls to maintain and hours to look back
    | when syncing analyst actions from TrendSeekerMax API.
    |
    */
    'max_polls' => env('ANALYST_POLLS_MAX_POLLS', 3),
    'hours_back' => env('ANALYST_POLLS_HOURS_BACK', 24),

    /*
    |--------------------------------------------------------------------------
    | Poll Lifecycle
    |--------------------------------------------------------------------------
    |
    | Hours until a poll is automatically closed (made read-only).
    |
    */
    'poll_close_after_hours' => env('ANALYST_POLLS_CLOSE_AFTER_HOURS', 48),

    /*
    |--------------------------------------------------------------------------
    | TrendSeekerMax API
    |--------------------------------------------------------------------------
    |
    | Base URL and endpoints for external analyst action data.
    |
    */
    'api' => [
        'base_url' => env('TRENDSEEKERMAX_API_BASE_URL', 'https://api.trendseekermax.com/v1'),
        'endpoints' => [
            'upgrades_downgrades' => '/get_upgrade_downgrade_all',
            'social_sentiment' => '/get_stock_social_sentiment_all',
            'news_sentiment' => '/get_news_sentiment_all',
        ],
        'timeout' => env('TRENDSEEKERMAX_API_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Throttle limits for voting API (requests per minute).
    |
    */
    'rate_limit' => [
        'votes' => env('ANALYST_POLLS_RATE_LIMIT_VOTES', 60),
    ],
];
