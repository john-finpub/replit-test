<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analyst Polls - Historical Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="mb-6">
            <h1 class="text-4xl font-bold text-white mb-2">Analyst Polls</h1>
            <p class="text-slate-400">Historical voting results</p>
            <div class="mt-4 flex gap-2">
                <a href="/" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded transition">
                    ← Today's Polls
                </a>
                <a href="/polls/history?date={{ now()->subDays(1)->toDateString() }}" 
                   class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded transition">
                    Yesterday
                </a>
                <a href="/polls/history?date={{ now()->subDays(2)->toDateString() }}" 
                   class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded transition">
                    2 Days Ago
                </a>
            </div>
        </div>

        @include('analyst-polls::history', [
            'date' => request('date'),
            'limit' => 20
        ])
    </div>
</body>
</html>
