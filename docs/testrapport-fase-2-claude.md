# Testrapport fase 2 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.3 (geïnstalleerd door de gebruiker)
- **Vergelijking:** https://scouting-collect.nl (oude thema), met een slider van 2 slides op de homepagina
- **Browser:** Microsoft Edge, headless, User-Agent `Mozilla/5.0 (theme test)`. Minder beweging getest met de browserinstelling `prefers-reduced-motion: reduce`.
- **Werkwijze:** instellingen vooraf vastgelegd en na afloop teruggezet (vergelijking: gelijk). Testinhoud: de categorieën "Testouder F2" en "Testcategorie F2", het bericht "Testbericht F2" en de pagina "Testpagina F2" (onder "Wat kan Scouting Collect?"), alle vier na afloop definitief verwijderd. Geen media geüpload; voor de beelden zijn bestaande media gebruikt.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1.1 | OK | Actief thema Samen Slim Scouting, `theme.css?ver=2.0.3`. |
| 1.2 | OK | Tab Diversen heeft alleen "Pagina niet gevonden"; geen "Weergavemodus" op de pagina. De bron begint met `<!DOCTYPE html>`, `document.compatMode` is `CSS1Compat`. |
| 2.1 | OK | Paneel "Banner" in de tab Pagina; geen paneel "Slider". |
| 2.2 | OK | In de editor aangezet, kop ingevuld, Hoog gekozen en een beeld gekozen via de mediabibliotheek; na Opslaan staat in de meta `{"show":true,"imageId":211,"heading":"Testbanner F2","type":"high"}`. Laag: banner 380 px, kop in Urban Jungle, 80 px, wit, schaduw 2px 2px 2px. Kruimelpad eronder. |
| 2.3 | OK | Hoog: 580 px. |
| 2.4 | OK | Zonder eigen beeld en zonder standaardbeeld: geen `style`-attribuut, lichtgrijs vlak (#fbfbfb). Met standaardbannerbeeld: dat beeld. |
| 2.5 | OK | Uit: geen banner, `#main` heeft `no-banner`. |
| 3.1 | OK | Bericht met hoge banner (580 px), kop en eigen beeld. |
| 3.2 | OK | Categorie: lage banner met het standaardbeeld, zonder kop; zonder standaardbeeld een grijs vlak. Gelijk aan de oude site (`/category/uncategorized/`: lage banner van 380 px). |
| 4.1 | OK | Op de voorpagina (template Homepagina) het paneel "Slider", geen "Banner". |
| 4.2 | OK | Eén slide: 380 × 1440 px, geen beweging, geen pauzeknop, `slider.js` niet geladen, geen kruimelpad. Het logo (onderkant 190 px) overlapt de eerste kop (508 px) niet meer. |
| 4.3 | OK | Twee slides (dezelfde als op de oude site): na 5,0 s naar slide 2, na 11,5 s naar de kopie van slide 1 en direct terug naar het begin, zonder terugspoelen. Hover: 7 s geen beweging. Visueel gelijk aan de oude homepagina op 1440 px. Op 768 en 375 px 320 px hoog met een kop van 40 en 32 px, zoals de oude site op 375 px. |
| 4.4 | Deels | Zelf niet getest via de knoppen Omhoog/Omlaag in de editor; de volgorde op de site volgt de volgorde in de meta. |
| 4.5 | OK | Na 13 keer Tab focus op "Pauzeren" (zichtbaar). Enter: "Afspelen", `aria-pressed="true"`, 7 s geen beweging; nogmaals Enter: hij loopt weer. |
| 4.6 | OK | Video: 680 px hoog op 1440 px, 400 px op 768 px, 300 px op 375 px (de oude CSS; het testplan noemde 500 px op 768 px, dat is gecorrigeerd). Speelt, gedempt, in een lus; de kop staat over de video. De video blijft binnen `#container-video`. |
| 4.7 | OK | Pauzeknop stopt en start de video. |
| 5.1 | OK | Minder beweging: de slider blijft op de eerste slide (geen kopie, de knop is verborgen); de video start niet en de knop staat op "Afspelen". |
| 6 | OK | Subpagina: Home » Wat kan Scouting Collect? » Factureren. Bericht: Home » Testbericht F2. Categorie: Home » Testouder F2 » Testcategorie F2. Zoeken: Home » Je zocht naar "kamp". 404: Home » Pagina niet gevonden. Jaar: Home » 2026. Auteur: Home » Archief van claude. Voorpagina: geen. Steeds in `div.container.no-padding` in `#main`, laatste deel met `aria-current="page"`. Een zoekterm met HTML wordt geëscaped. |
| Overig | OK | Ongeldige meta via de REST API (`imageId: "x"`, `type: "huge"`) wordt geweigerd (400, `rest_invalid_type`). Geen JavaScript-fouten, behalve de verwachte 404 van de 404-test en de 400 van deze REST-test. |

## Bevindingen

1. **Bannerkop op mobiel.** Op 375 px is de kop van de banner 80 px groot in een kolom van 60 % breed. Woorden breken midden in ("TESTBA / NNER") en de pagina scrolt 141 px horizontaal. De CSS is gelijk aan die van het oude thema, dat voor `#banner h1` geen kleinere maat heeft. Op de oude site valt dit niet te vergelijken: daar heeft geen pagina een banner met kop. Voorstel: dezelfde stappen als bij de slider (2,5 rem tot 1024 px, 2 rem tot 575 px).
2. **Teksten van het kruimelpad.** De oude site (Yoast, Nederlands) toont "Home » 404-fout: pagina niet gevonden" en "Home » Je zocht naar kamp" (zonder aanhalingstekens). Het nieuwe thema toont "Pagina niet gevonden" en "Je zocht naar "kamp"", zoals afgesproken in `expected-markup/08`. Voorstel: de teksten van Yoast overnemen, zodat ze gelijk zijn aan de oude site.
3. **Editorpaneel.** Tussen de schakelaar "Banner tonen" (en "Slider tonen") en het label "ACHTERGRONDBEELD" zit geen ruimte. Alleen cosmetisch.

## Blijvende wijzigingen

- Pagina 24 (de voorpagina) heeft nu opgeslagen meta `sss_banner` en `sss_slider` met de standaardwaarden (alles uit). Dat geeft hetzelfde resultaat als geen meta.
- In de editorvoorkeuren van de gebruiker `claude` staan de welkomstgids en de patroonkeuze bij een nieuwe pagina uit.

**Correctie (21-12-2026, fase 3.0):** `WP_DEBUG` stond tijdens deze test wel aan; ik had `debug.log` niet bekeken. Het log (via FTP, vanaf 10:31) bevat alleen de melding "print_emoji_styles is verouderd", veroorzaakt door het thema; hersteld in 2.0.6 (zie `testrapport-fase-3.0-claude.md`). Geen andere meldingen van het thema.
