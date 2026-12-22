# WordPress-thema's en -plugins van Samen Slim Scouting

Deze repository bevat de WordPress-thema's en -plugins van [Samen Slim Scouting](https://samenslimscouting.nl). Elk thema en elke plugin staat in een eigen map en levert een eigen zip.

| Map | Wat |
|---|---|
| `themes/samen-slim-scouting/` | Thema "Samen Slim Scouting", een uitbreiding op het Scouting Nederland-thema "scoutingnl 2020" ([README](themes/samen-slim-scouting/README.md)) |
| `plugins/samen-slim-scouting-migration/` | Plugin "Samen Slim Scouting – Overstap": wizard om van scoutingnl 2020 over te stappen. Facultatief; het thema bundelt de zip en installeert hem alleen als het oude thema op de site staat ([readme](plugins/samen-slim-scouting-migration/readme.txt)) |
| `tools/` | Gedeelde scripts: vendorbestanden kopiëren, controles, zip, screenshot |
| `docs/` | Opdracht, inventaris, klassenmapping, verwachte markup, testplannen en -rapporten, merk (`brand.md`), releases (`releasing.md`), risico's, externe aanroepen, contrast |

## Ontwikkelen

Nodig: Node 24.15 of hoger met npm, en voor de PHP-controles PHP 8.0 of hoger met Composer.

```sh
npm install            # gedeelde dev-afhankelijkheden (npm-workspaces)
composer install       # PHPCS met WordPress Coding Standards en PHPCompatibilityWP, en wp i18n make-pot

npm run build          # bouwt CSS, JS en vendorbestanden van alle thema's en plugins
npm run lint           # ESLint en Stylelint
npm run check          # pakketcontrole en klassencontrole
vendor/bin/phpcs       # PHP-codestandaarden en PHP 8.0-compatibiliteit
composer pot           # maakt het vertaalsjabloon van het thema opnieuw
composer pot:migration # idem voor de overstap-plugin
npm run zip            # bouwt de installeerbare zip(s) in dist/
```

Per thema en plugin werken de scripts ook in de eigen map (`npm run build` in `themes/samen-slim-scouting/`). Het bouwen van het thema maakt ook de zip van de overstap-plugin en zet hem in `themes/samen-slim-scouting/bundled/` (niet in git). Een nieuwe `screenshot.png` maak je met `node tools/make-screenshot.mjs themes/samen-slim-scouting`.

Gebouwde bestanden (`assets/build/`) en `dist/` staan niet in git; ze zitten wel in de zip, zodat de gebruiker geen Node nodig heeft.

## Werkafspraken

Zie [AGENTS.md](AGENTS.md). Er wordt hier geen WordPress gedraaid; elke fase wordt op een eigen testsite getest met het testplan in `docs/`.

## Licentie

De code valt onder GPL-2.0-or-later. Het logo en de naam Samen Slim Scouting vallen daar niet onder. Zie de `LICENSE` en `ATTRIBUTION.md` per thema.
