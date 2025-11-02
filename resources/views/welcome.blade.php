<x-app-layout>

    <!-- Home Section -->
    <div class="w-full h-10/12 flex items-center justify-center">
        <div class="flex flex-col items-center">
            <h1 class="w-full text-center py-4 text-2xl lg:text-4xl">Alles over regenkleding</h1>
            <div class="lg:flex lg:flex-row">
                <!-- Image 1 -->
                <div class="relative group h-smallImage md:h-bigImage lg:w-2/4 xl:w-3/4 m-3">
                    <a href="/blogpost/1">
                        <!-- Image -->
                        <img class="rounded-2xl w-full h-full object-cover transition-transform duration-300"
                            src="{{ Vite::asset('resources/images/regen' . rand(1, 10) . '.jpg') }}" alt="Image">
                        <!-- Gradient Glow -->
                        <div
                            class="absolute bottom-0 left-0 w-full h-2/4 bg-gradient-to-t from-black/50 to-transparent transition-opacity duration-300 rounded-b-2xl">
                        </div>
                        <!-- Hover Effect Div -->
                        <div
                            class="absolute bottom-0 left-0 w-full h-full rounded-2xl transition group-hover:bg-black/15 duration-300">
                        </div>
                        <!-- Text -->
                        <span
                            class="absolute bottom-2 left-2 rounded-lg md:text-xl text-white font-semibold px-2 mr-2 z-10 transition duration-300 group-hover:text-orange group-hover:underline">
                            De 15 beste regenpakken voor een wandeltocht
                        </span>
                    </a>
                </div>

                <div class="md:flex md:flex-col-2 lg:flex-col lg:space-y-1">
                    <!-- Image 2 -->
                    <div class="relative group h-smallImage md:w-2/4 lg:w-full m-3">
                        <a href="/blogpost/1">
                            <!-- Image -->
                            <img class="rounded-2xl w-full h-full object-cover transition-transform duration-300"
                                src="{{ Vite::asset('resources/images/regen' . rand(1, 10) . '.jpg') }}" alt="Image">
                            <!-- Gradient Glow -->
                            <div
                                class="absolute bottom-0 left-0 w-full h-2/4 bg-gradient-to-t from-black/50 to-transparent transition-opacity duration-300 rounded-b-2xl">
                            </div>
                            <!-- Hover Effect Div -->
                            <div
                                class="absolute bottom-0 left-0 w-full h-full rounded-2xl transition group-hover:bg-black/15 duration-300">
                            </div>
                            <!-- Text -->
                            <span
                                class="absolute bottom-2 left-2 md:text-xl rounded-lg text-white font-semibold px-2 mr-2 z-10 transition duration-300 group-hover:text-orange group-hover:underline">
                                De 12 beste paraplu's voor een stortbui
                            </span>
                        </a>
                    </div>
                    <!-- Image 3 -->
                    <div class="relative group h-smallImage md:w-2/4 lg:w-full m-3">
                        <a href="/blogpost/1" class="pointer">
                            <!-- Image -->
                            <img class="rounded-2xl w-full h-full object-cover"
                                src="{{ Vite::asset('resources/images/regen' . rand(1, 10) . '.jpg') }}" alt="Image">
                            <!-- Gradient Glow -->
                            <div
                                class="absolute bottom-0 left-0 w-full h-2/4 bg-gradient-to-t from-black/50 to-transparent transition-opacity rounded-b-2xl">
                            </div>
                            <!-- Hover Effect Div -->
                            <div
                                class="absolute bottom-0 left-0 w-full h-full rounded-2xl transition group-hover:bg-black/15 duration-300">
                            </div>
                            <!-- Text -->
                            <span
                                class="absolute bottom-2 left-2 md:text-xl rounded-lg text-white font-semibold px-2 mr-2 z-10 transition duration-300 group-hover:text-orange group-hover:underline">
                                De 8 beste regenjassen tegen harde regen
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wandelen Sectie -->
    <div class="flex flex-col items-center justify-center">
        <x-heading>Wandelen</x-heading>
        <div class="grid grid-cols-1 gap-y-4 place-items-center items-stretch w-11/12 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($wandelenBlogposts as $blogpost)
                <x-grid-item :$blogpost></x-grid-item>
            @endforeach
        </div>
        {{-- Orange Button --}}
        <a class="bg-gray-200 border border-1 border-black p-3 px-6 rounded-full font-bold mt-4 hover:bg-orange duration-300"
            href="/post-overzicht/wandelen">Alles over wandelen</a>
    </div>

    <!-- Regenpakhuis Sectie -->
    <div class="flex flex-col items-center justify-center">
        <x-heading>Regenpakhuis.nl</x-heading>
        <div class="grid place-items-center gap-y-4 w-11/12 md:grid-cols-2 xl:grid-cols-3">
            <x-regenkleding-item :href="'https://www.regenpakhuis.nl/dames-regenkleding/'">Dames regenkleding</x-regenkleding-item>
            <x-regenkleding-item :href="'https://www.regenpakhuis.nl/kinderregenkleding/'">Kinderregenkleding</x-regenkleding-item>
            <x-regenkleding-item :href="'https://www.regenpakhuis.nl/heren-regenkleding/'">Heren regenkleding</x-regenkleding-item>
        </div>
    </div>

    <!-- Fietsen Sectie -->
    <div class="flex flex-col items-center justify-center">
        <x-heading>Fietsen</x-heading>
        <div class="grid grid-cols-1 gap-y-4 place-items-center items-stretch w-11/12 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($fietsenBlogposts as $blogpost)
                <x-grid-item :blogpost="$blogpost"></x-grid-item>
            @endforeach
        </div>
        {{-- Orange Button --}}
        <a class="bg-gray-200 border border-1 border-black p-3 px-6 rounded-full font-bold mt-4 hover:bg-orange duration-300"
            href="/post-overzicht/fietsen">Alles over fietsen</a>
    </div>
</x-app-layout>
