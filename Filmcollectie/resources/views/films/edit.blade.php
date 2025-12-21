<x-app-layout>
    <x-slot name="header">
        <h2>Edit Film</h2>
    </x-slot>

    <div>
        <form action="{{ route('films.update', $film) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Title</label>
                <input type="text" name="title" value="{{ $film->title }}" required>
            </div>

            <div>
                <label>Author</label>
                <input type="text" name="author" value="{{ $film->author }}" required>
            </div>

            <div>
                <label>Description</label>
                <textarea name="description">{{ $film->description }}</textarea>
            </div>

            <button type="submit">Update Film</button>
        </form>
    </div>
</x-app-layout>