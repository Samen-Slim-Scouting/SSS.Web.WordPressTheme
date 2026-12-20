# Verwachte uitvoer (specificatie)

Per onderdeel de HTML die het oude thema oplevert. Die dient als specificatie voor de nieuwe templates: dezelfde elementen, volgorde en attributen. De klassen worden hernoemd volgens [class-mapping.md](../class-mapping.md). Bewuste afwijkingen komen in `docs/markup-parity.md` (vanaf fase 1).

Twee bronnen (opdracht 2.2):

- **live**: genormaliseerde HTML van https://vrijheid.scouting.nl, opgehaald op 20-12-2026. Scripts en stijlen zijn verwijderd, lange teksten ingekort, e-mailadres vervangen en blok-ID's gelijkgetrokken.
- **Twig**: met de hand uitgeschreven uit de templates van het oude thema, met voorbeeldwaarden (`example.org`). Dit geldt voor onderdelen die live niet voorkomen.

| Bestand | Onderdeel | Bron |
|---|---|---|
| `01-document-head.html` | doctype, `<html>`, `<head>`, `<body>` (oud en nieuw) | Twig + live |
| `02-header-menu-top.html` | kop + menu `menu-top` | live |
| `03-header-menu-side.html` | kop + menu `menu-side` | Twig |
| `04-menu-all-levels.html` | menu met 3 niveaus, notificatie, bel-, mail- en zoekicoon | Twig (+ live) |
| `05-slider.html` | slider met 1 slide, `#main` op de voorpagina | live |
| `06-video-slider.html` | videoslider en slider met meer slides | Twig |
| `07a-banner-category.html` | banner op een categoriearchief | live |
| `07b-banner-page.html` | banner op een pagina of bericht (hoog, met kop) | Twig |
| `08-breadcrumbs.html` | kruimelpad + teksten per paginatype | live (Yoast) |
| `09-page.html` | pagina | live |
| `10-page-sidebar.html` | pagina met sidebar | Twig |
| `11-page-search.html` | pagina met zoekformulier | Twig |
| `12-post.html` | bericht | live |
| `13-archive.html` | categoriearchief | live |
| `14-archive-kalenderitems.html` | archief kalenderitems | Twig |
| `14b-paging.html` | paginering, volledig | Twig |
| `15-search.html` | zoekresultaten + paginering | live |
| `15b-search-none.html` | geen zoekresultaten | live |
| `16-404.html` | 404 zoals live (met de fout) | live |
| `17a-footer-live.html` | footer zonder social media | live |
| `17b-footer-social.html` | footer met social media, copyright, widget, merkregel | Twig |
| `18-core-blocks-wrapping.html` | kernblokken en hun omwikkeling | live |
| `19-block-featured-items.html` | Featured items | live |
| `20-block-two-columns.html` | Twee kolommen | live |
| `21-block-callout.html` | Callout (echt blok) | Twig |
| `21b-callout-html-copy.html` | Callout-kopie in klassieke inhoud | live |
| `22-block-news-items.html` | Nieuws items (gecorrigeerd haakje) | Twig |
| `23-block-map.html` | Kaart | Twig |
| `24-calendar-widget-reference.html` | kalenderwidget (stijlvoorbeeld voor D3) | plugin |
| `25-widgets.html` | widgets "Pagina's en berichten" en "Galerij" | PHP |
| `26-home-and-404-templates.html` | inhoud van Homepagina en 404 | Twig + live |

Niet opgenomen: auteursarchieven en de `ufaq`-pagina's. Ze tonen dezelfde archiefmarkup als `13-archive.html` (met lege h1, zie inventory sectie 5) of plugin-markup van Ultimate FAQ. Auteursnamen zijn persoonsgegevens en horen niet in de repo.
