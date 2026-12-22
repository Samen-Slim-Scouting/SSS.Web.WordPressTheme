# Testplan fase 6.4: overstap-plugin 1.3.0, stap 7 en 8

Testsite: **https://test.scouting-collect.nl** (kopie van www.scouting-collect.nl). Bestanden:

- `dist/samen-slim-scouting-fase-6.4.zip`: thema 2.0.34, met plugin 1.3.0 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.3.0 los.

Leg vooraf vast: de wizardtoestand, de indeling van de widgetgebieden (*Weergave → Widgets*, ook *Inactieve widgets*) en welke plugins actief zijn. Zet na afloop alles terug en verwijder de testinhoud.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.34 en *Samen Slim Scouting – Overstap* 1.3.0, actief.
2. Open *Weergave → Overstappen*.
   **Je ziet:** stap 7 *Widgets* en stap 8 *Overige onderdelen* hebben een beschrijving en de knoppen **Voorbeeld** en **Uitvoeren**, zonder het vinkje "Ook overschrijven". Stap 9 volgt nog.

## 2. Testinhoud

De widgets van het oude thema bestaan alleen met het oude thema en ACF Pro actief.

1. Activeer ACF Pro en daarna het thema scoutingnl 2020.
2. Zet onder *Weergave → Widgets* (maak je ze via de REST API, gebruik dan het widgetnummer dat WordPress toekent, niet −1):
   - in *Sidebar widgets*, onderaan: *ACF Pagina's en berichten Widget* met titel "Test links", subtitel "Handige pagina's" en twee pagina's;
   - in *Footer widgets*, bovenaan: *ACF Gallery Widget* met titel "Test galerij", subtitel "Foto's" en twee afbeeldingen;
   - in *Sidebar widgets*, onderaan: de widget van *Scouting groepen Events calendar Widget* met titel "Test agenda".
3. Bekijk een pagina met sidebar en de footer.
   **Je ziet:** de drie widgets (de agenda zonder titel).
4. Activeer Samen Slim Scouting weer en deactiveer ACF Pro.
5. Open één keer *Weergave → Widgets*.
   **Je ziet:** WordPress toont de drie oude widgets niet meer (ze zijn van een onbekend type).
6. Voor stap 8: maak een pagina "Test klassen" met in de code-editor een blok *Eigen HTML*: `<div class="callout"><h3 class="titel">Titel</h3><p class="tekst">Tekst</p></div>`.

## 3. Stap 7: widgets

1. Klik bij stap 7 op **Voorbeeld**.
   **Je ziet:** "Widget "Test links" wordt de widget Links in Sidebar-widgets", "Widget "Test galerij" wordt de widget Galerij in Footer-widgets", "Widget "Test agenda" wordt de widget Maandkalender in Sidebar-widgets", en eventueel oudere widgets van de site. Er is niets gewijzigd.
2. Klik op **Uitvoeren**.
   **Je ziet:** onder *Weergave → Widgets* de widgets *Links*, *Galerij* en *Maandkalender* op de plekken van de oude widgets, met dezelfde titel, subtitel, pagina's en afbeeldingen; *Maandkalender* zonder titel. Op de site: de links in de sidebar, de galerij in de footer en de maandkalender. Zolang de kalenderwidget-plugin actief is, zet WordPress de oude kalenderwidget zelf bij *Inactieve widgets*; op de site is hij niet te zien.
3. Voer stap 7 opnieuw uit.
   **Je ziet:** "Om te zetten of omgezet: 0" met de widgets bij *Overgeslagen*; er komen geen dubbele widgets bij.
4. Klik op **Deze stap terugzetten**.
   **Je ziet:** de widgetindeling is weer zoals vóór de stap (zonder de nieuwe widgets).

## 4. Stap 8: overige onderdelen

1. Klik bij stap 8 op **Voorbeeld**.
   **Je ziet:** bij *Let op*: "Test klassen (ID …) gebruikt klassen van het oude thema: titel (nu title), tekst (nu text). …". Gravity Forms staat niet op de testsite, dus er zijn geen formulieren.
2. Klik op **Uitvoeren**.
   **Je ziet:** hetzelfde verslag; de pagina "Test klassen" is niet gewijzigd.

## 5. Opruimen

1. Zet stap 7 en 8 terug als dat nog niet is gedaan, en verwijder de pagina "Test klassen".
2. Zet de widgets terug zoals vooraf. De oude widgets staan alleen nog in de opties van het oude thema; laat ze staan of verwijder ze met het oude thema actief.
3. Controleer dat ACF Pro weer niet actief is.
4. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
