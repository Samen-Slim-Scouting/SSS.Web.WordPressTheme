# Markup-pariteit

Per onderdeel: de uitvoer van dit thema naast de markup van het oude thema scoutingnl 2020. "Gelijk" betekent: dezelfde elementen, volgorde en attributen, met de klassen uit `class-mapping.md`. Een bewuste afwijking staat erbij met de reden.

De kolom "Verwacht" noemt het referentiebestand met de verwachte markup. Die bestanden (`docs/expected-markup/`), de opdracht (`docs/opdracht.md`, aangehaald als "opdracht 5.4"), de inventaris (`docs/inventory.md`) en de beslispunten D1 tot en met D9 (`docs/fase-0-vragen.md`) zijn uit de map gehaald, maar staan nog in de git-geschiedenis, bijvoorbeeld in commit `1fafbcc`. Zie `ontstaan.md`. De markup is vergeleken door de templates te lezen, en daarna op de testsite in de browser.

## Fase 1

| Onderdeel | Verwacht | Template | Uitkomst |
|---|---|---|---|
| Begin document, `<head>` | 01 | `header.php`, `inc/template-tags.php` | Bewuste afwijking (zie A1–A3) |
| Kop `menu-top` | 02 | `header.php` | Gelijk, op A4 en A5 na |
| Kop `menu-side` | 03 | `header.php` | Gelijk, op A4 en A5 na |
| Menu, alle niveaus | 04 | `template-parts/main-menu.php`, `inc/class-sss-menu-walker.php` | Gelijk, op A5 tot en met A7 na |
| Pagina | 09 | `page.php` | Gelijk, op A8 na |
| Pagina met sidebar | 10 | `page-templates/page-sidebar.php`, `sidebar.php` | Gelijk, op A8 na |
| Pagina met zoekformulier | 11 | `page-templates/page-search.php`, `template-parts/search-form.php` | Gelijk, op A9 na |
| Bericht | 12 | `single.php` | Gelijk |
| Archief | 13 | `archive.php`, `template-parts/archive-item.php` | Gelijk, op A10 en A11 na |
| Paginering | 14b | `inc/template-tags.php` (`sss_paging`) | Gelijk, op A12 na |
| Zoekresultaten | 15, 15b | `search.php`, `template-parts/search-item.php` | Gelijk, op A13 na |
| 404 | 16, 26 | `404.php` | Bewuste afwijking (A14) |
| Homepagina | 26 | `page-templates/homepage.php` | Gelijk |
| Slider | 05 | `template-parts/slider.php`, `inc/page-head.php`, `src/js/slider.js` | Gelijk, op A26 en A27 na |
| Videoslider | 06 | `template-parts/slider.php` | Gelijk, op A26 na (`container-kop` heet `container-heading`) |
| Banner | 07a, 07b | `template-parts/banner.php`, `inc/page-head.php` | Gelijk, op A28 na |
| Kruimelpad | 08 | `inc/breadcrumbs.php` | Gelijk aan de oude site, op A29 na |
| Footer | 17a, 17b | `footer.php` | Gelijk, op A15 en A16 na |
| Blok Callout | 21 | `src/blocks/callout/` | Gelijk, op A33 en A34 na |
| Blok Twee kolommen | 20 | `src/blocks/two-columns/` | Gelijk, op A35 na |
| Blok Featured items | 19 | `src/blocks/featured-items/`, `src/blocks/featured-item/` | Gelijk, op A36 na |
| Blok Kaart | 23 | `src/blocks/map/`, `inc/map.php`, `src/js/map.js` | Gelijk, op A38 na |
| Blok Activiteitenkalender | - (ontwerp D3) | `src/blocks/calendar/`, `sss_upcoming_events()` in `inc/blocks.php` | Nieuw (A39) |
| Kalenderitems: archief en datumarchieven | 14 | `inc/events.php`, `template-parts/archive-item.php` | Gelijk, op A40 na |
| Widgets Pagina's en berichten, Galerij | 25 | `inc/class-sss-links-widget.php`, `inc/class-sss-gallery-widget.php`, `inc/widgets.php` | Gelijk, op A41 na |
| Blok Nieuws items | 22 | `src/blocks/news-items/`, `sss_news_items()` in `inc/blocks.php` | Gelijk, op A37 na |
| Omwikkeling kernblokken | 18 | `inc/block-wrap.php` | Bewuste afwijking (A17) |
| Editorstijl | - | `inc/editor.php`, `src/scss/editor.scss` | Bewuste afwijking (A31) |

