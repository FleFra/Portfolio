<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white">

        <div class="p-6 border-b border-gray-700">
            <h1 class="text-2xl font-bold text-red-500">
                Admin
            </h1>
        </div>

        <nav class="p-4 space-y-2">

            <a href="/admin/projects"
               class="block px-4 py-3 rounded hover:bg-gray-800">
                Projecten
            </a>

            <a href="/admin/skills"
               class="block px-4 py-3 rounded hover:bg-gray-800">
                Skills
            </a>

            <hr class="my-4 border-gray-700">

            <a href="/"
               class="block px-4 py-3 rounded hover:bg-gray-800">
                Portfolio bekijken
            </a>

        </nav>

    </aside>

    <!-- Inhoud -->
    <main class="flex-1 p-10">

        @yield('content')

    </main>

</div>

</body>
</html>