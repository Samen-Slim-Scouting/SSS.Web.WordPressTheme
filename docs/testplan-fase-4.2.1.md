# Testplan fase 4.2.1: herstel galerij

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-4.2.1.zip` (themaversie 2.0.23). Herstel van de bevindingen 1 en 2 uit `testrapport-fase-4.2-claude.md`. Noteer vooraf de widgets in *Footer-widgets*; zet dat na afloop terug.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.23 als actief thema.

## 2. Galerij

1. Zet "Galerij" en "Pagina's en berichten" in *Footer-widgets*, kies vijf afbeeldingen en twee pagina's, en werk bij.
   **Je ziet:** in het formulier vijf voorbeelden naast elkaar, zonder stippen.
2. Bekijk een pagina op de site, op 1440 en 375 px breed.
   **Je ziet:** de galerij zonder stippen; de eerste afbeelding begint links op dezelfde lijn als de titel en de subtitel; vier per rij. De links van "Pagina's en berichten" hebben nog wel een stip.
3. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 3. Opruimen

Verwijder de testwidgets en zet *Footer-widgets* terug zoals vooraf.
