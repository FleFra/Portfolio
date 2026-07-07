@extends('layouts.admin')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-3xl font-bold mb-6">
        Skill bewerken
    </h1>

    <form action="/admin/skills/{{ $skill->id }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">

            <label class="block mb-2 font-semibold">
                Naam
            </label>

            <input
                type="text"
                name="name"
                value="{{ $skill->name }}"
                class="w-full border rounded p-3"
            >

        </div>

        <div class="mb-6">

            <label class="block mb-2 font-semibold">
                Level
            </label>

            <input
                type="number"
                name="level"
                value="{{ $skill->level }}"
                min="0"
                max="100"
                class="w-full border rounded p-3"
            >

        </div>

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded"
        >
            Opslaan
        </button>

    </form>

</div>

@endsection