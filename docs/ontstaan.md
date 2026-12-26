# Hoe dit thema tot stand kwam

Dit document beschrijft waar het thema vandaan komt, hoe het is gebouwd, welke keuzes er onderweg zijn gemaakt en hoe het is getest. Het is bedoeld voor wie later wil nagaan waarom iets is zoals het is. De werkdocumenten zelf (de opdracht, de voorstellen, alle testplannen en testrapporten) staan niet meer in de map `docs/`, maar wel in de git-geschiedenis; zie [Archief](#archief) onderaan.

## Herkomst

Scouting Nederland liet het WordPress-thema **scoutingnl 2020** maken door RWW. De laatste versie was 1.7.10. Veel scoutinggroepen gebruiken het, maar het thema had zwakke punten:

- het had ACF Pro, Timber en Twig, Plugin Update Checker en TGM Plugin Activation nodig;
- de pagina's draaiden in quirks mode;
- het gebruikte Google Maps met een API-sleutel, en jQuery 1.11, Bootstrap-JS en bxSlider;
- er werden geen updates meer uitgebracht.

Samen Slim Scouting heeft het thema daarom opnieuw opgebouwd als zelfstandig thema, **Samen Slim Scouting** (vanaf versie 2.0.0). Het doel: na het activeren ziet de site er hetzelfde uit en werkt hij hetzelfde, maar zonder verplichte plugins, met moderne en veilige code en met eigen updates via GitHub. Het is geen child theme; het oude thema is niet nodig.

Als referentie dienden:

- de broncode van scoutingnl 2020 versie 1.7.10 (de Twig-templates en de SCSS), die lokaal beschikbaar was maar nooit in deze repository is opgenomen;
- de live website www.scouting-collect.nl, die het oude thema gebruikt, alleen gelezen ter vergelijking.

Bekende fouten van het oude thema zijn bewust niet overgenomen, bijvoorbeeld het ontbrekende haakje in een `background-image`, `<html>` vóór de doctype, een niet-bestaande blokcategorie en de lege template van het kalenderblok.

## Werkwijze

De opdracht en de werkafspraken stonden in een opdrachtdocument en in [AGENTS.md](../AGENTS.md). Het werk is grotendeels uitgevoerd door een AI-agent (Claude Code), onder regie van Samen Slim Scouting. De belangrijkste afspraken:

- **Geen WordPress op de ontwikkelmachine.** De code is daar alleen gelezen en statisch gecontroleerd; elke werking is op een aparte testsite getest.
- **Kleine fasen.** Elke fase leverde een installeerbare zip en een testplan op (`docs/testplan-fase-N.md`). Na elke fase stopte het werk tot de test was gedaan en beoordeeld.
- **Eerlijk over wat niet is bewezen.** Alles wat zonder draaiende WordPress niet te controleren was, stond in `docs/not-verified.md`. Een rapport zei "gelezen, niet uitgevoerd" waar dat zo was.
- **Uiterlijk en markup gelijk aan het oude thema,** met Engelse klassennamen ([class-mapping.md](class-mapping.md)). Elke bewuste afwijking staat met reden in [markup-parity.md](markup-parity.md).
- **Geen geheimen.** De Bitbucket-gegevens en de Google Maps-sleutel uit het oude thema zijn nergens overgenomen. Inloggegevens van de testsite stonden alleen lokaal, nooit in de repository.

## Fasen

De versie van het thema ging per testronde omhoog, zodat browsers de nieuwe CSS laadden. Een herstelronde (bijvoorbeeld 3.1.1) loste de bevindingen uit de test van de fase ervoor op. De commits staan in de git-geschiedenis; per fase de belangrijkste.

| Fase | Inhoud | Versie | Commits |
|---|---|---|---|
| 0 | Verkenning van het oude thema en de live site: inventaris, klassenmapping, verwachte markup, beslispunten D1 tot en met D9 en vragen V1 tot en met V10 | — | `410eada`, `f8e39a9` |
| 1, 1.1, 1.2 | Bouwketen en controles, themaskelet, instellingenpagina, menu's, templates, footer, omwikkeling van kernblokken | 2.0.0 en verder | `58a880a`, `7845c55`, `48683fc`, `3ac2ff5` |
| 2, 2.1 | Banner, slider en kruimelpad; de tijdelijke weergavemodus verdwijnt | | `c3bb263`, `cdaef01` |
| 3.0 tot en met 3.0.3 | Editorstijl voor de kernblokken | | `f4e832b`, `5d97eee`, `4cee413`, `9474f7c` |
| 3.1 tot en met 3.6 | De blokken Callout, Twee kolommen, Featured items, Nieuws items, Kaart (Leaflet en OpenStreetMap) en Activiteitenkalender, elk met een herstelronde waar nodig | | `c5387cf` tot en met `0d711b4` |
| 4.1, 4.2 | Kalenderitems met datumarchieven; de widgets Pagina's en berichten en Galerij | | `6ca3078`, `b32219e`, `a985bbe`, `c43ca53` |
| 5.1 tot en met 5.3 | Updates via GitHub, vertaalsjabloon en toegankelijkheid, afronding | 2.0.26 | `eec8123`, `bd401bc`, `0c78795` |
| 5.4, 5.4.1 | Widget Maandkalender, ter vervanging van de kalenderwidget-plugin | 2.0.27, 2.0.28 | `75024a7`, `258d8fe` |
| 6 | Voorstel voor een overstapwizard, eerst als onderdeel van het thema, daarna als losse plugin | — | `f14c14c`, `ca5aa8c`, `9004976`, `4cc33f1` |
| 6.1 tot en met 6.5.2 | De plugin *Samen Slim Scouting – Overstap* (1.0.0 tot en met 1.4.2): back-up en herstel, en de stappen 1 tot en met 9 | 2.0.29 tot en met 2.0.37 | `ffc8ba3` tot en met `c385db7` |
| Publicatie | Opgeschoonde repository, handleiding, dit verslag, release-workflow, updater op de echte repository | 2.1.0 | deze commit |

Wat er per versie veranderde, staat in de [CHANGELOG](../themes/samen-slim-scouting/CHANGELOG.md).

## Belangrijke keuzes

### Fase 0: beslispunten en vragen (20-12-2026)

| Punt | Besluit |
|---|---|
| D1 Weergave | Standards mode (HTML5). Een tijdelijke instelling maakte vergelijken met de quirks mode van het oude thema mogelijk. Na de tests van fase 1 is standards mode gehouden en verdween de instelling (fase 2). |
| D2 Kaart | Leaflet met OpenStreetMap, lokaal gehost, zonder Google en zonder API-sleutel. Het oude script werkte maar voor één kaart per pagina; het nieuwe voor elke kaart. |
| D3 Activiteitenkalender | Het oude blok was leeg. Gekozen voor een lijst met komende activiteiten in de stijl van de oude kalenderwidget (ontwerp A). Een maandkalender kwam later als widget (fase 5.4). |
| D4 Instellingen | Een eigen pagina via de Settings API onder *Weergave → Site-instellingen*, met vijf tabs. |
| D5 Bibliotheken | Geen jQuery, Bootstrap-JS of bxSlider; eigen kleine scripts. Van Bootstrap 4.2.1 alleen een uitgeklede CSS-build (Reboot, raster en een paar hulpklassen), zodat de marges van alle inhoud gelijk blijven. |
| D6 Namen | Themanaam "Samen Slim Scouting", map en tekstdomein `samen-slim-scouting`, blokken `sss/…`, PHP-voorvoegsel `sss_`. Kalenderitems als posttype `sss_event`, met het oude adres `/kalenderitems/`. |
| D7 Herkomst | Afbeeldingen, video en het lettertype UrbanJungle uit het oude thema, met bronvermelding in `ATTRIBUTION.md`; alle code opnieuw geschreven. |
| D8 Versies | PHP 8.0 en WordPress 7.0 als minimum; in december 2026 verhoogd naar PHP 8.3 (de oudste PHP-versie met beveiligingsupdates) en WordPress 7.2. |
| D9 Ondersteuning | info@samenslimscouting.nl; de footerregel "Thema door Samen Slim Scouting" standaard aan en uit te zetten. |

De vragen V1 tot en met V10 gingen onder meer over:

- de testsite;
- het merk (lettertype Poppins, juridische naam);
- de footernavigatie (registreren, niet tonen);
- SVG-upload, alleen voor wie ongefilterde HTML mag plaatsen;
- Font Awesome Free 5, zelf gehost;
- het copyright, ook zonder social media;
- het kruimelpad bij berichten ("Home » Titel", zoals live);
- de omwikkeling van alleen bovenliggende blokken;
- de toestemming voor het hergebruik van afbeeldingen en het lettertype;
- de gelekte sleutels van het oude thema.

### Onderweg

- **Fase 4.2.1:** de galerij in de footer zonder opsommingstekens, na beoordeling van de test.
- **Fase 6, overstap (22-12-2026):**
  - de overstap wordt een losse plugin, die het thema alleen installeert als het oude thema op de site staat;
  - de wizard maakt een eigen back-up en kan elke stap terugzetten;
  - de oude kalenderwidget wordt *Maandkalender* zonder titel, en het lege kalenderblok verdwijnt;
  - het menutype "normaal" wordt *Menu aan de zijkant*;
  - de instelling *Pagina niet gevonden* wordt niet overgenomen;
  - oude klassennamen in de tekst worden alleen gemeld;
  - plugins worden alleen met toestemming per plugin opgeruimd.
- **Publicatie:**
  - de repository wordt `Samen-Slim-Scouting/SSS.Web.WordPressTheme`, met de volledige geschiedenis;
  - een release komt er bij elke push naar de hoofdtak met een nieuwe versie;
  - de werkdocumenten gaan naar het archief.

## Hoe er is getest

### Statische controles, bij elke wijziging

Op de ontwikkelmachine, zonder WordPress:

- `php -l` op elk PHP-bestand, en PHPCS met de WordPress Coding Standards en PHPCompatibilityWP (PHP 8.3 en hoger);
- ESLint en Stylelint (via `@wordpress/scripts`), Sass-compilatie zonder waarschuwingen, en `wp-scripts build`;
- de pakketcontrole (`tools/check-theme.mjs`, `tools/check-plugin.mjs`):
  - de themakop en `block.json` (apiVersion 3);
  - de templates en het tekstdomein;
  - een verbodenlijst met namen van ACF, Timber, Yoast, Plugin Update Checker en Bitbucket, en sleutelpatronen;
- de klassencontrole (`tools/check-classes.mjs`): geen oude Nederlandse klassennamen meer, en elke nieuwe klasse heeft CSS;
- een reproduceerbare zip zonder ontwikkelbestanden (`tools/make-zip.mjs`);
- voor de overstapwizard: losse PHP-proeven met vervangers voor de WordPress-functies, om de logica van een stap door te rekenen vóór de test op de site.

### Op de testsite, per fase

De werking is getest op **test.scouting-collect.nl**, een site van een scoutinggroep met WordPress 7.2 en PHP 8.3, met `WP_DEBUG_LOG` aan. Vanaf fase 6 was dat een kopie van de live site www.scouting-collect.nl, met de echte inhoud in het oude thema.

1. De agent schreef bij elke fase een testplan met per stap wat je moet zien.
2. Samen Slim Scouting installeerde de zip van de fase op de testsite.
3. De agent voerde het testplan uit:
   - met een browser zonder venster (Microsoft Edge via Playwright), met een eigen beheeraccount;
   - met schermafbeeldingen op 375, 768 en 1440 px breed;
   - met metingen van stijlen, contrast en documentmodus in de browser;
   - met de REST API van WordPress om testinhoud te maken en de toestand vast te leggen;
   - door `debug.log` alleen-lezend via FTP te controleren.
4. De live site met het oude thema diende alleen-lezend als vergelijking: dezelfde pagina's naast elkaar, op markup en uiterlijk.
5. Vooraf werden de instellingen en de toestand vastgelegd, en achteraf teruggezet. Testinhoud werd verwijderd. Wat niet terug te zetten was, stond in het rapport onder "Blijvende wijzigingen".
6. Het testrapport (`docs/testrapport-fase-N-claude.md`) gaf per stap de uitkomst, met bevindingen en opmerkingen.
7. Samen Slim Scouting beoordeelde het rapport en de site. Een bevinding of een gewenste wijziging leidde tot een herstelronde met een eigen zip, testplan en rapport.

Voor de overstapwizard (fase 6) gebeurde dit ook in het oude thema:

- testinhoud maken in scoutingnl 2020, met ACF Pro tijdelijk actief;
- het thema wisselen;
- elke stap eerst als voorbeeld en dan echt uitvoeren, en terugzetten, met en zonder later gewijzigde pagina's;
- de stap opnieuw uitvoeren, om te zien dat er niets dubbel gebeurt;
- controleren dat de blokken na de omzetting geldig zijn in de blokeditor.

### Wat niet is getest

De onderdelen die niet in gebruik zijn getest, staan in de [handleiding, hoofdstuk 23](handleiding.md#23-bekende-beperkingen).

## Archief

Deze werkdocumenten zijn bij de publicatie uit `docs/` gehaald. Ze staan nog in de git-geschiedenis, voor het laatst in commit `1fafbcc`:

| Pad in commit `1fafbcc` | Inhoud |
|---|---|
| `docs/opdracht.md` | De volledige opdracht |
| `docs/inventory.md` | Inventaris van het oude thema en de live site |
| `docs/fase-0-vragen.md` | Beslispunten D1 tot en met D9 en vragen V1 tot en met V10, met de antwoorden |
| `docs/expected-markup/` | De verwachte markup per onderdeel, uit het oude thema en de live site |
| `docs/voorstel-fase-6.md` | Het voorstel voor de overstapwizard, met de besluiten |
| `docs/testplan-fase-*.md` | Alle testplannen, fase 1 tot en met 6.5.2 |
| `docs/testrapport-fase-*-claude.md` | Alle testrapporten |
| `docs/not-verified.md` | Per fase wat niet te controleren was |
| `docs/known-risks.md` | Bewuste keuzes met een restrisico (nu in de handleiding, hoofdstuk 14) |
| `docs/quirks-mode-notes.md` | De verschillen tussen quirks mode en standards mode |
| `docs/brand.md` | Waar het merk in het thema staat (nu in de handleiding, hoofdstuk 21, en de README) |

Bekijken kan op GitHub, bijvoorbeeld <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/tree/1fafbcc/docs>, of lokaal met `git show 1fafbcc:docs/testrapport-fase-6.3-claude.md`.
