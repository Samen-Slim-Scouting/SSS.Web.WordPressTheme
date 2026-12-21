# Testplan fase 5.3: afronding

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-5.3.zip` (themaversie 2.0.26). Dezelfde inhoud staat in `dist/samen-slim-scouting.zip`, de zip voor een GitHub-release. Noteer vooraf de instellingen van de tab *Footer*; zet ze na afloop terug.

Deze fase verandert alleen documentatie en het versienummer. Dit plan is een eindcontrole.

## 1. Installatie en themagegevens

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.26 als actief thema, zonder meldingen.
2. Open *Weergave → Thema's* en klik op het thema voor de details.
   **Je ziet:** de voorlopige miniatuur met het logo van Samen Slim Scouting, versie 2.0.26, "Door Samen Slim Scouting" met een link naar samenslimscouting.nl, en de Nederlandse beschrijving ("Thema voor scoutingverenigingen. Een uitbreiding op het Scouting Nederland-thema 'scoutingnl 2020' …").

## 2. Merk op de afgesproken plekken

1. Open *Weergave → Site-instellingen*.
   **Je ziet:** bovenaan "Aangeboden door Samen Slim Scouting" met logo en link; onderaan "Hulp nodig?" met het e-mailadres en de website, en het diagnoseblok met "Thema: Samen Slim Scouting 2.0.26".
2. Open een pagina in de blokeditor en klik op de **+**.
   **Je ziet:** de categorie "Samen Slim Scouting" met de zes blokken.
3. Bekijk de voorpagina met de footerregel aan (*Site-instellingen → Footer*), en daarna met de regel uit.
   **Je ziet:** aan: onderaan de footer "Thema door Samen Slim Scouting" met een link; uit: geen regel en verder geen verschil. Nergens anders op de site staat de naam of het logo van Samen Slim Scouting.

## 3. Rondgang over de site

1. Bekijk de voorpagina, een pagina, een categoriearchief, de zoekpagina, `/kalenderitems/` en een niet-bestaand adres (404), op 1440 en 375 px.
   **Je ziet:** alles zoals in fase 5.2, geen horizontale scroll.
2. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 4. Opruimen

Zet de tab *Footer* terug zoals vooraf.
