# Voorstel fase 6: overstappen van scoutingnl 2020 (functioneel ontwerp)

Status: **voorstel goedgekeurd op 22-12-2026, bijgewerkt dezelfde dag (migratie als aparte plugin, V10), nog niet gebouwd** (besluiten in sectie 9). Datum: 22-12-2026. Bronnen: `docs/inventory.md`, de ACF-veldgroepen in het oude thema (`acf-json/`, alleen gelezen) en de code van Samen Slim Scouting 2.0.26.

## 1. Doel en situatie

Een site draait op het oude thema **scoutingnl 2020** (1.7.x), met ACF Pro, Timber, Plugin Update Checker en vaak de plugin *Scouting groepen Events calendar Widget*. De beheerder installeert en activeert **Samen Slim Scouting**. Omdat het oude thema op de site staat, installeert en activeert het thema daarbij de plugin **Samen Slim Scouting – Overstap** (zie sectie 2a). Daarna doorloopt de beheerder de wizard van die plugin. Die zet de gegevens en instellingen van het oude thema om, zodat de site er weer uitziet en werkt zoals voor de overstap.

Als laatste, facultatieve stap stelt de wizard voor om de plugins te verwijderen die het nieuwe thema niet meer nodig heeft. Dat gebeurt alleen na een gecontroleerde check en met uitdrukkelijke toestemming per plugin.

### Wijziging van de uitgangspunten

Dit gaat in tegen twee vastgelegde punten:

- AGENTS.md sectie 1: "Het is **niet** compatibel met bestaande inhoud van het oude thema en migreert die niet."
- De README zegt: "Een migratiescript valt buiten dit thema."

Bij akkoord op dit voorstel pas ik beide aan (zie vraag V1). AGENTS.md laat dat toe als de gebruiker het in het gesprek beslist.

## 2. Waar de wizard staat

De wizard zit in een **aparte plugin**, niet in het thema: **Samen Slim Scouting – Overstap** (map en tekstdomein `samen-slim-scouting-migration`, voorvoegsel `sss_migration_`, bron in `plugins/samen-slim-scouting-migration/` in deze repository). Zo blijft het thema vrij van code die je maar één keer nodig hebt, en kan de plugin na de overstap weg. Bij het verwijderen ruimt de plugin zijn back-uptabel en zijn opties op (`uninstall.php`).

1. **Melding na het installeren.** De plugin toont een melding die je kunt wegklikken: "Deze site gebruikte het thema scoutingnl 2020. Zet de instellingen en inhoud over naar Samen Slim Scouting." De melding heeft een knop *Overstappen starten*. Beheerders met `manage_options` zien hem; andere gebruikers niet.
2. **Menu-item *Weergave → Overstappen*.** Dit staat naast *Site-instellingen*. Het blijft er zolang de plugin actief is; na afloop toont de pagina het verslag.
3. **Vereist het thema.** Is Samen Slim Scouting niet het actieve thema, dan toont de plugin alleen een melding en voert hij geen stappen uit. Het thema werkt zonder de plugin.
4. **Verwijderen.** Het laatste scherm (Afronden) legt uit dat de plugin weg kan, en verwijst naar *Plugins*. De plugin verwijdert zichzelf niet, omdat een plugin die zichzelf tijdens een aanvraag verwijdert halverwege kan vastlopen.

## 2a. Automatisch mee-installeren met het thema

**Wanneer:** het thema controleert bij het activeren (`after_switch_theme`), en voor de zekerheid één keer bij het volgende bezoek aan het beheer, of het oude thema op de site staat. Daarvoor zoekt het in `wp_get_themes()` naar een thema met de naam "scoutingnl 2020", actief of niet. Wie net van scoutingnl 2020 overstapt, heeft het oude thema dus altijd nog op de site staan.

- **Oude thema aanwezig, plugin nog niet:** het thema installeert de plugin uit de meegeleverde zip en activeert hem. Daarna verschijnt de melding "De plugin Samen Slim Scouting – Overstap is geïnstalleerd, omdat deze site scoutingnl 2020 gebruikte." De plugin toont daarna zijn eigen melding met *Overstappen starten*.
- **Oude thema niet aanwezig:** het thema installeert niets en toont niets.
- **Al eerder geïnstalleerd:** het thema onthoudt dat (optie `sss_migration_plugin_installed`) en installeert de plugin daarna nooit opnieuw, ook niet als je hem hebt verwijderd en het oude thema nog op de site staat. Opnieuw installeren kan met de losse zip van de plugin (sectie 2b).

