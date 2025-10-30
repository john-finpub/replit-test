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
        </header>

        @include('analyst-polls::feed', ['limit' => 10])
    </div>

    <script>
        // Inline test to verify clicks are working
        document.addEventListener('DOMContentLoaded', function() {
            console.log('[INLINE] Page loaded, setting up click handler');
            
            document.addEventListener('click', function(e) {
                console.log('[INLINE] Click detected on:', e.target.tagName, e.target.className);
                
                if (e.target.classList.contains('vote-btn')) {
                    console.log('[INLINE] Vote button clicked!', e.target.dataset);
                    alert('Button clicked! Poll ID: ' + e.target.dataset.pollId + ', Choice: ' + e.target.dataset.choice);
                }
            });
        });
    </script>
    <script src="{{ asset('vendor/analyst-polls/js/polls.js') }}?v={{ time() }}"></script>
</body>
</html>
