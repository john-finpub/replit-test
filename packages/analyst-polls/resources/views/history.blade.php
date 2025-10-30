@props(['date' => null, 'limit' => 10])

@php
    use TradeEngine\AnalystPolls\Models\PollSnapshot;
    use Carbon\Carbon;
    
    $targetDate = $date ? Carbon::parse($date) : Carbon::yesterday();
    
    $snapshots = PollSnapshot::where('snapshot_date', $targetDate)
        ->orderBy('total_votes', 'desc')
        ->limit($limit)
        ->get();
@endphp

<div class="space-y-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white mb-1">Poll History</h2>
            <p class="text-slate-400">Results from {{ $targetDate->format('l, F j, Y') }}</p>
        </div>
        @if($snapshots->count() > 0)
            <span class="px-3 py-1 bg-slate-700 text-slate-300 text-sm rounded-full">
                {{ $snapshots->count() }} {{ Str::plural('poll', $snapshots->count()) }}
            </span>
        @endif
    </div>

    @if($snapshots->isEmpty())
        <div class="bg-slate-800 rounded-lg p-8 text-center border border-slate-700">
            <svg class="w-16 h-16 text-slate-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-slate-300 mb-2">No polls found</h3>
            <p class="text-slate-500">No poll results available for this date.</p>
        </div>
    @else
        <div class="grid gap-4">
            @foreach($snapshots as $snapshot)
                <x-analyst-polls::poll-history :snapshot="$snapshot" />
            @endforeach
        </div>
    @endif
</div>
