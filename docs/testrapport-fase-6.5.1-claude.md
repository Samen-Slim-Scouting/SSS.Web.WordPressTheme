# Testrapport fase 6.5.1: herstel stap 9, plugin 1.4.1 (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.36 en plugin *Samen Slim Scouting – Overstap* 1.4.1, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.5.1.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken):

- Samen Slim Scouting 2.0.36 actief.
- Plugins:
  - actief: Timber 1.23.4, *Scouting groepen Events calendar Widget* 1.3.2 en Yoast SEO 29.1;
  - niet actief: ACF Pro 6.8.13.1.
- Stap 9 "uitgevoerd", met het verslag uit fase 6.5: "Om te zetten of omgezet: 2" en "Plugin Update Checker: verwijderd". Dat getal komt nog van plugin 1.4.0.
- `debug.log` voor en na: 55678 bytes.

## Resultaat

Beide herstelpunten werken. Er zijn geen fouten gevonden.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Thema 2.0.36 en plugin 1.4.1, actief. De toestand van de wizard bleef gelijk. |
| 2.1 Timber deactiveren | Geslaagd. Het verslag groeide door: "Om te zetten of omgezet: 2", met "Plugin Update Checker: verwijderd" en "Timber: gedeactiveerd". Het getal klopt nu met het aantal regels. |
| 2.2 Kalenderwidget-plugin deactiveren | Geslaagd. "Om te zetten of omgezet: 3"; "Timber: gedeactiveerd" staat er nog, en "Scouting groepen Events calendar Widget: gedeactiveerd" is erbij. |
| 2.3 Terugzetten | Geslaagd. "Teruggezet: 2"; beide plugins zijn weer actief en stap 9 is "teruggezet". |
| 2.4 Opnieuw Timber deactiveren | Geslaagd. Het verslag begon opnieuw: "Om te zetten of omgezet: 1", alleen "Timber: gedeactiveerd". |
| 2.5 Terugzetten | Geslaagd. "Teruggezet: 1"; Timber is weer actief. |
| 3.1 Verwijderen zonder "bewust overslaan" | Geslaagd. Na de bevestiging: "Niet alle stappen 1 tot en met 7 zijn uitgevoerd. …". ACF Pro staat nog onder *Plugins*, niet actief. |
| 4. Opruimen | Geslaagd. De plugins zijn actief en inactief zoals vooraf. `debug.log` is ongewijzigd en er zijn geen fouten in de browserconsole. |

## Blijvende wijzigingen

- Stap 9 staat op "teruggezet" (vooraf "uitgevoerd"). Het oude verslag met "Plugin Update Checker: verwijderd" is daardoor niet meer te zien; Plugin Update Checker zelf was al in fase 6.5 verwijderd.
- Verder is de site gelijk aan vooraf.
