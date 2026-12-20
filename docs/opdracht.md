# Opdracht: zelfstandig WordPress-thema als uitbreiding op het Scouting Nederland-thema "scoutingnl 2020"
 
> Dit bestand is de volledige opdracht voor Claude Code. Lees het in zijn geheel, werk fasegewijs (sectie 9) en stop na elke fase voor review. Wat hier als "te verifiëren" staat, controleer je in de code, in de live HTML of in `docs/expected-markup/`; neem het niet aan.
>
> Dit vervangt de eerdere opdracht `brief-vervangend-thema.md`. Het uitgangspunt is anders: er hoeft **geen** rekening gehouden te worden met bestaande websites, bestaande content of bestaande ACF-gegevens.
 
> **Harde regel: draai of host zelf geen WordPress.** Geen Docker, `wp-env`, WordPress Playground, LocalWP, XAMPP/WAMP of andere lokale of externe WordPress-omgeving, en geen database. Je bouwt het thema "blind" en controleert het met statische middelen (sectie 7.1). De gebruiker test het daarna zelf op een werkende WordPress-website (sectie 7.2) en rapporteert terug. Lever daarom na **elke fase** een installeerbare zip met een testplan.
 
## 1. Doel
 
Bouw een **nieuw, zelfstandig WordPress-thema**, aangeboden door **Samen Slim Scouting** (https://samenslimscouting.nl; zie sectie 5.8 voor het merk), als **uitbreiding en voortzetting van het Scouting Nederland-thema "scoutingnl 2020"** (versie 1.7.10, map `hansrochat-scouting-2020-7696afcbde3b`, gemaakt voor Scouting Nederland door RWW). Het nieuwe thema ziet er hetzelfde uit en heeft dezelfde functies en blokken als dat thema, maar **vereist geen enkele plugin** en kan daarna verder worden uitgebreid.
 
**Verwantschap in één zin:** dit is een doorontwikkeling van het Scouting Nederland-thema, **geen child theme**. Een child theme zou het oude thema (met ACF, Timber en de updater) als ouder nodig hebben, en dat is precies wat vervalt. Het nieuwe thema staat los, is zelfstandig te installeren en vervangt het oude thema op een site, zonder het te vereisen.
 
De uitbreiding bestaat uit: (1) de afhankelijkheden vervallen, (2) alles blijft wat het thema nu kan, (3) het thema krijgt een nette basis om op voort te bouwen (eigen blokken, instellingenpagina, Engelstalige CSS) en (4) het draagt het merk van Samen Slim Scouting naast de herkomst bij Scouting Nederland (sectie 5.8).
 
Afhankelijkheden die vervallen:
- Advanced Custom Fields Pro (ACF)
- Timber en Twig
- Plugin Update Checker (vervangen door een eigen kleine updater op de publieke GitHub-repo, sectie 5.7)
- TGM Plugin Activation (de plugin-installatiemelding)
- Yoast SEO (het thema mag er niet van afhankelijk zijn; als het actief is, werkt het er netjes mee samen)
 
"Hetzelfde" betekent: dezelfde zichtbare uitvoer, dezelfde zes blokken met dezelfde velden en opties, dezelfde instellingenpagina, hetzelfde post type en dezelfde widgets. Het betekent **niet** dat de code, de markup of de gegevensopslag identiek zijn.
 
### Wat expliciet niet nodig is
- Geen compatibiliteit met bestaande sites of bestaande `acf/*`-blokken in `post_content`.
- Geen migratiescript, geen kopiëren van `theme_mods`, geen lezen van ACF-metasleutels.
- Een eventueel later migratiepad is een apart project en valt buiten deze opdracht.
 
### Randvoorwaarden
- Eenvoud boven over-engineering. Geen frameworks of tooling die niet nodig is. Kies bij twijfel de kleinste oplossing die het gedrag levert.
- Iteratief werken in kleine stappen. Elke fase eindigt met een installeerbare zip en een testplan voor de gebruiker (sectie 7.2) en een stop voor diens resultaten.
- **Geen WordPress draaien of hosten** (zie hierboven en sectie 2.1).
- **Alle CSS die je schrijft is Engels: selectors, klassennamen, ID's, variabelen, mixins en commentaar.** Zie sectie 6.
- Het merk Samen Slim Scouting verschijnt alleen op de plekken uit sectie 5.8; het uiterlijk van de website zelf verandert niet.
- Het oude thema is **alleen-lezen referentie** (uitgepakt in `reference/`). Wijzig het niet en kopieer er geen code uit zonder die te begrijpen en te herschrijven.
 
## 2. Beschikbare bronnen en beperkingen
 
De gebruiker heeft **geen toegang** tot hosting, database of uploadmap en kan die niet aanleveren. Je hebt:
1. De themazip `wp-tc4_scouting2020_1.zip` (bevat `hansrochat-scouting-2020-7696afcbde3b/`), inclusief `src/` (SCSS), `acf-json/` (alle veldgroepen), `assets/views/` (Twig) en de gebundelde `acf.zip`, `plugin-update-checker.zip` en `scouting-kalender-widget.zip`.
2. De **publieke live site** https://vrijheid.scouting.nl als referentie van één werkende installatie (uitvoer en uiterlijk). De URL-lijst staat in `urls-vrijheid.txt` (81 pagina's plus één niet-bestaand adres voor de 404; 82 regels). De shell mag mogelijk geen verbinding met de live site maken: gebruik dan Playwright of de browsertools van de sessie (alleen om publieke pagina's te lezen), of vraag de gebruiker om een netwerkvrijgave.
3. De publieke REST API van die site (`/wp-json/wp/v2/…`) voor titels, slugs, structuur en `content.rendered`.
 
**Let op:** de live site gebruikt maar een deel van het thema (zie sectie 4). Voor de blokken en opties die daar niet voorkomen (nieuws, kalender, Google Map, menutype `menu-side`, de overige kleurencombinaties, video-slider, `kalenderitems`, widgets) zijn de **Twig-templates, PHP-bestanden en SCSS van het oude thema** de referentie. Je kunt die niet uitvoeren; je leest en ontleedt ze.
4. Het **logo van Samen Slim Scouting**, door de gebruiker aangeleverd in de map `reference/` (zie sectie 5.8).
 
### 2.1 Geen WordPress draaien (harde regel)
**Niet doen:** Docker, `wp-env`, WordPress Playground, LocalWP, XAMPP/WAMP, de ingebouwde PHP-server met WordPress, MySQL/MariaDB of SQLite-databases voor WordPress, WP-CLI tegen een site, het downloaden en uitvoeren van de WordPress-kern, en elke andere manier om het thema in een draaiende WordPress te laden. Dat geldt ook voor een tijdelijke omgeving "alleen om te testen". Als een controle een draaiende WordPress nodig heeft, sla je die over en zet je hem in `docs/not-verified.md`.
 
**Wel toegestaan (statisch):**
- Bestanden lezen en doorzoeken; de publieke live site lezen (HTML, screenshots, REST API), met mate.
- PHP-CLI **alleen** voor syntaxiscontrole (`php -l`) en voor een klein testharnas dat zonder WordPress-kern een `render.php` met zelfgeschreven stubs uitvoert (sectie 7.1, punt 7).
- Node en npm voor Sass, `@wordpress/scripts` (bouwen van de blokken en editor-scripts), ESLint en Stylelint.
- Composer voor PHPCS met de WordPress Coding Standards, PHPCompatibilityWP en eventueel PHPStan met `php-stubs/wordpress-stubs` (alleen statische analyse).
- Headless browser (Playwright) voor het maken van `screenshot.png` uit een **statische HTML-pagina** met het thema-CSS (geen WordPress) en voor referentiescreenshots van de live site.
 
**Gevolg:** de gebruiker test op een eigen werkende WordPress-site. Alles wat niet statisch te bewijzen is, moet daarom zo eenvoudig en defensief mogelijk zijn (sectie 7.3) en in het testplan staan.
 
### 2.2 "Verwachte uitvoer" als vervanging van een referentieomgeving
Omdat je het oude thema niet kunt draaien, haal je de verwachte HTML uit twee bronnen en bewaar je hem in `docs/expected-markup/` (één bestand per onderdeel, met de bron erbij):
1. **Live HTML** van vrijheid.scouting.nl voor alles wat daar voorkomt: kop met logo en menu, notificatie-item, slider, banner, kruimelpad, footer, de blokken Featured items, Twee kolommen en Callout, kernblokken, archief, zoekresultaten, 404 en de `ufaq`-pagina's. Normaliseer (verwijder nonces, `?ver=`, plugin-scripts).
2. **De Twig-templates en PHP-code van het oude thema** voor wat live niet voorkomt: nieuws, Google Map, kalender (zoals bepaald in 3.4), `menu-side`, video-slider, `kalenderitems`-archief en de widgets. Schrijf de verwachte HTML met de hand uit de Twig-code (invulwaarden als voorbeeld).
 
Dit zijn **je specificaties**: je templates moeten dezelfde elementen, volgorde, attributen en (na de klassenmapping van sectie 6) klassen opleveren.
 
## 3. Wat het oude thema doet (de functionele scope)
 
Lees de bronbestanden zelf; dit is het overzicht om te toetsen dat je alles hebt.
 
### 3.1 Templates (Twig in `assets/views/`, PHP-wrappers in de themawortel)
`index`, `home` (paginatemplate "Homepagina"), `page`, `page-sidebar`, `page-search`, `single`, `single-kalenderitems`, `archive`, `archive-kalenderitems`, `search`, `404`, plus `partials/`: `banner`, `slider`, `meta`, `tags`, `sidebar`, `searchform`, `navigation/menu`, `navigation/breadcrumbs`, `navigation/paging`, `snippets/snippet-archive` en `snippet-archive-kalenderitems`, en `base`, `html-header`, `footer`.
Belangrijk gedrag: slider alleen op de voorpagina, banner op alle andere pagina's en op categoriearchieven; kruimelpad op alles behalve de voorpagina; zoekresultaten en archieven 30 per pagina, zoeken beperkt tot `post`, `page` en `attachment`; de 404-pagina kan via de instellingen naar een gekozen pagina verwijzen.
 
### 3.2 Instellingenpagina "Site Settings" (nu ACF-optiepagina)
Tabs en velden:
- **Beelden:** `logo`, `achtergrond_logo_tonen`, `standaard_banner_beeld`.
- **Footer:** `social_media_bronnen_kop`, herhaler `social_media_bronnen` (`naam`, `ico` = Font Awesome-klassen, `url`), `copyright`.
- **Menu:** `menu_type` (`menu-top` of `menu-side`), `toon_zoekico`, `zoekpagina` (pagina), groep `notificatie` (`tekst`, `link` naar pagina), `toon_mailico`, `mailadres`, `toon_belico`, `telefoonnummer`.
- **Themakleuren:** `hoofdkleur` en `steunkleur`, elk één van groen, blauw, geel, rood, oranje, paars.
- **Diversen:** `pagina_niet_gevonden` (pagina).
 
### 3.3 Velden per pagina of bericht
- **Banner** (pagina's behalve de homepage-template, en berichten): `banner_tonen`, `achtergrondbeeld`, `kop`, `type` (hoog of laag). Valt terug op `standaard_banner_beeld` als er geen eigen beeld is.
- **Slider** (alleen pagina's met template "Homepagina"): `slider_tonen`, `type` (`slider` of `video`), herhaler `slides` (`achtergrondbeeld`, `kop`), `video_kop`. Het type `video` toont `assets/video/video-banner.mp4` met een kop.
 
### 3.4 De zes blokken (categorie "scouting-blocks")
| Blok | Velden | Uitvoer |
|---|---|---|
| **Featured items** | `kop`; herhaler `featured_items`: `kop`, `beeld`, `tekst` (wysiwyg), knop | `.gb-featured-items` met `.featured-item` (titel als link als er een knop-URL is, achtergrondbeeld, tekst, knop) |
| **Nieuws items** | `titel` (één categorie), `news_items` (meerdere berichten of pagina's) | `.gb-news-items`: categorietitel als link, per item beeld (middelgroot) met datum `d F Y`, titel, 25-woorden-uittreksel, "Lees meer"; onderaan "Meer {categorie}" |
| **Callout** | `eigen_beeld` (ja of nee), `beeld` of `beeldenlijst` (bijl, boei, gps, haken, hout, kompas, lamp, touw, zaklamp, zakmes uit `assets/img/stijl/`), `titel`, `tekst` (wysiwyg), knop | `.gb-callout` met `.callout > .beeld + .content` |
| **Twee kolommen** | `kolom_headerbeeld` (`beeld`, `kop`, `tekst` als platte tekst, knop) en `kolom_wysiwyg` (`kop`, `tekst` wysiwyg, knop) | `.gb-two-columns` met `.col-headerimage` en `.col-wysiwyg` |
| **Activiteitenkalender** | geen velden | Zie opmerking hieronder. |
| **Kaart** (was Google Map) | één kaartveld (adres, lat, lng, zoom) | `.gb-gmap` met `data-lat`, `data-lng`, `data-zoom`, hoogte 400 px, een markering en scrollwiel uit |
 
Een **knop** is overal dezelfde groep: `tekst`, `url` (link) en `kleur` ∈ blauw, groen, zwart.
 
### 3.4a Kernblokken worden omwikkeld (verborgen onderdeel van het blokgedrag)
Naast de zes eigen blokken doet het oude thema nog iets met **alle gewone WordPress-blokken** (alinea, kop, afbeelding, kolommen, lijst, tabel, knoppen, groep, enzovoort). In `lib/plugins.php` staat een `render_block`-filter (`scoutingnl_wrap_block`) dat de uitvoer van elk blok waarvan de naam niet met `acf/` begint (en die niet leeg is) omwikkelt met `<div class="gb-standard container no-padding">…</div>`. Dit is wat de inhoud van bijna alle pagina's (ook op vrijheid.scouting.nl) op containerbreedte houdt; de klasse `.gb-standard` zelf heeft geen eigen CSS, de breedte komt van `container no-padding`. Op de live footer is het ook zichtbaar (`<div class="widget footer"><div class="gb-standard container no-padding">…`).
 
Eisen voor het nieuwe thema:
- Reproduceer het **effectieve gedrag** voor kernblokken: de zichtbare breedte, marges en uitlijning van elk kernblok, ook van geneste blokken (het filter loopt ook voor blokken binnen kolommen of groepen; controleer in de live HTML of die dubbel omwikkeld worden en wat dat visueel oplevert) en van blokken in widgetgebieden.
- Kies de eenvoudigste oplossing die dat uiterlijk geeft. Voorkeur: een `render_block`-filter in het thema dat alleen **bovenliggende** blokken omwikkelt (zonder verdubbeling), met Engelstalige klassen, of een oplossing in `theme.json`/CSS. Een beslissing die afwijkt van de oude dubbele omwikkeling is toegestaan als de visuele vergelijking (sectie 7) klopt; leg hem vast in `docs/`.
- Het eigen blokkenwerk (`sss/…`) wordt **niet** omwikkeld door dit filter; die blokken leveren hun eigen container (`.container.no-padding > .row.no-gutters > .col`).
- Controleer de volle breedte-opties (`alignfull`, `alignwide`), de WordPress-kernblokken met eigen stijl (`wp-block-columns`, `wp-block-image`, `wp-block-table`, `wp-block-buttons`, `wp-block-media-text`, `wp-block-details`, `wp-block-embed`, `wp-block-file`, `wp-block-search`, `wp-block-separator`, `wp-block-spacer`) en de WordPress-versie-afhankelijke klassen (`is-layout-flow`, `is-layout-constrained`) op de live site. Dit zijn de kernblokken die in de 81 pagina's voorkomen (zie sectie 4); ze moeten er in het nieuwe thema hetzelfde uitzien. De editorstijlen in `gb-editor-styles` (3 regels `wp-block` in `_gb-editor-styles.scss`) horen daarbij.
- Zet in het testplan (sectie 7.2) een testpagina met één van elk van deze kernblokken, plus geneste varianten, zodat de gebruiker de breedte en uitlijning kan vergelijken met dezelfde inhoud op vrijheid.scouting.nl.
 
**Blokcategorie (inconsistentie in het oude thema):** de vijf ACF-blokken noemen categorie `scouting-blocks` (die niet bestaat) en het kaartblok `scoutingnl-blocks` (die wel is geregistreerd, met de titel "scoutingnl custom blokken"). In de editor staan de blokken daardoor niet netjes bij elkaar. Het nieuwe thema gebruikt **één** categorie voor alle zes (sectie 5.8, punt 5).
 
**Bewust niet overnemen uit hetzelfde bestand:** de `ppp_nonce_life`-filter (verlengt de levensduur van nonces van een plugin) en de Gravity Forms-filter `gform_ip_address` zijn site- of pluginspecifiek en horen niet in een thema; vermeld ze in `docs/inventory.md` als weggelaten.
 
**Opmerkingen over fouten of lacunes in het oude thema (neem ze niet blind over):**
- Het blok **Activiteitenkalender** is in het oude thema een lege huls: er is een PHP-callback, maar geen template (`gb-calendar.twig` bestaat niet) en geen veldgroep. Bepaal in fase 0 (met `scouting-kalender-widget.zip` en de `.widget_calendar`-CSS in `style.css`) hoe de bijbehorende kalenderwidget eruitziet en werkt. Bouw het blok als **toekomstige activiteiten uit `kalenderitems`** (datum ≥ vandaag, oplopend, aantal instelbaar met standaard 5) in dezelfde stijl als die widget. Leg het ontwerp voor aan de gebruiker voordat je het in fase 3 bouwt (beslispunt D3).
- Het nieuwsblok heeft een kapotte `style`-attribuut (`background-image:url(…;`, haakje ontbreekt). Het nieuwe blok moet het beeld wel tonen. Vergelijk visueel met een gecorrigeerde versie van het oude thema en documenteer de afwijking.
- Het oude thema zet `<html>` vóór `<!doctype html>`. Zie sectie 5.
 
### 3.5 Overige functies
- **Post type `kalenderitems`:** `supports`: title, editor, thumbnail, custom-fields, page-attributes; categorieën en tags; `has_archive`; `show_in_rest`; veld `datum` (opslag `Ymd`, weergave `dd.mm.jjjj`). Datumarchieven met eigen rewrite rules (`/kalenderitems/2026/12/`, jaar, jaar/maand, jaar/maand/dag, met feed en paginering). Eigen archieftemplate en snippet.
- **Widgets:** twee eigen widgets: "Pagina's en berichten" (titel, subtitel, lijst van gekozen pagina's of berichten als `ul.footer-links`) en "Galerij" (titel, subtitel, afbeeldingen). Zie `lib/menus-widgets.php`.
- **Widgetgebieden:** `sidebar-widgetarea` (wrapper `<div class="widget sidebar">`, geen titelwrapper) en `footer-widgetarea` (wrapper `<div class="widget footer">`, titel in `<h3>`).
- **Menu's:** twee locaties (hoofdnavigatie en footernavigatie), drie niveaus, zie `navigation/menu.twig` voor de exacte markup, inclusief notificatie-item en zoek-, mail- en belicoon.
- **Overig:** `post-thumbnails`, `custom-background`, `editor-styles` (`gb-editor-styles.css`), lazysizes voor afbeeldingen, oEmbed-wrapper `span.youtube` en `span.vimeo`, SVG-upload, gallery-shortcode uitgeschakeld, `body_class` met `cat-{slug}` en `p-{slug}` plus kleurklassen, opschoning van `wp_head`, emoji's en XML-RPC uit, adminbalk verborgen, `page-excerpts`, "Alle instellingen" voor beheerders. Beoordeel per punt of het in een thema thuishoort (voorkeur: overnemen als het het visuele of functionele gedrag raakt, anders weglaten en vermelden).
- **Admin- en loginstijlen:** `_custom-login.scss` en `_scouting-admin.scss` in `src/`. Lees ze en neem alleen over wat zichtbaar nuttig is.
 
### 3.6 Alle kleurvarianten
Het thema is bedoeld voor meerdere Scoutinggroepen. De CSS bevat de zes hoofdkleuren en zes steunkleuren (`green-main`, `blue-support`, enzovoort) met achtergrond- en footerbeelden per kleur (`bg-footer-*-main.png`, `bg-skyline-*-main.png`). **Alle 36 combinaties moeten werken.** Controleer minstens de vier combinaties uit sectie 2.1 volledig en de rest steekproefsgewijs.
 
## 4. Wat de vrijheid.scouting.nl-site daarvan gebruikt (visuele referentie)
 
Van de 81 pagina's gebruiken er 16 een thema-onderdeel dat uit ACF komt: Featured items (6 pagina's), Twee kolommen (1), Callout (3), de homepage-slider (1 slide), de categoriebanner (5 categoriearchieven; beeld uit "Standaard banner"). De overige pagina's bestaan uit gewone Gutenberg-kernblokken. De site draait met `menu-top`, `green-main` en `blue-support`. Gebruik haar als bewijs dat de basislay-out, het menu, het kruimelpad, de footer en deze onderdelen kloppen. Voor al het andere zijn de Twig-templates en de SCSS van het oude thema de bron (sectie 2.2).
 
## 5. Ontwerpbeslissingen (met standaard; leg voor aan de gebruiker, zie sectie 8)
 
### 5.1 Gegevensmodel (nieuw en eenvoudig)
- **Site-instellingen:** één optie (bijvoorbeeld `sss_settings`, een array) via de Settings API, op een pagina onder *Weergave*. Gebruik de WordPress-mediakiezer (`wp.media`) voor afbeeldingen, een eenvoudige herhaler voor social-media-bronnen en paginakiezers (`wp_dropdown_pages`). Escape en saniteer alles, met nonces en `manage_options`.
- **Banner en slider per pagina:** `register_post_meta()` met `show_in_rest`, bewerkbaar in een paneel in de zijbalk van de blokeditor (`PluginDocumentSettingPanel`). De slider-slides zijn een arraymeta met JSON-schema. Het banner-paneel verschijnt bij pagina's (behalve de homepage-template) en berichten; het slider-paneel alleen bij de homepage-template.
- **Kalenderitems:** metaveld `datum` (string `Ymd`), met een datumkiezer in de zijbalk.
- **Blokken:** eigen namespace `sss/…` (bijvoorbeeld `sss/callout`, zie D6). Vermijd de `acf/`-namespace volledig.
 
### 5.2 Blokken: native Gutenberg
- Eén map per blok onder `blocks/` met `block.json` (attributen, `render` naar een PHP-bestand), `edit.js` (React, `@wordpress/scripts`) en `render.php`. De uitvoer wordt op de server gerenderd (dynamische blokken), zodat markup aan te passen is zonder inhoud te migreren.
- Editor-UI: `InspectorControls`, `RichText`, `MediaUpload`/`MediaUploadCheck`, de linkkiezer van WordPress (`LinkControl` of `URLInput`), een knoppengroep voor de kleur (blauw, groen, zwart) en een afbeeldingskiezer met de 10 iconen voor de callout.
- Herhalers (featured items, slides) als `InnerBlocks` met een kindblok, of een array-attribuut met toevoegen, verwijderen en verplaatsen. Kies de eenvoudigste variant die de editor niet frustreert.
- Een blok moet in de editor een voorbeeld tonen dat zo dicht mogelijk bij de voorkant ligt (`gb-editor-styles` hergebruiken of herschrijven).
- Het nieuwsblok kiest een categorie en de berichten met `FormTokenField` of een zoekbare lijst via de REST API.
- **Kaart (voorheen Google Map):** **OpenStreetMap met Leaflet** (besluit D2, definitief), zonder API-sleutel en zonder Google-aanroepen. Leaflet staat lokaal in het thema (geen CDN, geen jQuery). Het blok heet in de editor "Kaart"; het oude `kaart.js` met vaste Google-sleutel neem je **niet** over. Velden en markup blijven gelijk (adres, lat, lng, zoom; `data-lat`, `data-lng`, `data-zoom`; hoogte 400 px). Zoeken van een adres in de editor is optioneel: alleen na een klik op een knop en via Nominatim (max. 1 aanvraag per seconde, geen automatische aanroepen tijdens typen, bronvermelding aanwezig); werkt dat niet, dan vult de gebruiker lat, lng en zoom handmatig in. Het uiterlijk moet zo veel mogelijk lijken op de oude Google Maps-weergave (zie D2).
 
### 5.3 Frontend: bibliotheken
Het oude thema laadt jQuery 1.11.3 (en deregistreert die van WordPress), Bootstrap 4.2.1 (CSS en JS), Popper, Font Awesome 5.2 (CDN), Google Fonts, bxSlider, imagesLoaded en lazysizes. Voor het nieuwe thema:
- **Geen deregistratie van WordPress' jQuery** en geen ongewenste CDN-aanroepen. Host lettertypen en Font Awesome zelf (open licentie, in het thema).
- **Bootstrap:** het thema gebruikt waarschijnlijk alleen het raster (`container`, `row`, `no-gutters`, `col-*`), `img-fluid`, `navbar` en `invisible`. Controleer met grep en neem alleen die onderdelen over (eigen, kleine Engelstalige grid-CSS of een uitgeklede Bootstrap-build). Geen Bootstrap-JS tenzij echt nodig.
- **Slider en mobiel menu:** schrijf een kleine, afhankelijkheidsvrije JavaScript die het gedrag van bxSlider (horizontaal, 1 slide, automatisch doorlopen bij meer dan 1 slide, geen pijlen of paginering, pauze 5000 ms, snelheid 1500 ms, oneindig) en van de menuknop (`#mobile-menu`, klassen `mobile` en `hide-mobile`) reproduceert.
- **Afbeeldingen:** gebruik waar mogelijk native `loading="lazy"`; behoud lazysizes alleen voor achtergrondafbeeldingen als dat visueel nodig is.
- Een tweede lettertype, **UrbanJungle** (in `assets/fonts/`), komt in `style.css` voor via `@font-face`; neem het mee als de CSS het echt gebruikt.
 
### 5.4 Standards mode en een testschakelaar
Het oude thema rendert in quirks mode (`document.compatMode === "BackCompat"`), doordat `<html>` vóór de doctype staat. Het nieuwe thema gebruikt standaard een **geldige HTML5-doctype (standards mode)**. Omdat je het resultaat niet kunt bekijken, kun je verschillen in marges, hoogtes en breedtes niet zelf meten. Daarom:
- Schrijf `docs/quirks-mode-notes.md`: welke CSS-regels van het oude thema gevoelig zijn voor het verschil (hoogtes met `%`, `box-sizing`, tabelen en afbeeldingsafstanden, `line-height`-erfenis), en wat je daarom in de CSS hebt voorkomen.
- Bouw een **testschakelaar** in de Site Settings (tab Diversen): "Weergavemodus" met `modern` (standaard, standards mode) en `compatibel` (zoals scoutingnl 2020: `<html>` vóór de doctype, dus quirks mode). In de modus `compatibel` moet het nieuwe thema zo dicht mogelijk bij het oude uiterlijk komen; houd daarom de **waarden van het oude CSS** aan als uitgangspunt en pas die alleen aan waar de modern-modus het nodig heeft.
- De gebruiker vergelijkt beide modi op de testsite met vrijheid.scouting.nl en beslist daarna. De schakelaar is een **tijdelijk testmiddel**: noteer in de README dat hij na het akkoord van de gebruiker verwijderd wordt.
 
### 5.5 Kruimelpad
Eigen functie die dezelfde zichtbare uitvoer geeft als nu op de live site ("Home » Ouder » Huidige pagina", scheidingsteken `»`, laatste item niet als link). Dek pagina's, berichten (via categorie), categoriearchieven, `kalenderitems`, zoekresultaten en 404.
 
### 5.6 `<head>` en SEO
`add_theme_support( 'title-tag' )`, geldige favicon-verwijzing (`assets/img/ico/favicon.ico`), `wp_head()`. De `meta itemprop`-partial `meta.twig` (microdata) en de tag-lijst: beoordeel of ze in de oude uitvoer worden gebruikt (kijk in `single.php`/`single.twig`) en neem ze alleen over als ze zichtbaar of nuttig zijn. Het thema zelf voegt geen eigen SEO-plugin toe.
 
### 5.7 Updates
De Bitbucket-koppeling van het oude thema (Plugin Update Checker met een privé-repo en sleutels) **vervalt volledig**. Het thema staat in een **publieke GitHub-repository** en werkt zichzelf vanaf daar bij via het gewone WordPress-updatescherm. Bouw dat zo klein en veilig mogelijk, zonder bibliotheek van derden en zonder sleutels:
 
- **Bron:** de GitHub Releases-API van de publieke repo (`https://api.github.com/repos/{owner}/{repo}/releases/latest`), anoniem, zonder token. Repo-eigenaar en -naam staan in één constante in `inc/updater.php` (nu een duidelijke placeholder; de gebruiker levert de repo later aan, vraag er niet naar) en zijn te overschrijven via een filter.
- **Aanhaken:** de filters `pre_set_site_transient_update_themes` (nieuwe versie melden, vergeleken met `Version` uit `style.css` via `version_compare`) en `themes_api` is niet nodig. Gebruik geen eigen updatescherm.
- **Pakket:** de update-URL is het **bijgevoegde release-bestand** (asset) `samen-slim-scouting.zip` dat `npm run zip` bouwt, met de compleet gebouwde CSS en JS erin. Gebruik **niet** de automatisch gegenereerde GitHub-"zipball", want die bevat geen gebouwde bestanden en heeft een verkeerde mapnaam. Als de asset ontbreekt, meld dan geen update. Voeg voor de zekerheid een filter `upgrader_source_selection` toe dat de uitgepakte map naar de themamap (`samen-slim-scouting`) hernoemt, zodat het thema niet als nieuw thema wordt geïnstalleerd.
- **Veiligheid:** accepteer alleen een `browser_download_url` die met `https://github.com/{owner}/{repo}/releases/download/` begint; vertrouw niets uit de API-respons zonder te controleren en te escapen; negeer pre-releases en concepten; gebruik `wp_remote_get` met een korte time-out, een `User-Agent` en HTTP-foutafhandeling (bij een fout stil niets doen). Geen tokens, geen sleutels, geen geheimen in code of repo. Controleer, als de release een checksum meelevert (bijvoorbeeld `SHA256SUMS`), die voor de installatie; zo niet, noteer dat in `docs/known-risks.md`.
- **Frequentie en privacy:** cache het resultaat in een transient (12 uur) en roep GitHub nooit aan bij een gewoon paginabezoek, alleen in het beheer tijdens de normale updatecontrole. Voeg een instelling "Updates via GitHub" toe (standaard aan) en een constante om het uit te zetten. Documenteer in README en `docs/` dat de site hiervoor `api.github.com` aanroept en dat daarbij het IP-adres van de server zichtbaar is.
- **Releaseproces (in de README en `docs/releasing.md`):** versie ophogen in `style.css`, `CHANGELOG.md` bijwerken, `npm run zip`, tag `vX.Y.Z` plaatsen, GitHub Release maken en het zipbestand als asset uploaden. Eventueel een GitHub Actions-workflow die dat bij een tag doet; houd die klein, zonder secrets behalve het ingebouwde `GITHUB_TOKEN`.
- **Repo-inhoud:** omdat de repo publiek is, mag er niets in staan dat niet openbaar hoort: geen sleutels, geen Bitbucket-gegevens, geen `reference/` met het oude thema en geen privégegevens (voeg `reference/` toe aan `.gitignore`). Het logo van Samen Slim Scouting mag erin met de bepaling uit sectie 5.8.
- **Testen:** de updater kun je zonder WordPress niet draaien. Zet daarom een stap in het testplan: installeer een oudere versie op de testsite, publiceer een nieuwere release en controleer onder *Dashboard → Updates* dat de update verschijnt, installeert en de themamap en instellingen intact blijven. Behandel de updater als eigen, kleine zip (fase 5) en zet hem uit zolang de repo-gegevens een placeholder zijn.
 
### 5.8 Merk: aangeboden door Samen Slim Scouting
 
Dit thema wordt aangeboden door **Samen Slim Scouting** (https://samenslimscouting.nl), het overkoepelende initiatief voor digitale diensten voor scoutingverenigingen. Het merk komt overal waar het thema zich voorstelt of waar de beheerder het ziet, **niet** in het uiterlijk van de website zelf: de kleuren en het ontwerp van het thema blijven die van "scoutingnl 2020" (sectie 3.6), zodat de visuele vergelijking blijft kloppen.
 
Gebruik alleen de naam "Samen Slim Scouting" en de gegevens die hier staan. Verzin geen logo, huisstijlkleuren, slogan, bedrijfsnaam of contactgegevens. Ontbreekt er iets (zie de lijst "Aan te leveren" hieronder), maak dan een duidelijke tijdelijke plaatshouder die zonder code-aanpassing vervangen kan worden, en meld dat in je rapport.
 
**Waar het merk komt (relevante plekken):**
1. **Themakop in `style.css`:** `Theme Name`, `Theme URI` (https://samenslimscouting.nl), `Author: Samen Slim Scouting`, `Author URI`, `Version` (standaard **2.0.0**: een nieuwe hoofdversie op het Scouting Nederland-thema dat op 1.7.10 stond, omdat het nieuwe thema geen plugins meer vereist en niet automatisch uitwisselbaar is met de inhoud van het oude), `Description` (Nederlandse beschrijving, bijvoorbeeld: "Thema voor scoutingverenigingen. Een uitbreiding op het Scouting Nederland-thema 'scoutingnl 2020', zonder verplichte plugins. Aangeboden door Samen Slim Scouting."), `Text Domain`, `License`. Verwijder uit de oude kop de ACF Pro-sleutel en `cms@support.scouting.nl`; die gelden niet meer. De oorspronkelijke auteur en opdrachtgever blijven in de README en in `docs/` genoemd (punt 7), niet als `Author` van het nieuwe thema.
2. **Thema-miniatuur `screenshot.png`** (1200 × 900) in de themakeuzepagina van WordPress. Je kunt het thema niet draaien, dus maak een **voorlopige, merkgebonden afbeelding** uit een statische HTML-pagina (logo van Samen Slim Scouting, themanaam en een eenvoudige schematische indeling in de kleuren van het thema) en render die met Playwright. Zet in `docs/` hoe de gebruiker hem later kan vervangen door een echte schermafbeelding van de testsite. Voeg niets toe dat op een echte schermafbeelding lijkt maar het niet is.
3. **Instellingenpagina "Site Settings":** bovenaan een compacte kop "Aangeboden door Samen Slim Scouting" met logo en link, en een blok "Hulp nodig?" met de contactgegevens en een link naar de documentatie. Verder geen reclame in het beheer.
4. **Footer van de website:** optionele regel "Thema door Samen Slim Scouting" met een link naar https://samenslimscouting.nl. Instelling in de Site Settings (tab Footer), **standaard aan**, omdat dat de bedoeling van de aanbieder is; de beheerder kan hem uitzetten. De tekst en de link moeten via de instellingen of een filter aanpasbaar zijn. Voor de visuele vergelijking met de referentie (sectie 7) zet je de regel uit; test hem apart (aan en uit, `menu-top` en `menu-side`, alle kleurencombinaties, 375/768/1440 px).
5. **Blokkencategorie in de editor:** noem de categorie "Samen Slim Scouting" (slug `samen-slim-scouting`), zodat de zes blokken samen onder het merk staan. Gebruik dezelfde categorie voor de blokpatronen als je die maakt.
6. **Blok- en themametadata:** `block.json` (`category`, `textdomain`), de `description` van elk blok, en `Project-Id-Version` en `Language-Team` in `.pot` en `.po`-bestanden.
7. **README en `readme.txt`:** titel, korte beschrijving, over Samen Slim Scouting (één alinea), **herkomst** ("Uitbreiding op het Scouting Nederland-thema 'scoutingnl 2020', oorspronkelijk gemaakt door RWW voor Scouting Nederland"), installatie, ondersteuning (contact), licentie en bronvermelding. Voeg een duidelijk onderdeel **"Overstappen van scoutingnl 2020"** toe met wat gelijk blijft (uiterlijk, blokken, instellingen, kleuren) en wat niet automatisch meegaat: de blokken en velden hebben andere namen en een ander opslagformaat, dus bestaande inhoud met `acf/*`-blokken, ACF-instellingen en paginavelden wordt **niet** overgenomen en moet opnieuw worden ingesteld (of via een apart migratiescript, dat buiten deze opdracht valt). Beloof geen drop-in-vervanging. Houd een changelog bij die de versiehistorie van het oude thema (tot 1.7.10) kort samenvat en daarna met 2.0.0 begint.
8. **Code en repository:** bestandskoppen en docblocks met `@package`, `@author` en copyrightregel van Samen Slim Scouting (jaar 2026); `LICENSE` met de gekozen licentie; repositorynaam passend bij de themamap.
9. **Inlogpagina (optioneel):** het oude thema heeft `_custom-login.scss`. Lees wat daar staat. Gebruik alleen een merkaanpassing van het inlogscherm als het oude thema die ook had, en maak hem uitzetbaar; laat anders het standaard WordPress-inlogscherm zoals het is.
10. **Favicon:** gebruik de WordPress-functie *Siteicoon* (Customizer) in plaats van een vaste `favicon.ico` met het Scouting Nederland-icoon. Zonder ingesteld icoon toont het thema geen favicon (of het Samen Slim Scouting-icoon als de gebruiker dat aanlevert).
11. **Standaardlogo:** als de beheerder in de Site Settings geen logo instelt, toont het thema de sitetitel als tekst. Gebruik het Samen Slim Scouting-logo alleen op de plekken hierboven, niet als vervangend sitelogo.
12. **Aanwijzing voor ontwikkelaars:** in `docs/` een korte pagina "Merk" met de plekken uit deze lijst, de tekstconstanten en de bestanden waar je ze aanpast.
 
Niet doen: geen advertenties, geen volgcode, geen externe aanroepen of afbeeldingen van samenslimscouting.nl bij het laden van een site, geen admin-melding bij installatie en geen wijziging van de beheerdersvoettekst voor het hele WordPress-beheer. Het merk verschijnt alleen op de plekken hierboven.
 
**Aan te leveren door de gebruiker (vraag erom in fase 0, werk ondertussen met plaatshouders):**
- **logo: aangeleverd in de map `reference/`** (naast of buiten de uitgepakte themamap `hansrochat-scouting-2020-7696afcbde3b/`). Zoek daar een afbeeldingsbestand (svg, png, jpg of webp) dat niet bij het oude thema hoort, en dat bij voorkeur "slim", "scouting" of "sss" in de naam heeft. Bij meerdere kandidaten of twijfel vraag je welk bestand het is. Gebruik het logo **ongewijzigd** (niet vervormen, geen kleuren aanpassen). Maak voor de instellingenpagina en de README een geoptimaliseerde kopie (bij SVG: geen scripts of externe verwijzingen; controleer op verborgen metadata) en bewaar het origineel in `assets/brand/` met een `README.md` die zegt dat het logo en de naam eigendom zijn van Samen Slim Scouting en **niet** onder de licentie van de themacode vallen. Leid kleuren voor de kop van de instellingenpagina en de voorlopige `screenshot.png` af uit het logo; verzin geen eigen huisstijl. Een variant voor donkere achtergrond en een icoon zijn optioneel; ontbreken ze, gebruik dan het hoofdlogo;
- huisstijlkleuren en lettertype (alleen nodig voor `screenshot.png` en de kop op de instellingenpagina);
- de juridische naam en eventueel het KvK-nummer voor de copyrightregel en README (anders alleen "Samen Slim Scouting");
- het e-mailadres en de pagina voor ondersteuning (zie beslispunt D9).
 
## 6. CSS in het Engels
 
De bestaande CSS gebruikt Nederlandse klassen (`.beeld`, `.tekst`, `.knop`, `.lees-meer`, `.meer-nieuws`, `.samenvatting`, `.uitgelicht-beeld`, `.item-beeld`, `.datum`, `.vorige`, `.volgende`, `.titel`, `.blauw`, `.groen`, `.zwart`, `.laag`, `.hoog`, enzovoort). In het nieuwe thema schrijf je de CSS opnieuw, met Engelse namen (bijvoorbeeld `.image`, `.text`, `.button`, `.read-more`, `.more-news`, `.summary`, `.featured-image`, `.date`, `.previous`, `.next`, `.title`, `.blue`, `.green`, `.black`, `.low`, `.high`).
- Houd de **uitgangsstructuur en het uiterlijk gelijk**; verander geen waarden zonder reden. Port de SCSS uit `src/` (`common/`, `components/`, `layouts/`, `overrides/`) naar een Engelstalige structuur en pas de templates en blokken aan op de nieuwe namen.
- Houd een **mappingtabel** bij in `docs/class-mapping.md` (oude naam, nieuwe naam, bestand). Dat helpt bij de klassencontrole (sectie 7.1), bij de vergelijking door de gebruiker en bij latere migraties.
- Namen die al Engels zijn en een conventie volgen (`container`, `row`, `btn`, `nav-item`, `nav-link`, `green-main`, `blue-support`, `img-fluid`) mogen blijven.
- Sleutels in gegevens (instellingsnamen, attributen) zijn ook Engels (bijvoorbeeld `primaryColor`), **de beheerinterface blijft Nederlands** (labels, blokkennamen, helptekst), verpakt in `__()` met tekstdomein `samen-slim-scouting` (D6) zodat vertalen later kan.
- Bouwen: Sass met een minimale configuratie; een gecompileerd `style.css` plus een broncode-`src/`. Geen extra frameworks.
 
## 7. Verificatie zonder WordPress te draaien
 
Je kunt het thema niet uitvoeren. Verificatie bestaat daarom uit **statische controles door jou (7.1)**, een **testplan waarmee de gebruiker op een echte WordPress-site test (7.2)** en **defensief bouwen zodat testen op afstand makkelijk is (7.3)**. Wees eerlijk over wat je niet kon controleren: zet het in `docs/not-verified.md` en in je fase-rapport.
 
### 7.1 Statische controles (door jou, vóór elke oplevering)
1. **Syntaxis:** `php -l` op elk PHP-bestand; PHPCompatibilityWP voor de gekozen minimumversies (D8).
2. **PHPCS met WordPress Coding Standards**, vooral de beveiligings- en i18n-regels (escapen, saniteren, nonces, bevoegdheden, tekstdomein). Nul fouten, uitzonderingen alleen met reden.
3. **Optioneel PHPStan** met `php-stubs/wordpress-stubs` op een laag niveau om verkeerde functie-aanroepen en onbekende variabelen te vangen.
4. **JavaScript en blokken:** ESLint (`@wordpress/eslint-plugin`); `wp-scripts build` slaagt zonder waarschuwingen; elk `block.json` voldoet aan het schema (https://schemas.wp.org/trunk/block.json) en elk bestand waarnaar hij verwijst bestaat; de bouwuitvoer staat in de zip, zodat de gebruiker geen Node nodig heeft.
5. **CSS:** Sass compileert zonder waarschuwingen; Stylelint; en een **klassencontrole** (`tools/check-classes.mjs`) die (a) alle klassen en ID's uit PHP-templates, `render.php`, frontend- en editor-JS verzamelt en meldt welke geen CSS-regel hebben (met een toegestane lijst voor WordPress- en Bootstrap-hulpklassen), (b) alle selectors in de CSS meldt die nergens in markup voorkomen (informatief), en (c) bevestigt dat elke oude klasse uit de mappingtabel (sectie 6) hernoemd of bewust weggelaten is, zonder Nederlandse klassen over (`grep` op de lijst oude namen). Genereer CSS en templates uit **dezelfde mappingtabel** zodat ze niet uit elkaar kunnen lopen.
6. **Markup-pariteit op papier:** leg per onderdeel de uitvoer van je template naast het bestand in `docs/expected-markup/` (sectie 2.2) en leg de uitkomst vast in `docs/markup-parity.md`: "gelijk" of "bewuste afwijking" met reden. Zeker voor de zes blokken, de kop, het menu (alle niveaus, notificatie, iconen), het kruimelpad, het archief en de footer.
7. **Optioneel renderharnas zonder WordPress-kern:** kleine PHP-scripts in `tests/render/` die een `render.php` of template-part laden met zelfgeschreven stubs voor een handvol WordPress-functies (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`, `get_permalink`, `get_the_title`, enzovoort) en de genormaliseerde uitvoer naast het verwachte fragment leggen. Alleen voor de blokken en partials, zonder WordPress-bestanden of database. Sla dit over als het meer tijd kost dan het bespaart (eenvoud).
8. **Verbodenlijst:** `grep` op `get_field`, `acf_`, `Timber`, `Twig`, `Puc_`, `tgmpa`, `yoast_`, `wpseo_` en op verwijzingen naar `reference/` in de themacode. Alleen toegestaan in `docs/`.
9. **Pakketcontrole:** `npm run zip` bouwt reproduceerbaar `dist/<themanaam>-fase-N.zip` met de themamap als hoofdmap; de zip bevat `style.css` (met geldige themakop), de gebouwde JS en CSS, `screenshot.png` (1200 × 900), vertaalbestanden en `readme.txt`, en bevat **niet**: `node_modules`, `.git`, `reference/`, `tests/`, `tools/`, bronmaps, sleutels, de zip van het oude thema. Een script controleert dat elke `require` en `include` naar een bestaand bestand wijst, dat het tekstdomein overal gelijk is en dat bestandsnamen geen speciale tekens bevatten.
10. **Defensieve code:** elke plek die opties, post-meta of blokattributen leest heeft een standaardwaarde en faalt stil bij ontbrekende of verkeerde data; geen ongecontroleerde array-indexen; geen fatale fouten bij een lege site.
 
### 7.2 Testplan voor de gebruiker (op een eigen, werkende WordPress-site)
Maak per fase `docs/testplan-fase-N.md` (Nederlands, kort, met genummerde stappen) en een leeg `docs/testrapport-sjabloon.md`:
- **Voorbereiding:** thema-zip uploaden via *Weergave → Thema's → Nieuw thema → Uploaden* en activeren; op de testsite `WP_DEBUG` en `WP_DEBUG_LOG` aan; vermeld waar `wp-content/debug.log` staat en vraag fragmenten ervan terug te sturen. De testsite moet minstens WordPress 7 en PHP 8 draaien (D8); bevestig dat bij de gebruiker. De testsite hoeft geen ACF, Timber of Yoast te hebben; de gebruiker mag het thema met en zonder die plugins uitproberen om te zien dat het niet botst.
- **Per stap:** wat te doen, **wat je moet zien**, en waar de vergelijking te vinden is (verwijs naar een pagina op https://vrijheid.scouting.nl met hetzelfde onderdeel, zodat de gebruiker naast elkaar kan kijken).
- **Dekking over de fasen heen:** instellingenpagina invullen en opslaan; beide menutypen; minstens vier kleurcombinaties (`green-main/blue-support`, `blue-main/green-support`, `red-main/yellow-support`, `purple-main/orange-support`); slider (1 en meerdere slides) en video-variant; banner op een pagina, een bericht en een categorie; mobiel menu; kruimelpad; zoeken en paginering; 404-pagina; footer met en zonder het merkregeltje; elk van de zes blokken (invoegen, invullen, opslaan, herladen, geen "ongeldige of onverwachte inhoud", voorbeeld klopt met de voorkant); een testpagina met alle kernblokken (sectie 3.4a); kalenderitems met verleden en toekomst, datumarchieven; beide widgets; weergavemodus `modern` en `compatibel` (sectie 5.4); schermbreedtes 375, 768 en 1440 px via de ontwikkelaarstools van de browser; browserconsole zonder fouten.
- **Terugmelden:** de gebruiker vult het rapport in (OK, fout of opmerking per stap, met schermafbeelding of foutmelding). Jij verwerkt de resultaten in de volgende iteratie en levert een nieuwe zip. Houd een `CHANGELOG.md` bij met per zip wat er is veranderd.
 
### 7.3 Testen op afstand makkelijk maken
- **Diagnoseblok** onderaan de instellingenpagina (alleen voor beheerders): themaversie, WordPress- en PHP-versie, of `WP_DEBUG` aan staat, de gekozen weergavemodus en een tekstveld "Kopieer dit bij het melden van een probleem". Geen externe aanroepen en geen persoonsgegevens.
- **Nette foutafhandeling:** bij een ontbrekende of onverwachte waarde toont het thema een lege uitvoer in plaats van een fout; bij een onbekende kleur of menutype valt hij terug op de standaard (`green-main`, `blue-support`, `menu-top`).
- **Kleine, losse stappen:** bouw liever vijf kleine zips die elk één onderdeel toevoegen dan één grote, zodat een fout snel te vinden is.
- **Kwaliteit buiten het uitvoeren om:** toegankelijkheid (toetsenbordbediening van menu en slider, `alt`-teksten, `aria`-attributen, kleurcontrast per combinatie als lijst in `docs/contrast.md`), prestaties (geen onnodige CDN-aanroepen, zelf gehoste lettertypen met `font-display: swap`) en beveiliging (escapen, saniteren, nonces, bevoegdheden) controleer je in code, niet in een browser.
 
## 8. Beslispunten (leg voor aan de gebruiker; gebruik de standaard als er geen antwoord komt)
 
- **D1 Standards mode:** standaard **modern (standards mode)** met een tijdelijke testschakelaar naar `compatibel` (quirks mode, zoals het oude thema); de gebruiker beslist na het testen (sectie 5.4).
- **D2 Kaartleverancier (besloten): OpenStreetMap met Leaflet**, zo gelijk mogelijk aan de oude Google Maps-vormgeving. De oude kaart (`kaart.js`) gebruikt de standaard Google-weergave `ROADMAP` met: `scrollwheel` uit (scrollen met het muiswiel zoomt niet), de standaard zoomknoppen uit (`zoomControl: false`), één standaardmarkering op het middelpunt, de opgegeven zoom, taal Nederlands en 400 px hoogte. Bouw dat na:
  - Leaflet met `scrollWheelZoom: false` en `zoomControl: false`; zoomen kan met dubbelklik, pinch en het toetsenbord. Voeg een eigen, kleine plus- en min-knop alleen toe als dat op het oude gedrag lijkt te passen; standaard niet, zoals nu.
  - **Markering:** een eigen SVG-speld in de vorm en rode kleur van de Google-markering (`#ea4335`, met kleine witte binnencirkel), lokaal als bestand; géén afbeeldingen van Leaflet via een CDN. Zet het ankerpunt op de punt van de speld.
  - **Tegels:** standaard de OpenStreetMap-tegels (`https://tile.openstreetmap.org/{z}/{x}/{y}.png`) met de verplichte bronvermelding "© OpenStreetMap-bijdragers". Doe de aanpassing aan het Google-uiterlijk (zachtere kleuren, lichtere wegen) met CSS-filters op het tegelpaneel (bijvoorbeeld lichte `saturate()` en `brightness()`), niet met andere tegelservers. Stel een instelling "Tegel-URL" in de Site Settings in (standaard OSM) zodat de gebruiker later zonder codewijziging een eigen of betaalde tegelleverancier kan invullen; vermeld in de README het gebruiksbeleid van OpenStreetMap (geen zwaar verkeer, geen scrapen) en dat daarvoor een eigen leverancier nodig kan zijn.
  - **Privacy en prestaties:** laad Leaflet en de tegels alleen als er een kaartblok op de pagina staat; stel de kaart uit tot hij in beeld komt (`IntersectionObserver`), met een lege vaste hoogte om verspringen te voorkomen. Documenteer in `docs/` dat bezoekers hun IP-adres aan de tegelserver doorgeven.
  - **Bronvermelding en licentie:** neem de Leaflet-licentie (BSD-2) op in `ATTRIBUTION.md`.
  - **Testplan:** zet naast de kaart op de testsite een screenshot van de oude Google-kaart (de gebruiker levert die, want de oude kaart wordt niet op vrijheid.scouting.nl gebruikt) en laat de gebruiker de markering, zoom en bediening vergelijken.
- **D3 Activiteitenkalender-blok:** standaard "komende kalenderitems" (sectie 3.4). Leg een kort ontwerp voor vóór de bouw.
- **D4 Instellingen:** standaard eigen instellingenpagina via de Settings API. Alternatief: de Customizer.
- **D5 Bibliotheken:** standaard zelf hosten en jQuery 1.11, Bootstrap-JS en bxSlider vervangen door eigen kleine scripts (sectie 5.3).
- **D6 Naam en tekstdomein van het thema:** standaard themanaam **"Samen Slim Scouting"**, mapnaam en tekstdomein `samen-slim-scouting`, blok-namespace `sss` (bijvoorbeeld `sss/callout`), PHP-voorvoegsel `sss_`. Vervang overal de oude voorvoegsels `scoutingnl_` en het tekstdomein `scoutingnl`. De gebruiker kan een andere themanaam kiezen (bijvoorbeeld "Samen Slim Scouting Groepen"); pas dan alle genoemde plekken aan.
- **D7 Herkomst, rechten en licentie:** het thema wordt gepresenteerd als **uitbreiding op het Scouting Nederland-thema** (het oude thema is gemaakt voor Scouting Nederland door RWW). Neem de huisstijlbestanden (`assets/img/stijl/*`, het lettertype UrbanJungle, de videobeelden) daarom standaard over, met bronvermelding in de README (sectie 5.8, punt 7). Vraag de gebruiker wel één keer te bevestigen dat Scouting Nederland deze uitbreiding en het hergebruik van die bestanden onder deze vorm toestaat (bijvoorbeeld via een akkoord of een bestaande afspraak), en of de bronvermelding in de gewenste vorm staat. Zonder die bevestiging neem je de bestanden op een aparte, gemarkeerde manier mee (map `assets/img/stijl/` met een `ATTRIBUTION.md`), zodat ze snel te vervangen zijn. Gebruik het Scouting Nederland-logo en de Scouting-woordmerken **niet** als merk van dit thema (het thema toont geen eigen logo; de beheerder stelt zijn eigen logo in). Controleer de licentievoorwaarden van de oorspronkelijke themacode (de originele `style.css` en de repository noemen er geen; behandel de code als "alle rechten voorbehouden" en schrijf het nieuwe thema dus **opnieuw** in plaats van bestanden te kopiëren, behalve de beeld- en lettertypebestanden hierboven). Standaardlicentie voor de eigen code: GPL-2.0-of-later, met copyright bij Samen Slim Scouting.
- **D9 Ondersteuning en merkgegevens:** standaard het contactadres info@samenslimscouting.nl en de pagina https://samenslimscouting.nl voor "Hulp nodig?" en de README. Dat adres is bekend als algemeen contactadres van Samen Slim Scouting, maar de gebruiker moet bevestigen dat het ook voor themaondersteuning gebruikt mag worden. Ook de footerregel (sectie 5.8, punt 4) is standaard aan; bevestig dit.
- **D8 Minimale versies (besloten): PHP 8 en WordPress 7.** Vul in `style.css` `Requires at least: 7.0` en `Requires PHP: 8.0` en herhaal dat in README en `readme.txt`. Je mag functies gebruiken die vanaf die versies bestaan en hoeft geen code voor oudere versies te schrijven. Laat het thema bij een te oude versie een duidelijke melding in het beheer tonen in plaats van een fatale fout. Controleer PHPCompatibilityWP op `8.0-`. Vraag de gebruiker bij fase 0 of de testsite aan die minimale versies voldoet; zo niet, meld dat meteen. Controleer in de dan geldende WordPress 7-documentatie (developer.wordpress.org) welke blok- en editorfuncties zijn veranderd (bijvoorbeeld `block.json`-versie 3, de iframe-editor en de bibliotheekversies van `@wordpress/scripts`) en pas het bouwproces daarop aan.
 
## 9. Werkwijze (stop na elke fase, lever een zip en wacht op testresultaten)
 
Elke fase levert op: de **installeerbare zip** (sectie 7.1, punt 9), het **testplan** (7.2), een korte **fase-rapportage** (wat gebouwd, wat statisch gecontroleerd, wat niet te controleren, open vragen) en een bijgewerkte `CHANGELOG.md`. Daarna stop je. De gebruiker test en meldt terug; verwerk dat eerst, voordat je aan de volgende fase begint.
 
**Fase 0 – Verkenning (geen zip).** Pak de zip uit naar `reference/`. Zoek het Samen Slim Scouting-logo in `reference/` (sectie 5.8). Lees `functions.php`, `lib/*`, `assets/views/**`, `acf-json/*`, `src/**` en de gebundelde `scouting-kalender-widget.zip` (voor de kalendermarkup). Haal de verwachte uitvoer uit de live site en de Twig-bestanden (sectie 2.2). Lever `docs/inventory.md` (alle functies, velden, templates, scripts en CSS-onderdelen met je beslissing: overnemen, herschrijven of weglaten), `docs/class-mapping.md` (concept), `docs/expected-markup/` en de open vragen aan de gebruiker (beslispunten, bevestiging dat de testsite WordPress 7 en PHP 8 draait, ontbrekend merkmateriaal).
 
**Fase 1 – Skelet en statische pagina's.** Themakop in `style.css` met het merk (5.8), `functions.php` met nette `inc/`-bestanden, voorvoegsels en tekstdomein volgens D6, bouwketen, Engelstalige CSS-structuur en mappingtabel, instellingenpagina (inclusief diagnoseblok en weergavemodus), menu's (beide typen), widgetgebieden, templates voor pagina, bericht, archief, zoeken en 404, kop zonder slider en banner, footer met merkregel, voorlopige `screenshot.png`. Testplan: installeren, instellingen, menu's, kleurcombinaties, weergavemodi, een pagina met gewone tekst en afbeeldingen.
 
**Fase 2 – Kop van de pagina.** Slider (`slider` en `video`), banner (pagina, bericht, categorie, standaardbeeld), notificatie-item, iconen, kruimelpad, zoekpagina, de meta-velden en het zijbalkpaneel in de blokeditor.
 
**Fase 3 – Blokken.** Begin met de omwikkeling van kernblokken (sectie 3.4a), want de breedte van alle pagina-inhoud hangt daarvan af. Lever die als eigen kleine zip. Daarna de zes eigen blokken in deze volgorde, **elk als eigen zip met testplan**: Callout, Twee kolommen, Featured items, Nieuws items, Google Map, Activiteitenkalender (na akkoord op D3).
 
**Fase 4 – Kalenderitems en widgets.** Post type, datumveld, archieven (ook datumarchieven met rewrite rules en feeds), de twee widgets, widgetgebieden. Zorg dat rewrite rules na het activeren van het thema geflusht worden en bij uitschakelen geen restanten achterlaten; zet in het testplan dat de gebruiker *Instellingen → Permalinks → Opslaan* test.
 
**Fase 5 – Afronding.** Op basis van alle testresultaten: de GitHub-updater (5.7) en `docs/releasing.md`; foutherstel, toegankelijkheid, vertalingen (`.pot`), README en `readme.txt` met het merk (5.8), de kop en het hulpblok op de instellingenpagina, `docs/` (waaronder een pagina "Merk", `docs/quirks-mode-notes.md`, `docs/class-mapping.md`, `docs/not-verified.md`), verwijderen van de weergave-schakelaar na akkoord, de definitieve zip.
 
Werk in Git: één commit per logische stap, duidelijke berichten. Voeg geen database-dumps, geen licentiesleutels en geen binaire bijlagen toe, behalve de afbeeldingen, het logo en de lettertypen waarvoor toestemming is (D7).
 
## 10. Beveiliging en privacy
 
- Het oude `functions.php` bevat een Bitbucket `consumer_key` en `consumer_secret` in leesbare tekst (de Bitbucket-koppeling vervalt; de repo wordt publiek, dus ze mogen nooit in de nieuwe repo of de git-geschiedenis terechtkomen) en `assets/scripts/js/kaart.js` bevat een vaste Google Maps-API-sleutel (die je niet nodig hebt, want de kaart wordt OpenStreetMap). **Neem deze niet over en toon ze niet in logs of commits.** Meld de gebruiker dat deze sleutels als gelekt moeten worden beschouwd als de zip ooit gedeeld is, en dat ze vervangen of ingetrokken moeten worden.
- Voeg geen gelicentieerde of bundelbestanden toe (`acf.zip`, `plugin-update-checker.zip`, `scouting-kalender-widget.zip`).
- Gebruik de live site alleen voor het lezen van publieke pagina's en de publieke REST API, met mate (geen agressieve crawl).
- Geen externe aanroepen in het thema zonder noodzaak (lettertypen, iconen en scripts lokaal). Documenteer elke externe aanroep die overblijft (de OpenStreetMap-tegels van het kaartblok en de optionele adreszoekfunctie via Nominatim) en laat de kaart pas laden als er een blok op de pagina staat.
 
## 11. Opleveringschecklist
 
**Deel A – door jou, vóór elke zip (statisch):**
- [ ] `php -l`, PHPCS (WordPress Coding Standards) en ESLint zonder open fouten; blokken bouwen en elk `block.json` valideert.
- [ ] Klassencontrole groen; geen Nederlandse klassen over; CSS en templates komen uit dezelfde mappingtabel.
- [ ] `docs/markup-parity.md` bijgewerkt: elk onderdeel "gelijk" of "bewuste afwijking met reden".
- [ ] De updater volgt sectie 5.7 (alleen GitHub Releases-asset, URL-controle, cache, uitschakelbaar) en er staat geen Bitbucket-verwijzing of sleutel in de repo (`grep -ri "bitbucket\|consumer_"`).
- [ ] Verbodenlijst (`get_field`, `acf_`, `Timber`, `Twig`, `Puc_`, `tgmpa`, `yoast_`, `wpseo_`) levert buiten `docs/` niets op.
- [ ] Het merk "Samen Slim Scouting" staat op alle plekken van sectie 5.8 en nergens anders; geen verwijzingen meer naar `cms@support.scouting.nl`, ACF Pro-sleutels of oude voorvoegsels (`grep` op `scoutingnl_`, `support.scouting.nl`); RWW en Scouting Nederland komen alleen voor als herkomst en bronvermelding in de README, `readme.txt`, `docs/` en `ATTRIBUTION.md` (D7).
- [ ] Het logo komt uit `reference/`, is ongewijzigd gebruikt, en staat met een eigen `README.md` buiten de codelicentie (5.8).
- [ ] Er is geen sleutel, geen gelicentieerd bestand en geen bestand uit `reference/` in de zip; de zip is reproduceerbaar te bouwen (`npm run zip`).
- [ ] `docs/not-verified.md` is eerlijk en compleet; de fase-rapportage noemt elke open vraag.
- [ ] Het thema geeft bij ontbrekende of onverwachte data een lege uitvoer of een standaardwaarde, nooit een fatale fout.
- [ ] README noemt de herkomst (uitbreiding op het Scouting Nederland-thema "scoutingnl 2020"), bevat "Overstappen van scoutingnl 2020" en belooft geen automatische overname van bestaande inhoud; versie 2.0.0 met changelog; het thema staat los van het oude thema (geen child theme).
- [ ] Er worden geen externe aanroepen naar samenslimscouting.nl gedaan bij het laden van een site (alleen gewone links).
- [ ] De footerregel staat aan of uit via de instellingen en veroorzaakt met "uit" geen verschil met het oude uiterlijk.
 
**Deel B – door de gebruiker op de testsite (per fase, in het rapport):**
- [ ] Het thema installeert en activeert zonder meldingen (`WP_DEBUG` aan); `debug.log` bevat geen fouten van het thema.
- [ ] Kernblokken hebben dezelfde breedte en uitlijning als op vrijheid.scouting.nl, ook genest en in widgetgebieden.
- [ ] Alle zes blokken zijn invoegbaar, bewerkbaar en slaan zonder fouten op; voorkant en editor komen overeen.
- [ ] Instellingenpagina, banner- en sliderpaneel, kalenderitems en beide widgets werken.
- [ ] Beide menutypen en minstens vier kleurencombinaties zien er goed uit op 375, 768 en 1440 px; de weergavemodi `modern` en `compatibel` zijn vergeleken en de gebruiker heeft gekozen.
- [ ] Het thema werkt met en zonder ACF, Timber en Yoast actief.
 
## 12. Eerste opdracht aan Claude Code
 
"Lees `brief-nieuw-thema-zelfstandig.md` volledig. **Draai of host geen WordPress** (geen Docker, geen lokale WordPress, geen database); de gebruiker test later zelf op een werkende WordPress-site. Er is ook geen database, uploadmap of hostingtoegang, en bestaande websites hoeven niet te blijven werken. Het logo van Samen Slim Scouting staat in de map `reference/`. Voer **fase 0** uit en rapporteer: (1) of de beschrijving in sectie 3 en 4 klopt met wat je in de code vindt, (2) hoe de kalenderwidget en het kalenderblok in het oude thema werken, (3) welk bestand in `reference/` het logo is, (4) het concept van `docs/inventory.md`, `docs/class-mapping.md` en `docs/expected-markup/`, (5) je voorstel voor de beslispunten D1 tot en met D9 en de vragen aan de gebruiker (bevestiging dat de testsite WordPress 7 en PHP 8 draait, ontbrekend merkmateriaal). Schrijf nog geen themacode. Wacht op akkoord voor fase 1."
 