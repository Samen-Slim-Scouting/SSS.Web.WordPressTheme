# Niet geverifieerd

Wat zonder draaiende WordPress (of zonder toegang tot de beheeromgeving van vrijheid.scouting.nl) niet vast te stellen was. Per fase aangevuld.

## Fase 0 (verkenning)

- **Menukeuze in het oude thema:** de Timber-context vraagt de menu's `va` en `va-footer` op, terwijl de locaties `hoofdmenu` en `footermenu` heten. Waarom live toch het hoofdmenu verschijnt (een menu met slug `va` of een terugvaloptie van Timber), heb ik alleen uit de code afgeleid, niet gezien.
- **Instellingen van de live site:** de waarden in de Site Settings (bijv. of `toon_belico` aan staat, of het logo een achtergrond heeft) zijn alleen afgeleid uit de HTML.
- **Paginering in Timber:** de klassen van `span.dots` en het gedrag aan het eind van de reeks komen uit kennis van Timber 1.x, niet uit een live voorbeeld (live archieven hebben minder dan 30 items; alleen de zoekpagina toont paginering zonder "vorige").
- **Echt calloutblok, nieuwsblok, kaart, videoslider, `menu-side`, widgets, kalenderarchief:** komen live niet voor. De verwachte markup is uit de Twig- en PHP-code afgeleid, niet gezien.
- **Kalenderwidget:** alleen de code gelezen; het uiterlijk is afgeleid uit de CSS van de plugin en het thema.
- **Visueel effect van de geneste omwikkeling** op tablet en mobiel (cumulatieve padding): afgeleid uit de CSS (Bootstrap 4.2.1 `.container` + `.container.no-padding` bij ≤ 1024 px), niet gemeten.
- **Licentie van UrbanJungle:** volgens de gebruiker heeft Scouting Nederland een licentie (V9). Het licentiebestand en de voorwaarden voor herverspreiding in een publieke repo heb ik niet gezien.
- **WordPress 7-wijzigingen:** in fase 1 nagelezen in de WordPress 7.0 Field Guide en de notitie over de iframe-editor (make.wordpress.org). Gevolgen voor fase 3: blokken met `apiVersion` 3 (dan draait de editor in een iframe, dus editorstijlen via `add_editor_style` en geen code die de globale `document` gebruikt), en `"role": "content"` op de inhoudsattributen vanwege de bredere contentOnly-modus. Fase 1 heeft nog geen blokken.

## Fase 1 (skelet en statische pagina's)

Statisch gecontroleerd: `php -l` (PHP 8.0.30), PHPCS met WordPress Coding Standards 3 en PHPCompatibilityWP (`8.0-`), ESLint en Stylelint (`@wordpress/scripts` 38), Sass 2.2 zonder waarschuwingen, `wp-scripts build`, de klassencontrole, de pakketcontrole en de verbodenlijst. **Niet uitgevoerd** (er draait geen WordPress), dus alleen gelezen:

- **Alle templates en de instellingenpagina:** of de pagina's er echt uitzien zoals verwacht, of opslaan per tab werkt en of de mediakiezer opent. De markup is alleen op papier vergeleken (`markup-parity.md`).
- **Omwikkeling van bovenliggende blokken:** of `render_block_data` in WordPress 7.0 voor bovenliggende blokken echt `null` als ouderblok meegeeft (dat is de grond voor "bovenliggend"), ook in widgetgebieden en in herbruikbare blokken.
- **Menuklassen:** of de WordPress-klassen op de menu-items (onder andere `current-menu-item`, `menu-item-has-children`) hetzelfde zijn als live; de volgorde kan verschillen.
- **Paginering:** het aantal nummers rond de huidige pagina, vergeleken met Timber.
- **Quirks mode:** de verschillen tussen `modern` en `compatibel` (zie `quirks-mode-notes.md`) zijn afgeleid, niet gemeten.
- **Kleurcontrast:** berekend uit de kleurwaarden (`contrast.md`), niet in een browser gemeten.
- **SVG-upload:** of WordPress een SVG accepteert hangt ook af van de bestandstypecontrole van de server (`finfo`); niet te testen zonder server.
- **Vertalingen:** er is nog geen `.pot`-bestand (volgt in fase 5); alle teksten staan wel in `__()` met het tekstdomein.
- **Node-versie:** `@wordpress/scripts` 38 vraagt Node 24.15 of hoger; gebouwd is met Node 24.12 (alleen een waarschuwing van npm, de build slaagde).
- **Categoriearchieven met kalenderitems** (fase 4): of de hoofdquery van een categoriearchief ook kalenderitems toont, hangt af van WordPress; controleren als het posttype er is.

## Fase 1.1 (herstelronde)

- **Gecontroleerd met de testsite als bron, niet op de testsite zelf:** de nieuwe CSS is beoordeeld op kopieën (via curl) van `/`, `/contact/` en de 404 van test.scouting-collect.nl, in Edge 159, met de 404-markup met de hand aangepast naar de nieuwe template. Of de geïnstalleerde zip hetzelfde laat zien, moet de test uitwijzen.
- **`:has()`** voor de sitetitel zonder logo werkt in alle huidige browsers; in een browser van vóór 2023 blijft de oude weergave (onderstreept, lager), zonder andere gevolgen.

## Fase 1.2 (herstelronde)

- **Menu:** de breedte en plaats van de menu-items zijn gemeten met de nieuwe CSS op de opgehaalde HTML van de testsite, met de witruimte van de nieuwe walker met de hand nagebootst (gelijk aan het oude thema: 941 px). Niet gemeten met de geïnstalleerde zip.
- **Uitgelichte afbeelding in de container** en de uitlijning van "Verwijderen": alleen gelezen, niet in een browser bekeken.