**Hoe:**
- De zip zit in het thema als `bundled/samen-slim-scouting-migration.zip`. Die zip wordt bij de build uit `plugins/samen-slim-scouting-migration/` gemaakt en staat niet in git (AGENTS.md: geen binaire bijlagen). Het is een gewone zip, geen uitvoerbare PHP in de themamap.
- Installeren gaat met de installer van WordPress zelf (`Plugin_Upgrader`), net als bij een plugin uit de pluginbibliotheek. Het thema kopieert de zip eerst naar een tijdelijk bestand, omdat de installer de zip na het uitpakken verwijdert.
- Activeren gaat met `activate_plugin()`.
- Er zijn geen externe aanroepen: de zip komt uit het thema zelf.

**Alleen als het veilig kan.** Anders installeert het thema niets en toont het een melding met wat de beheerder kan doen:

| Situatie | Wat het thema doet |
|---|---|
| De gebruiker mist `install_plugins` of `activate_plugins` | niets; een beheerder met die rechten ziet de melding bij zijn volgende bezoek |
| `DISALLOW_FILE_MODS` staat aan | niet installeren; de melding verwijst naar de losse zip en de README |
| De server vraagt FTP-gegevens om bestanden te schrijven | niet automatisch; de melding heeft een knop *Overstap-plugin installeren*, die het gewone WordPress-scherm voor FTP-gegevens toont en daarna installeert |
| Multisite | niet automatisch; de melding verwijst de netwerkbeheerder naar de losse zip |
| Een map `samen-slim-scouting-migration` bestaat al in `wp-content/plugins` | niet overschrijven; alleen activeren als hij niet actief is |
| De installatie mislukt | de foutmelding van WordPress in de melding; het thema werkt gewoon door |

**Versie:** het thema installeert alleen; het werkt de plugin niet bij. Levert een nieuwe themaversie een nieuwere plugin mee terwijl er al een oudere actief is, dan meldt de plugin zelf dat er een nieuwere versie in het thema zit, met een knop om die te installeren.

## 2b. Losse zip

Bij een release komt de plugin ook als los bestand `samen-slim-scouting-migration.zip` (naast `samen-slim-scouting.zip`). Die is voor wie de plugin met de hand wil installeren: na het verwijderen, op multisite, met `DISALLOW_FILE_MODS`, of als het oude thema al van de site is gehaald terwijl de gegevens er nog zijn. In dat laatste geval installeert het thema de plugin bewust niet (besluit V10).

De wizard is één beheerpagina met stappen onder elkaar: een stappenbalk bovenaan en per stap een kaart. Elke stap heeft twee knoppen:

- **Voorbeeld** telt wat er zou veranderen en wijzigt niets.
- **Uitvoeren** voert de stap uit.

Een stap die al is uitgevoerd krijgt een vinkje en kan opnieuw worden uitgevoerd. Hij slaat dan over wat al is omgezet. Stappen lopen in pakketjes van 20 berichten tegelijk via `admin-ajax` met een nonce. Zo loopt een grote site niet vast op een time-out. Een voortgangsbalk laat zien hoe ver de stap is.

## 3. De stappen

De volgorde volgt de afhankelijkheden:

- instellingen vóór inhoud, omdat blokken naar afbeeldingen en pagina's verwijzen;
- kalenderitems vóór blokken, omdat het nieuwsblok en de kalender naar berichten verwijzen;
- plugins als laatste, omdat de gegevens van ACF tot dan toe nog nodig zijn.

### Stap 0: Controle en voorbereiding (alleen lezen)

De wizard zoekt naar:

- het oude thema in `wp_get_themes()` (themanaam "scoutingnl 2020"), en de vorige stylesheet uit de optie `theme_switched`;
- `theme_mods_<oude-map>`;
- de ACF-opties `options_*` uit "Site Settings";
- postmeta `banner_*` en `slider_*`;
- berichten van het type `kalenderitems`;
- blokken `acf/*` in de inhoud;
- de widgets `acf_posts_widget` en `acf_gallery_widget`;
- Extra CSS van het oude thema;
- de actieve plugins.

Je ziet een overzicht met aantallen, bijvoorbeeld "34 pagina's met een banner, 12 kalenderitems, 9 blokken in 6 pagina's, 2 widgets", en per stap of er iets te doen is.

De wizard maakt zelf een back-up van alles wat hij gaat wijzigen (zie sectie 4). Daarnaast raadt hij een volledige back-up van de site aan, met een vinkje "Ik heb ook een eigen back-up van de site gemaakt". Dat vinkje is aangeraden, niet verplicht.

