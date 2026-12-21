# Testplan fase 3.2.1: herstel Twee kolommen

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.2.1.zip` (themaversie 2.0.12).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.12 als actief thema.
2. Maak een conceptpagina met Twee kolommen. Typ links een tekst van twee regels (Enter tussen de regels) met een `&` en `<b>` erin.
   **Je ziet:** in de editor geen witte achtergrond, rand of sleephoek om de tekst; de tekst heeft dezelfde letter als op de site.
3. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** de twee regels onder elkaar, zoals in de editor; `&` en `<b>` staan er letterlijk (geen vette tekst).
4. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen nieuwe meldingen van het thema.
5. Verwijder de conceptpagina.
