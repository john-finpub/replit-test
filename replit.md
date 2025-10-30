# Trade Engine Analyst Polls - Laravel Package

## Project Overview
Production-ready Laravel 11 package (PHP 8.2+) implementing interactive Analyst Agree/Disagree polls for a Trade Engine social feed. Drop-in compatible with existing Laravel + MySQL monoliths.

## Current Status
✅ **Fully functional** with voting, daily archival, and historical data viewing  
✅ Running in Replit development environment  
✅ Dark slate theme matching financial platform aesthetic  
✅ Complete test coverage with Pest  

## Recent Changes (October 30, 2025)

### Daily Archival System Implementation
- Added `poll_snapshots` table for historical data storage
- Created `SnapshotPollsCommand` for manual archival
- Created `ResetDailyPollsCommand` for automated daily reset
- Scheduled daily reset at 8:30 AM EST (before market opens)
- Built history view UI at `/polls/history` with date navigation
- Added snapshot relationship to Poll model

### Voting System
- Resolved JavaScript loading issues with inline voting script
- Voting fully functional with optimistic UI updates
- Vote deduplication working for authenticated and guest users
- Real-time percentage updates after voting

### UI/UX
- Dark slate theme (bg-slate-900/800) with green/red action buttons
- Removed package info banner as requested
- Added "📊 View Historical Results" button to main page
- Historical results show final vote percentages and counts

## Project Structure

```
packages/analyst-polls/
├── config/
│   └── analyst-polls.php
├── database/
│   └── migrations/
│       ├── 2024_01_01_000001_create_analyst_actions_table.php
│       ├── 2024_01_01_000002_create_polls_table.php
│       ├── 2024_01_01_000003_create_votes_table.php
│       └── 2024_01_01_000004_create_poll_snapshots_table.php
├── src/
│   ├── Console/Commands/
│   │   ├── SyncAnalystActions.php
│   │   ├── SnapshotPollsCommand.php
│   │   └── ResetDailyPollsCommand.php
│   ├── Http/Controllers/
│   │   └── PollController.php
│   ├── Models/
│   │   ├── AnalystAction.php
│   │   ├── Poll.php
│   │   ├── PollSnapshot.php
│   │   └── Vote.php
│   ├── Jobs/
│   │   └── FetchAnalystActions.php
│   └── AnalystPollsServiceProvider.php
├── resources/
│   └── views/
│       ├── components/
│       │   ├── poll-card.blade.php
│       │   └── poll-history.blade.php
│       ├── feed.blade.php
│       └── history.blade.php
├── tests/
│   └── Feature/
│       └── VotingTest.php
├── DAILY_RESET_SYSTEM.md
└── README.md

example-app/
├── resources/views/
│   ├── polls-demo.blade.php (main voting page)
│   └── polls-history.blade.php (historical results)
└── routes/web.php
```

## Key Features

### Core Functionality
- Interactive Agree/Disagree voting on analyst rating changes
- TrendSeekerMax API integration for analyst action data
- Authenticated + guest voting with deduplication (fingerprint + IP hash)
- Real-time vote percentage updates
- CSRF protection and rate limiting

### Daily Archival System
- Automatic snapshots of poll results before market opens (8:30 AM EST)
- Historical data preservation in `poll_snapshots` table
- Daily reset of votes and counters for fresh voting
- Historical results viewer with date navigation

### Security
- Guest fingerprint tracking (mandatory)
- IP hash logging for audit trail
- Database constraints prevent duplicate votes
- Race condition handling in vote submission

### Testing
- Pest test suite covering voting, deduplication, constraints
- Edge case testing for concurrent votes
- Database integrity tests

## Database Schema

### Tables
1. **analyst_actions** - Source data from TrendSeekerMax API
2. **polls** - Active polls with cached vote counts
3. **votes** - Individual votes (user_id or guest_fingerprint + IP hash)
4. **poll_snapshots** - Historical daily results archive

### Key Relationships
- Poll → AnalystAction (belongs to)
- Poll → Votes (has many)
- Poll → PollSnapshots (has many)
- PollSnapshot → Poll (belongs to)

