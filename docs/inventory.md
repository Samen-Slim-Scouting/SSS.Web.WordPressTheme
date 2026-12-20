# Inventaris van het oude thema "scoutingnl 2020" (1.7.10)

> Fase 1: de instellingen zijn gebouwd met de sleutels hieronder. De notificatie is opgeslagen als twee losse sleutels (`notificationText`, `notificationLink`) in plaats van één groep. `mapTileUrl` en `githubUpdates` volgen in fase 3 en 5.

Fase 0, concept. Bron: de uitgepakte map `reference/hansrochat-scouting-2020-7696afcbde3b/` (alleen gelezen) en de publieke site https://vrijheid.scouting.nl (81 pagina's uit `urls-vrijheid.txt`, de 404 en twee zoekpagina's, opgehaald op 20-12-2026).

Beslissing per onderdeel:

- **overnemen**: hetzelfde gedrag, nieuw geschreven
- **herschrijven**: zelfde uiterlijk of functie, andere techniek
- **weglaten**: komt niet in het nieuwe thema; de reden staat erbij

Onderdelen met ⚠ wijken af van wat de opdracht (sectie 3 en 4) beschrijft, of bevatten een fout in het oude thema. Een overzicht daarvan staat onderaan.

## 1. Bestanden en afhankelijkheden

