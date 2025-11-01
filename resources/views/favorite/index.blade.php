<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Favorite Movies</h2>
    <ul>
        @forelse($favorites as $film)
            <li>{{ $film }}</li>
        @empty
            <li>No favorite movies yet.</li>
        @endforelse
    </ul>
</x-app-layout>