## Bewuste afwijkingen

- **A1 Doctype:** een geldige `<!DOCTYPE html>` als eerste regel (standards mode). Reden: opdracht 5.4. De tijdelijke instelling "Weergavemodus" om het oude gedrag (`<html>` vóór de doctype) te vergelijken is in fase 2 verwijderd, na het besluit van de gebruiker om standards mode te houden (21-12-2026).
- **A2 Head:** geen IE-conditionals, geen `X-UA-Compatible`, geen dubbele `Content-Type`-meta, geen vaste favicon en geen handmatige `<title>`. De titel komt van `title-tag`, het icoon van het WordPress-siteicoon. Reden: verouderd; opdracht 5.6 en 5.8 punt 10.
- **A3 Body:** geen `data-template="base.twig"` (verboden term, geen functie). `wp_body_open()` staat direct na `<body>` (WordPress-standaard voor plugins).
- **A4 Logo:** de afbeelding krijgt de sitenaam als `alt` (was leeg) en `width`/`height` van het bestand. Zonder logo staat de sitetitel als tekst in `span.site-title` (was `<img src="">`). Reden: toegankelijkheid, prestaties, opdracht 5.8 punt 11.
- **A5 Menuknop en iconen:** `a#mobile-menu` krijgt `role="button"`, `aria-controls`, `aria-expanded` en `aria-label`; de iconen (`<i>`) krijgen `aria-hidden="true"`; de extra links (bellen, mailen, zoeken) krijgen een `aria-label`. De klik op de knop springt niet meer naar boven (`preventDefault`); de knop werkt ook met spatie en sluit met Escape. Reden: toegankelijkheid (AGENTS.md sectie 7).
- **A6 Menuklassen:** de dubbele spaties in `class` vervallen. De volgorde van de WordPress-klassen kan iets anders zijn (bijvoorbeeld `menu-item-has-children` vóór `menu-item-{id}`), omdat WordPress ze zelf samenstelt; de klassen zelf zijn gelijk. Titels en URL's worden geëscaped.
- **A7 Submenu met toetsenbord:** submenu's openen ook als een link erin focus heeft (`:focus-within`), niet alleen bij hover. Reden: toetsenbordbediening.
- **A8 Uitgelichte afbeelding:** via `the_post_thumbnail()`, dus met de `alt` uit de mediabibliotheek, `width`, `height`, `srcset` en `sizes` (was alleen `src` en lege `alt`). Reden: toegankelijkheid en prestaties.
- **A9 Zoekformulier:** het veld toont de huidige zoekterm (in het oude thema altijd leeg, door een fout), krijgt een `aria-label` en het formulier `role="search"`. Teksten zijn vertaalbaar.
- **A10 Archiefbeeld zonder uitgelichte afbeelding:** geen `style` met de lege `background-image:url(  )`, maar alleen `<div class="image"></div>`. Zelfde uiterlijk (lege grijze vlak).
- **A11 Archieftitel:** de h1 toont bij elk archief de naam (categorie, tag, auteur, datum, posttype), niet alleen bij categorieën. Het archief gebruikt de hoofdquery, dus auteurs- en datumarchieven tonen alleen hun eigen berichten (in het oude thema alle berichten met een lege h1).
- **A12 Paginering:** `a.previous`/`a.next` (was `vorige`/`volgende`, klassenmapping). De paginanummers komen van `paginate_links()`: dezelfde klassen `page-number page-numbers` en `current`; de puntjes hebben `page-number page-numbers dots` (was `dots`) en de huidige pagina krijgt `aria-current="page"`. Hoeveel nummers rond de huidige pagina staan (WordPress-standaard: 2) kan afwijken van Timber.
- **A13 Zoekresultaten:** de miniatuur gebruikt de maat `thumbnail` met `width="100" height="100"` en `loading="lazy"` (was een door Timber geschaalde kopie van 100 × 100). De telling is grammaticaal juist ("1 zoekresultaat", was "1 zoekresulaat").
- **A14 404:** de gekozen pagina wordt nu echt getoond (in het oude thema niet, door een fout). Zonder gekozen pagina: h1 "Pagina niet gevonden" en een korte tekst. De markup (`#container-page.page.not-found > h1 + .item-image + #item-content`) is gelijk.
- **A15 Copyright:** staat er ook zonder social media, als het is ingevuld (vraag V6). Een leeg copyright geeft geen lege `<p>` meer.
- **A16 Merkregel:** nieuw `<p id="theme-credit">` onder het copyright, standaard aan, uit te zetten in de instellingen. Bij "uit" is de footer gelijk aan het oude thema.
- **A17 Omwikkeling kernblokken:** alleen bovenliggende blokken (in de inhoud en in widgetgebieden) krijgen `<div class="gb-standard container no-padding">`; geneste blokken en lijst-items niet meer (vraag V8). Het oude thema wikkelde ook elk `<li>` in (ongeldige HTML). Gevolg op schermen tot 1024 px: geneste inhoud springt niet meer per niveau 1rem extra in, en knoppen in een kolom worden niet meer over de volle breedte van de kolom getoond. De gebruiker heeft na de vergelijking met scouting-collect.nl besloten dit **niet** na te bootsen (21-12-2026). Een herbruikbaar blok (`core/block`) wordt zelf niet omwikkeld; de blokken erin wel.
- **A18 Stylesheet:** de CSS staat in `assets/build/css/theme.css`, niet in `style.css`; `style.css` bevat alleen de themakop. Reden: de versie staat zo op één plek, en de gebouwde bestanden blijven buiten git.
- **A19 Printstijlen:** het oude thema laadde zijn stylesheet met `media="screen"`, waardoor de printregels nooit werkten. Het nieuwe thema laadt de CSS voor alle media, dus de printregels werken nu.
- **A20 Focusrand:** het oude thema haalde de focusrand overal weg (`*:focus { outline: none }`). Nu alleen als de browser geen focusrand zou tonen (`:focus:not(:focus-visible)`): voor muisgebruikers gelijk, toetsenbordgebruikers zien weer waar ze zijn.
- **A21 Minder beweging:** bij `prefers-reduced-motion: reduce` staan animaties en overgangen (bijna) uit.
- **A22 Kop van de 404 (fase 1.1):** de `h1` staat in `<div class="container no-padding">`, zoals op gewone pagina's. In het oude thema stond hij direct in `#container-page` en daardoor tegen de linkerrand, terwijl de inhoud eronder in de container stond. Gevonden bij de test op test.scouting-collect.nl.
- **A23 Keuzemenu's (fase 1.1):** `select { max-width: 100% }`. In het oude thema kon een keuzemenu met een lange optie (bijvoorbeeld in Contact Form 7) de pagina op een smal scherm breder maken dan het scherm.
- **A24 Uitgelichte afbeelding (fase 1.2):** op pagina's (standaard, Homepagina, Pagina met zoekformulier en de gekozen 404-pagina) staat `<div class="item-image">` in `<div class="container no-padding">`. In het oude thema stond hij er direct in `#container-page` en daardoor tegen de linkerrand. Besluit van de gebruiker na de test.
- **A25 Witruimte tussen menu-items (fase 1.2):** na elke `</li>` van het menu staat een regeleinde. Het oude thema had witruimte tussen de items (uit de Twig-template); omdat de items `inline-block` zijn, bepaalt die witruimte mee de breedte van het menu. Daarmee is de markup weer gelijk; staat hier omdat het een bewuste keuze in de walker is.
- **A26 Pauzeknop slider en video (fase 2):** in `#container-slider` (alleen bij meer dan één slide) en `#container-video` staat een `<button class="sss-pause" aria-pressed="false">` "Pauzeren". De knop is onzichtbaar tot hij toetsenbordfocus krijgt; daarna stopt of hervat hij de slider of de video. Het oude thema had geen manier om de beweging te stoppen. Reden: toegankelijkheid (WCAG 2.2.2, AGENTS.md sectie 7).
- **A27 Slider zonder bxSlider (fase 2):** dezelfde markup (`ul#slider > li.slide`), maar een klein eigen script in plaats van jQuery en bxSlider. Instellingen gelijk: automatisch bij meer dan één slide, zonder pijlen of bolletjes, oneindig, 5 s per slide, 1,5 s overgang. Het script zet een kopie van de eerste slide achteraan (met `aria-hidden="true"`) voor een naadloze lus, zoals bxSlider dat ook deed, en zet de beweging stil bij hover en focus. Bij `prefers-reduced-motion: reduce` beweegt de slider niet (eerste slide blijft staan) en start de video niet vanzelf.
- **A28 Banner zonder beeld (fase 2):** zonder eigen beeld en zonder standaardbannerbeeld ontbreekt het `style`-attribuut, in plaats van `background-image:url(  )` met een lege URL. Zelfde uiterlijk (grijs vlak).
- **A29 Kruimelpad (fase 2):** eigen functie met de markup van Yoast SEO (`#breadcrumbs > span > span … » … span.breadcrumb_last`), ook zonder Yoast. Het laatste item krijgt `aria-current="page"`. De teksten zijn Nederlands en vertaalbaar. Sinds fase 2.1 zijn "404-fout: pagina niet gevonden" en "Je zocht naar x" gelijk aan de Nederlandse teksten van Yoast op scouting-collect.nl. "Tag: x" en "Archief van x" zijn eigen teksten: op de oude site bestaan geen tag-, auteur- of datumarchieven om mee te vergelijken. Een bericht krijgt "Home » Titel", zonder categorie (vraag V7).
- **A30 Bannerkop op kleine schermen (fase 2.1):** `#banner h1` krijgt tot 1024 px 2,5 rem (max. 80 %) en tot 575 px 2 rem (max. 90 %), dezelfde stappen als de kop van de slider. Het oude thema hield 5 rem op elk scherm; op 375 px braken woorden en scrolde de pagina 141 px opzij (gevonden bij de test van fase 2).
- **A31 Editorstijl (fase 3.0):** het oude `gb-editor-styles.css` had drie regels: kolommen als flex, een rode rand om elke kolom (een ontwikkelrestje) en `.wp-block` 90 % breed tot 1100 px. Het nieuwe `editor.css` toont de lettertypen, tekstgrootte, koppen en linkkleur van de voorkant en zet `.wp-block` op 1140 px (de containerbreedte); kolommen gebruiken de opmaak van WordPress zelf. De linkkleur volgt de hoofdkleur uit de instellingen. Brede en volle uitlijning (`alignwide`, `alignfull`) biedt het thema niet aan, net als het oude thema (geen `align-wide`).
- **A32 Knoptekst (fase 3.0.3):** knoppen (knopblok, downloadknop van het bestandsblok) zonder eigen tekstkleur krijgen witte tekst (`.wp-element-button:not(.has-text-color)`), ook in de editor. In het oude thema won de linkkleur (`body.<kleur>-main a`), wat blauwe tekst op een donkergrijze of gekleurde knop gaf. Knoppen met een ingestelde tekstkleur (zoals alle knoppen op scouting-collect.nl) blijven gelijk. Besluit van de gebruiker (21-12-2026).
- **A33 Callout (fase 3.1):** blok `sss/callout` (was `acf/callout-block`), markup gelijk aan `expected-markup/21` met `beeld` → `image` en de knopkleur `groen` → `green`. Bewuste verschillen:
  - `id="gb-callout-N"` komt van `wp_unique_id()` (uniek per pagina; het oude ACF-blok-ID bestaat niet meer). Geen CSS of script gebruikt het.
  - Eigen beeld via `wp_get_attachment_image()`: met de `alt` uit de mediabibliotheek, `width`, `height`, `srcset` en `loading="lazy"` (was `alt=""` en alleen `src`). Een icoon krijgt `width`, `height` en `loading="lazy"`; de `alt` blijft leeg, omdat het icoon versiering is.
  - De tekst is een of meer alinea's of lijsten (binnenblokken) in plaats van een wysiwyg-veld; de uitvoer is dezelfde HTML (`<p>`, `<ul>`).
  - Een nieuw blok begint met het icoon kompas; in het oude blok stond er standaard niets. "Geen" is te kiezen.
  - De knop verschijnt alleen met een link, zoals in het oude blok.
  - De CSS staat in `theme.css` (zoals in het oude thema) en in `editor.css`; in de editor is er geen bewegende skyline.
