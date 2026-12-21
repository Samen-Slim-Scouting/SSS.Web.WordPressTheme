# Testplan fase 3.1.1: herstel Callout

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.1.1.zip` (themaversie 2.0.10).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.10 als actief thema.
2. Maak een conceptpagina met een Callout. Zet in de tekst een link en geef de knop een tekst en een link. Bekijk de pagina met *Voorbeeld* en in de editor.
   **Je ziet:** de link in de tekst is wit en onderstreept, op de site en in de editor. De knop ziet eruit als in fase 3.1.
3. Selecteer de Callout en open in de zijbalk het paneel **Knop**.
   **Je ziet:** het veld **Link** is even breed als het veld **Tekst** en steekt niet buiten de zijbalk uit.
4. Kijk onder **Kleur** in hetzelfde paneel.
   **Je ziet:** de hulptekst "Kies een andere kleur dan de hoofdkleur van de site, anders valt de knop weg tegen de achtergrond."
5. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen nieuwe meldingen van het thema.
6. Verwijder de conceptpagina.
