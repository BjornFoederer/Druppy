{{-- Navbar Sectie --}}
{{-- Full Navbar --}}
<nav>
    <div
        style="background-image: url('{{ Vite::asset('resources/images/balkboven.png') }}'); background-repeat: repeat-x; height: 10px;">
    </div>
    <div class="flex items-center justify-center pt-6 w-full">
        <div
            class="relative w-11/12 h-14 bg-[#E2EFF6] border-2 border-customBlue rounded-lg flex items-center justify-begin">
            <img class="absolute w-auto h-16 md:h-20 lg:h-24" src="{{ Vite::asset('resources/images/druppy.png') }}"
                alt="Logo">
            <div class="flex justify-end items-center w-full lg:justify-center">
                <a class="py-3 px-4 text-md hover:text-customBlue duration-300 opacity-0 md:opacity-100 md:pointer-events-auto lg:text-xl pointer-events-none"
                    href="/">Home</a>
                {{-- Categorieen dropdown --}}
                <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown"
                    class="py-3 px-4 text-md hover:text-customBlue duration-300 opacity-0 md:opacity-100 md:pointer-events-auto lg:text-xl pointer-events-none"
                    type="button">Categorieën<i class="fa-solid fa-chevron-down ml-2"></i>
                </button>

                <!-- Dropdown menu -->
                <div id="dropdown" class="z-10 hidden divide-y divide-gray-100 rounded-lg shadow w-44 bg-dropdownBlue">
                    <ul class="py-2 text-sm text-white" aria-labelledby="doubleDropdownButton">
                        <li>
                            <a href="/post-overzicht/regenpakken"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Regenpakken</a>
                        </li>
                        <li>
                            <a href="/post-overzicht/regenbroeken"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Regenbroeken
                            </a>
                        </li>
                        <li>
                            <a href="/post-overzicht/regenjassen"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Regenjassen</a>
                        </li>
                        <li>
                            <a href="/post-overzicht/wandelen"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Wandelen</a>
                        </li>
                        <li>
                            <a href="/post-overzicht/fietsen"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Fietsen</a>
                        </li>
                    </ul>
                </div>


                <a class="py-3 px-4 text-md hover:text-customBlue duration-300 opacity-0 md:opacity-100 md:pointer-events-auto lg:text-xl pointer-events-none"
                    href="/post-overzicht/recent">Recent</a>
                <a class="py-3 px-4 text-md hover:text-customBlue duration-300 opacity-0 md:opacity-100 md:pointer-events-auto lg:text-xl pointer-events-none"
                    href="https://www.regenpakhuis.nl" target="_blank">Webshop</a>

                {{-- Hamburger Navbar (DropDown) --}}
                <button id="multiLevelDropdownButton" data-dropdown-toggle="multi-dropdown"
                    class="hover:text-customBlue duration-300 md:opacity-0 md:pointer-events-none mr-2"
                    type="button"><i
                        class="fa-solid fa-bars text-black text-lg border border-gray-300 p-2 rounded-lg"></i>
                </button>
                <!-- Dropdown menu -->
                <div id="multi-dropdown"
                    class="z-10 hidden divide-y divide-gray-100 rounded-lg shadow w-44 bg-dropdownBlue md:opacity-0 pointer-events-auto md:pointer-events-none">
                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownHoverButton">
                        <li>
                            <a href="/" class="block px-4 py-2 hover:bg-black/20 duration-300">Home</a>
                        </li>
                        <li>
                            <button id="doubleDropdownButton" data-dropdown-toggle="doubleDropdown"
                                data-dropdown-placement="right-start" type="button"
                                class="flex items-center justify-between w-full px-4 py-2 hover:bg-black/20 duration-300">Categorieën<svg
                                    class="w-2.5 h-2.5 ms-3 rtl:rotate-180" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 9 4-4-4-4" />
                                </svg></button>
                            <div id="doubleDropdown"
                                class="z-10 hidden divide-y divide-gray-100 rounded-lg shadow w-44 bg-dropdownBlue">
                                <ul class="py-2 text-sm text-white" aria-labelledby="doubleDropdownButton">
                                    <li>
                                        <a href="/post-overzicht/regenpakken"
                                            class="block px-4 py-2 hover:bg-black/20 duration-300">Regenpakken</a>
                                    </li>
                                    <li>
                                        <a href="/post-overzicht/regenbroeken"
                                            class="block px-4 py-2 hover:bg-black/20 duration-300">Regenbroeken
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/post-overzicht/regenjassen"
                                            class="block px-4 py-2 hover:bg-black/20 duration-300">Regenjassen</a>
                                    </li>
                                    <li>
                                        <a href="/post-overzicht/wandelen"
                                            class="block px-4 py-2 hover:bg-black/20 duration-300">Wandelen</a>
                                    </li>
                                    <li>
                                        <a href="/post-overzicht/fietsen"
                                            class="block px-4 py-2 hover:bg-black/20 duration-300">Fietsen</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="/post-overzicht/recent"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">Recent</a>
                        </li>
                        <li>
                            <a href="https://www.regenpakhuis.nl" target="_blank"
                                class="block px-4 py-2 hover:bg-black/20 duration-300">
                                Webshop</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