- **A34 Links in de callout (fase 3.1.1):** links in de tekst van een callout zijn wit en onderstreept (`.gb-callout .callout .content a:not(.btn)`). In het oude thema kregen ze de linkkleur (`body.<kleur>-main a`), dezelfde kleur als de achtergrond van het blok, en waren ze onzichtbaar (gevonden bij de test van fase 3.1). De knop zelf blijft gelijk.
- **A35 Twee kolommen (fase 3.2):** blok `sss/two-columns` (was `acf/two-columns-block`), markup gelijk aan `expected-markup/20` met `beeld` → `image`, `tekst` → `text`, `knop` → `button-wrapper` en `blauw` → `blue`. Bewuste verschillen:
  - `id="gb-two-columns-N"` komt van `wp_unique_id()`. Geen CSS of script gebruikt het.
  - Zonder beeld ontbreekt het `style`-attribuut (was `background-image:url()` met een lege URL), zoals bij de banner (A28).
  - De knop (`<a class="btn …">`) verschijnt alleen met een link; het oude blok toonde altijd een knop, ook zonder URL. De `div.button-wrapper` staat er altijd, zodat de kolomindeling gelijk blijft.
  - De tekst links blijft platte tekst (geëscaped, zonder `<p>`), zoals het oude tekstvak. Sinds fase 3.2.1 wordt een regelafbreking een `<br />` (`nl2br`); het oude tekstvak liet regelafbrekingen weg, waardoor de regels op de site doorliepen en in de editor niet (bevinding B1 van de test van fase 3.2). De tekst rechts bestaat uit alinea's, tussenkoppen en lijsten (binnenblokken) in plaats van een wysiwyg-veld.
  - De linkerknop krijgt de steunkleur zonder `!important`. In de editor is de kleurkeuze voor deze knop weggelaten, omdat de steunkleur hem altijd overschreef; de klasse blijft `btn blue`.
  - Tussenkoppen (h1 tot h4) in de rechterkolom krijgen de hoofdkleur. In het oude thema kreeg alleen `h2` de hoofdkleur en bleven h1, h3 en h4 groen, ook bij een andere hoofdkleur.
