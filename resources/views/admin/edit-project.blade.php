<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Project bewerken</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-xl shadow">

    <h1 class="text-3xl font-bold mb-6">
        Project bewerken
    </h1>

    <form action="/admin/projects/{{ $project->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2">Titel</label>
            <input
                type="text"
                name="title"
                value="{{ $project->title }}"
                class="w-full border rounded p-3">
        </div>

        <div class="mb-4">
            <label class="block mb-2">Beschrijving</label>
            <textarea
                name="description"
                class="w-full border rounded p-3"
                rows="5">{{ $project->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-2">Github</label>
            <input
                type="text"
                name="github"
                value="{{ $project->github }}"
                class="w-full border rounded p-3">
        </div>

        <button class="bg-blue-600 text-white px-6 py-3 rounded">
            Opslaan
        </button>

    </form>

</div>

</body>
</html>