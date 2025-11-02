<x-app-layout>
    <!-- Fietsen Sectie -->
    <div class="flex flex-col items-center justify-center">
        @if ($tag)
            <x-heading>{{ $tag->name }} blogposts</x-heading>
        @else
            <x-heading>Recente blogposts</x-heading>
        @endif
        <div class="grid grid-cols-1 gap-y-4 place-items-center items-stretch w-11/12 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($blogposts as $blogpost)
                <x-grid-item :blogpost="$blogpost"></x-grid-item>
            @endforeach
        </div>
    </div>
</x-app-layout>
