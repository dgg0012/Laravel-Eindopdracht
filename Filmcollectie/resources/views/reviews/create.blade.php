<x-app-layout>
    <x-slot name="header">
        <h2>Write Review</h2>
    </x-slot>

    <div>
        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf

            <div>
                <label>Film</label>
                <select name="film_id" required>
                    @foreach ($films as $film)
                        <option value="{{ $film->id }}">{{ $film->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Rating (1-10)</label>
                <input type="number" name="rating" min="1" max="10" required>
            </div>

            <div>
                <label>Comment</label>
                <textarea name="comment"></textarea>
            </div>

            <button type="submit">Submit Review</button>
        </form>
    </div>
</x-app-layout>