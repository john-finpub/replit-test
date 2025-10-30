console.log('Analyst Polls JS file executing');

document.addEventListener('DOMContentLoaded', function() {
    console.log('Analyst Polls DOMContentLoaded fired');
    const POLL_REFRESH_INTERVAL = 10000;
    let pollRefreshTimer = null;

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    }

    async function submitVote(pollId, choice) {
        console.log('submitVote called:', { pollId, choice });
        const button = document.querySelector(`button[data-poll-id="${pollId}"][data-choice="${choice}"]`);
        const card = document.querySelector(`.analyst-poll-card[data-poll-id="${pollId}"]`);
        
        console.log('Elements found:', { button, card });
        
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

    async function refreshPollData() {
        try {
            const response = await fetch('/analyst-polls?limit=10', {
                headers: { 'Accept': 'application/json' }
            });

            if (response.ok) {
                const data = await response.json();
                updatePollsFromData(data.polls);
            }
        } catch (error) {
            console.error('Poll refresh error:', error);
        }
    }

    function updatePollsFromData(polls) {
        polls.forEach(pollData => {
            const card = document.querySelector(`.analyst-poll-card[data-poll-id="${pollData.id}"]`);
            if (!card) return;

            const resultsDiv = card.querySelector('.poll-results');
            if (resultsDiv) {
                const percentageSpan = resultsDiv.querySelector('.text-sm.font-medium');
                const votesSpan = resultsDiv.querySelector('.text-sm.text-gray-500');
                const progressBar = resultsDiv.querySelector('.bg-green-500');

                if (percentageSpan) percentageSpan.textContent = `${pollData.agree_percentage}% Agree`;
                if (votesSpan) votesSpan.textContent = `Based on ${pollData.total_votes} ${pollData.total_votes === 1 ? 'vote' : 'votes'}`;
                if (progressBar) progressBar.style.width = `${pollData.agree_percentage}%`;
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('vote-btn') || e.target.closest('.vote-btn')) {
            const button = e.target.classList.contains('vote-btn') ? e.target : e.target.closest('.vote-btn');
            const pollId = button.dataset.pollId;
            const choice = button.dataset.choice;

            console.log('Vote button clicked:', { pollId, choice, button });

            if (pollId && choice) {
                submitVote(pollId, choice);
            }
        }
    });

    if (!pollRefreshTimer) {
        pollRefreshTimer = setInterval(refreshPollData, POLL_REFRESH_INTERVAL);
    }

    window.addEventListener('beforeunload', function() {
        if (pollRefreshTimer) {
            clearInterval(pollRefreshTimer);
        }
    });
});
