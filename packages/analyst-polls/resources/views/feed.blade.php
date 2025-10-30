@php
    $limit = $limit ?? 3;
    $polls = \TradeEngine\AnalystPolls\Models\Poll::with('analystAction')
        ->active()
        ->recent()
        ->limit($limit)
        ->get();
@endphp

<div class="analyst-polls-feed" id="analyst-polls-feed">
    @if($polls->count() > 0)
        @foreach($polls as $poll)
            <x-analyst-polls::poll-card :poll="$poll" />
        @endforeach
    @else
        <div class="empty-state bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
            <p class="text-gray-600 text-lg mb-2">No active polls at the moment</p>
            <p class="text-gray-500 text-sm">Check back soon for new analyst ratings to vote on!</p>
        </div>
    @endif
</div>

@push('scripts')
<script src="{{ asset('vendor/analyst-polls/js/polls.js') }}"></script>
@endpush
