# Testrapport fase 3.1.1: herstel Callout (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3, hoofdkleur blauw). Thema 2.0.10, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.1.1.md`.

## Resultaat

Alle stappen geslaagd.

| Stap | Uitkomst |
|---|---|
| 1. Versie | `style.css` op de site: Version 2.0.10; "Samen Slim Scouting" is actief. |
| 2. Link in de tekst | Site (voorbeeld): wit (`rgb(255,255,255)`), onderstreept, op blauw (`rgb(0,102,178)`). Editor: hetzelfde. De knop (groen) is gelijk aan fase 3.1: witte tekst, groene achtergrond, niet onderstreept. |
| 3. Linkveld | 248 px breed, even breed als het veld Tekst, rechterrand op 1584 px binnen de zijbalk (280 px, geen horizontale scroll). Was 300 px, 35 px te breed. |
| 4. Hulptekst | "Kies een andere kleur dan de hoofdkleur van de site, anders valt de knop weg tegen de achtergrond." staat onder Kleur. |
| 5. debug.log | Voor en na de test 55678 bytes: geen nieuwe meldingen. |
| 6. Opruimen | De conceptpagina is verwijderd (200). |

## Opmerking over debug.log

Tussen de vorige test (55194 bytes) en deze test kwamen er twee meldingen bij, om 13:49 UTC, vóór de installatie van 2.0.10: `str_replace(): Passing null to parameter #3` in `wp-includes/blocks/calendar.php` regel 66. Dat is het kernblok Kalender van WordPress zelf, niet het thema. Er is geen actie van het thema nodig.

## Blijvende wijzigingen op de testsite

Geen. Instellingen zijn niet gewijzigd; de testpagina is verwijderd.
