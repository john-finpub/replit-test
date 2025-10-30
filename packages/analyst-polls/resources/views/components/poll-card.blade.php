@props(['poll'])

<div class="analyst-poll-card bg-slate-800 shadow-lg rounded-lg p-6 mb-4 border border-slate-700" data-poll-id="{{ $poll->id }}">
    <div class="poll-header mb-4">
        <h3 class="text-lg font-semibold text-white">
            {{ $poll->analystAction->formatted_headline }}
        </h3>
        <p class="text-sm text-slate-400 mt-1">
            {{ $poll->analystAction->acted_at->diffForHumans() }}
        </p>
    </div>

    @if($poll->total_votes_cached > 0)
        <div class="poll-results mb-4">
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-medium text-slate-200">
                    {{ $poll->agree_percentage }}% Agree
                </span>
                <span class="text-sm text-slate-400">
                    Based on {{ $poll->total_votes_cached }} {{ Str::plural('vote', $poll->total_votes_cached) }}
                </span>
            </div>
            <div class="w-full bg-slate-700 rounded-full h-2.5">
                <div class="bg-green-500 h-2.5 rounded-full transition-all duration-300" 
                     style="width: {{ $poll->agree_percentage }}%"></div>
            </div>
        </div>
    @else
        <div class="poll-empty-state mb-4">
            <p class="text-sm text-slate-400 italic">
                Be the first to share your opinion!
            </p>
        </div>
    @endif

    @if($poll->isActive() && !$poll->hasVoted(auth()->id(), request()->cookie('analyst_poll_fp')))
        <div class="poll-actions flex gap-3">
            <button 
                class="vote-btn flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded transition duration-200"
                data-choice="agree"
                data-poll-id="{{ $poll->id }}"
            >
                Agree
            </button>
            <button 
                class="vote-btn flex-1 bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded transition duration-200"
                data-choice="disagree"
                data-poll-id="{{ $poll->id }}"
            >
                Disagree
            </button>
        </div>
    @elseif($poll->hasVoted(auth()->id(), request()->cookie('analyst_poll_fp')))
        <div class="poll-voted">
            <p class="text-sm text-slate-400 italic text-center">
                You've already voted on this poll
            </p>
        </div>
    @else
        <div class="poll-closed">
            <p class="text-sm text-slate-400 italic text-center">
                This poll is closed
            </p>
        </div>
    @endif
</div>
