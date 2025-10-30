<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analyst Polls Demo - Trade Engine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-4xl">
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Analyst Polls</h1>
            <p class="text-gray-600">Vote on analyst upgrade/downgrade recommendations</p>
        </header>

        <div class="mb-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4">Package Info</h2>
            <p class="text-gray-700 mb-2">This is a demo of the <code class="bg-gray-100 px-2 py-1 rounded">trade-engine/analyst-polls</code> Laravel package.</p>
            <p class="text-gray-600 text-sm">The package provides interactive polls for analyst ratings with real-time voting and optimistic UI updates.</p>
        </div>

        @include('analyst-polls::feed', ['limit' => 10])
    </div>

    <script src="{{ asset('vendor/analyst-polls/js/polls.js') }}"></script>
</body>
</html>
