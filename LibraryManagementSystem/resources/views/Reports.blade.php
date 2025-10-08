<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-6">📈 Reports</h1>

    <h2 class="text-lg font-semibold mb-2">Borrowed Books</h2>
    <ul class="mb-6 list-disc ml-6">
        @foreach($borrowed as $b)
        <li>{{ $b['book'] }} - Borrowed by {{ $b['borrower'] }} (Due: {{ $b['due_date'] }})</li>
        @endforeach
    </ul>

    <h2 class="text-lg font-semibold mb-2">Overdue Books</h2>
    <ul class="list-disc ml-6">
        @foreach($overdue as $o)
        <li>{{ $o['book'] }} - {{ $o['borrower'] }} ({{ $o['days_overdue'] }} days overdue)</li>
        @endforeach
    </ul>
</body>
</html>
