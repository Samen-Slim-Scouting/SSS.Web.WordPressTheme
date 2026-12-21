# Testplan fase 3.5: blok Kaart

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.5.zip` (themaversie 2.0.18). Test op 1440 en 375 px breed. Vergelijk met `docs/expected-markup/23-block-map.html`. De oude Google-kaart staat op geen van de sites; leg er zo mogelijk een schermafbeelding van een oude kaart naast (opdracht D2).

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.18 als actief thema.
2. Open een pagina zonder kaart (bijvoorbeeld de voorpagina) en kijk naar de geladen bestanden (ontwikkelhulpmiddelen, tabblad Netwerk).
   **Je ziet:** geen `leaflet.js`, `leaflet.css`, `map.js` en geen aanvragen naar `tile.openstreetmap.org`.

## 2. Blok invoegen

1. Voeg in een conceptpagina het blok **Kaart** in.
   **Je ziet:** een vlak met "Vul rechts een adres in en klik op Zoek coördinaten, of vul de coördinaten zelf in."
2. Vul rechts onder *Locatie* een adres in (bijvoorbeeld "Domplein 1, Utrecht") en klik op *Zoek coördinaten*.
   **Je ziet:** een groene melding met het gevonden adres; breedte- en lengtegraad zijn ingevuld; het vlak noemt de coördinaten en heeft een link "Bekijk op OpenStreetMap".
3. Zoek een adres dat niet bestaat (bijvoorbeeld "xqzv 999").
   **Je ziet:** "Adres niet gevonden. Vul de coördinaten zelf in."
4. Vul de coördinaten met de hand in (met een komma of een punt) en zet de zoom op 16.
   **Je ziet:** het vlak volgt de nieuwe waarden.

## 3. Op de site

1. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** een kaart van 400 px hoog over de volle breedte van de inhoud, met een rode speld (punt op het adres), zonder zoomknoppen, met rechtsonder "Leaflet | © OpenStreetMap-bijdragers".
2. Scrol met het muiswiel boven de kaart.
   **Je ziet:** de pagina scrolt; de kaart zoomt niet. Dubbelklikken zoomt in; slepen verschuift de kaart; met Tab krijgt de kaart focus en werken de pijltjes en + en −.
3. Zet een tweede kaartblok met andere coördinaten onderaan een lange pagina.
   **Je ziet:** beide kaarten werken; de tegels van de onderste kaart worden pas geladen als je ernaartoe scrolt.
4. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 4. Tegel-URL

1. Vul onder *Site-instellingen → Diversen → Tegel-URL* een ongeldige waarde in (bijvoorbeeld `http://voorbeeld.nl/tegel.png`) en sla op.
   **Je ziet:** het veld staat weer op `https://tile.openstreetmap.org/{z}/{x}/{y}.png`.
2. Laat het veld op de standaard staan.

## 5. Opruimen

Verwijder de testpagina.
