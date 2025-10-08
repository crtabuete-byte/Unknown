<!DOCTYPE html>
<html>
<head>
    <title>Return</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-6">📋 Return Records</h1>

    <table class="w-full border-collapse border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">Student ID</th>
                <th class="border p-2">Book Title</th>
                <th class="border p-2">Return Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td class="border p-2">{{ $record['student_id'] }}</td>
                <td class="border p-2">{{ $record['book_title'] }}</td>
                <td class="border p-2">{{ $record['status'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
