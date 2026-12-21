# Testrapport fase 1.2 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.2 (geïnstalleerd door de gebruiker), Extra CSS uit het oude thema overgenomen door de gebruiker
- **Vergelijking:** https://scouting-collect.nl (oude thema)
- **Browser:** Microsoft Edge 159, headless, User-Agent `Mozilla/5.0 (theme test)`
- **Werkwijze:** instellingen vooraf vastgelegd en na afloop teruggezet (vergelijking: gelijk); de testpagina's zijn verwijderd.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1.1 | OK | Versie 2.0.2, `theme.css?ver=2.0.2`. |
| 2.1 | OK | Menu op `/prijzen/` (1440 px): elk item op dezelfde plek en met dezelfde breedte als in het oude thema; menu 941 px breed, net als oud. |
| 2.2 | OK | Met notificatie neemt die 226 px in, de andere items blijven op hun plek; het menu blijft rechts van het logo. |
| 3.1 | OK | Uitgelichte afbeelding met de standaardtemplate en met Pagina met zoekformulier: links gelijk met titel en tekst (150 px op 1440, 16 px op 375), 1024 px breed, geen horizontale scroll. De afbeelding laadt (1024 × 265). |
| 3.2 | OK | Als 404-pagina: afbeelding ook in de container. |
| 4.1 | OK | "Verwijderen" en "Kies afbeelding" hebben hetzelfde midden, met 12 px ertussen. |
| 5.1 | OK | Op de homepagina vinkjes in de lijst en schaduw op de afbeelding van het media-en-tekstblok, uit de overgenomen Extra CSS. |
| Overig | OK | Geen JavaScript-fouten. |

**Correctie (21-12-2026, fase 3.0):** `WP_DEBUG` stond tijdens deze test mogelijk al aan (het log begint om 10:31); ik had `debug.log` niet bekeken. Het log (via FTP, vanaf 10:31) bevat alleen de melding "print_emoji_styles is verouderd", veroorzaakt door het thema; hersteld in 2.0.6 (zie `testrapport-fase-3.0-claude.md`). Geen andere meldingen van het thema.
