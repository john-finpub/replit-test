# Analyst Polls Package

[![Latest Version](https://img.shields.io/badge/version-1.0.0-blue.svg)](https://github.com/trade-engine/analyst-polls)
[![PHP Version](https://img.shields.io/badge/php-8.2%2B-purple.svg)](https://php.net)
[![Laravel Version](https://img.shields.io/badge/laravel-11.x-red.svg)](https://laravel.com)

A Laravel 11 package for interactive analyst upgrade/downgrade polls with real-time voting and social feed integration. Built for the Trade Engine platform.

## Features

- **Interactive Polls**: Agree/Disagree voting on analyst ratings
- **Real-time Updates**: Optimistic UI with 10-second polling fallback
- **External API Integration**: Auto-sync from TrendSeekerMax API
- **Smart Ticker Filtering**: Intersects upgrades with social/news sentiment
- **Guest Voting**: Cookie-based fingerprinting with IP deduplication
- **One Vote Per User**: Enforced via database constraints
- **Blade Components**: Drop-in `<x-analyst-poll-card>` component
- **Comprehensive Tests**: Pest PHP test suite included
- **Configurable**: Publishable config with feature flags

## Requirements

- PHP 8.2+
- Laravel 11.x
- MySQL 8.0+
- Composer 2.x

## Installation

### 1. Install via Composer

```bash
composer require trade-engine/analyst-polls
```

### 2. Publish Configuration & Migrations

```bash
php artisan vendor:publish --tag=analyst-polls-config
php artisan vendor:publish --tag=analyst-polls-migrations
php artisan vendor:publish --tag=analyst-polls-assets
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Configure Environment

Add these to your `.env` file:

```env
# TrendSeekerMax API Configuration
TRENDSEEKERMAX_API_BASE_URL=https://api.trendseekermax.com/v1
TRENDSEEKERMAX_API_TIMEOUT=30

# Poll Settings
ANALYST_POLLS_MAX_POLLS=3
ANALYST_POLLS_HOURS_BACK=24
ANALYST_POLLS_CLOSE_AFTER_HOURS=48

# Feature Flags
ANALYST_POLLS_GUEST_VOTING_ENABLED=true
ANALYST_POLLS_BROADCAST_ENABLED=false
ANALYST_POLLS_POINTS_PER_VOTE=10

# Rate Limiting
ANALYST_POLLS_RATE_LIMIT_VOTES=60
```

### 5. Schedule Sync Command

Add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
{
    $schedule->command('analyst-polls:sync')->hourly();
}
```

## Usage

### Display Polls in Your Feed

Use the feed include in any Blade template:

```blade
@include('analyst-polls::feed', ['limit' => 3])
```

Or use individual poll cards:

```blade
@foreach($polls as $poll)
    <x-analyst-polls::poll-card :poll="$poll" />
@endforeach
```

### Sync Analyst Actions

Manually trigger a sync from TrendSeekerMax API:

```bash
php artisan analyst-polls:sync
```

With custom parameters:

```bash
php artisan analyst-polls:sync --hours-back=48 --max-polls=5
```

### API Endpoints

#### List Active Polls

```http
GET /api/analyst-polls
```

Response:

```json
{
  "polls": [
    {
      "id": 1,
      "headline": "Goldman Sachs upgraded $AAPL from Neutral → Buy",
      "ticker": "AAPL",
      "source_firm": "Goldman Sachs",
      "total_votes": 150,
      "agree_votes": 108,
      "agree_percentage": 72.0,
      "disagree_percentage": 28.0,
      "status": "active"
    }
  ]
}
```

#### Submit Vote

```http
POST /api/analyst-polls/{poll}/vote
Content-Type: application/json

{
  "choice": "agree"
}
```

Response:

```json
{
  "message": "Vote recorded successfully!",
  "poll": {
    "id": 1,
    "total_votes": 151,
    "agree_votes": 109,
    "agree_percentage": 72.2,
    "disagree_percentage": 27.8
  }
}
```

## Configuration

Published config file at `config/analyst-polls.php`:

```php
return [
    'broadcast_enabled' => env('ANALYST_POLLS_BROADCAST_ENABLED', false),
    'guest_voting_enabled' => env('ANALYST_POLLS_GUEST_VOTING_ENABLED', true),
    'points_per_vote' => env('ANALYST_POLLS_POINTS_PER_VOTE', 10),
    'max_polls' => env('ANALYST_POLLS_MAX_POLLS', 3),
    'hours_back' => env('ANALYST_POLLS_HOURS_BACK', 24),
    'poll_close_after_hours' => env('ANALYST_POLLS_CLOSE_AFTER_HOURS', 48),
    // ... more options
];
```

## Testing

Run the Pest test suite:

```bash
cd packages/analyst-polls
composer test
```

Or use the Makefile:

```bash
make test
```

## Development with Replit

This package includes a complete demo Laravel application for instant preview in Replit.

### Quick Start in Replit

```bash
make setup   # Install dependencies and seed demo polls
make demo    # Start Laravel dev server on port 5000
```

Or manually:

```bash
cd example-app
composer install
php artisan migrate --force
php artisan serve --host=0.0.0.0 --port=5000
```

The demo app is already configured with the local package and includes 3 sample polls.

## Architecture

### Database Schema

**analyst_actions**
- Stores analyst upgrade/downgrade data from TrendSeekerMax API
- Indexed by ticker and acted_at for fast queries

**polls**
- One poll per analyst action
- Cached vote counts for performance (updated transactionally)
- Status: active or closed

**votes**
- Unique constraints prevent duplicate votes
- Supports both authenticated users and guest fingerprints
- IP hashing for additional deduplication

### Business Logic

1. **Sync Process**: Fetches upgrades/downgrades, filters by sentiment, creates polls
2. **Voting**: One vote per user/guest, transactional cache updates
3. **Real-time**: Optimistic UI + 10s polling (optional broadcast support)
4. **Guest Voting**: Signed cookies + IP hashing for deduplication

## Events

The package fires `VotedOnAnalystPoll` event on each vote:

```php
use TradeEngine\AnalystPolls\Events\VotedOnAnalystPoll;

Event::listen(VotedOnAnalystPoll::class, function ($event) {
    // $event->poll
    // $event->vote
    // $event->user
});
```

## Contributing

This package is part of the Trade Engine platform. For bugs or feature requests, contact the development team.

## License

MIT License. Copyright (c) 2024 Trade Engine.

## Credits

Developed by the Trade Engine team for use in Laravel + MySQL monolith applications.
