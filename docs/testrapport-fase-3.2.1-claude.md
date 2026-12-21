# Testrapport fase 3.2.1: herstel Twee kolommen (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.12, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.2.1.md`.

## Resultaat

Alle stappen geslaagd.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.12 actief. |
| 2. Editor | Het tekstvak links heeft een doorzichtige achtergrond, geen rand, geen schaduw, geen sleephoek en geen binnenruimte. Letter gelijk aan de site: Poppins 18 px, regelhoogte 34,2 px, kleur `rgb(34,34,34)`. Twee regels hoog. |
| 3. Site | Uitvoer `Regel een &amp; &lt;b&gt;twee&lt;/b&gt;<br>` + `Regel drie`: twee regels onder elkaar, geen vette tekst, de tekens letterlijk. |
| 4. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten in de editor. |
| 5. Opruimen | Testpagina verwijderd (200). |

## Blijvende wijzigingen op de testsite

Geen.
