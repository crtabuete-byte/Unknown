<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="p-10 bg-gray-50">
    <h1 class="text-2xl font-bold mb-6">🎓 Student Management</h1>

    <!-- ADD STUDENT FORM -->
    <form action="/students/add" method="POST" class="mb-6">
        @csrf
        <div class="flex gap-2">
            <input type="number" name="id" placeholder="id" class="border p-2 rounded w-1/3" required>
            <input type="text" name="name" placeholder="Student Name" class="border p-2 rounded w-1/3" required>
            <input type="text" name="course" placeholder="Course" class="border p-2 rounded w-1/3" required>
            <button type="submit" class="bg-blue-500 text-white px-4 rounded">Add</button>
        </div>
    </form>

    <!-- STUDENT LIST TABLE -->
    <table class="w-full border-collapse border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Name</th>
                <th class="border p-2">Course</th>
                <th class="border p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td class="border p-2">{{ $s['id'] }}</td>
                <td class="border p-2">{{ $s['name'] }}</td>
                <td class="border p-2">{{ $s['course'] }}</td>
                <td class="border p-2 flex gap-2">
                    <!-- EDIT -->
                    <form action="/students/edit/{{ $s['id'] }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="id" value="{{ $s['id'] }}" class="border p-1 rounded w-32">
                        <input type="text" name="name" value="{{ $s['name'] }}" class="border p-1 rounded w-32">
                        <input type="text" name="course" value="{{ $s['course'] }}" class="border p-1 rounded w-32">
                        <button class="bg-green-500 text-white px-3 rounded">Update</button>
                    </form>
                    <!-- DELETE -->
                    <a href="/students/delete/{{ $s['id'] }}" class="bg-red-500 text-white px-3 py-1 rounded">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(session('success'))
        <p class="text-green-600 mt-4">{{ session('success') }}</p>
    @endif
</body>
</html>