- **A36 Featured items (fase 3.3):** blok `sss/featured-items` met kindblokken `sss/featured-item` (was `acf/featured-block` met een ACF-herhaler), markup gelijk aan `expected-markup/19` met `beeld` → `image`, `tekst` → `text` en `blauw` → `blue`. Bewuste verschillen:
  - `id="gb-featured-items-N"` komt van `wp_unique_id()`. Geen CSS of script gebruikt het.
  - De link om de kop van een item heeft geen leeg `title=""` meer (had geen functie). De knop houdt `title="Meer lezen"` (vertaalbaar).
  - Zonder beeld ontbreekt het `style`-attribuut (was `background-image:url()` met een lege URL), zoals bij de banner (A28).
  - De knop krijgt de steunkleur zonder `!important`. In de editor is de kleurkeuze weggelaten, omdat de steunkleur hem altijd overschreef; de klasse blijft `btn blue`.
  - De tekst van een item bestaat uit alinea's en lijsten (binnenblokken) in plaats van een wysiwyg-veld; de uitvoer is dezelfde HTML.
- **A37 Nieuws items (fase 3.4):** blok `sss/news-items` (was `acf/news-block`), markup gelijk aan `expected-markup/22` met `titel` → `title`, `beeld` → `image`, `datum` → `date`, `tekst` → `text`, `lees-meer` → `read-more` en `meer-nieuws` → `more-news`. Bewuste verschillen:
  - Het beeld is zichtbaar: de oude `background-image:url(…;` miste het sluithaakje, waardoor het beeld nooit verscheen (bekende fout, niet overgenomen). Om de datum op het beeld te zetten krijgt `.image` `position: relative`; in het oude thema ontbrak dat (onzichtbaar, omdat het beeld niet verscheen).
  - Zonder uitgelichte afbeelding ontbreekt het `style`-attribuut, zoals bij de banner (A28). Sinds fase 3.4.1 is het beeldvak dan grijs (`#ccc`), zodat de witte datum leesbaar blijft (bevinding B1 van de test van fase 3.4).
  - `a.title` heeft geen leeg `title=""` meer (zoals A36).
  - Zonder categorie ontbreken de kop en de knop "Meer …" (het oude blok gaf dan een lege link); zonder categorie en berichten toont het blok niets.
  - Alleen gepubliceerde berichten verschijnen; concepten, privéberichten en verwijderde berichten worden overgeslagen. Van een bericht met een wachtwoord staat geen tekst (het oude blok toonde de beveiligde inhoud). Shortcodes worden uit de tekst gehaald.
  - "Meer %s" en "Lees meer" zijn vertaalbaar.
