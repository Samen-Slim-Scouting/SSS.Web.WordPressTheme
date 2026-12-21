# Testplan fase 3.6: blok Activiteitenkalender

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.6.zip` (themaversie 2.0.19). Test op 1440 en 375 px breed. Het ontwerp staat in `docs/fase-0-vragen.md` (D3, ontwerp A); de stijl volgt de oude kalenderwidget (`docs/expected-markup/24-calendar-widget-reference.html`).

Let op: het posttype Kalenderitems komt pas in fase 4. In deze fase is alleen de lege toestand te zien; de lijst met activiteiten wordt in fase 4 getest.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.19 als actief thema.

## 2. Blok invoegen

1. Voeg in een conceptpagina het blok **Activiteitenkalender** in (categorie Samen Slim Scouting).
   **Je ziet:** een balk in de steunkleur met "Komende activiteiten" en daaronder "Er zijn geen komende activiteiten.".
2. Kijk rechts onder *Instellingen*.
   **Je ziet:** het veld *Kop* (leeg, met "Komende activiteiten" als voorbeeldtekst) en de schuif *Aantal activiteiten* op 5 (1 tot 20).
3. Vul als kop "Agenda" in en zet het aantal op 3.
   **Je ziet:** de balk toont "Agenda".
4. Maak de kop weer leeg.
   **Je ziet:** de balk toont weer "Komende activiteiten".

## 3. Op de site

1. Bekijk de pagina met *Voorbeeld*.
   **Je ziet:** de balk en de melding over de volle breedte van de inhoud, met witruimte boven en onder; zelfde uiterlijk als in de editor.
2. Zet onder *Site-instellingen → Kleuren* een andere steunkleur en bekijk de pagina opnieuw.
   **Je ziet:** de balk volgt de steunkleur. Zet de kleuren terug.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 4. Opruimen

Verwijder de testpagina.
