<x-app-layout>
    <div class="flex flex-col items-center justify-center">
        <img class="pt-4 size-4/5 md:size-3/6 lg:size-2/6 bg-red-5"
            src="{{ Vite::asset('resources/images/regen' . rand(1, 10) . '.jpg') }}" alt="">

        <!-- Hieronder staat alle styling voor de blog post, zodat je met normale html een mooie pagina hebt. -->
        <div
            class="w-10/12 mb-10 space-y-4 md:text-lg
        [&_*]:duration-300
        [&_*_li::marker]:font-bold [&_*_li]:ml-5 [&_*_li]:pl-2
        [&_*_h3]:text-md [&_*_h3]:text-darkBlue [&_*_h3]:font-bold [&_*_h3]:text-lg
        [&_*_h1]:text-orange [&_*_h1]:text-3xl [&_*_h1]:pt-5 [&_*_h1]:mb-3 [&_*_h1]:border-b-2 [&_*_h1]:border-gray-300
        [&_*_ol]:list-decimal [&_*_ol]:p-1
        [&_*_ul]:list-disc [&_*_ul]:p-1
        [&_*_a]:text-customBlue hover:[&_*_a]:text-blueHover hover:[&_*_a]:underline
        [&_*_table]:w-full [&_*_table]:rounded-xl [&_*_table]:border-2 [&_*_table]:border-gray-300
        [&_*_thead]:bg-orange/90
        [&_*_tbody]:p-2
        [&_*_th]:text-start [&_*_th]:pl-2 [&_*_th]:p-1
        [&_*_img]:size-9/12 md:[&_*_img]:size-7/12 lg:[&_*_img]:size-2/5 [&_*_img]:mx-auto [&_*_img]:pt-3">
            <div>
                <h1>De 12 beste regenpakken voor een wandeling</h1>
                <p>
                    Regenkleding is een onmisbaar onderdeel van onze garderobe, vooral in een land als Nederland waar
                    regenbuien vaak onverwacht komen en gaan. Of je nu een fervente fietser, wandelaar of gewoon een
                    forens bent, de juiste regenkleding kan je dag aanzienlijk verbeteren. In deze blogpost bespreken we
                    alles wat je moet weten over regenkleding: van materialen en soorten tot onderhoud en trends.
                </p>
            </div>
            <div>
                <table>
                    <thead>
                        <tr>
                            <th>lorem</th>
                            <th>ipsum</th>
                            <th>lorem ipsum</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                        </tr>
                        <tr>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                        </tr>
                        <tr>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                            <td>Placeholder</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div>
                <h3>Waarom is regenkleding belangrijk?</h3>
                <p>
                    Regenkleding beschermt je niet alleen tegen het nat worden, maar biedt ook comfort en ademend
                    vermogen. Door droog te blijven, voorkom je dat je lichaam afkoelt, wat vooral belangrijk is tijdens
                    koudere maanden. Bovendien voorkomt goede regenkleding dat je gewone kleding nat wordt, wat
                    irritatie en ongemak kan veroorzaken.
                </p>
            </div>

            <div>
                <h3>Soorten regenkleding</h3>
                <p>
                    Er zijn verschillende soorten regenkleding, elk ontworpen voor specifieke behoeften en activiteiten:
                </p>
                <ol>
                    <li>
                        Regenjassen
                        Regenjassen zijn waarschijnlijk het meest voorkomende type regenkleding. Ze variëren van lichte,
                        opvouwbare modellen tot zware, geïsoleerde jassen voor koud weer. Let bij het kiezen van een
                        regenjas op waterdichtheid (gemeten in millimeters waterkolom) en ademend vermogen.
                    </li>
                    <li>
                        Regenbroeken
                        Regenbroeken zijn essentieel voor wie langere tijd in de regen doorbrengt, zoals fietsers of
                        wandelaars. Veel modellen zijn gemakkelijk aan te trekken over je gewone kleding en hebben
                        verstelbare sluitingen bij de enkels om te voorkomen dat water binnendringt.
                    </li>
                    <li>
                        Poncho's
                        Regenponcho's zijn een handige optie voor lichte regen of korte afstanden. Ze zijn vaak
                        lichtgewicht en gemakkelijk mee te nemen, maar bieden minder bescherming tegen harde wind.
                    </li>
                    <li>
                        Waterdichte schoenen en laarzen
                        Vergeet niet je voeten droog te houden! Waterdichte schoenen en regenlaarzen zijn een must-have,
                        vooral tijdens hevige regenval of wanneer je door plassen moet lopen.
                    </li>
                    <li>
                        Accessoires
                        Denk aan waterdichte handschoenen, hoeden of zelfs rugzakhoezen om al je spullen droog te
                        houden.
                    </li>
                </ol>
                <img src="{{ Vite::asset('resources/images/regen' . rand(1, 10) . '.jpg') }}" alt="">
            </div>

            <div>
                <h3>Materialen en technologie</h3>
                <p>
                    De kwaliteit van regenkleding hangt sterk af van de gebruikte materialen en technologie. Hier zijn
                    enkele populaire keuzes:
                </p>
                <ul>
                    <li>
                        Gore-Tex: Een bekend merk voor ademende en waterdichte membranen.
                    </li>
                    <li>
                        PU-coating: Een goedkoper alternatief dat vaak wordt gebruikt in regenjassen en broeken.
                    </li>
                    <li>
                        Softshell met waterafstotende laag: Ideaal voor lichte regen en meer ademend dan volledig
                        waterdichte materialen.
                    </li>
                </ul>
            </div>

            <div>
                <h3>Waar moet je op letten bij het kopen van regenkleding?</h3>
                <p>
                    Bij het kiezen van regenkleding zijn er een paar belangrijke factoren om in gedachten te houden:
                </p>
                <ol>
                    <li>
                        Waterdichtheid: Controleer of het kledingstuk echt waterdicht is en niet alleen waterafstotend.
                    </li>
                    <li>
                        Ademend vermogen: Vooral belangrijk als je actief bent, zodat je niet klam wordt van zweet.
                    </li>
                    <li>
                        Pasvorm: Zorg ervoor dat de kleding comfortabel zit en voldoende bewegingsvrijheid biedt.</li>
                    <li>
                        Duurzaamheid: Investeer in kwalitatieve materialen die langer meegaan.
                    </li>
                    <li>
                        Gewicht en pakbaarheid: Voor reizen of dagelijks gebruik is het handig als je regenkleding licht
                        en compact is.
                    </li>
                </ol>
            </div>

            <div>
                <h3>Onderhoud van regenkleding</h3>
                <p>
                    Om je regenkleding in goede staat te houden, is regelmatig onderhoud essentieel. Hier zijn enkele
                    tips:
                </p>
                <ul>
                    <li>
                        Reiniging: Volg de wasinstructies op het label. Gebruik een speciaal wasmiddel voor waterdichte
                        kleding om de beschermende laag niet te beschadigen.
                    </li>
                    <li>
                        Impregneren: Herstel de waterafstotende laag met een impregneerspray of -was.
                    </li>
                    <li>
                        Opslag: Bewaar regenkleding op een droge, goed geventileerde plaats om schimmelvorming te
                        voorkomen.
                    </li>
                </ul>
            </div>

            <div>
                <h3>Trends in regenkleding</h3>
                <p>
                    Regenkleding is al lang niet meer alleen functioneel; het is ook een mode-item geworden. Hier zijn
                    enkele trends:
                </p>
                <ul>
                    <li>
                        Felle kleuren en patronen: Regenkleding in opvallende kleuren of met prints zoals bloemen of
                        geometrische vormen.
                    </li>
                    <li>
                        Duurzame materialen: Meer merken gebruiken gerecyclede of milieuvriendelijke materialen.
                    </li>
                    <li>
                        Minimalistisch design: Strakke, eenvoudige ontwerpen die zowel op straat als in de natuur
                        gedragen kunnen worden.
                    </li>
                    <li>
                        Slimme technologie: Regenkleding met ingebouwde reflectoren of zelfs verwarmingspanelen.
                    </li>
                </ul>
            </div>

            <div>
                <h3>Conclusie</h3>
                <p>
                    Regenkleding is een essentieel onderdeel van je uitrusting, of je nu de regen trotseert voor je
                    werk, sport of vrije tijd. Door de juiste keuzes te maken en je kleding goed te onderhouden, kun je
                    comfortabel en droog blijven, ongeacht het weer. Investeer in kwaliteit, kies een stijl die bij je
                    past en vergeet niet om je regenkleding regelmatig te controleren en te verzorgen. Zo ben je altijd
                    voorbereid op wat Moeder Natuur ook in petto heeft!
                </p>
            </div>
        </div>

</x-app-layout>
