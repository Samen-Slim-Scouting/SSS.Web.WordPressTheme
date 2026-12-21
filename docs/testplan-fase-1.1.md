# Testplan fase 1.1: herstelronde

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-1.1.zip` (themaversie 2.0.1). Achtergrond: [testrapport-fase-1-claude.md](testrapport-fase-1-claude.md).

## 1. Installatie

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en kies **Vervang huidige door geüploade**.
   **Je ziet:** "Samen Slim Scouting" 2.0.1 als actief thema; de instellingen zijn bewaard.
2. Herlaad de site. Het versienummer in de adressen van de CSS is veranderd, dus de browser haalt de nieuwe CSS op.

## 2. Contactformulier op een smal scherm

1. Open https://test.scouting-collect.nl/contact/ op **375 px** (ontwikkelaarstools, schermbreedte instellen, of een telefoon).
   **Je ziet:** geen horizontale schuifbalk; het keuzemenu past binnen het formulier. Kies een lange optie ("Organisatorische vraag over Scouting Collect"): de tekst wordt afgekapt in het veld, de lijst zelf toont alles.

## 3. 404

1. Open https://test.scouting-collect.nl/bestaat-niet-xyz/ op 1440 en 375 px.
   **Je ziet:** de kop "Pagina niet gevonden" recht boven de tekst, niet meer tegen de linkerrand.
2. Optioneel: kies onder *Site-instellingen → Diversen* een pagina bij "Pagina niet gevonden" en open de 404 opnieuw.
   **Je ziet:** de titel van die pagina ook uitgelijnd met de inhoud.

## 4. Sitetitel zonder logo

1. Bekijk een pagina op 1440, 768 en 375 px (zonder logo in de instellingen).
   **Je ziet:** "Scouting Collect" linksboven in groen, niet onderstreept, ongeveer op de hoogte van het menu (niet meer eronder).
2. Optioneel: kies onder Themakleuren een andere hoofdkleur.
   **Je ziet:** de sitetitel krijgt die kleur.
3. Met een logo ingesteld verandert er niets ten opzichte van fase 1.

## 5. Rest

Het testplan van fase 1 ([testplan-fase-1.md](testplan-fase-1.md)) blijft gelden voor de stappen in het beheer die nog niet zijn gedaan (2, 3, 5, 6, 7, 8.2–8.6, 9, 10, 11.4, 12). Stuur de regels uit `wp-content/debug.log` met `samen-slim-scouting` mee.
