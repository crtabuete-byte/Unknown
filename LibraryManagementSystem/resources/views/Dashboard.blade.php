<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="p-10 bg-gray-50">
    <h1 class="text-2xl font-bold mb-6">📊 Library Dashboard</h1>
    <div class="grid grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded shadow text-center">
            <h3>Total Books</h3>
            <p class="text-2xl font-bold text-blue-600">{{ $totalBooks }}</p>
        </div>
        <div class="bg-white p-5 rounded shadow text-center">
            <h3>Borrowed Books</h3>
            <p class="text-2xl font-bold text-green-600">{{ $borrowedBooks }}</p>
        </div>
        <div class="bg-white p-5 rounded shadow text-center">
            <h3>Total Users</h3>
            <p class="text-2xl font-bold text-purple-600">{{ $totalUsers }}</p>
        </div>
    </div>
</body>
</html>
