# Testrapport fase 3.5: blok Kaart (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.18, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.5.md`. Instelling vooraf: Tegel-URL `https://tile.openstreetmap.org/{z}/{x}/{y}.png` (standaard).

Testpagina (na afloop verwijderd): een kaart op het Domplein in Utrecht (zoom 16), 40 vulregels, een tweede kaart in Groningen (zoom 12) en een kaart met een ongeldige breedtegraad.

## Resultaat

Alle stappen geslaagd.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.18 actief. |
| 1. Zonder kaart | Voorpagina: geen `leaflet.js`, `leaflet.css`, `map.js` en geen tegelaanvragen. |
| 2. Editor | Nieuw blok: "Vul rechts een adres in …". "Domplein 1, Utrecht" + *Zoek coördinaten*: groene melding met het gevonden adres, lat 52.091191, lng 5.122029; het vlak noemt de coördinaten en linkt naar OpenStreetMap. "xqzv 999 qqqq": "Adres niet gevonden. Vul de coördinaten zelf in." Met de hand "52,1" (komma) en "5.2": opgeslagen als 52.1 en 5.2. Geen JavaScript-fouten. |
| 3. Markup | Gelijk aan `expected-markup/23` met de nieuwe klassen: `container no-padding > row no-gutters > col > .container-gb-block.map > #gb-map-1.gb-map[data-zoom="16"][data-lat="52.090736"][data-lng="5.12142"][style="height: 400px;"]`. De kaart met een ongeldige breedtegraad staat niet op de pagina. |
| 3. Kaart | 1140 × 400 px (375 px breed scherm: 343 × 400, geen horizontale scroll). Geen zoomknoppen. Bronvermelding "Leaflet \| © OpenStreetMap-bijdragers" met links naar leafletjs.com en openstreetmap.org/copyright. Tegelfilter `saturate(0.75) brightness(1.04)`. Speld `map-pin.svg`, 27 × 43 px, de punt precies op het middelpunt (afwijking 0 px), `alt=""`. |
| 3. Bediening | Muiswiel boven de kaart: de pagina scrolt 300 px, de zoom blijft 16. Dubbelklik: zoom 17. Toetsenbord (kaart heeft `tabindex="0"`), min-toets: zoom 16. |
| 3. Uitgesteld laden | Leaflet, `map.js` en 15 tegels (zoom 16) voor de eerste kaart. De tweede kaart is pas gemaakt na het scrollen (vooraf geen tegels van zoom 12, daarna 10). |
| 3. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. |
| 4. Tegel-URL | `http://voorbeeld.nl/tegel.png` opgeslagen: het veld staat daarna weer op de standaard van OpenStreetMap. Instelling na afloop gecontroleerd: standaard. |
| 5. Opruimen | Testpagina verwijderd (200). |

## Opmerkingen

- Onder de kaart sluit de volgende tekst direct aan, zonder ruimte. In het oude thema had de kaart ook geen marge (`.container-gb-block` had geen CSS); dat is dus gelijk.
- Het uiterlijk naast de oude Google-kaart is niet vergeleken: daarvan is geen schermafbeelding (opdracht D2).
- Bij de test zijn twee aanvragen naar Nominatim gedaan (de twee zoekacties) en de tegels van twee kaarten geladen bij tile.openstreetmap.org.

## Blijvende wijzigingen op de testsite

Geen.
