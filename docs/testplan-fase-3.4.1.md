# Testplan fase 3.4.1: herstel Nieuws items

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.4.1.zip` (themaversie 2.0.17).

Maak vooraf een testcategorie en drie berichten: één gepubliceerd met uitgelichte afbeelding, één gepubliceerd zonder, en één concept. Verwijder ze na afloop.

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.17 als actief thema.
2. Maak een conceptpagina met Nieuws items, kies de testcategorie en de drie berichten.
   **Je ziet:** in de zijbalk het concept met zijn titel en "(niet gepubliceerd)"; de andere twee alleen met hun titel.
3. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** het bericht zonder afbeelding met een grijs beeldvak en de witte datum daarop; het bericht met afbeelding ongewijzigd; het concept niet.
4. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen nieuwe meldingen van het thema.
5. Verwijder de testpagina, de berichten en de categorie.