De wizard waarschuwt bij multisite: alleen de huidige site wordt omgezet, en netwerkbreed geactiveerde plugins blijven buiten stap 9. Hij waarschuwt ook als het nieuwe thema niet actief is.

### Stap 1: Site-instellingen

De ACF-opties gaan naar `sss_settings`.

| Oud (`options_…`) | Nieuw (`sss_settings`) | Omzetting |
|---|---|---|
| `logo`, `standaard_banner_beeld` | `logo`, `defaultBannerImage` | bijlage-ID; ontbreekt de bijlage, dan 0 |
| `achtergrond_logo_tonen` | `showLogoBackground` | 0/1 |
| `social_media_bronnen_kop` | `socialHeading` | tekst |
| `social_media_bronnen` (aantal) + `_N_naam/ico/url` | `socialLinks[]` (`name`, `icon`, `url`) | Font Awesome 4/5-klassen naar FA5 Free (`fa fa-facebook` wordt `fab fa-facebook-f`); onbekende klassen blijven en komen in het verslag |
| `copyright` | `copyright` | tekst |
| `menu_type` | `menuType` | `menu-top`/`menu-side`; `normaal` of leeg wordt `menu-side` (V5) |
| `toon_zoekico`, `zoekpagina` | `showSearchIcon`, `searchPage` | een paginalink (ID of URL) wordt een pagina-ID |
| `notificatie_tekst`, `notificatie_link` | `notificationText`, `notificationLink` | idem |
| `toon_mailico`, `mailadres`, `toon_belico`, `telefoonnummer` | `showMailIcon`, `mailAddress`, `showPhoneIcon`, `phoneNumber` | |
| `hoofdkleur`, `steunkleur` | `primaryColor`, `supportColor` | onbekend wordt de standaard |
| `pagina_niet_gevonden` | `notFoundPage` | **niet** overgenomen (V6): de instelling werkte in het oude thema niet, dus blijft 0 en toont de 404 de standaardtekst |

Alles loopt door de bestaande saniteerfunctie van `sss_settings`. Er bestaat al een `sss_settings` met eigen waarden? Dan vraagt de stap "Bestaande instellingen overschrijven?". Standaard is dat nee: alleen lege velden worden gevuld.

### Stap 2: Menu's, achtergrond en Extra CSS

- **Menulocaties:** uit `theme_mods_<oud>['nav_menu_locations']`: `hoofdmenu` → `main-menu` en `footermenu` → `footer-menu`. Is `hoofdmenu` leeg, dan gebruikt de stap het menu met de slug `va` of `va-footer`; zo vroeg het oude thema ze op. De menu's zelf veranderen niet.
- **Aangepaste achtergrond:** `background_*` uit de theme mods van het oude thema.
- **Extra CSS:** WordPress bewaart die per thema. De stap toont de CSS van het oude thema. Na een klik op *Overnemen* wordt die CSS achter de eventuele CSS van het nieuwe thema gezet, met een commentaarregel ervoor. Oude klassennamen (`gb-callout` enzovoort) worden **niet** automatisch vervangen. Het verslag noemt de regels die zulke klassen gebruiken, met de nieuwe naam uit `docs/class-mapping.md`.

### Stap 3: Paginatemplates

`_wp_page_template` wordt omgezet:

| Oud | Nieuw |
|---|---|
| `home.php` | `page-templates/homepage.php` |
| `page-sidebar.php` | `page-templates/page-sidebar.php` |
| `page-search.php` | `page-templates/page-search.php` |

Zonder deze stap vallen die pagina's terug op de gewone paginatemplate, en verdwijnen de slider, de sidebar en het zoekformulier.

### Stap 4: Banner en slider per pagina

De ACF-groepen in postmeta worden omgezet:

- **Banner:** `banner_banner_tonen`, `banner_achtergrondbeeld`, `banner_kop` en `banner_type` (`hoog`/`laag`) gaan naar `sss_banner` (`show`, `imageId`, `heading`, `type` = `high`/`low`). Dat geldt voor pagina's en berichten.
- **Slider:** `slider_slider_tonen`, `slider_type`, `slider_slides` met `_N_achtergrondbeeld` en `_N_kop`, en `slider_video_kop` gaan naar `sss_slider`. Dat geldt alleen voor pagina's met de homepagina-template.

