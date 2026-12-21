# Testrapport fase 4.2.1: herstel galerij (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.23, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-4.2.1.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd): *Footer-widgets* `block-10`, *Sidebar-widgets* `block-2` t/m `block-4`, *Inactieve widgets* `block-9`, `block-5`, `block-6`.

Testinhoud (na afloop verwijderd): een widget "Pagina's en berichten" (twee pagina's) en een widget "Galerij" (vijf afbeeldingen) in *Footer-widgets*.

## Resultaat

Alle stappen geslaagd; beide bevindingen uit fase 4.2 zijn opgelost.

| Stap | Uitkomst |
|---|---|
| 1. Versie | 2.0.23 actief. |
| 2.1 Formulier | In de widgeteditor vijf voorbeelden naast elkaar op één rij, zonder stippen (`list-style: none`, `padding: 0`). |
| 2.2 Site 1440 px | Galerij zonder stippen (`list-style: none`), `ul` zonder inspringing (`padding-left: 0`); de eerste afbeelding begint op 735 px, net als de titel "Foto’s"; vier per rij, vijfde op de tweede rij. De links van "Pagina's en berichten" houden hun stip (`disc`). |
| 2.2 Site 375 px | Zelfde: eerste afbeelding en titel op 15 px, vier per rij, geen horizontale scroll. |
| 2.3 Fouten | Geen JavaScript-fouten; debug.log voor en na 55678 bytes. |
| 3. Opruimen | Beide widgets verwijderd; de widgetgebieden zijn weer precies zoals vooraf. |

## Blijvende wijzigingen op de testsite

Geen.
