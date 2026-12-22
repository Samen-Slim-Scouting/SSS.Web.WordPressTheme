# Klassenmapping oud → nieuw

Dit is de enige bron voor hernoemingen. CSS, templates, `render.php` en JS gebruiken alleen de namen in de kolom "Nieuw". De klassencontrole (`tools/check-classes.mjs`, fase 1) leest deze tabel. Ze controleert dan dat geen enkele oude naam nog voorkomt en dat elke nieuwe naam een CSS-regel heeft.

Kolom "Waar": **T** = template/markup, **C** = CSS, **J** = JavaScript, **K** = kalenderblok (de oude kalenderwidget-plugin dient als stijlvoorbeeld).

Uitgangspunt: alleen Nederlandse namen worden hernoemd. Engelse of conventionele namen blijven zoals ze zijn (lijst onderaan). Waar een voor de hand liggende Engelse naam botst met WordPress of veelgebruikte plugins, staat een alternatief met de reden.

## 1. Klassen

| Oud | Nieuw | Waar | Opmerking |
|---|---|---|---|
| `titel` | `title` | T C | `h1.titel`, `a.titel` (archief, nieuws) |
| `beeld` | `image` | T C | featured items, nieuws, twee kolommen, callout, archief, zoekresultaat-miniatuur |
| `tekst` | `text` | T C | featured items, nieuws, twee kolommen |
| `knop` | `button-wrapper` | T C | Niet `button`: die klasse gebruiken WordPress (beheer, reactieformulier) en veel plugins |
| `blauw` / `groen` / `zwart` | `blue` / `green` / `black` | T C | Knopkleur (`.btn.blauw`) |
| `laag` / `hoog` | `low` / `high` | T C | Bannertype (`#banner.laag`) |
| `lees-meer` | `read-more` | T C | Nieuws en archief |
| `meer-nieuws` | `more-news` | T C | Nieuws |
| `samenvatting` | `summary` | T C | Archief |
| `datum` | `date` | T C K | Nieuws, archief, kalender (`li.datum`) |
| `item-beeld` | `item-image` | T C | Pagina, home, 404 |
| `uitgelicht-beeld` | `featured-image` | T C | Pagina met sidebar |
| `vorige` / `volgende` | `previous` / `next` | T C K | Paginering, kalendernavigatie |
| `zoek` | `search-results-page` | T | Op `#container-page`; niet `search`, want dat is ook een body-klasse van WordPress op zoekpagina's |
| `zoekresultaten` | `search-results` | T C | |
| `geen-zoekresultaten` | `no-search-results` | T | |
| `item-zoekresultaten` | `item-search-result` | T C | |
| `oneven` / `even` | `odd` / `even` | T | |
| `niet-gevonden` | `not-found` | T | 404 |
| `dag-labels` | `day-labels` | K | |
| `datums` | `dates` | K | |
| `vandaag` | `today` | K | |
| `leeg` | `empty` | K | |
| `einde-week` | `end-week` | K | `start-week` blijft |
| `eerstvolgend` | `next-event` | K | |
| `periode` | `period` | K | |
| `gmap` | `map` | T C | `.container-gb-block.gmap` |
| `gb-gmap` | `gb-map` | T C J | Kaart is nu Leaflet/OSM |
| `scoutingnl-gf-name`, `-email`, `-address`, `-city`, `-country`, `-html` | `sss-gf-name`, `-email`, `-address`, `-city`, `-country`, `-html` | C | Hulpklassen die redacteuren zelf in Gravity Forms invullen; in de README "Overstappen" vermelden |
| `widget_calendar` (plugin) | `month-calendar` | K | Widget *Maandkalender* (fase 5.4). `widget_calendar` is ook de klasse van de kalenderwidget van WordPress zelf. Het blok *Activiteitenkalender* gebruikt `gb-calendar` (andere opmaak: een lijst). De ID `calendar_wrap` van de plugin wordt de klasse `calendar-wrap`; `calendar_wrap` blijft een klasse van de kalenderwidget van WordPress |

## 2. ID's

| Oud | Nieuw | Waar | Opmerking |
|---|---|---|---|
| `container-zoekformulier` | `container-search-form` | T C | |
| `frm-zoek` | `frm-search` | T C | Niet `searchform`: dat ID gebruikt WordPress zelf |
| `frm-zoek-ico` | `frm-search-icon` | T C | |
| `frm-zoek-btn` | `frm-search-button` | T C | |
| `container-kop` | `container-heading` | T C | Videoslider |
| `gb-gmap-{id}` | `gb-map-{id}` | T J | |
| `container-calendar` | `container-calendar` (klasse) | K | Al Engels; in blok en widget een klasse in plaats van een ID, want er kunnen er twee op een pagina staan |
| `li-{Y-m-d}` (plugin, per dag) | - | K | Vervalt: dubbele ID's bij twee kalenders, en de lege cellen hadden allemaal `li-` |

