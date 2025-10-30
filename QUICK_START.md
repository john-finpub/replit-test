# Quick Start Guide - Daily Poll Archival

## What You Asked For ✅

> "Is the poll storing data someplace? So we can set it so that it saves data? We want the poll to reset with new choices every morning before the market opens. But we want users to be able to see the data the next day when they come in."

**Answer: YES!** Everything is now implemented and working.

## How It Works

### For Users
1. **Daily Voting**: Users vote on polls throughout the day
2. **Automatic Reset**: At 8:30 AM EST each morning, the system:
   - Saves yesterday's final results
   - Resets all polls to 0 votes
   - Pulls fresh analyst data
3. **View History**: Users click "📊 View Historical Results" to see past days

### For You (Admin)

#### View Today's Polls
Visit: `http://your-domain/`

#### View Historical Results
Visit: `http://your-domain/polls/history?date=2025-10-30`

#### Manual Snapshot (Optional)
```bash
# Save current results without resetting
php artisan analyst-polls:snapshot --date=2025-10-30

# Save AND reset polls
php artisan analyst-polls:snapshot --date=2025-10-30 --reset
```

#### Test Full Daily Reset
```bash
php artisan analyst-polls:reset-daily
```

## Data Storage

### Live Data (Today)
- **polls** table: Current active polls with vote counts
- **votes** table: Individual votes

### Historical Data (Archive)
- **poll_snapshots** table: Permanent record of daily results
  - Date
  - Final vote counts and percentages
  - Analyst action details (analyst name, ticker, rating change, etc.)

## Example Data Flow

### Day 1 (October 30)
```
9:00 AM  - Market opens, users start voting
          Poll #1: "JP Morgan on $NVDA Hold → Overweight"
          Votes: 0 agree, 0 disagree

3:00 PM  - Throughout the day...
          Votes: 75 agree, 25 disagree (75% agree)

4:00 PM  - Market closes
          Final: 120 votes total, 90 agree, 30 disagree (75% agree)
```

### Night (October 30 → October 31, 8:30 AM EST)
```
8:30 AM  - Automated system runs:
          1. Creates snapshot for Oct 30
             - Saves: 120 votes, 75% agree, 25% disagree
             - Saves: Poll details, analyst info, ticker
          2. Deletes all votes
          3. Resets counters to 0
          4. Syncs new analyst actions from API
```

### Day 2 (October 31)
```
9:00 AM  - Market opens
          - All polls show 0 votes (fresh start)
          - Users can vote again
          - Historical page shows Oct 30 results: 75% agreed

Throughout day:
          - Users vote on today's polls
          - Can view yesterday's results anytime
```

## Production Setup

### Enable Automatic Daily Reset

Add this to your server's crontab:
```bash
crontab -e
```

Add this line:
```
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

That's it! The system will automatically run the daily reset at 8:30 AM EST.

### Customize Reset Time

Edit: `packages/analyst-polls/src/AnalystPollsServiceProvider.php`

Find this line and change the time:
```php
$schedule->command('analyst-polls:reset-daily')
    ->dailyAt('08:30')  // <- Change this (24-hour format)
    ->timezone('America/New_York');
```

## Verify It's Working

### Check Snapshots
```bash
php artisan tinker
>>> PollSnapshot::count()  // Should show number of snapshots
>>> PollSnapshot::latest()->first()  // See most recent snapshot
```

### Check Polls Reset
```bash
>>> Poll::first()->total_votes_cached  // Should be 0 after reset
>>> Vote::count()  // Should be 0 after reset
```

## Current Status

✅ Database table created (`poll_snapshots`)  
✅ Commands working (`analyst-polls:snapshot`, `analyst-polls:reset-daily`)  
✅ Schedule configured (8:30 AM EST daily)  
✅ History view created (`/polls/history`)  
✅ Sample snapshots created from today's votes  
✅ All tested and functional  

## Files You Can Review

- `DAILY_ARCHIVAL_SUMMARY.md` - Detailed implementation summary
- `packages/analyst-polls/DAILY_RESET_SYSTEM.md` - Technical documentation
- `replit.md` - Full project documentation

## Questions?

**Q: Can I change when polls reset?**  
A: Yes, edit the schedule time in `AnalystPollsServiceProvider.php`

**Q: How far back does history go?**  
A: Forever! Snapshots are permanent (unless you manually delete them)

**Q: Can users see real-time updates?**  
A: Yes for today's polls. Historical polls show final results (read-only)

**Q: What if I want to keep votes instead of deleting?**  
A: Edit `SnapshotPollsCommand.php` to archive instead of delete

**Q: Can I export historical data?**  
A: Not yet, but easy to add CSV/PDF export if needed

## That's It!

Your polls now automatically:
1. ✅ Save results every day
2. ✅ Reset for fresh voting
3. ✅ Let users view history
4. ✅ Run on autopilot

**Everything is working and ready to use!**