- **A38 Kaart (fase 3.5):** blok `sss/map` (was `acf/gmap-block` met Google Maps), markup gelijk aan `expected-markup/23` met `gmap` → `map` en `gb-gmap` → `gb-map`. Bewuste verschillen:
  - Leaflet met OpenStreetMap-tegels in plaats van Google Maps (besluit D2): geen API-sleutel, geen Google-aanroepen. Zelfde gedrag: geen zoomen met het muiswiel, geen zoomknoppen, één speld op het middelpunt, de opgegeven zoom, 400 px hoog. De speld is een eigen SVG in de rode kleur van de Google-speld (`#ea4335`) met een witte binnencirkel, met het ankerpunt op de punt. De tegels zijn met een CSS-filter iets zachter gemaakt. Rechtsonder staat de verplichte bronvermelding "© OpenStreetMap-bijdragers" en een link naar Leaflet.
  - Elke kaart op een pagina werkt; het oude script maakte alleen de eerste kaart.
  - Leaflet en de tegels laden alleen op pagina's met een kaartblok (`viewScript`, `viewStyle`) en pas als de kaart in beeld komt (`IntersectionObserver`); het vak heeft vooraf al zijn hoogte, zodat de pagina niet verspringt. Bij `prefers-reduced-motion` zijn de zoom- en vervaganimaties uit.
  - Zonder geldige coördinaten toont het blok niets (het oude blok gaf een leeg vak van 400 px).
  - In de editor staat een vlak met de coördinaten en een link naar OpenStreetMap in plaats van een werkende kaart (het oude ACF-veld toonde een Google-kaart). Reden: Leaflet in het editorframe is foutgevoelig en zou in het beheer al tegels laden.
  - De zoom ligt tussen 1 en 19 (de grenzen van de OpenStreetMap-tegels).
