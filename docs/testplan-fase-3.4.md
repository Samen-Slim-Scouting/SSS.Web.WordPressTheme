# Testplan fase 3.4: blok Nieuws items

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.4.zip` (themaversie 2.0.16). Test op 1440, 768 en 375 px breed. Vergelijk met `docs/expected-markup/22-block-news-items.html` (het oude blok staat nergens live).

De testsite heeft nog geen berichten. Maak vooraf een testcategorie "Nieuws test" en vier berichten in die categorie: drie gepubliceerd (twee met een uitgelichte afbeelding, één zonder; één met meer dan 25 woorden) en één concept. Verwijder ze na afloop.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.16 als actief thema.

## 2. Blok invoegen

1. Voeg in een conceptpagina het blok **Nieuws items** in.
   **Je ziet:** een vlak met "Kies rechts een categorie en de berichten."
2. Kies rechts onder *Categorie* "Nieuws test".
   **Je ziet:** de kop "Nieuws test" en de knop "Meer Nieuws test".
3. Voeg onder *Berichten* de drie gepubliceerde berichten toe (typ om te zoeken). Zet het laatste met de pijltjes bovenaan en verwijder er daarna een.
   **Je ziet:** het concept staat niet in de zoekresultaten; volgorde en verwijderen werken in de lijst en in het voorbeeld.

## 3. Uitvoer

1. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** per bericht het beeld (200 px hoog) met de datum (bijvoorbeeld "21 december 2026") linksonder erop, de titel wit op een vlak in de hoofdkleur, de eerste 25 woorden gevolgd door " ..." (hoogstens vier regels) en "Lees meer >". Zonder uitgelichte afbeelding een leeg vlak met de datum. De kop linkt naar het archief van de categorie, net als de knop "Meer Nieuws test".
2. Zet een van de gekozen berichten op concept en herlaad.
   **Je ziet:** dat bericht verdwijnt uit het blok.

## 4. Breedtes en kleuren

1. Bekijk op 1440, 768 en 375 px.
   **Je ziet:** drie, twee en één bericht per rij; geen horizontale scroll.
2. Wissel onder *Site-instellingen → Themakleuren* de hoofd- en steunkleur en herlaad.
   **Je ziet:** de kop en de titelvlakken in de nieuwe hoofdkleur, "Lees meer" en de knop "Meer …" in de nieuwe steunkleur; op de site en in de editor. Zet de kleuren terug.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 5. Opruimen

Verwijder de testpagina, de testberichten en de testcategorie, en zet de instellingen terug.
