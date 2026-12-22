# AGENTS.md: uitgangspunten voor elke wijziging
 
Dit bestand geldt voor iedere wijziging in deze repository, groot of klein, door mensen en door AI-agents (Claude Code en andere). Lees het vóór je begint en controleer je werk er na afloop tegen. De volledige opdracht staat in `brief-nieuw-thema-zelfstandig.md`; bij een conflict wint dit bestand, tenzij de gebruiker in het gesprek anders beslist.
 
## 1. Wat dit project is
 
- Een **standalone WordPress-blokthema**, aangeboden door **Samen Slim Scouting** (https://samenslimscouting.nl).
- Een **uitbreiding op en doorontwikkeling van het thema "scoutingnl 2020"** van Scouting Nederland (versie 1.7.10, auteur RWW). Het is **geen child theme** en vereist het oude thema niet.
- Geen plugins nodig: geen ACF, Timber/Twig, Yoast, Plugin Update Checker of TGMPA. Het thema mag samenwerken met zulke plugins, maar hangt er niet van af.
- Bestaande inhoud van het oude thema werkt niet vanzelf in dit thema. De aparte plugin **Samen Slim Scouting – Overstap** (map `plugins/samen-slim-scouting-migration/`, fase 6, zie `docs/voorstel-fase-6.md`) zet de gegevens en instellingen om met een wizard (*Weergave → Overstappen*), met een eigen back-up en herstel. Na de overstap kan de plugin weer weg. Overstappen staat uitgelegd in de README. (Besluiten gebruiker 22-12-2026; tot dan migreerde het thema niets.)
- **De plugin is facultatief; het thema hangt er niet van af.** Het thema bevat de plugin als zip (gebouwd, niet in git) en installeert en activeert hem alleen als het oude thema scoutingnl 2020 op de site staat. Staat het oude thema er niet, dan installeert het thema de plugin niet. Naamgeving plugin: map en tekstdomein `samen-slim-scouting-migration`, PHP-voorvoegsel `sss_migration_`, verder dezelfde regels als het thema (sectie 3, 7 en 8).
- Naamgeving: themanaam `Samen Slim Scouting`, map en tekstdomein `samen-slim-scouting`, blokken-namespace `sss`, PHP-voorvoegsel `sss_`. Versie 2.0.0 en hoger.
- Minimaal **PHP 8.0** en **WordPress 7.0**. Schrijf geen code voor oudere versies. Bij een te oude versie toont het thema een duidelijke melding in het beheer in plaats van een fatale fout.
 
## 2. Werkwijze
 
1. **Draai of host geen WordPress.** Geen Docker, `wp-env`, WordPress Playground, LocalWP, XAMPP, databases of WP-CLI tegen een site. De gebruiker test zelf op een eigen WordPress-site.
2. **Statisch controleren** vóór elke oplevering: `php -l`, PHPCS met WordPress Coding Standards en PHPCompatibilityWP (`8.0-`), ESLint, Stylelint, Sass-compilatie zonder waarschuwingen, `wp-scripts build`, validatie van elk `block.json`, de klassencontrole (`tools/check-classes.mjs`) en de verbodenlijst (sectie 8).
3. **Iteratief en klein.** Eén onderdeel per keer, één commit per logische stap, per onderdeel een installeerbare zip met een testplan (`docs/testplan-fase-N.md`). Stop na elke fase en wacht op de testresultaten van de gebruiker voordat je verdergaat.
4. **Eerlijk over wat niet is geverifieerd.** Alles wat zonder draaiende WordPress niet te bewijzen is, komt in `docs/not-verified.md` en in de rapportage. Zeg nooit dat iets "werkt" als je het alleen hebt gelezen.
5. **Eenvoud boven over-engineering.** Kies de kleinste oplossing die het gevraagde uiterlijk en gedrag geeft. Geen abstractielagen, frameworks of afhankelijkheden zonder duidelijke reden. Twijfel je tussen twee oplossingen, kies de simpelste en noem het alternatief in de rapportage.
6. **Houd je aan de opdracht.** Voeg geen functies toe die niet gevraagd zijn. Een onduidelijk punt dat de uitkomst bepaalt, leg je eerst voor aan de gebruiker (kort, met opties); een detail dat in één woord te wijzigen is, beslis je zelf, met de veiligste keuze, en je meldt het.
7. **Documenteer elke bewuste afwijking** van het oude thema in `docs/markup-parity.md` met reden.
 
## 3. Taal en naamgeving
 
- **Alle CSS is Engels:** selectors, klassen, ID's, variabelen, bestandsnamen en commentaar (bijvoorbeeld `.news-card`, niet `.nieuwsblok`). Geen Nederlandse klassen. Elke hernoeming staat in `docs/class-mapping.md`; CSS en templates komen uit dezelfde mapping.
- **Code en commentaar zijn Engels** (functies, variabelen, hooks, PHP-, JS- en Sass-commentaar). Sleutels in gegevens (instellingsnamen, blokattributen, meta-sleutels) zijn ook Engels (bijvoorbeeld `primaryColor`).
- **Alles wat de gebruiker ziet in het beheer is Nederlands** (titels, labels, hulpteksten, meldingen), via gettext met tekstdomein `samen-slim-scouting` en een `.pot`-bestand, zodat andere talen later kunnen.
- **Documentatie en communicatie met de gebruiker zijn Nederlands.** Commitberichten: Engels, kort en duidelijk.
- Gebruik overal hetzelfde voorvoegsel `sss_` (PHP), `sss/` (blokken) en `sss-` (CSS-hulpklassen waar botsing met WordPress of plugins mogelijk is).
 
## 4. Techniek
 
- **Gutenberg blijft de editor.** Eigen blokken zijn **native blokken**: `block.json` (apiVersion 3), server-side `render.php` waar dat de markup eenvoudig houdt, `edit.js`, gebouwd met `@wordpress/scripts`. Gebouwde bestanden zitten in de release-zip, zodat de gebruiker geen Node nodig heeft.
- **Instellingen:** de WordPress Settings API (pagina "Site Settings" in het Nederlands, tabs of secties), geen eigen veldenframework. Post-meta via `register_post_meta` met `show_in_rest`, bewerkbaar in een documentpaneel in de blokeditor.
- **Templates:** gewone PHP-templates en template-parts, geen template-engine. Houd logica uit de template; haal data op in kleine hulpfuncties in `inc/`.
- **Frontend-bibliotheken:** zelf hosten, geen CDN's. Vervang jQuery 1.11, Bootstrap-JS en bxSlider door kleine eigen scripts zonder jQuery. Gebruik moderne CSS (flexbox, grid, custom properties) in plaats van een groot framework. Laad scripts en stijlen alleen waar ze nodig zijn.
- **Standards mode:** HTML5-doctype. Het oude thema rendert in quirks mode. Tot het akkoord van de gebruiker bestaat er een tijdelijke instelling "Weergavemodus" (`modern` of `compatibel`) om beide te vergelijken; verwijder die daarna.
- **Kaartblok:** OpenStreetMap met Leaflet (lokaal gehost), vormgegeven zo dicht mogelijk bij de oude Google Maps-weergave (rode speld, geen muiswielzoom, geen zoomknoppen, 400 px). Geen API-sleutel, geen Google-aanroepen. Kaart en tegels alleen laden als er een kaartblok op de pagina staat.
- **Kernblokken:** behoud de `render_block`-omwikkeling van het oude thema voor bovenliggende kernblokken (`gb-standard container no-padding`), want de breedte van alle inhoud hangt daarvan af (zie brief 3.4a).
- **Updates:** een eigen, kleine updater op de **publieke GitHub-repo** (Releases-asset, geen tokens). Repo-gegevens zijn een placeholder tot de gebruiker ze aanlevert; houd de updater uit zolang dat zo is. Zie brief 5.7.
- **Eerst begrijpen, dan overnemen.** Kopieer geen code uit het oude thema zonder hem te begrijpen en te herschrijven naar deze uitgangspunten. Bekende fouten in het oude thema (zoals het ontbrekende haakje in de `background-image` van `gb-news-items.twig`, `<html>` vóór de doctype, de niet-bestaande categorie `scouting-blocks`, de lege kalenderblok-template) neem je niet over.
 
## 5. Merk: Samen Slim Scouting
 
- Het merk staat op de plekken uit brief 5.8 (themakop, README en `readme.txt`, instellingenpagina, optionele footerregel, screenshot, `ATTRIBUTION.md`, enzovoort) en **nergens anders**. Geen merkvermelding in de inhoud of in de HTML van pagina's, behalve de optionele footerregel, die in de instellingen uit te zetten is en bij "uit" geen verschil met het oude uiterlijk geeft.
- Gebruik het logo uit `reference/` **ongewijzigd** (niet vervormen, niet herkleuren). Het logo en de naam zijn eigendom van Samen Slim Scouting en vallen **niet** onder de licentie van de code (zie `assets/brand/README.md`).
- Vermeld de herkomst eerlijk: uitbreiding op het thema van Scouting Nederland, oorspronkelijke auteur RWW. Dat staat alleen in README, `readme.txt`, `docs/` en `ATTRIBUTION.md`, niet in de themacode of de zichtbare site.
- Verzin geen huisstijl: leid kleuren en uiterlijk af uit het logo en het oude thema.
- Het thema doet geen externe aanroepen naar samenslimscouting.nl; alleen gewone links.
 
## 6. Uiterlijk en gedrag zijn leidend
 
- Doel: de website ziet er na het activeren uit en werkt **zoals het oude thema**, met alle zes blokken (Featured items, Nieuws, Callout, Twee kolommen, Activiteitenkalender, Kaart), de instellingenpagina, de banner en slider per pagina, beide menutypen (`menu-top`, `menu-side`), de kleurcombinaties (6 × 6), het kruimelpad, zoeken, paginering, 404, kalenderitems met datumarchieven en de twee widgets.
- Bron voor "zo moet het eruitzien": de Twig-templates en SCSS van het oude thema in `reference/` en de verwachte uitvoer in `docs/expected-markup/`.
- Houd de markup (elementen, volgorde, attributen) gelijk aan het oude thema; alleen klassennamen wijzigen volgens de Engelstalige mapping.
 
## 7. Kwaliteit
 
- **Beveiliging:** alle uitvoer escapen (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), alle invoer saniteren en valideren, nonces en `current_user_can()` bij elke actie die gegevens wijzigt, geen directe toegang tot bestanden (`defined( 'ABSPATH' )`), geen `eval`, geen onbetrouwbare `unserialize`, parameters bij elke databasequery via `$wpdb->prepare`.
- **Robuust:** elke plek die opties, post-meta of blokattributen leest heeft een standaardwaarde en valt stil terug bij ontbrekende of verkeerde data; nooit een fatale fout bij een lege site; onbekende kleur of menutype valt terug op `green-main`, `blue-support` en `menu-top`.
- **Toegankelijkheid:** toetsenbordbediening voor menu en slider, zinvolle `alt`-teksten, `aria`-attributen waar nodig, voldoende kleurcontrast per combinatie (`docs/contrast.md`), respecteer `prefers-reduced-motion`.
- **Prestaties:** zelf gehoste lettertypen met `font-display: swap`, afbeeldingen met `loading="lazy"` en afmetingen, geen onnodige scripts, geen CDN-aanroepen.
- **Privacy:** geen tracking, geen externe aanroepen zonder noodzaak. Elke resterende externe aanroep (OpenStreetMap-tegels, optionele adreszoeker via Nominatim, GitHub-updatecontrole) is gedocumenteerd, laadt alleen waar nodig en is uit te zetten waar dat redelijk is.
- **Internationalisering:** elke zichtbare tekst via `__()` of `_x()` met tekstdomein `samen-slim-scouting`; geen samengestelde zinnen uit losse stukjes.
- **Codestijl:** WordPress Coding Standards; kleine functies; duidelijke namen; commentaar alleen waar de reden niet uit de code blijkt.
 
## 8. Wat nooit mag
 
- **Geen geheimen in de repo of in de git-geschiedenis.** De repo is publiek. Neem de Bitbucket-gegevens uit het oude `functions.php` en de Google Maps-sleutel uit het oude `kaart.js` **niet** over en toon ze niet in logs, commits of rapportages; behandel beide als gelekt. Geen API-sleutels, tokens, wachtwoorden of licentiesleutels.
- **Geen bundels van derden zonder toestemming:** voeg `acf.zip`, `plugin-update-checker.zip` of `scouting-kalender-widget.zip` niet toe. De map `reference/` (het oude thema) staat in `.gitignore` en komt niet in de repo of in een zip.
- **Verbodenlijst:** `get_field`, `acf_`, `Timber`, `Twig`, `Puc_`, `tgmpa`, `yoast_`, `wpseo_`, `bitbucket`, `consumer_key`, `consumer_secret` en verwijzingen naar `reference/` komen buiten `docs/` niet voor in de code. **Uitzondering (22-12-2026):** in de plugin `plugins/samen-slim-scouting-migration/` mogen namen van het oude thema en zijn plugins als gegevens (tekst) voorkomen, bijvoorbeeld `acf_posts_widget`, `acf/featured-block`, `timber-library` en de pluginnaam "Timber". Aanroepen van functies of klassen van die plugins (`get_field`, `acf_*()`, Timber-klassen) blijven ook daar verboden.
- **Geen database-dumps, geen persoonsgegevens, geen binaire bijlagen** (ook niet de zip van de overstap-plugin: die wordt bij de build gemaakt) buiten de afbeeldingen, het logo en de lettertypen waarvoor toestemming bestaat (zie `ATTRIBUTION.md`).
- **Geen WordPress draaien of hosten** (sectie 2, punt 1), ook niet "alleen even om te testen".
- **Geen ongevraagde acties met effect buiten de repo:** niets publiceren, releasen, taggen, pushen, mailen of op andere sites wijzigen zonder uitdrukkelijke opdracht van de gebruiker.
- **Uitzondering testsite (21-12-2026):** op verzoek van de gebruiker mag een agent op **test.scouting-collect.nl** (en alleen daar) het testplan uitvoeren met het beheer- en FTP-account dat de gebruiker daarvoor gaf: thema-instellingen wijzigen en testinhoud maken. Leg de instellingen vooraf vast, zet ze na afloop terug, verwijder testinhoud en noem elke blijvende wijziging in het testrapport. De inloggegevens staan nooit in de repo, in commits of in rapporten. www.scouting-collect.nl alleen lezen (ter vergelijking met het oude thema). **Aanvulling fase 6 (22-12-2026):** de gebruiker zet een kopie van www.scouting-collect.nl op test.scouting-collect.nl. Op die kopie mag een agent ook het thema wisselen (scoutingnl 2020 en Samen Slim Scouting), testinhoud in het oude thema maken, de overstap-plugin (laten) installeren, de overstapwizard uitvoeren en terugzetten, en via de wizard plugins deactiveren of verwijderen.
- **Geen ongevraagde extra functies, opruimacties of herstructureringen** buiten de opgedragen wijziging.
- **Geen copy-paste uit het oude thema** van de bekende fouten (sectie 4, laatste punt) en niet van de bestanden uit de lijst hierboven.
- **Geen code die de zip onbruikbaar maakt:** bestandsnamen met alleen letters, cijfers, spaties en `. _ -`.

### 8.1 Wat expliciet wel mag
- testen op de test-website https://test.scouting-collect.nl
 
## 9. Bij iedere wijziging
 
Doorloop dit vóór je klaar meldt:
 
- [ ] De wijziging past bij sectie 1 tot en met 8 en is zo klein en eenvoudig mogelijk.
- [ ] CSS, klassen, ID's, variabelen en commentaar zijn Engels; beheertekst is Nederlands en vertaalbaar.
- [ ] Nieuwe of gewijzigde klassen staan in `docs/class-mapping.md`; de klassencontrole slaagt.
- [ ] `php -l`, PHPCS, ESLint, Stylelint, Sass en `wp-scripts build` slagen zonder nieuwe fouten of waarschuwingen; `block.json` is geldig.
- [ ] Uitvoer is geëscaped, invoer is gesaniteerd, bevoegdheden en nonces zijn gecontroleerd, standaardwaarden bestaan.
- [ ] De markup komt overeen met `docs/expected-markup/`, of de afwijking staat met reden in `docs/markup-parity.md`.
- [ ] Er staan geen geheimen, geen oude-themacode van de bekende fouten en geen verboden termen in de wijziging (`grep`).
- [ ] `CHANGELOG.md`, README en, indien nodig, het testplan (`docs/testplan-fase-N.md`) zijn bijgewerkt; `docs/not-verified.md` noemt wat niet te controleren was.
- [ ] Bij een release: versie in `style.css` verhoogd, `npm run zip` levert een reproduceerbare zip zonder `node_modules`, `.git`, `reference/`, `tests/`, `tools/` en bronmappen.
- [ ] De rapportage aan de gebruiker is kort en in het Nederlands: wat is gedaan, wat is statisch gecontroleerd, wat moet de gebruiker testen, welke vragen zijn open.
 
## 10. Rapporteren
 
- Begin met het resultaat in één of twee zinnen. Noem daarna wat de gebruiker moet testen en welk bestand daarvoor bedoeld is.
- Wees concreet over onzekerheid: "gelezen, niet uitgevoerd" is een eerlijk antwoord; "werkt" zonder bewijs niet.
- Meld direct (niet pas aan het einde) als iets uit de opdracht niet haalbaar blijkt of een keuze de uitkomst verandert.
 