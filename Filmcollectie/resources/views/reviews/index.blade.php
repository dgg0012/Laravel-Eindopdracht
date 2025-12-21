<x-app-layout>
    <x-slot name="header">
        <h2>Reviews</h2>
    </x-slot>

    <div>
        <a href="{{ route('reviews.create') }}">Write Review</a>

        <ul>
            @foreach ($reviews as $review)
                <li>
                    <strong>{{ $review->user->name }}</strong> rated {{ $review->rating }}/10
                    <p>{{ $review->comment }}</p>

                    <a href="{{ route('reviews.edit', $review) }}">Edit</a>

                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>