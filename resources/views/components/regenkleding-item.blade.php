@props(['href' => '#'])

<div class="flex items-center justify-center relative border-gray-700 rounded-md">
    <img class="w-11/12 h-full rounded-md" src="{{ Vite::asset('resources/images/regen6.jpg') }}"
        alt="">
    <a class="absolute font-medium bg-customBlue border text-xl border-black p-2 hover:bg-blueHover duration-300 md:text-md"
        href="{{ $href }}" target="_blank">{{ $slot }}</a>
</div>
