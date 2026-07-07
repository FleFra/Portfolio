@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-3xl font-bold mb-6">
        Nieuw project toevoegen
    </h1>

    <form action="/admin/projects" method="POST">

        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Titel</label>
            <input
                type="text"
                name="title"
                class="w-full border rounded-lg p-3"
            >
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Beschrijving</label>
            <textarea
                name="description"
                rows="5"
                class="w-full border rounded-lg p-3"
            ></textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Github</label>
            <input
                type="text"
                name="github"
                class="w-full border rounded-lg p-3"
            >
        </div>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
            Opslaan
        </button>

    </form>

    <hr class="my-10">

    <h2 class="text-2xl font-bold mb-6">
        Alle projecten
    </h2>

    @forelse($projects as $project)

        <div class="border rounded-lg p-4 mb-4">

            <h3 class="text-xl font-bold">
                {{ $project->title }}
            </h3>

            <p class="mt-2 text-gray-600">
                {{ $project->description }}
            </p>

            <div class="mt-4 flex gap-4">

                <a
                    href="/admin/projects/{{ $project->id }}/edit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
                >
                    Bewerken
                </a>

                <form action="/admin/projects/{{ $project->id }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded"
                    >
                        Verwijderen
                    </button>

                </form>

            </div>

        </div>

    @empty

        <p class="text-gray-500">
            Er zijn nog geen projecten.
        </p>

    @endforelse

</div>

@endsection