- **A39 Activiteitenkalender (fase 3.6):** blok `sss/calendar`. Het oude blok had geen template en gaf niets weer; het nieuwe blok volgt ontwerp D3 (A): een lijst van komende kalenderitems in de stijl van de oude kalenderwidget. Keuzes en verschillen:
  - Selectie: gepubliceerde items van het posttype `sss_event` (fase 4) met een eventdatum (`sss_event_date`, `Ymd`) vanaf vandaag in de tijdzone van de site, oplopend op datum en bij gelijke datum op titel. Zolang het posttype niet bestaat, is de lijst leeg.
  - Lege toestand: `p.no-events` met "Er zijn geen komende activiteiten." onder de balk, in plaats van `ul.dates`.
  - Een lege kop in de editor geeft de vertaalbare standaardkop "Komende activiteiten" (een standaardwaarde in `block.json` is niet vertaalbaar).
  - De eerstvolgende activiteit heeft de lichte tint van de hoofdkleur als achtergrond, met een rand links in de hoofdkleur en **donkere tekst** (`#222`). In de oude widget was de tekst in de hoofdkleur; die haalt op de eigen tint alleen bij blauw en paars AA voor gewone tekst (zie `contrast.md`).
  - De andere activiteiten staan op wit in `#222`, met de datum vet; bij hover en focus wordt de regel onderstreept.
