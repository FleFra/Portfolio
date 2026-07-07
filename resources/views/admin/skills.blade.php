@extends('layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Skills beheren
</h1>

<form action="/admin/skills" method="POST" class="bg-white p-6 rounded-xl shadow mb-8">

    @csrf

    <div class="mb-4">
        <label class="block mb-2 font-semibold">Skill</label>
        <input
            type="text"
            name="name"
            class="w-full border rounded p-3"
        >
    </div>

    <div class="mb-6">
        <label class="block mb-2 font-semibold">Level (%)</label>
        <input
            type="number"
            name="level"
            min="0"
            max="100"
            class="w-full border rounded p-3"
        >
    </div>

    <button class="bg-blue-600 text-white px-6 py-3 rounded">
        Toevoegen
    </button>

</form>

<h2 class="text-2xl font-bold mb-4">
    Alle skills
</h2>

@foreach($skills as $skill)

<div class="bg-white p-4 rounded shadow mb-3 flex justify-between items-center">

    <div>
        <h3 class="font-bold">
            {{ $skill->name }}
        </h3>

        <p>
            {{ $skill->level }}%
        </p>
    </div>

    <div class="flex gap-3">

        <a
            href="/admin/skills/{{ $skill->id }}/edit"
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
        >
            Bewerken
        </a>

        <form action="/admin/skills/{{ $skill->id }}" method="POST">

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

@endforeach

@endsection