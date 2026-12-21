# Testplan fase 3.3.2: herstel koppen in de editor

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.3.2.zip` (themaversie 2.0.15).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.15 als actief thema.
2. Maak een conceptpagina met Featured items (één item met kop en beeld), een Callout en Twee kolommen (met een tussenkop rechts). Vergelijk de editor met *Voorbeeld*.
   **Je ziet:** boven en onder elke kop dezelfde ruimte als op de site (1 rem boven, 0,5 rem onder); de kop van het item is zichtbaar.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen nieuwe meldingen van het thema.
4. Verwijder de conceptpagina.
