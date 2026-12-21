# Testrapport fase 3.4.1: herstel Nieuws items (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.17, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.4.1.md`.

Testinhoud (na afloop verwijderd): categorie "Nieuws test", twee gepubliceerde berichten (met en zonder uitgelichte afbeelding) en één concept.

## Resultaat

Alle stappen geslaagd. B1 en B2 van fase 3.4 zijn opgelost.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.17 actief. |
| 2. Zijbalk | "Met beeld", "Zonder beeld", "Concept bericht (niet gepubliceerd)". |
| 3. Site | Zonder afbeelding: grijs beeldvak (`rgb(204,204,204)`) met de witte datum. Met afbeelding: de foto bedekt het vlak, ongewijzigd. Het concept verschijnt niet. De editor toont hetzelfde. |
| 4. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten. |
| 5. Opruimen | Pagina, drie berichten en de categorie verwijderd (200). Over: 0 berichten, categorie "Uncategorized". |

## Opmerking

In de prullenbak staat een pagina "Berichten" (id 545, vandaag 16:33) met een Nieuws items-blok. Die is niet door de tests gemaakt, maar door het beheeraccount van de gebruiker; hij is blijven staan.

## Blijvende wijzigingen op de testsite

Geen.
