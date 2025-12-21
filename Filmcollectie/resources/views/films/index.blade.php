<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Films
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto">
        <a href="{{ route('films.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Add Film
        </a>

        <div class="mt-4 space-y-4">
            @foreach ($films as $film)
                <div class="p-4 border rounded">
                    <h3 class="text-lg font-bold">{{ $film->title }}</h3>
                    <p>{{ $film->description }}</p>

                    <div class="mt-2 space-x-2">
                        <a href="{{ route('films.show', $film) }}"
                           class="text-blue-600">View</a>

                        <a href="{{ route('films.edit', $film) }}"
                           class="text-yellow-600">Edit</a>

                        <form method="POST"
                              action="{{ route('films.destroy', $film) }}"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>