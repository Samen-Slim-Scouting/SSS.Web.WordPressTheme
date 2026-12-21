# Testplan fase 3.3.1: herstel Featured items in de editor

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.3.1.zip` (themaversie 2.0.14).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.14 als actief thema.
2. Maak een conceptpagina met Featured items en één item met een kop, beeld en tekst.
   **Je ziet:** in de editor de kop van het item (groot, in de hoofdkleur) en het beeld over de volle breedte van de kolom (369 px op een breed scherm).
3. Selecteer het item en klik op de **+** naast het item.
   **Je ziet:** direct een nieuw, leeg item, zonder keuzelijst.
4. Voeg ook een Callout en Twee kolommen in en vergelijk de koppen met *Voorbeeld*.
   **Je ziet:** dezelfde ruimte boven en onder de koppen als op de site.
5. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** de site is ongewijzigd ten opzichte van fase 3.3.
6. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen nieuwe meldingen van het thema.
7. Verwijder de conceptpagina.
