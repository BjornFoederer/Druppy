@props(['blogpost'])

<div class="min-h-96 w-11/12 bg-lightBlue rounded-xl border-2 hover:border-2 hover:border-customBlue/70 duration-300">
    <a href="/blogpost/{{ $blogpost->id }}" class="block">
        <img class="rounded-t-xl w-full h-52" src="{{ Vite::asset('resources/images/' . $blogpost->afbeelding) }}">
        <div class="ms-3 my-2">
            @foreach ($blogpost->tags as $tag)
                <x-tag-item :tags="$tag" />
            @endforeach
        </div>
        <h2 class="font-bold mt-3 mb-1 pl-3 text-xl">{{ Str::limit($blogpost->titel, 100) }}</h2>
        <p class="px-3 pb-2">
            {{ Str::limit($blogpost->sub_tekst, 192) }}
        </p>
        <p class="text-gray-700 text-sm italic px-3 pb-3">{{ $blogpost->datum }}</p>
    </a>
</div>
