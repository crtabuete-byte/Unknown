<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="p-10 bg-gray-50">
    <h1 class="text-2xl font-bold mb-6">📖 Book Management</h1>

    <!-- ADD BOOK FORM -->
    <form action="/books/add" method="POST" class="mb-6 bg-white p-4 rounded shadow-md">
        @csrf
        <div class="grid grid-cols-4 gap-3">
            <input type="number" name="id" placeholder="Book ID" class="border p-2 rounded" required>
            <input type="text" name="title" placeholder="Book Title" class="border p-2 rounded" required>
            <input type="text" name="author" placeholder="Author" class="border p-2 rounded" required>
            <button type="submit" class="bg-blue-500 text-white px-4 rounded hover:bg-blue-600">Add</button>
        </div>
    </form>

    <!-- BOOK LIST TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="border p-2">Book ID</th>
                    <th class="border p-2">Title</th>
                    <th class="border p-2">Author</th>
                    <th class="border p-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr class="bg-white hover:bg-gray-50">
                    <!-- Display the same ID that was entered -->
                    <td class="border p-2">{{ $book['id'] }}</td>
                    <td class="border p-2">{{ $book['title'] }}</td>
                    <td class="border p-2">{{ $book['author'] }}</td>
                    <td class="border p-2">
                        <div class="flex flex-wrap gap-2">
                            <!-- EDIT -->
                            <form action="/books/edit/{{ $book['id'] }}" method="POST" class="flex gap-2">
                                @csrf
                                <!-- Show ID as read-only or editable if you prefer -->
                                <input type="number" name="id" value="{{ $book['id'] }}" class="border p-1 rounded w-20" editable>
                                <input type="text" name="title" value="{{ $book['title'] }}" class="border p-1 rounded w-32">
                                <input type="text" name="author" value="{{ $book['author'] }}" class="border p-1 rounded w-32">
                                <button class="bg-green-500 text-white px-3 rounded hover:bg-green-600">Update</button>
                            </form>
                            <!-- DELETE -->
                            <a href="/books/delete/{{ $book['id'] }}" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Delete</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif
</body>
</html>
