# Testrapport fase 6.5: overstap-plugin 1.4.0, stap 9 en documentatie (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.35 en plugin *Samen Slim Scouting – Overstap* 1.4.0, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.5.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken):

- Samen Slim Scouting 2.0.35 actief.
- Widgetgebieden: *Sidebar* `block-2..4`, *Footer* `block-10`, inactief `block-9, 5, 6`.
- Plugins:
  - actief: Timber 1.23.4, *Scouting groepen Events calendar Widget* 1.3.2 en Yoast SEO 29.1;
  - niet actief: ACF Pro 6.8.13.1 en Plugin Update Checker.
- Wizard: stap 1, 3, 4, 6 en 7 "teruggezet", stap 5 en 8 "uitgevoerd", stap 2 en 9 nog niet uitgevoerd. De back-up is leeg.
- `debug.log` voor en na: 55678 bytes.

## Resultaat

Stap 9 werkt zoals bedoeld. Er is één fout gevonden: het getal in het verslag klopt niet na terugzetten en daarna verwijderen (fout 1). Een herstel is klaar, maar nog niet geïnstalleerd. Opmerking 2 gaat over een verschil met het testplan.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Thema 2.0.35 en plugin 1.4.0, actief. |
| 1.2 Stap 9 in de wizard | Geslaagd. De tabel toont ACF PRO, Plugin Update Checker, de kalenderwidget-plugin en Timber met een vinkje (geen aangevinkt), elk met "actief" of "niet actief" en het advies. Yoast SEO staat er zonder vinkje, met "Behouden: …". Daaronder staan de open stappen (1, 2, 3, 4, 6 en 7), het vinkje "Ik sla deze stappen bewust over.", en de knoppen *Deactiveren* en *Definitief verwijderen*. ACF heeft geen "Kan nu niet weg": volgens het voorbeeld van stap 6 staan er geen oude blokken in de inhoud, en eigen veldgroepen zijn er niet. |
| 2.1 Niets aangevinkt | Geslaagd. Er verscheen een bevestiging; daarna de melding "Niet alle stappen 1 tot en met 7 zijn uitgevoerd. …". Met het vinkje voor de open stappen: "Er is geen plugin aangevinkt die de wizard kan opruimen." Er is niets veranderd. |
| 2.2 Timber, zonder "bewust overslaan" | Geslaagd. De melding over de open stappen; Timber bleef actief. |
| 2.3 Kalenderwidget in de sidebar | Geslaagd. Widget `scoutingnl_calendar_widget-3` tijdelijk onderaan de *Sidebar* gezet. Bij de plugin stond "Kan nu niet weg: De widget van deze plugin staat nog in een widgetgebied (stap 7).", zonder vinkje. Daarna de widget verwijderd en was het vinkje terug. (Een widget die alleen bij *Inactieve widgets* staat, blokkeert niet; dat is bedoeld.) |
| 3.1 Deactiveren | Geslaagd. "De aangevinkte plugins zijn gedeactiveerd. …". In de tabel en onder *Plugins* stonden beide als "niet actief". Stap 9 was "uitgevoerd", met in het verslag "Om te zetten of omgezet: 2", "Scouting groepen Events calendar Widget: gedeactiveerd" en "Timber: gedeactiveerd", en met de knop *Deze stap terugzetten*. |
| 3.2 Site | Geslaagd. De voorpagina, pagina 8, pagina 15 en het archief van de kalenderitems gaven status 200, beginnen met `<!DOCTYPE html>` en draaien in standards mode. Er is geen pagina met een maandkalender op de site: er zijn geen kalenderitems, geen kalenderblok en geen kalenderwidget in een widgetgebied. Dat deel is dus niet te zien geweest. |
| 4.1 Terugzetten | Geslaagd. "Teruggezet: 2". Timber en de kalenderwidget-plugin zijn weer actief; stap 9 is "teruggezet" en de knop *Deze stap terugzetten* is weg. |
| 5.1 Plugin Update Checker verwijderen | Geslaagd, met fout 1. De bevestiging zegt dat de wizard dit niet kan terugzetten; na bevestigen: "De aangevinkte plugins zijn verwijderd." Plugin Update Checker staat niet meer onder *Plugins* en niet meer in de tabel. Het verslag noemt "Plugin Update Checker: verwijderd", maar het getal erboven is 2 in plaats van 1. |
| 5.2 Actieve plugin verwijderen | Geslaagd. Timber aangevinkt: "Er is geen plugin aangevinkt die de wizard kan opruimen." Timber bleef actief. |
| 6. Documentatie | Geslaagd. De README van het thema, `readme.txt` van de plugin en `docs/releasing.md` noemen dezelfde negen stappen, met dezelfde titels als de wizard. "In aanbouw" of "volgt in een volgende" komt nergens meer voor. |
| 7. Opruimen | Geslaagd. De plugins zijn actief en inactief zoals vooraf (behalve de verwijderde Plugin Update Checker), en de widgetindeling is gelijk aan vooraf. `debug.log` is ongewijzigd en er zijn geen fouten van het thema of de plugin in de browserconsole. Twee 404-meldingen in de console kwamen van het testopzetje (een niet-bestaande pagina /kalender/ en een widget-ID dat niet bestond). |

## Fout en opmerking

**1. Fout: na terugzetten en verwijderen klopt het getal in het verslag niet.** *Definitief verwijderen* nam het oude resultaat van stap 9 over, ook als die stap was teruggezet. Daardoor stond er "Om te zetten of omgezet: 2" (van het deactiveren) boven één regel "Plugin Update Checker: verwijderd". Het verwijderen zelf ging goed.

Bij het nalezen bleek ook dat twee keer *Deactiveren* na elkaar het verslag van de eerste keer overschreef. Terugzetten activeert dan wel alle plugins weer.

Het herstel staat klaar in `includes/step-plugins.php` (nog niet gecommit en niet geïnstalleerd):

- Beide knoppen schrijven het verslag via één kleine functie.
- Bij een stap die "uitgevoerd" is, groeit het verslag; na "teruggezet" begint het opnieuw.
- Het getal is het aantal regels.

PHPCS slaagt. Dit hoort in een herstelronde 6.5.1 (plugin 1.4.1, thema 2.0.36).

**2. Opmerking: verwijderen vraagt niet om de open stappen.** *Deactiveren* stopt als stap 1 tot en met 7 niet allemaal zijn uitgevoerd en "bewust overslaan" niet is aangevinkt. *Definitief verwijderen* doet dat niet. Ik heb dat zo gelaten: verwijderen werkt alleen voor plugins die al niet actief zijn, en de bevestiging waarschuwt dat het niet terug te zetten is. Het testplan vraagt hier niets over. Wil je dezelfde controle ook bij verwijderen, dan is dat een kleine toevoeging.

## Blijvende wijzigingen

- Plugin Update Checker is van de testsite verwijderd (testplan stap 5, zoals vooraf gemeld). De gegevens in de database zijn blijven staan.
- De wizard toont bij stap 9 "uitgevoerd", met in het verslag "Plugin Update Checker: verwijderd". Er is niets terug te zetten, want de back-up bewaart geen verwijderde plugins.
- Het widgetnummer `scoutingnl_calendar_widget-3` is gebruikt en weer verwijderd.
- Verder is de site gelijk aan vooraf.