Een pagina die al een `sss_banner` of `sss_slider` heeft, slaat de stap over, tenzij je *overschrijven* kiest. De oude meta blijft staan (zie 5).

### Stap 5: Kalenderitems

- Het posttype gaat van `kalenderitems` naar `sss_event`, met `$wpdb->update` en een voorbereide query. De categorieën, tags, de uitgelichte afbeelding en de volgorde blijven hetzelfde.
- De meta `datum` (`Ymd`) wordt `sss_event_date`. Een ongeldige datum wordt niet omgezet en komt in het verslag.
- De URL's blijven gelijk, omdat de slug in beide thema's `kalenderitems` is. Daarna worden de permalinks opnieuw opgebouwd (`flush_rewrite_rules`).
- Gevolg: de oude kalenderwidget-plugin vindt daarna geen items meer, want die zoekt op `kalenderitems`. Zie stap 7 en V3.

### Stap 6: Blokken in de inhoud

De stap doorzoekt `post_content` van pagina's, berichten, kalenderitems en herbruikbare blokken (`wp_block`). Elk `acf/*`-blok wordt het blok `sss/*`. Gewone blokken en klassieke inhoud blijven ongewijzigd.

| Oud blok | Nieuw blok | Omzetting |
|---|---|---|
| `acf/featured-block` | `sss/featured-items` met per rij een `sss/featured-item` | `kop` → `title`; per rij `kop`, `beeld` → `imageId`, `knop` → `button`; `tekst` (HTML) → alinea's en lijsten binnenin |
| `acf/news-block` | `sss/news-items` | `titel` (term) → `categoryId`; `news_items` → `postIds` |
| `acf/callout-block` | `sss/callout` | `eigen_beeld` = `ja` → `useCustomImage`; `beeld` → `imageId`; `beeldenlijst` `bijl.png` → `axe`, `boei.png` → `buoy`, `gps.png` → `gps`, `haken.png` → `carabiners`, `hout.png` → `wood`, `kompas.png` → `compass`, `lamp.png` → `lamp`, `touw.png` → `rope`, `zaklamp.png` → `flashlight`, `zakmes.png` → `pocket-knife`; `titel`; `tekst` → alinea's en lijsten; `knop` → `button` |
| `acf/two-columns-block` | `sss/two-columns` | links: `beeld`, `kop`, `tekst` (platte tekst), `knop`; rechts: `kop`, `tekst` (HTML) → alinea's, kopjes en lijsten, `knop` |
| `acf/gmap-block` | `sss/map` | `google_map.address`, `lat`, `lng`, `zoom` (standaard 14) |
| `acf/calendar-block` | verwijderd (V4) | gaf in het oude thema niets weer; het verslag noemt de pagina |

Een knop (`tekst`, link-`url`, `kleur` `blauw`/`groen`/`zwart`) wordt `{ text, url, color: blue|green|black }`. Het `target` van de link wordt niet overgenomen, want het oude thema gebruikte het ook niet. Zo blijft het gedrag gelijk.

**Hoe:**
- De stap leest de blokdata met `parse_blocks()`, en de velden op veldsleutel uit de bekende ACF-groepen (die zijn vast). Ontbreekt de sleutel, dan op veldnaam.
- Het nieuwe blok wordt geschreven met `serialize_block()`.
- HTML uit een wysiwyg-veld wordt met `DOMDocument` gesplitst in `core/paragraph`, `core/list` met `core/list-item` en (alleen bij twee kolommen) `core/heading`. Andere elementen, zoals een tabel of een losse afbeelding, worden een alinea met dezelfde HTML. Het verslag meldt dat voor controle in de editor.
- Vóór het opslaan gaat de oude inhoud in de back-up van de wizard (sectie 4). Opslaan gaat met `wp_update_post()`, zodat pagina's en berichten ook een gewone revisie krijgen. Kalenderitems en herbruikbare blokken hebben geen revisies; daar is de back-up van de wizard de weg terug.

Een blok dat niet om te zetten is (onbekende data of een kapotte JSON) blijft ongewijzigd staan en komt in het verslag met een link naar de pagina.

**Alternatief:** de omzetting in de browser doen met de HTML-naar-blokken-omzetter van de editor (`wp.blocks.rawHandler`). Die is nauwkeuriger bij afwijkende HTML, maar dan moet de wizard alle editorscripts laden en is hij trager. Ik kies de PHP-route, omdat die eenvoudiger is en in pakketjes kan lopen.

### Stap 7: Widgets

