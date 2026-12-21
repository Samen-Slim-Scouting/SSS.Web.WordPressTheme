# Testplan fase 4.1.1: herstel datumpaneel

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-4.1.1.zip` (themaversie 2.0.21). Herstel van bevinding 1 uit `testrapport-fase-4.1-claude.md`.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.21 als actief thema.

## 2. Datumpaneel

1. Klap in een bestaand kalenderitem het paneel *Datum activiteit* dicht en sluit de editor. Maak daarna een nieuw kalenderitem (*Kalenderitems → Nieuw kalenderitem*).
   **Je ziet:** rechts in de zijbalk het paneel *Datum activiteit*, open, met "Nog geen datum gekozen." en de kalender. Erboven staat de publicatiedatum ("Datum: Onmiddellijk") apart.
2. Kies een datum, publiceer, sluit de editor, klap het paneel dicht en open het item opnieuw.
   **Je ziet:** het paneel blijft dicht (het item heeft een datum); na openklappen staat de gekozen datum erin.
3. Wis de datum, werk bij en open het item opnieuw.
   **Je ziet:** het paneel klapt vanzelf open.
4. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 3. Opruimen

Verwijder het testkalenderitem.
