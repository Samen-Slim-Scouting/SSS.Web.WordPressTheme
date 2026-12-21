# Testrapport fase 3.3.1: herstel Featured items in de editor (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.14, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.3.1.md`.

## Resultaat

B2 en B3 uit fase 3.3 zijn opgelost. B1 is deels opgelost: de kop is zichtbaar, maar de marges wijken nog af van de site. Herstel in 3.3.2.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.14 actief. |
| 2. Item | In de editor: item en beeld 369 px breed (was 72 px), kop zichtbaar (72 px hoog, was 0). |
| 3. Item toevoegen | Met Featured items geselecteerd: knop "featured item toevoegen" in het blok. Met een item geselecteerd: dezelfde knop in de werkbalk. Beide voegen direct een item (met alinea) in, zonder keuzelijst. |
| 4. Koppen | Site: marge 16 px boven en 8 px onder (Callout-kop, beide koppen van Twee kolommen, tussenkop, kop van een item). Editor: 0 px boven en 8 px onder, en de koppen zijn 5 px hoger (regelhoogte). **Niet gelijk.** |
| 5. Site | Ongewijzigd (item 369 px, koppen als in fase 3.3). |
| 6. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten. |
| 7. Opruimen | Alle testpagina's verwijderd. |

## Bevinding

- **B1 (vervolg) Marges van koppen.** Op de site komen de marges uit `base/_global.scss` (`margin: 1rem 0 0.5rem`) en de regelhoogte uit Bootstrap (1,2); 3.3.1 nam alleen de Bootstrap-marges over (0 boven). In 3.3.2 krijgen de koppen in de editor dezelfde marges en regelhoogte als op de site.

## Opmerking

Het testscript van fase 3.3 liep na de test één keer vast, waardoor een testpagina (Test F33b) bleef staan. Die is bij deze test verwijderd; er staan weer de 12 oorspronkelijke pagina's.

## Blijvende wijzigingen op de testsite

Geen.
