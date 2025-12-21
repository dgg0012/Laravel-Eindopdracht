<x-app-layout>
    <x-slot name="header">
        <h2>{{ $film->title }}</h2>
    </x-slot>

    <div>
        <p><strong>Author:</strong> {{ $film->author }}</p>
        <p><strong>Description:</strong> {{ $film->description }}</p>

        <a href="{{ route('films.edit', $film) }}">Edit Film</a>
        <form method="POST" action="{{ route('films.destroy', $film) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button>Delete Film</button>
        </form>
        <a href="{{ route('films.index') }}">Back to List</a>
    </div>
</x-app-layout>