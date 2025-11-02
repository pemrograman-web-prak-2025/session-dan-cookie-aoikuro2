<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Review App</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">
    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="max-w-6xl mx-auto flex justify-between">
            <h1 class="font-bold text-yellow-400 text-xl">🎬 MovieReview</h1>
            <div>
                <a href="{{ route('movies.index') }}" class="text-gray-300 hover:text-yellow-400 mr-4">Movies</a>
                <form method="POST" action="{{ route('auth.logout') }}" class="inline">
                    @csrf
                    <button class="text-red-400 hover:text-red-300">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="p-6">
        @yield('content')
    </main>
</body>
</html>