`btn-zoek` en de ID's in de uitgecommentarieerde zoekformuliervariant komen niet terug.

## 3. Waarden in markup en data

| Oud | Nieuw | Opmerking |
|---|---|---|
| Knopkleur `blauw`/`groen`/`zwart` | `blue`/`green`/`black` | Blokattribuut `button.color`, wordt klasse |
| Bannertype `laag`/`hoog` | `low`/`high` | Meta `sss_banner.type`, wordt klasse |
| `eigen_beeld` `ja`/`nee` | `useCustomImage` (boolean) | Callout |
| Menutype `menu-top`/`menu-side` | ongewijzigd | Klasse |
| Kleuren `green-main` … `purple-support` | ongewijzigd | Klasse |

## 4. Bestandsnamen van afbeeldingen (gebruikt in CSS en het calloutblok)

Map `assets/img/stijl/` wordt `assets/img/style/`, met een eigen `ATTRIBUTION.md` (D7).

| Oud | Nieuw | Label in de editor (Nederlands) |
|---|---|---|
| `bijl.png` | `axe.png` | bijl |
| `boei.png` | `buoy.png` | boei |
| `gps.png` | `gps.png` | gps |
| `haken.png` | `carabiners.png` | haken |
| `hout.png` | `wood.png` | hout |
| `kompas.png` | `compass.png` | kompas |
| `lamp.png` | `lamp.png` | lamp |
| `touw.png` | `rope.png` | touw |
| `zaklamp.png` | `flashlight.png` | zaklamp |
| `zakmes.png` | `pocket-knife.png` | zakmes |
| `stempel.png` | `stamp.png` | (logo-achtergrond) |
| `bg-footer*.png`, `bg-skyline*.png` | ongewijzigd | |

Fonts: `UrbanJungle.*` blijft (eigennaam). De familienaam in CSS blijft `Urban Jungle`.

## 5. Sass: variabelen, mixins, placeholders, grid-areas en keyframes

| Oud | Nieuw |
|---|---|
| `$scoutingnl-default-size` | `$font-size-base` |
| `$scoutingnl-font` / `$scoutingnl-header` / `$scoutingnl-header-poppins` | `$font-body` / `$font-heading` / (vervalt, ongebruikt) |
| `$scoutingnl-container-width`, `$scoutingnl-width-*`, `$scoutingnl-*-padding/margin` | vervalt (ongebruikt), of `$space-*` waar gebruikt |
| `$scoutingnl-border-radius` | `$border-radius` |
| `$breedte-xs`, `$breedte-md` | vervalt (niet gedefinieerd, ongebruikt) |
| `$green-ms` … `$purple-ms` | `$color-green` … `$color-purple` |
| `$default-whitespace` / `$double-whitespace` / `$half-whitespace` | `$space` / `$space-double` / `$space-half` |
| `$screen-*` | ongewijzigd (Engels) |
| `@mixin achtergrond` | `@mixin background-cover` (of `%bg`) |
| `@mixin scoutingnl-*` | vervalt; vendor-prefixes zijn niet meer nodig |
| `%icon-before`, `%icon-after`, `%icon-read-more`, `%rounded`, `%grid-reset`, `%box-shadow*` | vervalt als ongebruikt (controle in fase 1) |
| grid-area `beeld` / `titel` / `knop` / `zoek` / `ico` | `image` / `title` / `button` / `search` / `icon` |
| `@keyframes animatedBackground`, `slideInMenu`, `slideOutMenu`, `subm-in`, `subm-out` | `animated-background`, `slide-in-menu`, `slide-out-menu`, `submenu-in`, `submenu-out` |

## 6. Ongewijzigd (Engels of conventie)

Raster en Bootstrap-hulpklassen: `container`, `no-padding`, `row`, `no-gutters`, `col`, `col-12`, `col-3`, `col-md-5`, `col-md-7`, `col-lg-4`, `col-lg-6`, `col-lg-8`, `img-fluid`, `navbar`, `invisible`, `btn`.

