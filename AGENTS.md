# AGENTS.md: uitgangspunten voor elke wijziging

Dit bestand geldt voor iedere wijziging in deze repository, groot of klein, door mensen en door AI-agents (Claude Code en andere). Lees het vóór je begint en controleer je werk er na afloop tegen. Bij een conflict met een andere tekst wint dit bestand, tenzij de beheerder van de repository (Samen Slim Scouting) in het gesprek anders beslist. Hoe het thema tot stand kwam en waarom het is zoals het is, staat in `docs/ontstaan.md`.

## 1. Wat dit project is

- Een **zelfstandig WordPress-thema** met eigen blokken, aangeboden door **Samen Slim Scouting** (https://samenslimscouting.nl).
- Een **doorontwikkeling van het thema "scoutingnl 2020"** van Scouting Nederland (versie 1.7.10, auteur RWW). Het is **geen child theme** en vereist het oude thema niet.
- Geen plugins nodig: geen ACF, Timber/Twig, Yoast, Plugin Update Checker of TGMPA. Het thema mag samenwerken met zulke plugins, maar hangt er niet van af.
- De aparte plugin **Samen Slim Scouting – Overstap** (`plugins/samen-slim-scouting-migration/`) zet de gegevens en instellingen van het oude thema om met een wizard (*Weergave → Overstappen*), met een eigen back-up en herstel. Na de overstap kan de plugin weg.
- **De plugin is facultatief; het thema hangt er niet van af.** Het thema bevat de plugin als zip (gebouwd, niet in git) en installeert en activeert hem alleen als het oude thema scoutingnl 2020 op de site staat. Naamgeving plugin: map en tekstdomein `samen-slim-scouting-migration`, PHP-voorvoegsel `sss_migration_`, verder dezelfde regels als het thema (sectie 3, 7 en 8).
- Naamgeving thema: themanaam `Samen Slim Scouting`, map en tekstdomein `samen-slim-scouting`, blokken-namespace `sss`, PHP-voorvoegsel `sss_`.
- Minimaal **PHP 8.0** en **WordPress 7.0**. Schrijf geen code voor oudere versies. Bij een te oude versie toont het thema een duidelijke melding in het beheer in plaats van een fatale fout.
- De repository is **publiek**: https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme. Sites met het thema halen hun updates uit de releases van deze repository.

## 2. Werkwijze

1. **Draai of host geen WordPress op de ontwikkelmachine.** Geen Docker, `wp-env`, WordPress Playground, LocalWP, XAMPP, databases of WP-CLI tegen een site. Testen gebeurt op een testsite (sectie 8.1).
2. **Statisch controleren** vóór elke oplevering:
   - `php -l` en PHPCS met WordPress Coding Standards en PHPCompatibilityWP (`8.0-`);
   - ESLint, Stylelint, Sass-compilatie zonder waarschuwingen, en `npm run build`;
   - `npm run check`: de pakketcontrole, de validatie van elk `block.json`, de klassencontrole (`tools/check-classes.mjs`) en de verbodenlijst (sectie 8);
   - `node tools/release-info.mjs` bij een versiewijziging.
3. **Iteratief en klein.**
   - Eén onderdeel per keer en één commit per logische stap.
   - Per onderdeel een installeerbare zip en een testplan, met per stap wat je moet zien.
   - Zet het testplan en het testrapport bij het issue of de pull request van de wijziging, niet in `docs/`.
   - Wacht op de testresultaten voordat je verdergaat.
4. **Eerlijk over wat niet is geverifieerd.** Noem in het testrapport wat zonder draaiende WordPress niet te bewijzen was. Blijvende beperkingen komen in `docs/handleiding.md`, hoofdstuk 23. Zeg nooit dat iets "werkt" als je het alleen hebt gelezen.
5. **Eenvoud boven over-engineering.** Kies de kleinste oplossing die het gevraagde uiterlijk en gedrag geeft. Geen abstractielagen, frameworks of afhankelijkheden zonder duidelijke reden. Twijfel je tussen twee oplossingen, kies de simpelste en noem het alternatief in de rapportage.
6. **Houd je aan de opdracht.** Voeg geen functies toe die niet gevraagd zijn. Een onduidelijk punt dat de uitkomst bepaalt, leg je eerst voor (kort, met opties); een detail dat in één woord te wijzigen is, beslis je zelf, met de veiligste keuze, en je meldt het.
7. **Documenteer elke bewuste afwijking** van het oude thema in `docs/markup-parity.md`, met reden.

## 3. Taal en naamgeving

- **Alle CSS is Engels:** selectors, klassen, ID's, variabelen, bestandsnamen en commentaar (bijvoorbeeld `.news-card`, niet `.nieuwsblok`). Geen Nederlandse klassen. Elke hernoeming staat in `docs/class-mapping.md`; CSS en templates komen uit dezelfde mapping.
- **Code en commentaar zijn Engels** (functies, variabelen, hooks, PHP-, JS- en Sass-commentaar). Sleutels in gegevens (instellingsnamen, blokattributen, meta-sleutels) zijn ook Engels (bijvoorbeeld `primaryColor`).
- **Alles wat de gebruiker ziet in het beheer is Nederlands** (titels, labels, hulpteksten, meldingen), via gettext met het tekstdomein van het thema of de plugin en een `.pot`-bestand, zodat andere talen kunnen.
- **Documentatie is Nederlands.** Commitberichten zijn Engels, kort en duidelijk.
- Gebruik overal hetzelfde voorvoegsel `sss_` (PHP), `sss/` (blokken) en `sss-` (CSS-hulpklassen waar botsing met WordPress of plugins mogelijk is).

## 4. Techniek

- **Gutenberg blijft de editor.** Eigen blokken zijn **native blokken**: `block.json` (apiVersion 3), server-side `render.php` waar dat de markup eenvoudig houdt, `edit.js`, gebouwd met `@wordpress/scripts`. Gebouwde bestanden zitten in de release-zip, zodat de gebruiker geen Node nodig heeft.
- **Instellingen:** de WordPress Settings API (*Weergave → Site-instellingen*, met tabs), geen eigen veldenframework. Post-meta via `register_post_meta` met `show_in_rest`, bewerkbaar in een documentpaneel in de blokeditor.
- **Templates:** gewone PHP-templates en template-parts, geen template-engine. Houd logica uit de template; haal data op in kleine hulpfuncties in `inc/`.
- **Frontend-bibliotheken:** zelf hosten, geen CDN's. Geen jQuery, Bootstrap-JS of bxSlider; kleine eigen scripts. Moderne CSS (flexbox, grid, custom properties). Laad scripts en stijlen alleen waar ze nodig zijn.
- **Standards mode:** HTML5-doctype als eerste regel.
- **Kaartblok:** OpenStreetMap met Leaflet (lokaal gehost), vormgegeven als de oude Google Maps-weergave (rode speld, geen muiswielzoom, geen zoomknoppen, 400 px). Geen API-sleutel, geen Google-aanroepen. Kaart en tegels alleen laden als er een kaartblok op de pagina staat.
- **Kernblokken:** behoud de `render_block`-omwikkeling voor bovenliggende kernblokken (`gb-standard container no-padding`); de breedte van alle inhoud hangt daarvan af.
- **Updates:** de eigen, kleine updater (`inc/updater.php`) haalt de nieuwste release van de publieke repository op (bijlage `samen-slim-scouting.zip`, geen tokens). Een release maakt de workflow `.github/workflows/release.yml`; zie `docs/releasing.md`.
- **Eerst begrijpen, dan overnemen.** Kopieer geen code uit het oude thema zonder hem te begrijpen en te herschrijven naar deze uitgangspunten. Bekende fouten van het oude thema neem je niet over, zoals:
  - het ontbrekende haakje in de `background-image` van `gb-news-items.twig`;
  - `<html>` vóór de doctype;
  - de niet-bestaande blokcategorie `scouting-blocks`;
  - de lege template van het kalenderblok.

## 5. Merk: Samen Slim Scouting

- Het merk staat alleen op deze plekken:
  - de themakop;
  - de README's en `readme.txt`;
  - de instellingenpagina;
  - de optionele footerregel;
  - de miniatuur (`screenshot.png`);
  - de blokkencategorie;
  - `ATTRIBUTION.md` en de bestandskoppen van de code.

  Nergens anders. Geen merkvermelding in de inhoud of in de HTML van pagina's, behalve de optionele footerregel. Die is in de instellingen uit te zetten en geeft bij "uit" geen verschil met het oude uiterlijk.
- Gebruik het logo uit `themes/samen-slim-scouting/assets/brand/` **ongewijzigd** (niet vervormen, niet herkleuren). Het logo en de naam zijn eigendom van Samen Slim Scouting en vallen **niet** onder de licentie van de code (zie `assets/brand/README.md`).
- Vermeld de herkomst eerlijk: doorontwikkeling van het thema van Scouting Nederland, oorspronkelijke auteur RWW. Dat staat in de README's, `readme.txt`, `docs/` en `ATTRIBUTION.md`, niet in de themacode of op de zichtbare site.
- Verzin geen huisstijl: leid kleuren en uiterlijk af uit het logo en het oude thema.
- Het thema doet geen externe aanroepen naar samenslimscouting.nl; alleen gewone links.

## 6. Uiterlijk en gedrag zijn leidend

- De website ziet er na het activeren uit en werkt **zoals het oude thema**. Daarbij horen:
  - alle zes blokken: Featured items, Nieuws, Callout, Twee kolommen, Activiteitenkalender en Kaart;
  - de instellingenpagina, en de banner en slider per pagina;
  - beide menutypen (`menu-top`, `menu-side`) en de kleurcombinaties (6 × 6);
  - het kruimelpad, zoeken, paginering en 404;
  - kalenderitems met datumarchieven, en de widgets.
- Bron voor "zo moet het eruitzien": de markup van het oude thema (de referentiebestanden staan in de git-geschiedenis, zie `docs/ontstaan.md`, Archief) en de bewuste verschillen in `docs/markup-parity.md`.
- Houd de markup (elementen, volgorde, attributen) gelijk aan het oude thema; alleen klassennamen wijzigen volgens de Engelstalige mapping.

## 7. Kwaliteit

- **Beveiliging:** alle uitvoer escapen (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), alle invoer saniteren en valideren, nonces en `current_user_can()` bij elke actie die gegevens wijzigt, geen directe toegang tot bestanden (`defined( 'ABSPATH' )`), geen `eval`, geen onbetrouwbare `unserialize`, parameters bij elke databasequery via `$wpdb->prepare`.
- **Robuust:** elke plek die opties, post-meta of blokattributen leest heeft een standaardwaarde en valt stil terug bij ontbrekende of verkeerde data; nooit een fatale fout bij een lege site; onbekende kleur of menutype valt terug op `green-main`, `blue-support` en `menu-top`.
- **Toegankelijkheid:** toetsenbordbediening voor menu en slider, zinvolle `alt`-teksten, `aria`-attributen waar nodig, voldoende kleurcontrast per combinatie (`docs/contrast.md`), respecteer `prefers-reduced-motion`.
- **Prestaties:** zelf gehoste lettertypen met `font-display: swap`, afbeeldingen met `loading="lazy"` en afmetingen, geen onnodige scripts, geen CDN-aanroepen.
- **Privacy:** geen tracking, geen externe aanroepen zonder noodzaak. Elke resterende externe aanroep (OpenStreetMap-tegels, de adreszoeker via Nominatim, de GitHub-updatecontrole) staat in `docs/external-calls.md`, laadt alleen waar nodig en is uit te zetten waar dat redelijk is.
- **Internationalisering:** elke zichtbare tekst via `__()` of `_x()` met het juiste tekstdomein; geen samengestelde zinnen uit losse stukjes.
- **Codestijl:** WordPress Coding Standards; kleine functies; duidelijke namen; commentaar alleen waar de reden niet uit de code blijkt.

## 8. Wat nooit mag

- **Geen geheimen in de repo of in de git-geschiedenis.** De repo is publiek. Neem de Bitbucket-gegevens en de Google Maps-sleutel uit het oude thema **niet** over en toon ze niet in logs, commits of rapportages. Geen API-sleutels, tokens, wachtwoorden of licentiesleutels, ook niet van de testsite.
- **Geen bundels van derden zonder toestemming:** voeg `acf.zip`, `plugin-update-checker.zip` of `scouting-kalender-widget.zip` niet toe. De map `reference/` (de broncode van het oude thema, alleen lokaal) staat in `.gitignore` en komt niet in de repo of in een zip.
- **Verbodenlijst:** `get_field`, `acf_`, `Timber`, `Twig`, `Puc_`, `tgmpa`, `yoast_`, `wpseo_`, `bitbucket`, `consumer_key`, `consumer_secret` en verwijzingen naar `reference/` komen buiten `docs/` niet voor in de code. **Uitzondering:** in de plugin `plugins/samen-slim-scouting-migration/` mogen namen van het oude thema en zijn plugins als gegevens (tekst) voorkomen, bijvoorbeeld `acf_posts_widget`, `acf/featured-block`, `timber-library` en de pluginnaam "Timber". Aanroepen van functies of klassen van die plugins (`get_field`, `acf_*()`, Timber-klassen) blijven ook daar verboden.
- **Geen database-dumps, geen persoonsgegevens, geen binaire bijlagen** (ook niet de zip van de overstap-plugin: die wordt bij de build gemaakt). Toegestaan zijn alleen de afbeeldingen, het logo, de video en de lettertypen waarvoor toestemming bestaat (zie `ATTRIBUTION.md`).
- **Geen WordPress draaien of hosten** op de ontwikkelmachine (sectie 2, punt 1), ook niet "alleen even om te testen".
- **Geen ongevraagde acties met effect buiten de repo:** niets publiceren, releasen, taggen, pushen, mailen of op andere sites wijzigen zonder uitdrukkelijke opdracht van de beheerder. Let op: een push naar `main` met een nieuwe versie in `style.css` maakt automatisch een release, en die komt bij alle sites met het thema.
- **Geen ongevraagde extra functies, opruimacties of herstructureringen** buiten de opgedragen wijziging.
- **Geen copy-paste uit het oude thema** van de bekende fouten (sectie 4, laatste punt).
- **Geen code die de zip onbruikbaar maakt:** bestandsnamen met alleen letters, cijfers, spaties en `. _ -`.

### 8.1 Testsite

- Testen gebeurt op de testsite **test.scouting-collect.nl**, een kopie van www.scouting-collect.nl. Een agent test daar alleen in opdracht van de beheerder, met het beheer- en FTP-account dat de beheerder daarvoor gaf.
- Toegestaan:
  - thema-instellingen wijzigen en testinhoud maken;
  - het thema wisselen (scoutingnl 2020 en Samen Slim Scouting);
  - de overstap-plugin (laten) installeren, de wizard uitvoeren en terugzetten;
  - via de wizard plugins deactiveren of verwijderen.
- Leg de instellingen vooraf vast, zet ze na afloop terug, verwijder testinhoud en noem elke blijvende wijziging in het testrapport.
- De inloggegevens staan nooit in de repo, in commits of in rapporten.
- www.scouting-collect.nl is alleen-lezen, ter vergelijking met het oude thema.

## 9. Bij iedere wijziging

Doorloop dit vóór je klaar meldt:

- [ ] De wijziging past bij sectie 1 tot en met 8 en is zo klein en eenvoudig mogelijk.
- [ ] CSS, klassen, ID's, variabelen en commentaar zijn Engels; beheertekst is Nederlands en vertaalbaar.
- [ ] Nieuwe of gewijzigde klassen staan in `docs/class-mapping.md`; de klassencontrole slaagt.
- [ ] `php -l`, PHPCS, ESLint, Stylelint, Sass en `npm run build` slagen zonder nieuwe fouten of waarschuwingen; `npm run check` slaagt.
- [ ] Uitvoer is geëscaped, invoer is gesaniteerd, bevoegdheden en nonces zijn gecontroleerd, standaardwaarden bestaan.
- [ ] De markup komt overeen met die van het oude thema, of de afwijking staat met reden in `docs/markup-parity.md`.
- [ ] Er staan geen geheimen, geen oude-themacode van de bekende fouten en geen verboden termen in de wijziging.
- [ ] De CHANGELOG en, waar nodig, de handleiding en de README's zijn bijgewerkt.
- [ ] Bij een release: de versie is overal verhoogd (`node tools/release-info.mjs` slaagt) en `npm run zip` levert een reproduceerbare zip zonder `node_modules`, `.git`, `reference/`, `tests/`, `tools/` en bronmappen. Zie `docs/releasing.md`.
- [ ] De rapportage is kort en in het Nederlands: wat is gedaan, wat is statisch gecontroleerd, wat moet er getest worden, welke vragen zijn open.

## 10. Rapporteren

- Begin met het resultaat in één of twee zinnen. Noem daarna wat getest moet worden en met welk bestand.
- Wees concreet over onzekerheid: "gelezen, niet uitgevoerd" is een eerlijk antwoord; "werkt" zonder bewijs niet.
- Meld direct (niet pas aan het einde) als iets uit de opdracht niet haalbaar blijkt of een keuze de uitkomst verandert.
