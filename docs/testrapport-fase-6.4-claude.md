# Testrapport fase 6.4: overstap-plugin 1.3.0, stap 7 en 8 (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.34 en plugin *Samen Slim Scouting – Overstap* 1.3.0, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.4.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken):

- Samen Slim Scouting actief.
- Widgetgebieden: *Sidebar* `block-2..4`, *Footer* `block-10`, inactief `block-9, 5, 6`.
- ACF Pro en Plugin Update Checker niet actief; *Scouting groepen Events calendar Widget* actief.
- Stap 0 telt 0 widgets van het oude thema.
- `debug.log` voor en na: 55678 bytes.

## Resultaat

Stap 7 en 8 werken zoals bedoeld. Er zijn geen fouten in het thema of de plugin gevonden. Twee opmerkingen staan onderaan: de oude kalenderwidget bij *Inactieve widgets*, en de testinhoud die niet helemaal weg kon.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Thema 2.0.34 en plugin 1.3.0, actief. |
| 1.2 Wizard | Geslaagd. Stap 7 en 8 hebben een beschrijving en de knoppen *Voorbeeld* en *Uitvoeren*, zonder het vinkje "Ook overschrijven". Stap 9 volgt nog. |
| 2. Testinhoud | Geslaagd, met een omweg (zie opmerking 2). ACF Pro en scoutingnl 2020 geactiveerd. Via de REST API voor widgets, met de ACF-velden zoals het widgetformulier ze stuurt, drie widgets gemaakt:<br>– *Sidebar*, onderaan: `acf_posts_widget-2` "Test links", subtitel "Handige pagina's", pagina's 8 en 15;<br>– *Footer*, bovenaan: `acf_gallery_widget-2` "Test galerij", subtitel "Foto's", afbeeldingen 335 en 303;<br>– *Sidebar*, onderaan: `scoutingnl_calendar_widget-2` "Test agenda".<br>Het oude thema toonde de galerij in de footer met twee afbeeldingen. Daarna Samen Slim Scouting weer actief en ACF Pro weer uit. Na het openen van *Weergave → Widgets* waren de twee ACF-widgets uit de widgetgebieden gehaald; de kalenderwidget stond er nog. Stap 0 telde 3. |
| 3.1 Voorbeeld stap 7 | Geslaagd. "Widget "Test links" wordt de widget Links in Sidebar-widgets.", "Widget "Test galerij" wordt de widget Galerij in Footer-widgets.", "Widget "Test agenda" wordt de widget Maandkalender in Sidebar-widgets." De widgetindeling was daarna ongewijzigd. |
| 3.2 Uitvoeren | Geslaagd.<br>– Sidebar: `block-2..4`, `sss_links-2`, `sss_month_calendar-2`, op de plekken van de oude widgets.<br>– Footer: `sss_gallery-2`, `block-10`.<br>Op een pagina met de template *Pagina met sidebar*:<br>– *Links*: "Test links", "Handige pagina's", met links naar *Over ons* en *Privacy & veiligheid*;<br>– *Maandkalender*: december 2026, zonder titel;<br>– in de footer *Galerij*: "Test galerij", "Foto's", twee afbeeldingen die naar het origineel linken.<br>Stap 7 "uitgevoerd", met de knop *Deze stap terugzetten*. |
| 3.3 Opnieuw uitvoeren | Geslaagd. "Om te zetten of omgezet: 0 · Overgeslagen: 3"; de widgetindeling bleef gelijk en er zijn geen dubbele widgets. |
| 3.4 Terugzetten | Geslaagd. "Teruggezet: 5"; de widgetindeling is precies gelijk aan die vóór de stap. |
| 4.1 Voorbeeld stap 8 | Geslaagd. Eén melding: "Test klassen (ID 551) gebruikt klassen van het oude thema: titel (nu title), tekst (nu text). …". Er zijn geen andere pagina's van de site met oude klassen. Gravity Forms staat niet op de site; er zijn dus geen formulieren. |
| 4.2 Uitvoeren | Geslaagd. Hetzelfde verslag; de pagina "Test klassen" is teken voor teken ongewijzigd. Er is niets in de back-up gezet, dus er is geen knop om terug te zetten. |
| 5. Opruimen | Geslaagd, met een rest (opmerking 2).<br>– Pagina 551 en de kalenderwidget verwijderd.<br>– De twee ACF-widgets verwijderd met het oude thema even actief, daarna Samen Slim Scouting weer actief.<br>– De widgetindeling van beide thema's is gelijk aan vooraf en ACF Pro is niet actief.<br>– `debug.log` ongewijzigd; geen fouten in de browserconsole. |

## Opmerkingen

**1. De oude kalenderwidget staat na stap 7 bij Inactieve widgets.** De plugin *Scouting groepen Events calendar Widget* is nog actief, en zijn widget bestaat nog als instelling. WordPress zet een geregistreerde widget die in geen enkel widgetgebied staat, zelf bij *Inactieve widgets*. Op de site is hij dus niet te zien. Hij verdwijnt zodra de plugin weg is (stap 9). Voor de ACF-widgets gebeurt dit niet, omdat hun type in het nieuwe thema niet bestaat.

Ik heb dit zo gelaten: de wizard laat de oude widgetgegevens staan, zodat er niets verloren gaat. Het alternatief is dat stap 7 de omgezette kalenderwidget uit de instellingen van de plugin haalt. Dat is ook terug te zetten, maar het maakt de stap groter.

**2. Testinhoud aanmaken en een rest.** Eerst maakte ik de widgets via de REST API met widgetnummer −1, zoals een nieuw widgetformulier dat gebruikt. WordPress sloeg ze toen echt op als nummer −1. Daardoor werkten de drie oude widgettypen in de widgeteditor van het oude thema niet meer ("Ongeldig widget type"). De REST API kon die widgets niet verwijderen, omdat hij "−1" leest als "1".

Hersteld met het verwijderveld van de gewone widget-opslag van WordPress (`delete_widget` met `the-widget-id`), daarna de widgets gemaakt met nummer 2. De widgettypen werken weer.

Er blijven 16 optieregels met de ACF-veldwaarden van de testwidgets achter: `widget_acf_posts_widget--1_*`, `widget_acf_gallery_widget--1_*`, `widget_acf_posts_widget-2_*`, `widget_acf_gallery_widget-2_*` en de bijbehorende `_`-regels. Die zijn zonder databasetoegang niet te verwijderen. Er verwijst niets meer naar, ze hebben geen effect op de site, en het nieuwe thema en de wizard lezen ze alleen bij een widget met hetzelfde nummer. Verwijder ze zo nodig met phpMyAdmin (`DELETE FROM wp_options WHERE option_name LIKE '%widget_acf_%widget-%\_%'`, eerst met `SELECT` controleren).

## Blijvende wijzigingen

- De 16 optieregels uit opmerking 2.
- De wizard toont bij stap 7 "teruggezet" en bij stap 8 "uitgevoerd".
- De ID's tot en met 551 zijn verbruikt.
- Verder is de site gelijk aan vooraf.