Thema: `gb-standard` (zie onder), `gb-featured-items`, `featured-item`, `gb-news-items`, `news-items`, `news-item`, `gb-callout`, `callout`, `content`, `gb-two-columns`, `col-headerimage`, `col-wysiwyg`, `container-gb-block`, `nav-item`, `nav-link`, `menu-label`, `sub-menu`, `notify`, `extra`, `mobile`, `hide-mobile`, `menu-top`, `menu-side`, `has-bg`, `no-bg`, `has-banner`, `no-banner`, `slide`, `item`, `item-archive`, `item-content`, `archive`, `home`, `page`, `post`, `paging`, `pages`, `widget`, `sidebar`, `footer`, `footer-links`, `footer-gallery`, `youtube`, `vimeo`, `calendar-nav`, `calendar`, `start-week`, `past`, `future`, `event`, `title` (kalenderlabels).

ID's: `grid`, `header`, `container-logo`, `container-nav`, `mobile-menu`, `main-menu`, `container-slider`, `slider`, `container-video`, `video`, `banner`, `main`, `breadcrumbs`, `container-page`, `container-post`, `container-archive`, `items-archive`, `item-content`, `sidebar`, `footer`, `social-media`, `copyright`, `s`.

WordPress- en pluginklassen (niet van ons, alleen gestyled): `alignleft`, `alignright`, `aligncenter`, `alignnone`, `wp-caption`, `wp-caption-text`, `gallery*`, `current-menu-item`, `current_page_item`, `current-page-ancestor`, `current-post-ancestor`, `current-post-parent`, `current-menu-parent`, `menu-item-has-children`, `page-numbers`, `current`, `dots`, `breadcrumb_last`, `custom-background`, `screen-reader-text`, `wpcf7`, `gform_*`, `gfield*`, `ginput_*`, `validation_*`, `calendar_wrap`, `searchform`, `wp-video`, `wp-block-*`, `is-layout-*`.

Open punt (fase 3): de omwikkeling van kernblokken krijgt een Engelse klasse. Voorstel: `gb-standard` blijft (Engels genoeg en zonder eigen CSS), plus `container no-padding`. Het alternatief `core-block` geeft geen voordeel.

## 6b. Nieuw (bestonden niet in het oude thema)

| Naam | Waar | Waarom |
|---|---|---|
| `site-title` | `#container-logo` | Sitetitel als tekst als er geen logo is (opdracht 5.8 punt 11) |
| `#theme-credit` | footer | Regel "Thema door Samen Slim Scouting" (opdracht 5.8 punt 4) |
| `sss-preview-{kleur}` | blokken, alleen in de editor | Geeft het voorbeeld van een blok de hoofd- en steunkleur (bijvoorbeeld `sss-preview-blue-main sss-preview-blue-support`), omdat de editor geen kleurklasse op `body` heeft |
| `sss-url-input` | blokken, alleen in de zijbalk van de editor | Maakt het linkveld van een blokknop zo breed als de zijbalk (inline stijl in `inc/blocks.php`) |
| `date-label` | blok Activiteitenkalender | De datum vóór de titel van een activiteit |
| `no-events` | blok Activiteitenkalender | Melding als er geen komende activiteiten zijn |
| `sss-gallery-*` | widget Galerij, alleen in het beheer | Haakjes voor het script van het formulier (`sss-gallery-field`, `-ids`, `-preview`, `-choose`, `-clear`) |
| `sss-pause` | `#container-slider`, `#container-video` | Pauzeknop voor slider en video, alleen zichtbaar bij toetsenbordfocus (A26) |
| `sss-*` | beheer | Klassen van de instellingenpagina (`sss-settings`, `sss-brand`, `sss-help`, `sss-media-*`, `sss-social-*`, `sss-diagnostics`); alleen in `admin.css` |

## 7. Weggelaten (komen niet terug)

`chocolat-container`, `chocolat-image`, `chocolat-wrapper` (lightbox nooit geladen), `lazyload`, `lazyloaded`, `lazyloading` (native lazy loading), `gm-style`, `gm-style-cc` (Google Maps), `item-body` en `single-format-*` (dode CSS), `popover`, `dark`, `no-js`, `ie`, `ie6`–`ie8`, `lt-ie7`–`lt-ie9` (IE-conditionals), `icon-tags`, `container-tags` (ongebruikte tags-partial), `you-tube` (bestaat niet in markup), `input-group*`, `form-group`, `form-control`, `form-inline`, `btn-primary`, `hidden` (uitgecommentarieerde zoekvariant), `ir`, `paginatitel`, `header`, `#ghostery*` (printregels voor elementen die niet bestaan), `#login`, `.login`, `.button-primary`, `#backtoblog`, `#nav`, `.forgetmenot` (lege inlog-SCSS).
