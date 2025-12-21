<x-app-layout>
    <x-slot name="header">
        <h2>Add New Film</h2>
    </x-slot>

    <div>
        <form action="{{ route('films.store') }}" method="POST">
            @csrf
            <div>
                <label>Title</label>
                <input type="text" name="title" required>
            </div>

            <div>
                <label>Author</label>
                <input type="text" name="author" required>
            </div>

            <div>
                <label>Description</label>
                <textarea name="description"></textarea>
            </div>

            <button type="submit">Save Film</button>
        </form>
    </div>
</x-app-layout>