# Testrapport fase 2.1 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.4 (geïnstalleerd door de gebruiker)
- **Vergelijking:** https://scouting-collect.nl (oude thema)
- **Browser:** Microsoft Edge, headless, User-Agent `Mozilla/5.0 (theme test)`
- **Werkwijze:** instellingen vooraf vastgelegd en na afloop vergeleken (gelijk). Testinhoud: de pagina "Testpagina F21", na afloop definitief verwijderd. De wijzigingen in het sliderpaneel zijn niet opgeslagen.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1.1 | OK | `theme.css?ver=2.0.4`; de slider met de twee slides van de oude site staat er nog. |
| 2.1 | OK | Kop "Zomerkamp 2027": 80 px op 1440 px, 40 px op 768 px, 32 px op 375 px (twee regels, hele woorden). Op geen enkele breedte horizontaal scrollen (was 141 px op 375 px). |
| 3.1 | OK | Testsite en oude site geven dezelfde HTML: "Home » Je zocht naar kamp" en "Home » 404-fout: pagina niet gevonden". |
| 4.1 | OK | Ruimte tussen de schakelaar en de velden en tussen de velden, in beide panelen. |
| 4.2 | OK (gebruiker) | Het voorbeeld is door de gebruiker bevestigd. Omlaag en Omhoog wisselen de slides, en aan het begin en eind zijn ze uitgeschakeld. Met "Slide toevoegen" komt er een lege slide bij en "Slide verwijderen" haalt hem weg; dat geldt ook voor slide 1. Steeds gecontroleerd in de bewerkte meta van de editor. Het voorbeeld in een nieuw tabblad ging in de headless browser niet open, dus dat deel is niet gezien. De volgorde op de site volgt de opgeslagen meta (fase 2, 4.3). |
| 5.1 | OK | Homepagina met de twee slides. |
| Overig | OK | Geen JavaScript-fouten op de site. In de editor één mislukte netwerkaanvraag (`ERR_ADDRESS_INVALID`), waarschijnlijk bij de mislukte poging om het voorbeeld te openen; niet onderzocht. |

## Bevinding (cosmetisch)

- Binnen een slide staat het label "KOP" direct onder de knoppen "Andere afbeelding" en "Verwijderen", zonder ruimte. Tussen de hoofdvelden is de ruimte wel goed.

## Blijvende wijzigingen

- De slider op de homepagina (pagina 24) blijft staan op verzoek van de gebruiker (al gezet in fase 2.1).

**Correctie (21-12-2026, fase 3.0):** `WP_DEBUG` stond tijdens deze test wel aan; ik had `debug.log` niet bekeken. Het log (via FTP, vanaf 10:31) bevat alleen de melding "print_emoji_styles is verouderd", veroorzaakt door het thema; hersteld in 2.0.6 (zie `testrapport-fase-3.0-claude.md`). Geen andere meldingen van het thema.