- **A40 Kalenderitems (fase 4.1):** posttype `sss_event` (was `kalenderitems`, AGENTS.md: Engelse sleutels) met dezelfde adressen (`/kalenderitems/…`), dezelfde `supports`, categorieën en tags, menupositie 5. De datum is post-meta `sss_event_date` (`Ymd`, was het ACF-veld `datum`). Het archief gebruikt de markup van `expected-markup/14` met de Engelse klassen (`image`, `date`, `title`, `summary`, `read-more`). Bewuste verschillen:
  - De h1 is "Kalender", of de periode van een datumarchief ("2026", "december 2026", "23 december 2026"); oud was hij leeg (de query-var `category_name`).
  - Datumarchieven tonen de items van die periode op de eventdatum. Oud toonden jaar- en maandarchieven alle toekomstige items en klopten dagarchieven voor dag 10 tot en met 31 niet (fouten, niet overgenomen). Een ongeldige datum (bijvoorbeeld maand 13) geeft een leeg archief.
  - 30 items per pagina met paginering (oud: alles op één pagina, paginering uitgeschakeld). Bij gelijke datum sorteert de titel.
  - De datumarchieven gebruiken een eigen query-var `sss_period` in plaats van `year`/`monthnum`/`day`, zodat WordPress niet op de publicatiedatum filtert.
  - Het kruimelpad heeft een tussenstap "Kalender" (link naar het archief).
  - Geen bannerpaneel bij kalenderitems, net als oud (inventaris sectie 3).
