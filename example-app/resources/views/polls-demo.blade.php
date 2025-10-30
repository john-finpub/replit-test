<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analyst Polls - Trade Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-white mb-2">Analyst Polls</h1>
            <p class="text-slate-400">Vote on analyst upgrade/downgrade recommendations</p>
            <div class="mt-4">
                <a href="/polls/history" class="inline-block px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded transition">
                    📊 View Historical Results
                </a>
            </div>
        </header>

        @include('analyst-polls::feed', ['limit' => 10])
    </div>

    <script>
console.log('Analyst Polls Voting Script Loaded');

document.addEventListener('DOMContentLoaded', function() {
    console.log('Setting up voting handlers');
    
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    async function submitVote(pollId, choice) {
        console.log('Submitting vote:', { pollId, choice });
        const button = document.querySelector(`button[data-poll-id="${pollId}"][data-choice="${choice}"]`);
        const card = document.querySelector(`.analyst-poll-card[data-poll-id="${pollId}"]`);
        
        if (!button || !card) {
            console.error('Button or card not found!');
            return;
        }

        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        button.textContent = 'Submitting...';

        try {
            const response = await fetch(`/analyst-polls/${pollId}/vote`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ choice }),
            });

            const data = await response.json();
            console.log('Vote response:', data);

            if (response.ok) {
                updatePollCard(card, data.poll);
                showMessage(card, data.message, 'success');
            } else {
                showMessage(card, data.message || 'Failed to submit vote', 'error');
                button.disabled = false;
                button.classList.remove('opacity-50', 'cursor-not-allowed');
                button.textContent = choice.charAt(0).toUpperCase() + choice.slice(1);
            }
        } catch (error) {
            console.error('Vote submission error:', error);
            showMessage(card, 'Network error. Please try again.', 'error');
            button.disabled = false;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
            button.textContent = choice.charAt(0).toUpperCase() + choice.slice(1);
        }
    }

    function updatePollCard(card, pollData) {
        const resultsHtml = `
            <div class="poll-results mb-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm font-medium text-slate-200">
                        ${pollData.agree_percentage}% Agree
                    </span>
                    <span class="text-sm text-slate-400">
                        Based on ${pollData.total_votes} ${pollData.total_votes === 1 ? 'vote' : 'votes'}
                    </span>
                </div>
                <div class="w-full bg-slate-700 rounded-full h-2.5">
                    <div class="bg-green-500 h-2.5 rounded-full transition-all duration-300" 
                         style="width: ${pollData.agree_percentage}%"></div>
                </div>
            </div>
            <div class="poll-voted">
                <p class="text-sm text-slate-400 italic text-center">
                    You've already voted on this poll
                </p>
            </div>
        `;

        const emptyState = card.querySelector('.poll-empty-state');
        const results = card.querySelector('.poll-results');
        const actions = card.querySelector('.poll-actions');

        if (emptyState) emptyState.remove();
        if (results) results.remove();
        if (actions) actions.remove();

        const header = card.querySelector('.poll-header');
        header.insertAdjacentHTML('afterend', resultsHtml);
    }

    function showMessage(card, message, type = 'info') {
        const existingMessage = card.querySelector('.poll-message');
        if (existingMessage) existingMessage.remove();

        const colorClass = type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white';
        const messageHtml = `
            <div class="poll-message ${colorClass} px-4 py-2 rounded-md text-sm mb-3 transition-opacity duration-300">
                ${message}
            </div>
        `;

        card.querySelector('.poll-header').insertAdjacentHTML('afterend', messageHtml);

        setTimeout(() => {
            const msg = card.querySelector('.poll-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 300);
            }
        }, 3000);
    }

    // Click handler
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('vote-btn') || e.target.closest('.vote-btn')) {
            const button = e.target.classList.contains('vote-btn') ? e.target : e.target.closest('.vote-btn');
            const pollId = button.dataset.pollId;
            const choice = button.dataset.choice;

            console.log('Vote button clicked:', { pollId, choice });

            if (pollId && choice) {
                submitVote(pollId, choice);
            }
        }
    });

    console.log('Voting handlers set up successfully');
});
    </script>
</body>
</html>
