# Testrapport fase 5.4.1: maandkalender in de sidebar (uitgevoerd door Claude)

Datum: 22-12-2026 ("vandaag" = 22 december). Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.28, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-5.4.1.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd): zoals in fase 5.4.
- *Sidebar-widgets*: `block-2` t/m `block-4`.
- *Footer-widgets*: `block-10`.
- *Inactieve widgets*: `block-9`, `block-5`, `block-6`.
- Themakleuren: `green-main` / `blue-support`.

Testinhoud (na afloop definitief verwijderd):
- dezelfde vijf kalenderitems, testpagina en twee widgets *Maandkalender* als in fase 5.4;
- voor stap 4 de pagina "Test lijsten" en in beide widgetgebieden een widget *Pagina's en berichten* met drie links.

## Resultaat

Alle stappen geslaagd. Bevinding B1 uit fase 5.4 is opgelost.

| Stap | Uitkomst |
|---|---|
| 1. Installatie | 2.0.28 actief. |
| 3.1 Sidebar | Het cijfer van vandaag (22e, met een item) en van de 25e is groen (`#00a551`, hoofdkleur) op de lichte tint (`#cbffe5`). Het cijfer van de voorbije 17e is grijs (`#ccc`) op grijs (`#eee`). Het rooster heeft weer 0,25rem (4 px) binnenruimte en geen opsommingstekens. Dat geldt op 1440 en op 375 px, hetzelfde als in de footer. |
| 3.2 Rood / paars | De cijfers zijn rood (`#e1071a`) op een rode tint, in de sidebar en in de footer; de balk is paars. Daarna teruggezet. |
| 4. Andere lijsten | *Pagina's en berichten* in de sidebar: blauwe links (`#0066b2`), geen opsommingsteken, geen inspringing. In de footer: witte links, opsommingsteken, 16 px inspringing. Dat is zoals in fase 5.4. *Recente berichten* in de sidebar: ongewijzigd (geen opsommingsteken). |
| Herhaling 5.4 | Het dagarchief, het bladeren, de grenzen van twee jaar, het toetsenbord en de toegankelijke namen werken zoals in testrapport 5.4. Er is geen horizontale scroll. |
| 5.1 Fouten | Geen JavaScript-fouten van het thema. debug.log is voor en na 55678 bytes. Wel staat bij niet-ingelogde bezoekers een netwerkfout in de console bij `region1.google-analytics.com`. Die aanroep komt van de plugin Google Site Kit op de testsite, niet van het thema: het thema bevat geen analytics-code (grep). |
| 5.2 Opruimen | Items, pagina's en widgets zijn verwijderd. De widgetgebieden en de kleuren zijn weer zoals vooraf. |

## Blijvende wijzigingen op de testsite

Geen.
