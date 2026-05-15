<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-xl p-10 bg-white rounded-xl shadow-lg text-center">
            <h1 class="text-4xl font-bold mb-4">Expense Tracker</h1>
            <p class="text-gray-600 mb-6">Welcome to your project index page. Start tracking your expenses here.</p>
            <a href="/api/expenses" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Go to API</a>
        </div>
    </div>
</body>
</html>
