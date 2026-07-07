<!DOCTYPE html>
<html lang="nl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mijn Portfolio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#1f1f1f] text-white">

<!-- Navbar -->
<nav class="border-b border-red-500">

    <div class="max-w-7xl mx-auto flex justify-between items-center h-18 px-8">

        <h1 class="text-red-500 text-3xl font-bold">
            Fleur Spannenberg
        </h1>

        <div class="flex gap-10">
            <a href="#about" class="hover:text-red-500 transition">
                About
            </a>

            <a href="#projects" class="hover:text-red-500 transition">
                Projects
            </a>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="h-[85vh] flex flex-col justify-center items-center text-center">

    <h2 class="text-7xl font-bold uppercase text-red-500">
        Fleur Spannenberg
    </h2>

    <p class="text-3xl mt-4">
        Software Developer
    </p>

    <a href="#projects" class="mt-10 inline-block bg-red-500 hover:bg-red-600 px-8 py-3 rounded-xl transition">
    View My Work
    </a>

</section>

<!-- About -->
<section id="about" class="py-20">

    <div class="max-w-5xl mx-auto px-6 text-center">

        <h2 class="text-5xl font-bold text-red-500 mb-8">
            About Me
        </h2>

        <p class="text-lg text-gray-300 leading-8 max-w-3xl mx-auto">
            Hi, I’m Fleur — a 22-year-old software development student with a passion for cars, video games, and art. I'm currently a student at ROC van Twente in Enschede. At school we mostly focus on game development in Unity and c#. I also enjoy the creative side of game development; I know my way around Blender and Aseprite. Besides Game development I also have a love for photography and cars. I love going for drives and constantly fixing up the various ailments on my 26 year old Toyota Celica.
        </p>

    </div>

</section>



<!-- Skills -->
<section class="max-w-6xl mx-auto py-20">

    <h2 class="text-5xl font-bold text-red-500 mb-10">
        Skills
    </h2>

    <div class="space-y-6">

        @foreach($skills as $skill)

            <div>

                <div class="flex justify-between mb-2">

                    <span class="font-semibold">
                        {{ $skill->name }}
                    </span>

                    <span>
                        {{ $skill->level }}%
                    </span>

                </div>

                <div class="w-full bg-gray-700 rounded-full h-3">

                    <div
                        class="bg-red-500 h-3 rounded-full"
                        style="width: {{ $skill->level }}%">
                    </div>

                </div>

            </div>

        @endforeach

    </div>

</section>


<!-- Projecten -->
<section id = "projects" class="max-w-6xl mx-auto py-16 px-6">

    <h2 class="text-4xl font-bold text-center text-red-500 mb-10">
        Mijn Projecten
    </h2>

    <div class="grid md:grid-cols-2 gap-8">

        @forelse($projects as $project)

            <div class="bg-gray-800 rounded-xl p-6 shadow-lg">

                <h3 class="text-2xl font-bold text-white">
                    {{ $project->title }}
                </h3>

                <p class="mt-4 text-gray-300">
                    {{ $project->description }}
                </p>

                <div class="mt-6 flex gap-6">

                    @if($project->github)
                        <a
                            href="{{ $project->github }}"
                            target="_blank"
                            class="text-blue-400 hover:text-blue-300 transition"
                        >
                            GitHub
                        </a>
                    @endif

                </div>

            </div>

        @empty

            <div class="col-span-2 text-center text-gray-400">
                Er zijn nog geen projecten toegevoegd.
            </div>

        @endforelse

    </div>

</section>

<!-- Mail -->
<section id="contact" class="py-20 bg-[#1f1f1f]">

    <div class="max-w-3xl mx-auto px-6">

        <h2 class="text-5xl font-bold text-red-500 mb-10 text-center">
            Contact
        </h2>

        @if(session('success'))
            <div class="bg-green-600 text-white p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="/contact" method="POST" class="space-y-6">

            @csrf

            <div>
                <label class="block mb-2 text-white">Naam</label>
                <input
                    type="text"
                    name="name"
                    class="w-full rounded-lg p-3 bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-red-500"
                    required
                >
            </div>

            <div>
                <label class="block mb-2 text-white">E-mail</label>
                <input
                    type="email"
                    name="email"
                    class="w-full rounded-lg p-3 bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-red-500"
                    required
                >
            </div>

            <div>
                <label class="block mb-2 text-white">Bericht</label>
                <textarea
                    name="message"
                    rows="6"
                    class="w-full rounded-lg p-3 bg-gray-800 text-white border border-gray-700 focus:outline-none focus:border-red-500"
                    required
                ></textarea>
            </div>

            <button
                type="submit"
                class="bg-red-500 hover:bg-red-600 transition text-white px-8 py-3 rounded-lg"
            >
                Verstuur bericht
            </button>

        </form>

    </div>

</section>

</body>
</html>