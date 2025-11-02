@props(['tags'])

<a class="bg-customBlue text-white text-sm py-1 px-2 rounded-full hover:bg-blueHover transition"
    href="/post-overzicht/{{strtolower($tags->name)}}">{{$tags->name}}</a>
