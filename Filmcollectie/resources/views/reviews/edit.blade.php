<x-app-layout>
    <x-slot name="header">
        <h2>Edit Review</h2>
    </x-slot>

    <div>
        <form action="{{ route('reviews.update', $review) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Rating (1-10)</label>
                <input type="number" name="rating" value="{{ $review->rating }}" min="1" max="10" required>
            </div>

            <div>
                <label>Comment</label>
                <textarea name="comment">{{ $review->comment }}</textarea>
            </div>

            <button type="submit">Update Review</button>
        </form>
    </div>
</x-app-layout>