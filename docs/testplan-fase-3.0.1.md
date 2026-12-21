# Testplan fase 3.0.1: herstel emoji-melding

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.0.1.zip` (themaversie 2.0.6). Achtergrond: [testrapport-fase-3.0-claude.md](testrapport-fase-3.0-claude.md).

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.6 als actief thema.
2. Noteer de grootte van `wp-content/debug.log` (of leeg het). Open daarna een paar pagina's als bezoeker en de widgetpagina in het beheer.
   **Je ziet:** geen nieuwe regels "print_emoji_styles is verouderd" in `debug.log`.
3. Bekijk de bron van een pagina.
   **Je ziet:** geen emoji-stijl (`img.wp-smiley` / `img.emoji`) en geen emoji-script, net als voorheen.
