<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">
    <form action="/login" method="POST" class="bg-white p-6 rounded shadow-md w-80">
        @csrf
        <h2 class="text-xl font-bold mb-4 text-center">Library Login</h2>
        <input type="text" name="username" placeholder="Username" class="w-full p-2 mb-3 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 mb-3 border rounded" required>
        @if(session('error'))
            <p class="text-red-500 text-sm mb-2">{{ session('error') }}</p>
        @endif
        <button type="submit" class="bg-blue-500 text-white w-full py-2 rounded hover:bg-blue-600">Login</button>
        <a href="#" class="block text-sm text-blue-500 mt-3 text-center">Forgot Password?</a>
    </form>
</body>
</html>
