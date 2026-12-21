# Testplan fase 3.0: kernblokken

Testsite: **https://test.scouting-collect.nl**. Vergelijk met **https://scouting-collect.nl** (oude thema). Bestand: `dist/samen-slim-scouting-fase-3.0.zip` (themaversie 2.0.5). Test op 1440, 768 en 375 px breed.

## 1. Installatie

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en kies **Vervang huidige door geüploade**.
   **Je ziet:** "Samen Slim Scouting" 2.0.5 als actief thema.

## 2. Bestaande pagina's

1. Zet elke pagina van de site naast dezelfde pagina op de oude site (onder andere Home, Wat kan Scouting Collect?, Prijzen, Inloggen of registreren, Over ons, Contact).
   **Je ziet:** tekst, koppen, kolommen, afbeeldingen, media-en-tekst, lijsten, uitklapblokken en het contactformulier op dezelfde breedte en plek. Bekende verschillen (A17): knoppen in een kolom zijn zo breed als hun tekst (oud: volle kolombreedte), en op tablet en mobiel springt geneste inhoud niet per niveau extra in.

## 3. Testpagina met alle kernblokken

1. Maak een conceptpagina met: alinea, kop (H2 tot H4), afbeelding, lijst, citaat, tabel, knoppen (ook met achtergrondkleur), kolommen met daarin een groep met een kop en een lijst, groep, media en tekst, details, YouTube-embed, bestand, zoeken, scheidingslijn en witruimte. Bekijk haar met *Voorbeeld*.
   **Je ziet:** elk blok binnen de breedte van de container, links gelijk met de titel. Geen horizontale scroll op 375 px. De YouTube-video schaalt mee.
2. Kijk in de blokeditor naar dezelfde pagina.
   **Je ziet:** de tekst in Poppins, de koppen in Roboto Slab, links in de hoofdkleur (groen als de hoofdkleur Groen is). De inhoud is niet breder dan 1140 px. Geen rode randen om kolommen.
3. Wissel onder *Site-instellingen → Themakleuren* de hoofdkleur (bijvoorbeeld Blauw) en herlaad de editor.
   **Je ziet:** de links in de editor in de nieuwe kleur. Zet de kleur daarna terug.

## 4. Widgets

1. Open een pagina met de footer en de sidebar (template Pagina met sidebar).
   **Je ziet:** de blokken in de widgets op dezelfde plek als op de oude site.

## 5. Opruimen

Verwijder de testpagina en zet de instellingen terug.
