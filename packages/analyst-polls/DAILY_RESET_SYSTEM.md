# Daily Poll Reset System

## Overview

The Analyst Polls package includes an automated daily reset system that:
1. **Archives** previous day's poll results
2. **Resets** all polls for fresh voting
3. **Syncs** new analyst actions from TrendSeekerMax API

## Database Schema

### Poll Snapshots Table

Stores historical poll results with:
- `snapshot_date` - The date of the archived results
- `total_votes`, `agree_votes`, `disagree_votes` - Vote counts
- `agree_percentage`, `disagree_percentage` - Calculated percentages
- `analyst_action_snapshot` - JSON snapshot of the analyst action details

## Commands

### 1. Manual Snapshot (with optional reset)

```bash
# Take snapshot of current poll results
php artisan analyst-polls:snapshot

# Snapshot with specific date
php artisan analyst-polls:snapshot --date=2025-10-30

# Snapshot AND reset polls
php artisan analyst-polls:snapshot --reset
```

### 2. Daily Reset (Automated)

```bash
# Full daily reset: snapshot + reset + sync new data
php artisan analyst-polls:reset-daily
```

This command:
1. Creates snapshots of yesterday's polls
2. Deletes all votes
3. Resets vote counters to 0
4. Syncs latest analyst actions from TrendSeekerMax

## Scheduling

The daily reset runs automatically at **8:30 AM EST** (before market opens at 9:30 AM).

Configured in `AnalystPollsServiceProvider`:

```php
$schedule->command('analyst-polls:reset-daily')
    ->dailyAt('08:30')
    ->timezone('America/New_York');
```

To run the Laravel scheduler in production, add to your cron:

```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Viewing Historical Data

### In Views

```blade
{{-- Show yesterday's results --}}
@include('analyst-polls::history', ['date' => now()->subDay()])

{{-- Show specific date with limit --}}
@include('analyst-polls::history', [
    'date' => '2025-10-30',
    'limit' => 20
])
```

### Web Interface

Navigate to `/polls/history` to view historical poll results with date navigation.

### Programmatically

```php
use TradeEngine\AnalystPolls\Models\PollSnapshot;
use Carbon\Carbon;

// Get snapshots for a specific date
$snapshots = PollSnapshot::where('snapshot_date', Carbon::yesterday())
    ->with('poll.analystAction')
    ->orderBy('total_votes', 'desc')
    ->get();

// Get all snapshots for a poll
$poll = Poll::find(1);
$history = $poll->snapshots()
    ->orderBy('snapshot_date', 'desc')
    ->get();
```

## How It Works

### Daily Workflow

```
Day 1 (Oct 29):
├─ Users vote on polls throughout the day
└─ Votes accumulate in database

Night (Oct 29 → Oct 30 at 8:30 AM EST):
├─ System creates snapshot with Oct 29 date
├─ Snapshot stores: total votes, percentages, analyst action data
├─ All votes are deleted
├─ Poll counters reset to 0
└─ New analyst actions synced from API

Day 2 (Oct 30):
├─ Users see fresh polls with 0 votes
├─ Users can view Oct 29 results at /polls/history
└─ Voting starts fresh

```

### Data Preservation

- **Current polls**: Always show today's live voting
- **Historical snapshots**: Permanent record of daily results
- **Analyst actions**: Preserved in snapshot JSON (even if original is updated)

## Testing

```bash
# Test snapshot creation
php artisan analyst-polls:snapshot --date=2025-10-30

# Verify snapshots were created
php artisan tinker
>>> PollSnapshot::count()
>>> PollSnapshot::latest()->first()

# Test full daily reset
php artisan analyst-polls:reset-daily

# Check polls were reset
>>> Poll::first()->total_votes_cached
>>> Vote::count()
```

## Production Considerations

1. **Timezone**: Ensure server timezone is set correctly for EST scheduling
2. **Backup**: Snapshots are permanent but consider regular database backups
3. **Performance**: Snapshots query is indexed on `snapshot_date` and `created_at`
4. **Cascade Deletes**: Deleting a poll will delete its snapshots (foreign key cascade)

## Customization

### Change Reset Time

Edit `AnalystPollsServiceProvider.php`:

```php
$schedule->command('analyst-polls:reset-daily')
    ->dailyAt('09:00')  // Change time here
    ->timezone('America/New_York');
```

### Keep Votes Instead of Deleting

Modify `SnapshotPollsCommand.php` to soft-delete or archive votes:

```php
// Instead of: DB::table('votes')->delete();
Vote::query()->update(['archived' => true]);
```

## Troubleshooting

**Snapshots not creating**:
- Check Laravel scheduler is running (`php artisan schedule:list`)
- Verify cron job is configured
- Run manually: `php artisan analyst-polls:reset-daily`

**Wrong timezone**:
- Check `config/app.php` timezone setting
- Verify server timezone: `date` command
- Update schedule timezone parameter

**Performance issues**:
- Add database indexes (already included in migration)
- Consider paginating historical views for large datasets
- Archive old snapshots to separate table if needed
