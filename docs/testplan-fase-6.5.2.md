# Testplan fase 6.5.2: oude kalenderwidget opruimen in stap 7 (plugin 1.4.2)

Testsite: **https://test.scouting-collect.nl** (kopie van www). Bestanden:

- `dist/samen-slim-scouting-fase-6.5.2.zip`: thema 2.0.37, met plugin 1.4.2 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.4.2 los.

Dit lost opmerking 1 uit `testrapport-fase-6.4-claude.md` op. Na stap 7 zette WordPress de oude widget van de kalenderwidget-plugin bij *Inactieve widgets*, zolang die plugin actief was.

Leg vooraf de indeling van de widgetgebieden vast (ook *Inactieve widgets*) en de toestand van de wizard. Zet na afloop alles terug en verwijder de testinhoud. De kalenderwidget-plugin moet actief zijn.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.37 en *Samen Slim Scouting – Overstap* 1.4.2, actief. De beschrijving van stap 7 zegt dat de widget van de kalenderwidget-plugin bij die plugin verdwijnt.

## 2. Testinhoud

1. Zet onder *Weergave → Widgets* de widget van de kalenderwidget-plugin onderaan de *Sidebar*, met de titel "Test agenda".
   **Je ziet:** stap 0 van de wizard telt 1 widget van het oude thema.

## 3. Stap 7

1. Klik bij stap 7 op **Voorbeeld**.
   **Je ziet:** "Widget "Test agenda" wordt de widget Maandkalender in Sidebar-widgets." Er is niets veranderd.
2. Klik op **Uitvoeren**. Open daarna *Weergave → Widgets*.
   **Je ziet:**
   - onderaan de *Sidebar* de widget *Maandkalender*, zonder titel;
   - geen oude kalenderwidget, ook niet bij *Inactieve widgets*.

   Stap 0 telt 0 widgets van het oude thema.
3. Klik bij stap 9 nog niet op iets. Bekijk alleen de regel van de kalenderwidget-plugin.
   **Je ziet:** geen "Kan nu niet weg" over de widget.

## 4. Terugzetten

1. Klik bij stap 7 op **Deze stap terugzetten**.
   **Je ziet:**
   - "Teruggezet: …";
   - onder *Weergave → Widgets* weer de oude kalenderwidget "Test agenda" onderaan de *Sidebar*, en geen *Maandkalender*.

   Stap 0 telt weer 1 widget.

## 5. Opruimen

1. Verwijder de oude kalenderwidget uit de *Sidebar*. Controleer dat de widgetgebieden gelijk zijn aan vooraf.
2. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