## Commands

### Data Sync
```bash
php artisan analyst-polls:sync  # Sync analyst actions from API (runs hourly)
```

### Archival & Reset
```bash
php artisan analyst-polls:snapshot [--date=YYYY-MM-DD] [--reset]
php artisan analyst-polls:reset-daily  # Full daily reset (automated)
```

### Testing
```bash
cd packages/analyst-polls && ./vendor/bin/pest
```

## Routes

### Web
- `GET /` - Main voting page
- `GET /polls/history` - Historical results (query param: `?date=YYYY-MM-DD`)

### API
- `POST /analyst-polls/{poll}/vote` - Submit vote (JSON: `{"choice": "agree|disagree"}`)

## Environment Variables

Required:
- `TRENDSEEKERMAX_API_KEY` - API key for analyst data
- `SESSION_SECRET` - Laravel session security (auto-configured in Replit)

Optional:
- `TRENDSEEKERMAX_API_URL` - Custom API endpoint (defaults to production)

## Workflow

Current configured workflow:
- **Laravel Dev Server**: `php artisan serve --host=0.0.0.0 --port=5000`
- Runs on port 5000 for web preview

## User Preferences

### UI/Design
- Dark slate theme (bg-slate-900/800) for financial platform aesthetic
- Green buttons for "Agree" actions
- Red buttons for "Disagree" actions
- No package info banners or promotional content
- Clean, minimal design focused on voting

### Data Management
- Daily poll reset before market opens (8:30 AM EST)
- Historical data preservation for trend analysis
- Users can review past voting results

## Known Issues & Solutions

### JavaScript Loading
- **Issue**: External JavaScript files not executing in browser
- **Solution**: Voting logic embedded as inline `<script>` in blade template
- **Status**: Working as expected
- **Future**: May investigate Laravel Mix/Vite asset pipeline for production

### External File Loading
- External `polls.js` file served correctly (HTTP 200) but not executed by browser
- Root cause unclear (possibly iframe/proxy related in Replit environment)
- Workaround with inline JavaScript is production-viable

## Development Notes

### Testing the Daily Reset
```bash
# Manually test snapshot creation
php artisan analyst-polls:snapshot --date=2025-10-30

# Test full reset (snapshots + deletes votes + syncs)
php artisan analyst-polls:reset-daily

# Verify in tinker
php artisan tinker
>>> PollSnapshot::count()
>>> Poll::first()->total_votes_cached  # Should be 0 after reset
```

### Scheduling in Production
Add to cron for automated daily reset:
```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## Documentation

- `README.md` - Package installation and usage
- `DAILY_RESET_SYSTEM.md` - Detailed archival system documentation
- `DAILY_ARCHIVAL_SUMMARY.md` - User-friendly implementation summary

## Next Session Reminders

1. **Production Deployment**: Consider Laravel Mix/Vite for asset compilation
2. **Cron Setup**: Configure cron job for `schedule:run` in production
3. **Analytics**: Optional - add charts/graphs to history view
4. **Export**: Optional - CSV/PDF export of poll results
5. **Email Digest**: Optional - daily summary emails

## Architecture Decisions

### Why Inline JavaScript?
- External JS file loading issues in Replit environment
- Inline approach works reliably across all browsers
- Simpler deployment (no build step required)
- Trade-off: Slightly larger HTML, but negligible for this use case

### Why Daily Reset Instead of Continuous?
- Financial platform context: analysts make calls before market opens
- Community sentiment should reset daily for unbiased voting
- Historical data preserved for trend analysis
- Matches typical trading day cycle

### Why MySQL Over Other Databases?
- Package designed for drop-in compatibility with existing Laravel monoliths
- Most Laravel apps use MySQL/MariaDB
- Strong ACID guarantees for vote integrity
- Excellent performance for this read-heavy workload

## Session History

- Session 1: Initial package structure, voting system, dark theme
- Session 2: JavaScript debugging, inline script implementation
- Session 3: Daily archival system, historical data viewing, documentation
