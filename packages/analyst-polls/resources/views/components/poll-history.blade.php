@props(['snapshot'])

<div class="bg-slate-800 rounded-lg p-5 border border-slate-700 hover:border-slate-600 transition">
    <div class="poll-header mb-4">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium text-slate-300">
                    {{ $snapshot->snapshot_date->format('M d, Y') }}
                </span>
            </div>
            <span class="text-xs text-slate-500">
                {{ $snapshot->total_votes }} {{ Str::plural('vote', $snapshot->total_votes) }}
            </span>
        </div>
        
        @php
            $action = (object) $snapshot->analyst_action_snapshot;
        @endphp
        
        <h3 class="text-lg font-semibold text-white mb-1">
            {{ $action->analyst_name }}
        </h3>
        <p class="text-slate-300">
            {{ $action->action_type }} on 
            <span class="font-mono text-green-400">${{ $action->ticker_symbol }}</span>
            @if(!empty($action->rating_change))
                <br>
                <span class="text-sm text-slate-400">{{ $action->rating_change }}</span>
            @endif
            @if(!empty($action->price_target))
                <br>
                <span class="text-sm text-slate-400">Price Target: ${{ number_format($action->price_target, 2) }}</span>
            @endif
        </p>
    </div>

    <div class="poll-results">
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-medium text-slate-200">
                {{ $snapshot->agree_percentage }}% Agreed
            </span>
            <span class="text-sm text-slate-400">
                Final Results
            </span>
        </div>
        <div class="w-full bg-slate-700 rounded-full h-2.5">
            <div class="bg-green-500 h-2.5 rounded-full transition-all duration-300" 
                 style="width: {{ $snapshot->agree_percentage }}%"></div>
        </div>
        
        <div class="mt-3 flex justify-between text-xs text-slate-400">
            <span>{{ $snapshot->agree_votes }} agreed</span>
            <span>{{ $snapshot->disagree_votes }} disagreed</span>
        </div>
    </div>
</div>
