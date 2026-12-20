# Changelog

## 2.0.0 (in ontwikkeling)

Nieuwe hoofdversie: een zelfstandig thema van Samen Slim Scouting, zonder verplichte plugins. Niet automatisch uitwisselbaar met de inhoud van scoutingnl 2020 (zie README, "Overstappen").

### Fase 1: skelet en statische pagina's

- Themakop, `functions.php` met versiecontrole (PHP 8.0, WordPress 7.0) en losse bestanden in `inc/`.
- Bouwketen: Sass, `@wordpress/scripts`, zelf gehoste lettertypen (Poppins, Roboto Slab, UrbanJungle) en Font Awesome Free 5.
- Engelstalige CSS, omgezet uit de SCSS van scoutingnl 2020, met een uitgeklede Bootstrap 4.2.1 (Reboot, raster, navbar, `btn`, `img-fluid`, `invisible`).
- Instellingenpagina *Weergave → Site-instellingen* met de tabs Beelden, Footer, Menu, Themakleuren en Diversen, het merkblok, "Hulp nodig?" en een diagnoseblok.
- Hoofdmenu met drie niveaus, notificatie en bel-, mail- en zoekicoon; menutypen `menu-top` en `menu-side`; menuknop zonder jQuery.
- Widgetgebieden voor de sidebar en de footer.
- Templates: pagina, Homepagina, Pagina met sidebar, Pagina met zoekformulier, bericht, archief, zoeken (30 per pagina, met paginering) en 404 (met de gekozen pagina of een standaardtekst).
- Omwikkeling van bovenliggende kernblokken met `gb-standard container no-padding`.
- Footer met social media, copyright en de regel "Thema door Samen Slim Scouting".
- Tijdelijke weergavemodus `modern` / `compatibel`.
- Voorlopige `screenshot.png`.

## Versiegeschiedenis van scoutingnl 2020 (samengevat)

Het thema "scoutingnl 2020" van Scouting Nederland, gemaakt door RWW, verscheen tot en met versie 1.7.10. Het gebruikte ACF Pro voor de instellingen, de velden per pagina en de zes blokken, Timber en Twig voor de templates, en Plugin Update Checker voor updates. Dit thema bouwt daarop voort vanaf versie 2.0.0.