- De widgetgebieden hebben in beide thema's dezelfde ID's (`sidebar-widgetarea`, `footer-widgetarea`). WordPress houdt de toewijzing bij het wisselen meestal vast. De stap controleert dat en zet zo nodig de toewijzing uit `theme_mods_<oud>` terug.
- `acf_posts_widget-N` wordt `sss_links`:
  - `title` blijft hetzelfde;
  - de subtitel komt uit de optie `widget_acf_posts_widget-N_subtitel`;
  - de lijst komt uit `widget_acf_posts_widget-N_posts` en gaat naar `items`.
- `acf_gallery_widget-N` wordt `sss_gallery`: `title`, de subtitel, en de galerij (bijlage-ID's) gaan naar `images`.
- De widget wordt op dezelfde plek in hetzelfde widgetgebied gezet.
- Een widget van de kalenderwidget-plugin (`scoutingnl_calendar_widget-N`) wordt de widget *Maandkalender* van dit thema (`sss_month_calendar`, fase 5.4), op dezelfde plek. De titel wordt leeg, want de plugin toonde zijn titel nooit; zo blijft het uiterlijk gelijk (V3).

### Stap 8: Overige onderdelen (alleen als ze voorkomen)

- **Gravity Forms:** als de plugin actief is, gaan de CSS-klassen `scoutingnl-gf-*` in de formuliervelden naar `sss-gf-*`, via de API van Gravity Forms.
- **Oude klassen in klassieke inhoud** (bijvoorbeeld handgeschreven callouts in `div.nkh-page`): de stap laat alleen zien op welke pagina's ze staan; er wordt niets vervangen (V7).

### Stap 9: Plugins opruimen (facultatief)

Dit is de laatste stap. Hij is pas beschikbaar als stap 1 tot en met 7 klaar zijn, of bewust zijn overgeslagen. Hij vraagt per plugin toestemming. Niets is vooraf aangevinkt.

| Plugin | Advies | Voorwaarde in de controle |
|---|---|---|
| Advanced Custom Fields (Pro) | verwijderen | Er staan geen `acf/*`-blokken meer in de inhoud; er zijn geen eigen ACF-veldgroepen (`acf-field-group`) buiten de groepen van het oude thema; er is geen actieve plugin die ACF vereist |
| Timber (`timber-library`) | verwijderen | Er is geen ander actief thema of andere actieve plugin die Timber vereist |
| Plugin Update Checker | verwijderen | geen |
| Scouting groepen Events calendar Widget | verwijderen na stap 5 | De widget is niet meer in gebruik of wordt bewust vervangen (V3) |
| Yoast SEO | **behouden** (getoond, niet aangeraden) | Het thema heeft hem niet meer nodig voor het kruimelpad, maar Yoast beheert de SEO-titels, beschrijvingen en de sitemap. Bij verwijderen gaat dat verloren |
| Contact Form 7, Gravity Forms, andere plugins | niet getoond | Die hebben een eigen functie |

**Controle per plugin:**
- De plugin moet bestaan en mag niet netwerkbreed actief zijn.
- Geen andere plugin mag hem vereisen. Dat volgt uit de kop "Requires Plugins" in WordPress (`WP_Plugin_Dependencies`).
- De gebruiker moet `activate_plugins` en `delete_plugins` hebben.

**Uitvoeren:**
Het verwijderen gaat in twee stappen, zodat de herstelfunctie zo lang mogelijk werkt:

1. **Deactiveren** met `deactivate_plugins()`. Dit is terug te draaien: bij herstel worden de plugins weer geactiveerd.
2. **Definitief verwijderen** met `delete_plugins()`, via het bestandssysteem van WordPress. Daarvoor is een aparte bevestiging nodig: "Na verwijderen kan de wizard deze plugins niet terugzetten; je moet ze dan zelf opnieuw installeren (ACF Pro met je eigen licentie)." De wizard raadt aan dit pas te doen als je de site een tijdje hebt gecontroleerd. Vraagt de server FTP-gegevens om bestanden te verwijderen, dan blijft het bij deactiveren. De wizard verwijst dan naar *Plugins* om ze daar te verwijderen.

De wizard bewaart geen kopie van de pluginbestanden. Een zip van ACF Pro op de server zou buiten het beheer bereikbaar kunnen zijn, en de licentie staat verspreiden niet toe. De gegevens van de plugins in de database blijven staan.

### Afronden

Het verslag toont per stap het aantal omgezette items, de overgeslagen items met de reden, en de waarschuwingen, met links naar de pagina's om te controleren. Het verslag is als tekst te kopiëren voor een supportvraag. Het bevat geen persoonsgegevens: alleen ID's, titels en aantallen.

## 4. Gedrag dat voor alle stappen geldt

- **Bevoegdheid:** `manage_options` voor de wizard; stap 9 ook `activate_plugins` en `delete_plugins`. Elke AJAX-aanroep heeft een nonce.
- **Herhaalbaar:** elke stap kan opnieuw. Wat al is omgezet, wordt overgeslagen.
- **Back-up en herstel:** zie hieronder.

### Back-up door de wizard

**Wat:** vóór elke wijziging bewaart de wizard de oude waarde van precies wat hij gaat veranderen. Dat zijn:

- de opties `sss_settings`, `sidebars_widgets` en `widget_*`;
- de theme mods van Samen Slim Scouting (menulocaties, achtergrond);
- de Extra CSS van het nieuwe thema;
- per bericht `post_content`, `post_type` en de postmeta `_wp_page_template`, `sss_banner`, `sss_slider` en `sss_event_date`;
- de formulieren van Gravity Forms;
- de lijst van actieve plugins.

Bestond iets nog niet, dan noteert de back-up dat ook, zodat herstel het weer verwijdert.

**Waar:** in een eigen databasetabel `{prefix}sss_migration_backup`. Die wordt aangemaakt bij de eerste uitvoering, met de kolommen run, stap, soort, object-ID, sleutel, oude waarde (JSON) en tijdstip. Alle queries gaan via `$wpdb->prepare`. De back-up staat niet als bestand op de server, omdat een bestand in `uploads` voor iedereen bereikbaar kan zijn. Daarin staat ook inhoud van concepten en privépagina's.

**Downloaden:** de knop *Back-up downloaden* geeft hetzelfde als een JSON-bestand. Dat bestand wordt direct naar de browser gestuurd, met een nonce en alleen voor beheerders, en niet op de server opgeslagen. Met *Back-up terugzetten uit bestand* lees je het weer in, bijvoorbeeld als de tabel weg is. Het bestand wordt dan eerst gecontroleerd: het formaat, de site-URL en de versie van de wizard moeten kloppen, anders weigert de wizard.

**Herstellen:**

- **Per stap:** *Deze stap terugzetten*.
- **Alles:** *Alles terugzetten*, in omgekeerde volgorde (stap 9 tot en met 1).

Herstel schrijft de bewaarde waarden exact terug:

- inhoud en posttype met `$wpdb->update`, gevolgd door `clean_post_cache()`, zodat filters de inhoud niet wijzigen;
- opties en meta met de gewone WordPress-functies;
- daarna worden de permalinks opnieuw opgebouwd.

Plugins die de wizard heeft gedeactiveerd, worden weer geactiveerd. Definitief verwijderde plugins kan herstel niet terugzetten; het verslag noemt ze.

**Na de overstap gewijzigd:** is een bericht na de overstap bewerkt (`post_modified` is later dan de back-up), dan toont herstel eerst een lijst: "Deze pagina's zijn na de overstap gewijzigd. Terugzetten overschrijft die wijzigingen." Per pagina kies je overslaan of overschrijven; standaard is overslaan. Nieuwe pagina's die na de overstap zijn gemaakt, blijven altijd staan.

**Na herstel:** de wizard toont een link *Activeer scoutingnl 2020*, als dat thema nog is geïnstalleerd en ACF Pro en Timber nog actief zijn. Zo ben je terug bij de situatie van vóór de overstap.

**Bewaren en opruimen:** de back-up blijft staan tot je op *Back-up verwijderen* klikt. Bij *Afronden* stelt de wizard dat voor, met een waarschuwing dat herstel daarna niet meer kan. Verwijder je de plugin via *Plugins*, dan verwijdert `uninstall.php` de tabel en de opties van de plugin. Vóór het verwijderen waarschuwt de wizard dat herstel daarna niet meer kan, en biedt hij aan de back-up eerst als bestand te downloaden. Met dat bestand kan herstel later nog, na het opnieuw installeren van de losse zip.

**Grenzen:** dit is geen volledige back-up van de site. Wijzigingen door andere plugins, bestanden, media en de database buiten wat de wizard aanraakt, vallen erbuiten. Daarom blijft een eigen volledige back-up aangeraden (zie V8).
- **Standaardwaarden en terugval:** onbekende of kapotte waarden vallen terug op de standaard van het thema (`green-main`, `blue-support`, `menu-top`) en komen in het verslag. Er is nooit een fatale fout.
- **Laden:** de plugin laadt alleen in het beheer code; de voorkant van de site laadt er niets van. Het thema zelf bevat alleen de kleine installer van sectie 2a (`inc/migration-installer.php`), die buiten het beheer niets doet.
- **Teksten:** in het Nederlands en vertaalbaar; de code in het Engels.
- **Geen externe aanroepen.**

## 5. Wat niet in deze fase zit

- **Oude gegevens wissen** (`options_*`, `banner_*`, `slider_*`, `datum`, widgetopties van ACF). Die blijven staan. Daardoor kun je terug naar het oude thema, al werken omgezette blokken en kalenderitems daar dan niet meer. Een opruimstap kan later, als je dat wilt.
- **Een volledige databasedump** door de wizard (zie V8).
- Een WP-CLI-commando, multisite in één keer, en het omzetten van plugins of instellingen van Yoast, Contact Form 7 of MetaSlider.

## 6. Risico's en wat niet te verifiëren is

- **Echte opslag van ACF.** De sleutels hierboven (`banner_banner_tonen`, `slider_slides_0_kop`, `widget_acf_posts_widget-2_subtitel`, de velden van een gekloonde knop) volgen uit de veldgroepen en de manier waarop ACF gewoonlijk opslaat. Ze zijn niet gecontroleerd op een echte database. Daarom leest de omzetting waar mogelijk op veldsleutel. Bevestiging is nodig op een echte site met het oude thema (zie V2).
- **HTML uit wysiwyg-velden** kan afwijken van wat de nieuwe blokken toelaten. Zie stap 6: dat komt in het verslag, en de inhoud gaat niet verloren.
- **Verwijderen van plugins** hangt af van de bestandsrechten op de server, en is niet terug te draaien door de wizard.
- **Grootte van de back-up:** de inhoud van elke omgezette pagina staat er één keer in. Bij duizenden pagina's wordt de tabel tientallen MB. Bij een grote back-up toont de wizard de omvang.
- **Herstel na latere wijzigingen:** de controle op `post_modified` vangt bewerkingen in de editor. Een plugin die meta wijzigt zonder `post_modified` bij te werken, valt daarbuiten.
- **Automatisch installeren** is niet getest op hosts met afwijkende bestandsrechten. Daarom installeert het thema alleen als WordPress zonder FTP-gegevens kan schrijven, en anders na een klik (sectie 2a).
- **Het oude thema al verwijderd:** dan installeert het thema de plugin niet, ook al staan de oude gegevens er nog. De beheerder moet dan de losse zip gebruiken. Dat is bewust zo (V10); de README legt het uit.
- **Een groot aantal pagina's:** de pakketjes beperken de looptijd per aanroep, maar de totale duur is niet getest.

## 7. Bouwen in deelfasen

Elke deelfase levert een zip, een testplan en een testronde op.

| Fase | Inhoud |
|---|---|
| 6.1 | Plugin-skelet met `uninstall.php`, build van de plugin-zip en de losse zip, de installer in het thema (sectie 2a), melding, menu-item, stap 0, **back-up en herstel** (tabel, download, terugzetten per stap en alles), stap 1 tot en met 3, verslag |
| 6.2 | Stap 4 en 5 (banner, slider, kalenderitems) |
| 6.3 | Stap 6 (blokken) |
| 6.4 | Stap 7 en 8 (widgets, Gravity Forms, oude klassen) |
| 6.5 | Stap 9 (plugins), README van thema en plugin, `releasing.md` (twee release-bestanden), documentatie |

## 8. Vragen

- **V1: Uitgangspunten aanpassen.** Mag ik AGENTS.md sectie 1 ("migreert die niet") en de README aanpassen?
  - Ook nodig: een uitzondering op de verbodenlijst voor `inc/migration/`. De oude widgets heten `acf_posts_widget` en `acf_gallery_widget`, en de pluginlijst noemt ACF en Timber bij naam. Zonder die uitzondering faalt de controle op verboden termen.
  - **Voorstel:** ja, met een uitzondering die alleen geldt voor `inc/migration/`. Daar mogen deze namen als gegevens staan, niet als functieaanroep (geen `get_field`).
- **V2: Testomgeving.** Ik mag op test.scouting-collect.nl niet van thema wisselen, en daar staat het oude thema niet met gegevens. Om de wizard echt te testen is een site nodig met het oude thema, ACF Pro en Timber, en voorbeeldinhoud.
  - **A:** jij zet een kopie van een echte site, bijvoorbeeld www.scouting-collect.nl, op een tweede testadres. Ik mag daar het oude thema activeren, testinhoud maken en de wizard draaien.
  - **B:** jij geeft toestemming om op test.scouting-collect.nl tijdelijk het oude thema te activeren en daar oude testinhoud te maken.
  - **C:** alleen statisch bouwen; jij test zelf.
  - **Voorstel:** A.
- **V3: Kalenderwidget-plugin.** Na stap 5 werkt die plugin niet meer.
  - **A:** de widget vervangen door een blokwidget met het blok *Activiteitenkalender* (lijst van komende activiteiten). Dat ziet er anders uit dan de maandkalender.
  - **B:** alleen melden; de beheerder kiest zelf.
  - **C:** in dit thema een maandkalenderwidget bouwen met dezelfde markup als de plugin. Dat is een nieuwe functie en meer werk.
  - **Voorstel:** B in fase 6, en C als je de maandkalender terug wilt.
- **V4: Het kalenderblok `acf/calendar-block`** gaf in het oude thema niets weer.
  - **A:** verwijderen, zodat het uiterlijk gelijk blijft.
  - **B:** omzetten naar `sss/calendar`, zodat er een lijst verschijnt die er eerst niet was.
  - **Voorstel:** A, met een melding in het verslag.
- **V5: Menutype `normaal`** (de standaard in het oude thema). Dat gaf de markup van `menu-side` zonder klasse.
  - **A:** `menu-side`, het dichtst bij wat de site toonde.
  - **B:** `menu-top`, de terugval van het nieuwe thema.
  - **Voorstel:** A. Dat wil ik nog vergelijken op een echte site.
- **V6: Pagina niet gevonden.** Deze instelling werkte in het oude thema niet; de 404 toonde een willekeurige pagina.
  - **A:** de gekozen pagina toch overnemen, zoals bedoeld.
  - **B:** leeg laten, zodat de standaardtekst van het nieuwe thema verschijnt.
  - **Voorstel:** A.
- **V7: Oude klassen in klassieke inhoud en Extra CSS.**
  - **A:** alleen melden.
  - **B:** na een voorbeeld en een bevestiging de bekende klassen uit `docs/class-mapping.md` vervangen.
  - **Voorstel:** A in fase 6; B later als blijkt dat het vaak voorkomt.
- **V8: Soort back-up.**
  - **A:** de wizard bewaart alleen wat hij zelf wijzigt (sectie 4) en kan dat precies terugzetten. Wat je na de overstap toevoegt, blijft staan.
  - **B:** daarnaast een volledige SQL-export van de database als download. Dat kost veel geheugen en tijd op grote sites, en terugzetten moet dan met een databasetool zoals phpMyAdmin, omdat terugzetten via PHP zelf te riskant is.
  - **Voorstel:** A, met de aanraad om zelf ook een volledige back-up te maken (via de hostingpartij of een back-up-plugin).
- **V9: Plugins verwijderen.**
  - **A:** in twee stappen: eerst deactiveren (terug te draaien) en later, na een aparte bevestiging, definitief verwijderen.
  - **B:** in één keer verwijderen.
  - **Voorstel:** A.

## 9. Besluiten (22-12-2026)

| Vraag | Besluit |
|---|---|
| V1 | AGENTS.md en README mogen worden aangepast. AGENTS.md is bijgewerkt (sectie 1, verbodenlijst met uitzondering, sinds V10 voor de map van de plugin in plaats van `inc/migration/`, aanvulling testsite). De README volgt in fase 6.5, als de wizard bestaat. |
| V2 | A: de gebruiker zet een kopie van www.scouting-collect.nl op test.scouting-collect.nl. |
| V3 | C: eerst fase 5.4, een maandkalenderwidget in dit thema. Stap 7 zet de pluginwidget daarin om. |
| V4 | A: het lege kalenderblok wordt verwijderd. |
| V5 | A: `normaal` wordt `menu-side`. |
| V6 | B: *Pagina niet gevonden* wordt niet overgenomen. |
| V7 | A: oude klassen alleen melden. |
| V8, V9 | Nog niet beantwoord; het voorstel (A) geldt tot de gebruiker anders beslist. |
| V10 | De migratie wordt een **aparte plugin** die na de overstap weg kan. Het thema installeert en activeert hem automatisch, maar alleen als het oude thema scoutingnl 2020 op de site staat; anders niet (sectie 2a). AGENTS.md is daarop aangepast. |
