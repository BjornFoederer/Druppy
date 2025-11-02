<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welkom op Druppy!</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
        integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="font-Nunito bg-gray-100">

    @include('layouts.navigation')

    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <div class="flex items-center justify-center w-full h-96 bg-lightBlue mt-5">
        <div class=" w-11/12 h-72 flex justify-between">
            <a class="hidden lg:block" href="/index.php"><img class="w-auto h-24 hidden lg:block"
                    src="{{ Vite::asset('resources/images/druppy.png') }}" alt=""></a>
            <div class=" w-64 space-y-3">
                <h2 class="text-2xl">Contact</h2>
                <p>Druppy regenkleding is onderdeel van Pakhuis BV (<a
                        class="text-customBlue hover:text-blueHover duration-300"
                        href="https://www.regenpakhuis.nl/">Regenkleding specialist</a>)</p>
                <p>Weth. Heinsbergenplein 2
                    5741 HX Beek en Donk</p>
                <a class="text-customBlue hover:text-blueHover duration-300"
                    href="mailto:info@druppy.nl">info@druppy.nl</a>
            </div>

            <div class="w-64 space-y-3">
                <h2 class="text-2xl">Reseller Info</h2>
                <p>Thank you for your interest in Druppy Rainwear. If you want to becoma a reseller of our products
                    please contact us at email (<a class="text-customBlue hover:text-blueHover duration-300"
                        href="mailto:info@druppy.nl">info@druppy.nl</a>)</p>
                <p>Don't forget to tell us for which organization you work, possibly including Chamber of Commerce
                    number and why you're interested in selling the Druppy articles</p>
            </div>
        </div>
    </div>
    {{-- Flowbite --}}
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</body>

</html>
