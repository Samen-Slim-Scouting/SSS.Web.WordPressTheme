# Testplan fase 3.0.2: herstel widgeteditor

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.0.2.zip` (themaversie 2.0.7). Achtergrond: [testrapport-fase-3.0.1-claude.md](testrapport-fase-3.0.1-claude.md).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.7 als actief thema.
2. Noteer de grootte van `wp-content/debug.log` en open *Weergave → Widgets*.
   **Je ziet:** de widgeteditor werkt; er komt geen melding over "wp-editor" bij in `debug.log`.
3. Open een pagina en een bericht in de blokeditor.
   **Je ziet:** de panelen Banner (en Slider bij de homepagina) staan er nog.