- **A41 Widgets (fase 4.2):** `sss_links` "Pagina's en berichten" (was `acf_posts_widget`) en `sss_gallery` "Galerij" (was `acf_gallery_widget`). Markup gelijk aan `expected-markup/25` (nieuw). Bewuste verschillen:
  - Subtitel, links en afbeeldingen zijn instellingen van de widget zelf in plaats van ACF-velden. De links kies je in keuzelijsten op volgorde (tot 20; alle gepubliceerde pagina's en de 100 nieuwste berichten), de afbeeldingen met de mediabibliotheek (tot 40).
  - Alleen gepubliceerde pagina's en berichten verschijnen als link (oud: elk gekozen object).
  - Galerij: geen `chocolat-container`, `chocolat-image` en `lazyload` (de lightbox werd nergens geladen); wel `rel="noopener"`, `width`/`height` en `loading="lazy"`. De `alt` is de alternatieve tekst van de afbeelding, of anders de titel van de afbeelding (oud: altijd leeg). Reden: de afbeelding is de enige inhoud van de link, dus zonder `alt` heeft de link geen naam (toegankelijkheid).
  - Titel en subtitel worden geëscaped (oud niet).
  - Galerij in de footer: geen opsommingstekens en geen inspringing (`list-style: none; padding: 0`); de algemene stijl `.widget ul` gaf oud een stip per rij en 1rem inspringing. Besluit van de gebruiker na de test van fase 4.2 (21-12-2026). De links houden hun stip.
- **A42 Toegankelijkheid (fase 5.2):**
  - Nieuwe regel voor de WordPress-klasse `.screen-reader-text` (visueel verborgen, zichtbaar bij toetsenbordfocus). Het oude thema had die niet, waardoor zulke tekst van kernwidgets en paginanavigatie op het scherm verscheen. Reden: toegankelijkheid; de tekst is bedoeld voor schermlezers.
  - Gravity Forms: de labels van `sss-gf-name`, `sss-gf-email`, `sss-gf-address`, `sss-gf-city` en `sss-gf-country` en de `.screen-reader-text` in het formulier zijn visueel verborgen in plaats van `display: none` (oud). Op het scherm hetzelfde; schermlezers lezen het label nu voor.
  - Gravity Forms: `outline: none` op het bestandsveld is weg, zodat de toetsenbordfocus zichtbaar is. Bij bediening met de muis blijft het zonder rand (algemene regel `:focus:not(:focus-visible)`).
- **A43 Maandkalender (fase 5.4):** widget `sss_month_calendar` "Maandkalender" (was de widget `scoutingnl_calendar_widget` uit de plugin *Scouting groepen Events calendar Widget* 1.3.2). Markup en opmaak volgen `expected-markup/24` en de CSS van de plugin, met de Engelse namen uit `class-mapping.md` (groep K) en de kleurregels uit het oude thema (navigatie en "vandaag" in de steunkleur, dagen met een item in een lichte tint van de hoofdkleur). Bewuste verschillen:
  - Wrapper `div.month-calendar > div.calendar-wrap > div.container-calendar` met klassen in plaats van ID's, en geen `id="li-…"` per dag. Reden: geldige HTML bij twee kalenders op één pagina; de plugin gaf ook alle lege cellen `id="li-"`.
  - Maandnaam in de taal van de site via `wp_date` ("December 2026", plugin: Engels via `date`); "vandaag" en de maand in de tijdzone van de site (plugin: de server).
  - Eén databasequery per maand (plugin: één per dag, tot 31).
  - Dagnamen: alleen de eerste krijgt `start-week`, de laatste `end-week` (plugin: alle zeven `start-week`, door een fout in de vergelijking). Lege cellen krijgen alleen `date empty` (plugin ook `past`).
  - De link naar een dag heeft een `aria-label` met de datum en het aantal activiteiten (plugin: `title=""`); de pijlen hebben een `aria-label` ("Vorige maand", "Volgende maand"), het icoon `aria-hidden`. Aan het einde van het bereik van twee jaar is de pijl een `span` zonder link (plugin: een link die terugviel op de huidige maand).
  - Bladeren houdt de andere query-argumenten van de pagina (plugin: viel terug op het adres zonder argumenten). De pijlen hebben `rel="nofollow"`; een pagina met `?vm=` of `?vj=` krijgt `noindex`, zodat zoekmachines niet elke pagina per maand opnemen.
  - De titel van de widget wordt getoond als hij is ingevuld (plugin: nooit, ook niet als hij was ingevuld); standaard is hij leeg. De overstapwizard (fase 6) maakt de titel leeg, zodat het uiterlijk gelijk blijft.
  - `ul.day-labels` heeft dezelfde binnenruimte als `ul.dates` en geen lijstinspringing, zodat de kolommen gelijk staan (plugin: de standaardinspringing van een lijst bleef staan). De plugin werd live niet gebruikt (`inventory.md`, punt 14), dus er is geen live voorbeeld om mee te vergelijken.
  - In de footer en de sidebar gelden de regels voor widgetlijsten (`#footer .widget ul`: inspringing, witte links; `#sidebar .widget ul`: geen binnenruimte, blauwe links) niet voor de lijsten van de kalender. Anders winnen ze door het ID van de kalenderkleuren. De plugin had zelf een ID (`#container-calendar`) in zijn selectors, waardoor de kalenderkleuren daar wel wonnen. De sidebar is toegevoegd in fase 5.4.1, na bevinding B1 uit de test van fase 5.4.
- **A44 Details-blok:** nieuwe opmaak voor het kernblok Details (`.wp-block-details`); het oude thema had er geen. Een lijn van 1 px (`#e3e8e5`) boven elk blok, 14 px ruimte boven en onder, de samenvatting vet (600) en alinea's 10 px onder de samenvatting. Zelfde regels op de site en in de editor. De markup verandert niet. Reden: verzoek van de beheerder (22-12-2026), naar het voorbeeld van vrijheid.scouting.nl, zodat een rij details-blokken leest als een lijst met vragen.