| Onderdeel | Wat het doet | Beslissing |
|---|---|---|
| `functions.php` | Timber-site-klasse (context, menu's, opties via `get_fields`), Plugin Update Checker met Bitbucket-gegevens, laadt `lib/*` | herschrijven: `functions.php` laadt alleen kleine bestanden in `inc/`; geen Timber, geen updater met sleutels |
| ⚠ Bitbucket `consumer_key`/`consumer_secret` in `functions.php` | Leesbare sleutels | **weglaten**; beschouw ze als gelekt (zie rapport) |
| ⚠ Google Maps-API-sleutel in `assets/scripts/js/kaart.js` **én** in `lib/plugins.php` (filter `acf/settings/google_api_key`) | Vaste sleutel, twee keer | **weglaten**; beschouw ze als gelekt |
| `lib/tgm-plugin-activation.php` + `assets/includes/plugin-activation/` | TGMPA: dwingt ACF Pro, Plugin Update Checker, Timber en Yoast af, beveelt de kalenderwidget en Contact Form 7 aan | weglaten (vervalt per opdracht) |
| `acf.zip`, `plugin-update-checker.zip`, `scouting-kalender-widget.zip` | Gebundelde plugins | weglaten (verbod in AGENTS.md sectie 8) |
| `lib/vendor/` (Composer, Mobile_Detect) | Apparaatdetectie in de Timber-context (`device`) | weglaten: geen enkele template gebruikt `device` |
| `header.php` / `footer.php` + `page-plugin.twig` | Vangen de uitvoer van plugins die `get_header()`/`get_footer()` aanroepen en zetten die in de basislayout | herschrijven: gewone `header.php`/`footer.php` |
| ⚠ `header.php`: P3P-header met verwijzing naar hansrochat.nl | Verouderde HTTP-header | weglaten |
| `bitbucket-pipelines.yml`, `src/.git-ftp-ignore` | Oude deploy | weglaten (niet gelezen i.v.m. mogelijke geheimen) |
| `readme.txt`, `screenshot.png` | Oude metadata | herschrijven met het merk (fase 1 en 5) |
| `style.css`-kop | Naam, beschrijving met ACF Pro-sleutelverhaal en `cms@support.scouting.nl` | herschrijven (opdracht 5.8 punt 1); kop niet overgenomen |
| `src/` (SCSS, zie sectie 9) | Bron van `style.css`; gecompileerde CSS komt overeen met de bron | herschrijven naar Engelstalige SCSS |
| `assets/fonts/` | Poppins (otf, 7 gewichten), RobotoSlab-Bold (ttf), UrbanJungle (5 formaten) | Poppins en Roboto Slab: zelf hosten als woff2 (OFL); de bestaande otf/ttf worden door de CSS niet gebruikt. UrbanJungle: overnemen (licentie via Scouting Nederland, V9) |
| `src/assets/fonts/` (Font Awesome 4-lettertypen) | Gebruikt door de placeholders `%icon-before` en `%icon-after` (alleen in post-format-CSS) | weglaten; zie Font Awesome in sectie 6 |
| `assets/img/stijl/` | Achtergronden per kleur, 10 callout-iconen, `stempel.png` (logo-achtergrond) | overnemen met bronvermelding (D7) |
| `assets/img/ico/favicon.ico` | Vaste favicon | weglaten; WordPress-siteicoon (opdracht 5.8 punt 10) |
| `assets/video/video-banner.mp4` | Video voor de videoslider | overnemen (D7) |

## 2. Instellingenpagina "Site Settings" (ACF-optiepagina)

| Tab | Veld (oud) | Type, standaard | Nieuwe sleutel (voorstel) | Opmerking |
|---|---|---|---|---|
| Beelden | `logo` | afbeelding | `logo` | Zonder logo toont het oude thema `<img src="">`; nieuw: sitetitel als tekst (5.8 punt 11) |
| | `achtergrond_logo_tonen` | ja/nee, 0 | `showLogoBackground` | Klasse `has-bg`/`no-bg`, alleen bij `menu-top` |
| | `standaard_banner_beeld` | afbeelding | `defaultBannerImage` | |
| Footer | `social_media_bronnen_kop` | tekst | `socialHeading` | |
| | `social_media_bronnen` (`naam`, `ico`, `url`) | herhaler | `socialLinks` (`name`, `icon`, `url`) | `ico` zijn Font Awesome-klassen als vrije tekst |
| | `copyright` | tekst | `copyright` | ⚠ Wordt alleen getoond als er social-mediabronnen zijn |
| Menu | `menu_type` | `menu-top`/`menu-side`, ⚠ standaard `normaal` | `menuType` | ⚠ De ongeldige standaard geeft de `menu-side`-markup zonder klasse; nieuw: terugval op `menu-top` |
| | `toon_zoekico` + `zoekpagina` | ja/nee + paginalink | `showSearchIcon`, `searchPage` | |
| | `notificatie` (`tekst`, `link`) | groep | `notificationText`, `notificationLink` | ⚠ Een ACF-groep is altijd "waar": `li.notify` staat er altijd, met `&nbsp;` als hij leeg is (ook live). Link: pagina, bericht of kalenderitem |
| | `toon_mailico` + `mailadres` | ja/nee + e-mail | `showMailIcon`, `mailAddress` | |
| | `toon_belico` + `telefoonnummer` | ja/nee + tekst | `showPhoneIcon`, `phoneNumber` | |
| Themakleuren | `hoofdkleur` | 6 keuzes, `green-main` | `primaryColor` | Waarde is direct een body-klasse |
| | `steunkleur` | 6 keuzes, `blue-support` | `supportColor` | idem |
| Diversen | `pagina_niet_gevonden` | paginalink | `notFoundPage` | ⚠ `404.php` leest `page_not_found`: de instelling werkt in het oude thema niet (zie sectie 5) |
| nieuw | | | `displayMode` (`modern`/`compatibel`) | Tijdelijk (opdracht 5.4) |
| nieuw | | | `footerCredit` (aan) | Merkregel (opdracht 5.8 punt 4) |
| nieuw | | | `mapTileUrl` | Kaart (D2) |
| nieuw | | | `githubUpdates` (aan) | Updater (5.7) |

Alles in één optie `sss_settings` (array) via de Settings API, pagina onder *Weergave*. Beslissing: herschrijven.

## 3. Velden per pagina of bericht

| Groep | Waar (ACF-locatie) | Velden | Nieuw (voorstel) |
|---|---|---|---|
| Banner | pagina's behalve template `home.php`, en berichten | `banner_tonen` (0), `achtergrondbeeld`, `kop`, `type` (`hoog`/`laag`, standaard `laag`) | post-meta `sss_banner` (object: `show`, `imageId`, `heading`, `type` = `high`/`low`) |
| Slider | pagina's met template `home.php` | `slider_tonen` (0), `type` (`slider`/`video`, standaard `slider`), `slides` (`achtergrondbeeld`, `kop`), `video_kop` | post-meta `sss_slider` (object: `show`, `type`, `slides[]` met `imageId` en `heading`, `videoHeading`) |
| Kalenderitem | post type `kalenderitems` | `datum` (opslag `Ymd`) | post-meta `sss_event_date` (string `Ymd`) |

⚠ `single-kalenderitems.php` geeft een banner door, maar de veldgroep Banner geldt niet voor kalenderitems. Kalenderitems hebben dus nooit een eigen banner. Nieuw: hetzelfde (geen bannerpaneel bij kalenderitems).

## 4. De zes blokken

| Blok (oud) | ACF-naam | Velden | Beslissing |
|---|---|---|---|
| Featured items | `acf/featured-block` | `kop`; herhaler `featured_items` (`kop`, `beeld`, `tekst` wysiwyg basic, `knop`) | herschrijven als `sss/featured-items` |
| Nieuws items | `acf/news-block` | `titel` (één categorie, object), `news_items` (⚠ alleen berichten, niet pagina's) | herschrijven als `sss/news-items`; het ontbrekende haakje in `background-image` niet overnemen |
| Callout | `acf/callout-block` | groep `callout`: `eigen_beeld` (`ja`/`nee`), `beeld`, `beeldenlijst` (10 iconen), `titel`, `tekst` (wysiwyg basic), `knop` | herschrijven als `sss/callout` |
| 2 kolommen | `acf/two-columns-block` | `kolom_headerbeeld` (`beeld`, `kop`, `tekst` platte tekst, `knop`), `kolom_wysiwyg` (`kop`, `tekst` wysiwyg full, `knop`) | herschrijven als `sss/two-columns`; ⚠ de knoppen worden in het oude thema altijd getoond, ook zonder URL (lege pil) |
| Activiteitenkalender | `acf/calendar-block` | geen; ⚠ template `gb-calendar.twig` bestaat niet (lege uitvoer) | nieuw ontwerp, D3 |
| Google Map | `acf/gmap-block` | `google_map` (adres, lat, lng, zoom) | herschrijven als `sss/map` (Leaflet/OSM, D2) |

Knop (kloon in alle blokken): `tekst`, `url` (ACF-link: `url`, `title`, `target`), `kleur` ∈ `blauw`, `groen`, `zwart` (standaard `blauw`). ⚠ Het oude thema gebruikt het `target` van de link niet. Nieuw attribuut: `button` = `{ text, url, opensInNewTab, color: blue|green|black }`. `opensInNewTab` levert de linkkiezer standaard; het oude gedrag is "nooit nieuw venster". Het nieuwe thema schrijft `target` alleen als de redacteur het aanzet (bewuste afwijking).

Blokcategorie: ⚠ vijf blokken gebruiken de niet-bestaande categorie `scouting-blocks`, de kaart `scoutingnl-blocks`. Nieuw: één categorie `samen-slim-scouting`.

### 4a. Omwikkeling van kernblokken (`scoutingnl_wrap_block`)

Bevestigd in de code en live:

- Elk blok waarvan de naam niet `acf/` bevat en waarvan de uitvoer langer is dan 2 tekens, krijgt `<div class="gb-standard container no-padding">…</div>` om zich heen. Dat geldt ook voor geneste blokken.
- Live leidt dat tot drie tot vijf niveaus nesting: `wp-block-columns` > `wp-block-column` > `wp-block-list` > elk `li`. ⚠ Dat levert ongeldige HTML op (`<ul><div class="gb-standard …"><li>`).
- Ook het widgetgebied in de footer wordt omwikkeld (`<div class="widget footer"><div class="gb-standard …"><div class="wp-block-group">`).
- Klassieke inhoud (`core/freeform`, bijv. de pagina's met `div.nkh-page`) wordt één keer omwikkeld.
- Eigen blokken binnen een kolom staan in een omwikkelde kolom, maar worden zelf niet omwikkeld.
- Visueel effect: `.container.no-padding` heeft bij > 1024 px geen padding (de breedte komt van de Bootstrap-`max-width` 540/720/960/1140 px). Bij ≤ 1024 px heeft elk niveau `padding: 0 1rem`. Op tablet en mobiel springt geneste inhoud dus per niveau 1rem verder in.

Voorstel (fase 3): alleen bovenliggende blokken omwikkelen, met Engelse klassen (`core-block container no-padding`). Het mobiele inspringen van geneste inhoud bootsen we zo nodig na met een paar gerichte CSS-regels, niet met dubbele omwikkeling. Leg ik vast in `docs/markup-parity.md`, en de gebruiker vergelijkt het op 375 en 768 px.

Kernblokken die live voorkomen (in de body, zonder inline-CSS): paragraph, heading, image, list, columns/column, group (ook `is-layout-constrained`), buttons/button (ook met `has-background`), details, embed (YouTube met `span.youtube`), file (PDF), search, separator, spacer, table, media-text, en klassieke inhoud. **Niet** live: `alignfull`, `alignwide`, gallery, quote, cover, video. De opdracht noemt `alignfull`/`alignwide` als te controleren; die komen alleen in de inline CSS van WordPress voor, niet in de inhoud.

## 5. Templates

| Template | Gedrag (oud) | Beslissing |
|---|---|---|
| `index.php` | Fallback; zonder Timber een tekst | herschrijven |
| ⚠ `home.php` = "Homepagina" | Paginatemplate met slider. **Let op:** WordPress gebruikt `home.php` ook voor het berichtenoverzicht (`is_home`); dat zou dan het eerste bericht tonen | herschrijven onder een andere bestandsnaam (bijv. `page-templates/homepage.php`), template-naam "Homepagina" |
| `page.php` | Titel `h1.titel`, uitgelichte afbeelding groot, inhoud | overnemen |
| `page-sidebar.php` "Pagina met sidebar" | Titel, raster 8/4 met `#sidebar` | overnemen |
| `page-search.php` "Pagina met zoekformulier" | Pagina plus zoekformulier; ⚠ `zoekterm` bestaat niet (veld altijd leeg) | overnemen |
| `single.php` | `post.twig`: titel en inhoud; geen datum, tags of meta. ⚠ Bouwt tags en categorieën op die de template niet gebruikt | overnemen zonder de ongebruikte delen |
| `single-kalenderitems.php` | Zelfde als bericht | overnemen |
| `archive.php` | Eigen query: berichten in `category_name`, 30 per pagina; h1 = categorienaam | herschrijven: hoofdquery gebruiken. ⚠ Voor auteurs-, datum- en `ufaq`-archieven toont het oude thema **alle berichten** met een lege h1 (live: 17 identieke items op `/ufaq/`, `/ufaq-category/…` en `/author/…`) |
| `tag.php` | Berichten en pagina's met de tag, `archive.twig`, lege h1 | herschrijven via de hoofdquery; h1 = tagnaam |
| `archive-kalenderitems.php` | Alle toekomstige items (datum ≥ vandaag) oplopend, zonder paginering; met jaar, maand en dag alleen die ene dag. ⚠ Fouten: `$day` bestaat niet (dagen 10 tot en met 31 geven een verkeerde datum), `&` in plaats van `&&`, jaar- en maandarchieven tonen alle toekomstige items | herschrijven: hoofdquery met een metaquery op de eventdatum voor jaar, jaar/maand en jaar/maand/dag (fase 4) |
| `search.php` | Paginering **boven** de resultaten, "N zoekresultaten voor ‘x’", even/oneven, miniatuur 100×100 (Timber `resize`), 30 woorden; ⚠ enkelvoud "zoekresulaat" (typefout) | overnemen; typefout niet; `resize` vervangen door de miniatuurmaat `thumbnail` met `width`/`height` 100 |
| `404.php` | ⚠ Leest `page_not_found` (bestaat niet) → `p = 0` → Timber toont een willekeurige pagina (live: "Voor welpenleiding") | herschrijven: gekozen pagina of een standaardtekst |
| `partials/banner.twig` | Banner als `banner_tonen` en een type, of op een categoriearchief (beeld: eigen of standaard; kop optioneel) | overnemen |
| `partials/slider.twig` | Slider (`ul#slider > li.slide`) of video | overnemen |
| `partials/navigation/menu.twig` | Drie niveaus, notificatie, bel-, mail- en zoekicoon (zie sectie 7) | herschrijven met een eigen kleine menu-walker of `wp_get_nav_menu_items` |
| `partials/navigation/breadcrumbs.twig` | ⚠ **Geen eigen kruimelpad**: toont `yoast_breadcrumb()` of `bcn_display()`, anders niets. De live uitvoer komt van Yoast | herschrijven als eigen functie die de Yoast-markup nabootst (opdracht 5.5) |
| `partials/navigation/paging.twig` | Timber-paginering: `a.vorige`, `ul.pages > li > a/span`, `a.volgende` | herschrijven met `paginate_links( 'type' => 'array' )` |
| `partials/searchform.twig` | `#container-zoekformulier > form#frm-zoek` | overnemen |
| `partials/sidebar.twig` | `#sidebar` met `sidebar-widgetarea` | overnemen |
| `partials/meta.twig`, `partials/tags.twig` | Microdata en taglijst | weglaten: nergens gebruikt (opdracht 5.6) |
| `html-header.twig` | ⚠ `<html>` vóór `<!doctype html>` (quirks mode), IE-conditionals, `<title>` handmatig, vaste favicon | herschrijven: HTML5, `title-tag`, siteicoon; quirks-variant alleen in de modus `compatibel` |
| `base.twig` | Body-klassen + kleurklassen; kop per menutype; slider op de voorpagina, anders banner; `#main.has-banner/no-banner` (⚠ op de voorpagina leeg: `class=""`); kruimelpad behalve op de voorpagina; footer. ⚠ `data-template="base.twig"` op `<body>` | overnemen; `data-template` weglaten (verboden term "Twig") |
| `footer.twig` | Twee kolommen: social media + copyright, footer-widgetgebied. ⚠ Het footermenu wordt nergens getoond | overnemen; footermenu: vraag aan de gebruiker |

## 6. Scripts, stijlen en bibliotheken

| Oud | Gebruik | Beslissing |
|---|---|---|
| jQuery 1.11.3 (CDN, vervangt die van WordPress) | Menu, slider, kaart | weglaten; eigen kleine scripts zonder jQuery; WordPress-jQuery niet aanraken |
| Bootstrap 4.2.1 CSS (CDN) | Reboot (basisstijlen voor alle inhoud), raster, `img-fluid`, `navbar`, `invisible`, `.btn` | herschrijven: uitgeklede build van alleen de gebruikte delen (MIT); zie D5 |
| Bootstrap JS + Popper (CDN) | Niet gebruikt | weglaten |
| bxSlider (jQuery) | Slider: horizontaal, 1 slide, auto bij > 1, geen pijlen of pager, pauze 5000, snelheid 1500, oneindig | herschrijven als klein eigen script |
| imagesLoaded (CDN), `jquery.cookie.js` | Niet gebruikt | weglaten |
| lazysizes + unveilhooks | Alleen klasse `lazyload` in de galerijwidget (met gewone `src`, dus zonder effect behalve de opacity-CSS) | weglaten; native `loading="lazy"` |
| `scoutingnl.js` | Menuknop (`mobile` op `#mobile-menu` en `#main-menu`, `hide-mobile`), slider | herschrijven |
| `kaart.js` (Google Maps) | Kaart: ROADMAP, `scrollwheel: false`, `zoomControl: false`, één markering, taal nl; ⚠ alleen de **eerste** `.gb-gmap` op een pagina werkt | herschrijven met Leaflet (D2); elke kaart op de pagina werkt |
| `wp_localize_script` `scoutingnl_data` | Niet gebruikt | weglaten |
| Font Awesome 5.2 (CDN, `all.css`) | Iconen `fa fa-bars`, `fas fa-*`, social media (vrije klassen) | zelf hosten: Font Awesome Free 5 (OFL/CC BY 4.0/MIT), solid en brands; zie vraag V5 |
| Google Fonts Poppins (200, 300, 400, 700, 600 cursief) en Roboto Slab (200–700) | Basis- en kopfont | zelf hosten, dezelfde gewichten, `font-display: swap` |
| `?ver=` verwijderen van alle CSS/JS | Cache-busting uit | weglaten (versie juist houden voor updates) |
| `wp-embed` deregistreren | — | weglaten (geen zichtbaar effect) |
| Editorstijl `gb-editor-styles.css` | `.wp-block-columns` flex, `.wp-block-column` met rode rand (ontwikkelrestje), `.wp-block` max 1100 px | herschrijven: editorstijlen die de voorkant tonen; de rode rand niet |

## 7. Menu's en widgets

- **Locaties:** `hoofdmenu` ("hoofdnavigatie") en `footermenu` ("footernavigatie"). ⚠ De Timber-context vraagt de menu's `va` en `va-footer` op, die geen locatie zijn. Hoe de live site dan toch het juiste menu toont, is zonder draaiende site niet vast te stellen (vermoedelijk een menu met die slug of een terugvaloptie van Timber). Nieuw: locaties `main-menu` en `footer-menu`; het hoofdmenu komt uit de locatie.
- **Menumarkup:** `#container-nav.navbar.{menutype}` > `a#mobile-menu` > `ul#main-menu` met eerst `li.nav-item.notify`. Daarna per item `li[data-id].nav-item.{WP-klassen}` > `a.nav-link` > `div.menu-label`. Met kinderen volgt `div.sub-menu` > `ul[data-id]` > `li.{klassen}` > `a.nav-link[title]` met eventueel een `ul[data-id]` voor het derde niveau. Na de items volgen de extra's (bellen, mailen, zoeken) als `li.nav-item.extra`. ⚠ Titels worden in de Twig-concatenatie niet geëscaped; nieuw wel.
- **Widgetgebieden:** `sidebar-widgetarea` (`<div id="%1$s" class="widget sidebar">`, geen titelwrapper: de titel staat als losse tekst) en `footer-widgetarea` (`<div class="widget footer">`, titel in `<h3>`). Overnemen; de sidebar-titel krijgt ook geen wrapper (pariteit), wel geëscaped.
- **Widget "ACF Pagina's en berichten":** titel (eigen veld), subtitel (ACF), berichten/pagina's (ACF, meerdere, op volgorde). Uitvoer: `<p>{subtitel}</p><ul class="footer-links"><li><a>…</a></li></ul>`. Herschrijven als `WP_Widget` zonder ACF, Nederlandse naam "Pagina's en berichten".
- **Widget "ACF Gallery":** titel, subtitel, galerij. Uitvoer: `<ul class="row no-gutters footer-gallery chocolat-container"><li class="col-3"><a class="chocolat-image" href="{groot}" target="_blank"><img class="img-fluid lazyload" src="{thumbnail}"></a></li></ul>`. ⚠ De lightbox Chocolat wordt nergens geladen. Herschrijven als "Galerij"; `chocolat-*` en `lazyload` weglaten; `rel="noopener"` bij `target="_blank"`.
- **Kalenderwidget** (aparte plugin `scouting-kalender-widget` 1.3.2, aanbevolen via TGMPA, geen onderdeel van het thema): zie sectie 10.

## 8. Overige functies (`lib/admin.php`, `lib/helpers.php`, `lib/theme-functions.php`, `lib/scripts-styles.php`)

| Functie | Beslissing |
|---|---|
| `post-thumbnails`, `custom-background`, `editor-styles` | overnemen |
| `post-formats` (lege lijst), `menus` | weglaten (geen effect) |
| Post type `kalenderitems` (title, editor, thumbnail, custom-fields, page-attributes; categorie en tag; archief; REST; menupositie 5) | overnemen (fase 4). Keuze: Engelse posttype-sleutel `sss_event` (AGENTS.md: sleutels Engels) met URL-slug `kalenderitems`, zodat de adressen gelijk blijven (`/kalenderitems/2026/12/`); label in het beheer "Kalenderitems" |
| Datumarchieven met rewrite rules (j, j/m, j/m/d; feed; paginering) | overnemen; rewrite rules flushen bij activeren en deactiveren |
| Zoeken: 30 per pagina, alleen `post`, `page`, `attachment`, status `publish` + `inherit` | overnemen |
| Archieven 30 per pagina (`pre_get_posts`, ook in de `else`-tak voor alle andere hoofdquery's) | overnemen voor archieven, zoeken en tags; de `else`-tak (ook enkelvoudige pagina's) is zonder effect en vervalt |
| `html_excerpt` op `get_the_excerpt` (vervangt elk uittreksel door 40 woorden inhoud met HTML) | weglaten: geen template gebruikt het, het verandert wel het gedrag van plugins en kernblokken |
| `scoutingnl_news_excerpt` (25 woorden) | overnemen in het nieuwsblok |
| Gallery-shortcode uitgezet (`[gallery]` geeft niets) | overnemen (pariteit), vermelden in de README |
| oEmbed-wrapper `span.youtube` / `span.vimeo` | overnemen |
| Upload van SVG en SWF | SWF weglaten (verouderd). SVG: alleen voor beheerders met `unfiltered_html`, omdat een SVG scripts kan bevatten (voorstel, zie V4) |
| `body_class`: `cat-{slug}`, `p-{slug}`, `custom-background` | overnemen voor enkelvoudige pagina's; ⚠ op archieven nemen ze de klassen van het eerste bericht over (fout), daar vervallen ze. De CSS gebruikt ze niet |
| `wp_head`-opschoning (feeds, RSD, WLW, index/parent/adjacent, generator, shortlink) | overnemen (pariteit) |
| Emoji's uit | overnemen (voorkomt een externe aanroep naar s.w.org) |
| XML-RPC uit | overnemen (veiligheid, geen zichtbaar effect) |
| Adminbalk op de voorkant verborgen | overnemen (de vaste kop bij `menu-top` zou er anders onder schuiven) |
| "Alle instellingen" (`options.php`) voor beheerders | weglaten: ontwikkelaarsgereedschap, hoort niet in een thema |
| Linkbeheer aan (`link_manager_enabled`) | weglaten: geen enkele template gebruikt links |
| Uittreksel voor pagina's | overnemen |
| Profielvelden aim/jabber/yim/url verbergen | weglaten (bestaan in WordPress niet meer, behalve url) |
| `ppp_nonce_life`, `gform_ip_address` | weglaten (plugin-specifiek, opdracht 3.4a) |
| Plugin Update Checker verbergen, ACF-JSON-paden, ACF-optiepagina | weglaten |
| `scoutingnl_bekijk_beta`, `scoutingnl_pagina_intro`, `scoutingnl_seed`, `pagina_is_child`, `get_top_parent_page_id`, `woorden_tellen`, `ip_adres_bezoeker`, `huidige_categorie`, `huidige_top_level_categorie`, `query_informatie`, `get_the_content_html` | weglaten: nergens aangeroepen |
| Inlogpagina (`_custom-login.scss`) | weglaten: leeg en niet geïmporteerd; het oude thema had geen eigen inlogscherm (5.8 punt 9) |
| Beheerstijl (`_scouting-admin.scss`) | weglaten: leeg |

## 9. CSS-onderdelen (`src/assets/scripts/css/`)

| Bestand | Inhoud | Beslissing |
|---|---|---|
| `common/_variables.scss` | Lettergrootte 16 px, breakpoints, fonts, kopgroottes (h1 2.5rem, factor 0.8), witruimte | overnemen (Engels) |
| `common/_colors.scss` | Basiskleuren; loops voor 6 steunkleuren en 6 hoofdkleuren (menu, kruimelpad, archief, zoeken, blokken, kalenderwidget, footer, callout-achtergrond) | overnemen; kleurwaarden ongewijzigd |
| `common/_global.scss` | ⚠ `html * { box-sizing: border-box; font-size: 16px; position: relative }`; body; links; koppen; `p` 1.125rem/190%; `hr` stippellijn; tabellen; embeds; animaties | overnemen; de gevolgen van `font-size` en `position` op elk element zijn gevoelig (zie `quirks-mode-notes.md` in fase 1) |
| `common/_typography.scss` | Koppen Roboto Slab 700, `h1.titel` groen | overnemen |
| `common/_mixins.scss` | Vendor-prefixmixins; ⚠ `xs`/`sm` verwijzen naar het niet-bestaande `$breedte-xs` (ongebruikt) | alleen wat gebruikt wordt; prefixes vervallen |
| `common/_placeholders.scss` | `%bg`, `%excerpt`, `%btn` (+ `.blauw/.groen/.zwart`), `%btn-effect`, `%link`, enz. | overnemen (Engels) |
| `common/_fonts.scss` | `@font-face` Urban Jungle | overnemen met `font-display: swap` (D7) |
| `components/_gutenberg.scss` | Twee kolommen, callout (skyline-animatie), nieuws, featured items, gmap | overnemen; gmap-regels voor Google vervallen |
| `components/_navigation.scss` | Menu (`menu-top`, `menu-side`, mobiel), submenu, paginering, kruimelpad | overnemen |
| `components/_forms.scss` | Placeholders, Contact Form 7 (`.wpcf7`) | overnemen (CF7 werkt samen zonder afhankelijkheid) |
| `components/_wp-classes.scss` | align-klassen, `wp-caption`, galerij | overnemen |
| `components/_buttons.scss`, `_tags.scss`, `_custom-login.scss`, `_scouting-admin.scss` | leeg | weglaten |
| `editor/_gb-editor-styles.scss` | zie sectie 6 | herschrijven |
| `layouts/_archive.scss`, `_banner.scss`, `_footer.scss`, `_general.scss`, `_grid.scss`, `_header.scss`, `_post.scss`, `_search.scss`, `_sidebar.scss`, `_slider.scss` | Layout | overnemen |
| `layouts/_home.scss`, `_page.scss` | leeg | weglaten |
| `layouts/_post-formats.scss` | Stijlen voor post formats via `.item-body` (komt in geen template voor) | weglaten (dode CSS) |
| `overrides/_vendors.scss` | popover, Chocolat, lazyload | weglaten (bibliotheken vervallen) |
| `overrides/_wp-plugins.scss` | Gravity Forms | overnemen (samenwerken zonder afhankelijkheid); `scoutingnl-gf-*`-klassen hernoemen is een vraag: redacteuren zetten die zelf in formulieren (zie class-mapping) |
| `media-queries/_print.scss` | Printstijlen | overnemen |

## 10. Kalenderwidget en kalenderblok

**Kalenderwidget** (plugin `scouting-kalender-widget`, niet in het thema): een maandkalender.

- Navigatiebalk `div.calendar-nav` met `a.vorige` (pijl links), `div.periode` (maandnaam en jaar, via `date('F Y')`, dus Engels) en `a.volgende`. De maand wisselt via `?vm=` en `?vj=`.
- Daaronder `ul.dag-labels` (Ma–Zo) en `ul.datums` met per dag `li.datum` en de klassen `start-week`, `einde-week`, `leeg`, `vandaag`, `past`, `future` en `eerstvolgend`.
- Een dag met een kalenderitem is een link `a.event` naar het dagarchief `/kalenderitems/J/M/D`; andere dagen zijn een `span`.
- Kleur: de navigatiebalk en "vandaag" in de steunkleur; dagen met een item in een lichte tint van de hoofdkleur.
- Per dag doet hij een aparte databasequery (tot 31 per weergave).

**Kalenderblok in het oude thema:** een lege huls. Er is een callback, maar de template ontbreekt, dus de uitvoer is leeg.

**Voorstel voor het nieuwe blok (D3, nog niet bouwen):** zie `docs/fase-0-vragen.md`.

## 11. Overzicht ⚠: afwijkingen van de opdracht en fouten in het oude thema

1. Er is een **tweede Google-sleutel** in `lib/plugins.php` (de opdracht noemt alleen `kaart.js`).
2. Het **kruimelpad** is geen eigen functie maar Yoast. Live: `Home » Ouder » Huidige`; bij berichten `Home » Titel` (zonder categorie); bij zoeken het Engelse "You searched for …"; bij de 404 "Error 404: Page not found".
3. De instelling **Pagina niet gevonden** werkt niet (veldnaam `page_not_found` tegenover `pagina_niet_gevonden`); live toont de 404 een willekeurige pagina.
4. **Callout** op de live site (3 pagina's) is handgeschreven HTML in klassieke inhoud (`div.nkh-page`), zonder `id` en zonder knop, geen ACF-blok. Het echte blok komt live niet voor.
5. **Archieven** buiten categorieën (auteur, `ufaq`, datum) tonen alle berichten met een lege h1.
6. **Footermenu** wordt geregistreerd maar nergens getoond; **copyright** alleen als er social media zijn.
7. Het menutype heeft als standaard het ongeldige `normaal`.
8. `home.php` als paginatemplate botst met de WordPress-templatehiërarchie.
9. Nieuwsblok: alleen berichten (niet pagina's) te kiezen.
10. De kaart werkt alleen voor de eerste kaart op een pagina.
11. Het kalenderarchief heeft fouten in de datumlogica (zie sectie 5).
12. Body-klassen `cat-`/`p-` op archieven komen van het eerste bericht.
13. Menu-locaties (`hoofdmenu`) en opgevraagde menu's (`va`) komen niet overeen.
14. Live gebruikt de site ook de plugins Yoast, MetaSlider (alleen een body-klasse), Contact Form 7, Ultimate FAQ (`ufaq`) en de kalenderwidget-CSS (geladen, maar de widget staat op geen enkele pagina).
15. De opdracht verwijst naar `brief-nieuw-thema-zelfstandig.md`; in de repo heet het bestand `docs/opdracht.md`.
