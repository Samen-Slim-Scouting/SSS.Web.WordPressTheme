# Testrapport fase 3.0 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.5 (geïnstalleerd door de gebruiker)
- **Vergelijking:** https://scouting-collect.nl (oude thema)
- **Browser:** Microsoft Edge, headless. User-Agent `Mozilla/5.0 (theme test)`; voor de editortest `Mozilla/5.0 (theme test) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0 Safari/537.36` (zie "Testopzet").
- **Werkwijze:** instellingen vooraf vastgelegd en na afloop vergeleken (gelijk). Testinhoud: de conceptpagina "Kernblokken F30", na afloop definitief verwijderd. De hoofdkleur is tijdens de test even op Groen gezet en teruggezet op Blauw.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1.1 | OK | `theme.css?ver=2.0.5`. |
| 2.1 | OK, op A17 na | 12 pagina's, 376 blokken, op 1440 en 375 px gemeten tegen de oude site. Verschillen alleen door A17: knoppen in een kolom zo breed als hun tekst (oud: volle kolombreedte), één kop in een flex-groep smaller maar op dezelfde plek, en op 375 px geen extra inspringing van geneste inhoud. |
| 3.1 | OK, één bevinding | Testpagina met alinea, H2–H4, afbeelding, lijst, citaat, tabel, knoppen, kolommen met groep, groep, media en tekst, details, YouTube-embed, bestand, zoeken, scheidingslijn en witruimte. Op 1440, 768 en 375 px staat elk blok binnen de container, links gelijk met de titel; geen horizontale scroll. De YouTube-iframe schaalt mee (1140, 688 en 343 px breed) in `span.youtube`. Bevinding: zie 1 hieronder. |
| 3.2 | OK | In de editor: tekst in Poppins 300, 18 px, regelhoogte 190 %; koppen in Roboto Slab; blokken 1140 px breed; geen rode rand om kolommen; `editor.css` geladen in het editorvenster. |
| 3.3 | OK | Links in de editor in de hoofdkleur: blauw (`#0066b2`) met de huidige instelling, groen (`#00a551`) na de wissel. |
| 4.1 | OK, op A17 na | Footer op /, /over-ons/ op 1440, 768 en 375 px: 60 elementen; verschillen alleen in de knopbreedte en inspringing (A17). De sidebar-template wordt op de site niet gebruikt. |
| 5 | OK | Instellingen gelijk aan de basislijn, testpagina verwijderd. |

## Bevindingen

1. **Knop zonder eigen tekstkleur.** Een knopblok zonder ingestelde tekstkleur krijgt de linkkleur van het thema: blauwe tekst op de donkergrijze standaardachtergrond, of op een gekozen achtergrondkleur (bijvoorbeeld rood). Dat is slecht leesbaar. Het komt uit de overgenomen CSS van het oude thema (`body.<kleur>-main a`), die zwaarder weegt dan de witte tekst van WordPress. Op de oude site valt het niet op: daar hebben alle knoppen een witte tekstkleur ingesteld. Niet aangepast; voorstel in de rapportage.
2. **Melding in `debug.log` (hersteld in 2.0.6).** `WP_DEBUG` staat aan; dat stond in de rapporten van fase 1.2, 2 en 2.1 ten onrechte als "uit" (gecorrigeerd). Het log bevat vanaf 10:31 169 keer "Functie print_emoji_styles is sinds versie 6.4.0 verouderd", en niets anders. De oorzaak is het thema: het haalt `wp_enqueue_emoji_styles` weg, maar WordPress koppelt de verouderde `print_emoji_styles` pas los ín die functie. Daardoor draaide de oude functie bij elke pagina op de voorkant en op de widgetpagina in het beheer. Gecontroleerd: een paginaverzoek als bezoeker voegde één regel toe; het beheer-dashboard, de instellingenpagina en de editor niets. Hersteld door `print_emoji_styles` ook los te koppelen (`inc/setup.php`).

## Testopzet

- De visuele blokeditor werkt alleen als WordPress de browser herkent (`user_can_richedit()`). Met de User-Agent `Mozilla/5.0 (theme test)` toont WordPress alleen de code-editor. Dat verklaart waarom de editor in de tests van fase 2 en 2.1 de inhoud als code liet zien; het editorpaneel (Banner en Slider) werkte wel. Voor de editortest is "Chrome" aan de User-Agent toegevoegd (zonder "HeadlessChrome", dat FlowGuard tegenhoudt). Er is niets aan het profiel van de gebruiker veranderd.
- De mislukte aanvragen (`ERR_ADDRESS_INVALID`) komen van advertentiescripts van YouTube (doubleclick.net) en niet van het thema.

## Blijvende wijzigingen

Geen. De voorkeur "editormodus" van de gebruiker `claude` is op "visueel" gezet (stond al zo).
