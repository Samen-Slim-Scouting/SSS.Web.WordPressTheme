# Testrapport fase 6.5.2: oude kalenderwidget opruimen in stap 7, plugin 1.4.2 (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.37 en plugin *Samen Slim Scouting – Overstap* 1.4.2, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.5.2.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken):

- Samen Slim Scouting 2.0.37 actief; *Scouting groepen Events calendar Widget* 1.3.2 actief.
- Widgetgebieden: *Sidebar* `block-2..4`, *Footer* `block-10`, inactief `block-9, 5, 6`.
- Stap 7 "teruggezet"; stap 0 telt 0 widgets van het oude thema.
- `debug.log` voor en na: 55678 bytes.

## Resultaat

Stap 7 ruimt de oude kalenderwidget nu op, en terugzetten geeft hem terug. Er zijn geen fouten gevonden.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Thema 2.0.37 en plugin 1.4.2, actief. De beschrijving van stap 7 eindigt met "… wordt de widget Maandkalender en verdwijnt bij die plugin. Elke widget komt op dezelfde plek." |
| 2.1 Testinhoud | Geslaagd. Via de REST API voor widgets een widget van de kalenderwidget-plugin gemaakt (`scoutingnl_calendar_widget-4`, titel "Test agenda"). WordPress zette hem eerst bij *Inactieve widgets*; daarna heb ik hem onderaan de *Sidebar* gezet. Stap 0: "Widgets van het oude thema of de kalenderwidget: 1". |
| 3.1 Voorbeeld | Geslaagd. "Widget "Test agenda" wordt de widget Maandkalender in Sidebar-widgets."; de widgetgebieden bleven gelijk. |
| 3.2 Uitvoeren | Geslaagd. Na het openen van *Weergave → Widgets*: *Sidebar* `block-2..4`, `sss_month_calendar-2`, en *Inactieve widgets* alleen `block-9, 5, 6`. De oude kalenderwidget staat nergens meer, ook niet bij *Inactieve widgets*. Stap 0 telt 0. |
| 3.3 Stap 9 | Geslaagd. Bij de kalenderwidget-plugin staat geen "Kan nu niet weg". |
| 4.1 Terugzetten | Geslaagd. "Teruggezet: 4": de widgetindeling, de lijst van omgezette widgets, de widgets *Maandkalender* en de instellingen van de kalenderwidget-plugin. Daarna stond `scoutingnl_calendar_widget-4` weer onderaan de *Sidebar*, met de titel "Test agenda", en was *Maandkalender* weg. Stap 0 telt weer 1. |
| 5. Opruimen | Geslaagd. De testwidget is verwijderd. De widgetgebieden zijn gelijk aan vooraf en stap 0 telt 0. `debug.log` is ongewijzigd en er zijn geen fouten in de browserconsole. |

## Blijvende wijzigingen

- Stap 7 staat nog op "teruggezet", nu met de tijd van deze test.
- De widgetnummers `scoutingnl_calendar_widget-4` en `sss_month_calendar-2` zijn gebruikt en weer weg.
- Verder is de site gelijk aan vooraf.
