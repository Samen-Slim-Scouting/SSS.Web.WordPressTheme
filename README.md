# Samen Slim Scouting: WordPress-thema

Een WordPress-thema voor scoutinggroepen, aangeboden door [Samen Slim Scouting](https://samenslimscouting.nl). Het thema ziet eruit en werkt zoals het thema "scoutingnl 2020" van Scouting Nederland, maar heeft geen plugins nodig en krijgt updates via deze repository.

- **Downloaden:** `samen-slim-scouting.zip` bij de [nieuwste release](https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/releases/latest). Neem die bijlage, niet de "Source code"-zip.
- **Handleiding:** [docs/handleiding.md](docs/handleiding.md): installeren, inrichten, alle instellingen, blokken, kalender, widgets, updates en overstappen van scoutingnl 2020.
- **Eisen:** WordPress 7.0 of hoger, PHP 8.0 of hoger.
- **Ondersteuning:** info@samenslimscouting.nl, of een [issue](https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/issues).

## Wat er in deze repository staat

| Map of bestand | Wat |
|---|---|
| `themes/samen-slim-scouting/` | Het thema ([README](themes/samen-slim-scouting/README.md), [CHANGELOG](themes/samen-slim-scouting/CHANGELOG.md)) |
| `plugins/samen-slim-scouting-migration/` | De plugin *Samen Slim Scouting – Overstap*: een wizard om van scoutingnl 2020 over te stappen ([readme](plugins/samen-slim-scouting-migration/readme.txt)). Het thema bevat de plugin als zip en installeert hem alleen als het oude thema op de site staat. |
| `docs/handleiding.md` | De handleiding voor gebruikers |
| `docs/ontstaan.md` | Hoe het thema tot stand kwam, de keuzes onderweg en hoe het is getest |
| `docs/releasing.md` | Hoe een nieuwe versie uitkomt |
| `docs/class-mapping.md`, `docs/markup-parity.md` | Voor ontwikkelaars: de Engelse klassennamen naast die van het oude thema, en de bewuste verschillen in de markup |
| `docs/contrast.md`, `docs/external-calls.md` | Kleurcontrast per kleur, en de aanroepen naar andere servers |
| `tools/` | Scripts voor bouwen, controleren, zippen en de release |
| `.github/workflows/release.yml` | De workflow die bij een nieuwe versie de release maakt |
| `.github/workflows/ci.yml` | Controleert elke pull request en zoekt elke maandag naar bekende kwetsbaarheden in de afhankelijkheden (`npm audit`, `composer audit`) |
| `.github/dependabot.yml` | Wekelijkse pull requests voor nieuwe versies van de npm- en Composer-pakketten en de GitHub Actions |
| `AGENTS.md` | Werkafspraken voor iedereen die het thema wijzigt, mens of AI-agent |

## Ontwikkelen

Nodig: Node 24 of hoger met npm, en voor de PHP-controles PHP 8.0 of hoger met Composer. Een WordPress-site is niet nodig om te bouwen.

```sh
npm install                   # dev-afhankelijkheden (npm-workspaces)
composer install              # PHPCS met WordPress Coding Standards en PHPCompatibilityWP, en wp i18n make-pot

npm run build                 # bouwt CSS, JS, blokken en vendorbestanden
npm run lint                  # ESLint en Stylelint
npm run check                 # pakketcontrole en klassencontrole (na de build)
vendor/bin/phpcs              # PHP-codestandaarden en PHP 8.0-compatibiliteit
composer pot                  # vertaalsjabloon van het thema
composer pot:migration        # vertaalsjabloon van de overstap-plugin
npm run zip                   # zips in dist/: samen-slim-scouting.zip en samen-slim-scouting-migration.zip
node tools/release-info.mjs   # controleert dat de versienummers overal gelijk zijn
```

Het bouwen van het thema maakt ook de zip van de overstap-plugin en zet die in `themes/samen-slim-scouting/bundled/`. Gebouwde bestanden (`assets/build/`, `bundled/`, `dist/`) staan niet in git; ze zitten wel in de zip, zodat een gebruiker geen Node nodig heeft. Een nieuwe miniatuur (`screenshot.png`) maak je met `node tools/make-screenshot.mjs themes/samen-slim-scouting`.

Test een wijziging op een testsite, niet op een live site. Lees eerst [AGENTS.md](AGENTS.md).

## Releases

Bij elke push naar `main` bouwt en controleert de workflow alles. Is de versie in `themes/samen-slim-scouting/style.css` nieuw, dan maakt hij de tag `v<versie>` en een release met beide zips. Sites met het thema zien die versie daarna onder *Dashboard → Updates*. Zie [docs/releasing.md](docs/releasing.md).

## Herkomst en licentie

Een doorontwikkeling van "scoutingnl 2020", oorspronkelijk gemaakt door RWW voor Scouting Nederland. De code is opnieuw geschreven en valt onder de GNU General Public License, versie 2 of later (zie `themes/samen-slim-scouting/LICENSE`). Het logo en de naam Samen Slim Scouting vallen daar niet onder (zie `themes/samen-slim-scouting/assets/brand/README.md`). De bronnen van afbeeldingen en lettertypen staan in `themes/samen-slim-scouting/ATTRIBUTION.md`.

© 2026 Samen Slim Scouting B.V. (KvK 42133615)
