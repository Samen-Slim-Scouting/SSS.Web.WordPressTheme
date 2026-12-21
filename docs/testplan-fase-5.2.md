# Testplan fase 5.2: vertalingen en toegankelijkheid

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-5.2.zip` (themaversie 2.0.25). Noteer vooraf de widgets in *Footer-widgets*; zet dat na afloop terug.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.25 als actief thema.

## 2. Vertaalsjabloon

1. Open `https://test.scouting-collect.nl/wp-content/themes/samen-slim-scouting/languages/samen-slim-scouting.pot`.
   **Je ziet:** een tekstbestand dat begint met `Project-Id-Version: Samen Slim Scouting 2.0.25` en `X-Domain: samen-slim-scouting`, met onder meer "Site-instellingen", "Updates via GitHub" en de bloknamen.
2. Open het beheer (*Weergave → Site-instellingen*, een pagina in de blokeditor).
   **Je ziet:** alle teksten in het Nederlands, zoals voorheen.

## 3. Tekst voor schermlezers

1. Zet de WordPress-widget *Categorieën* (of *Archieven*) met de optie *Als vervolgkeuzelijst tonen* in *Footer-widgets* en werk bij.
2. Bekijk een pagina op de site.
   **Je ziet:** in de footer de keuzelijst zonder een los label erboven (het label heeft de klasse `screen-reader-text`). Een schermlezer leest het label wel voor bij de keuzelijst.
3. Bekijk de home, een bericht, het archief en de zoekpagina, op 1440 en 375 px breed.
   **Je ziet:** de site precies zoals in fase 5.1.
4. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 4. Gravity Forms (alleen als de plugin op een site staat)

1. Maak een formulier met een veld *Naam* met de CSS-klasse `sss-gf-name` en een veld *Bestand uploaden*, en zet het op een pagina.
   **Je ziet:** het naamveld zonder zichtbaar label (zoals in het oude thema); met de Tab-toets op het bestandsveld een zichtbare focusrand.

## 5. Opruimen

Verwijder de testwidget en zet *Footer-widgets* terug zoals vooraf.
