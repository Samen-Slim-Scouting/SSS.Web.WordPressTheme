# Niet geverifieerd

Wat zonder draaiende WordPress (of zonder toegang tot de beheeromgeving van vrijheid.scouting.nl) niet vast te stellen was. Per fase aangevuld.

## Fase 0 (verkenning)

- **Menukeuze in het oude thema:** de Timber-context vraagt de menu's `va` en `va-footer` op, terwijl de locaties `hoofdmenu` en `footermenu` heten. Waarom live toch het hoofdmenu verschijnt (een menu met slug `va` of een terugvaloptie van Timber), heb ik alleen uit de code afgeleid, niet gezien.
- **Instellingen van de live site:** de waarden in de Site Settings (bijv. of `toon_belico` aan staat, of het logo een achtergrond heeft) zijn alleen afgeleid uit de HTML.
- **Paginering in Timber:** de klassen van `span.dots` en het gedrag aan het eind van de reeks komen uit kennis van Timber 1.x, niet uit een live voorbeeld (live archieven hebben minder dan 30 items; alleen de zoekpagina toont paginering zonder "vorige").
- **Echt calloutblok, nieuwsblok, kaart, videoslider, `menu-side`, widgets, kalenderarchief:** komen live niet voor. De verwachte markup is uit de Twig- en PHP-code afgeleid, niet gezien.
- **Kalenderwidget:** alleen de code gelezen; het uiterlijk is afgeleid uit de CSS van de plugin en het thema.
- **Visueel effect van de geneste omwikkeling** op tablet en mobiel (cumulatieve padding): afgeleid uit de CSS (Bootstrap 4.2.1 `.container` + `.container.no-padding` bij ≤ 1024 px), niet gemeten.
- **Licentie van UrbanJungle:** volgens de gebruiker heeft Scouting Nederland een licentie (V9). Het licentiebestand en de voorwaarden voor herverspreiding in een publieke repo heb ik niet gezien.
- **WordPress 7-wijzigingen:** in fase 1 nagelezen in de WordPress 7.0 Field Guide en de notitie over de iframe-editor (make.wordpress.org). Gevolgen voor fase 3: blokken met `apiVersion` 3 (dan draait de editor in een iframe, dus editorstijlen via `add_editor_style` en geen code die de globale `document` gebruikt), en `"role": "content"` op de inhoudsattributen vanwege de bredere contentOnly-modus. Fase 1 heeft nog geen blokken.

## Fase 1 (skelet en statische pagina's)

Statisch gecontroleerd: `php -l` (PHP 8.0.30), PHPCS met WordPress Coding Standards 3 en PHPCompatibilityWP (`8.0-`), ESLint en Stylelint (`@wordpress/scripts` 38), Sass 2.2 zonder waarschuwingen, `wp-scripts build`, de klassencontrole, de pakketcontrole en de verbodenlijst. **Niet uitgevoerd** (er draait geen WordPress), dus alleen gelezen:

- **Alle templates en de instellingenpagina:** of de pagina's er echt uitzien zoals verwacht, of opslaan per tab werkt en of de mediakiezer opent. De markup is alleen op papier vergeleken (`markup-parity.md`).
- **Omwikkeling van bovenliggende blokken:** of `render_block_data` in WordPress 7.0 voor bovenliggende blokken echt `null` als ouderblok meegeeft (dat is de grond voor "bovenliggend"), ook in widgetgebieden en in herbruikbare blokken.
- **Menuklassen:** of de WordPress-klassen op de menu-items (onder andere `current-menu-item`, `menu-item-has-children`) hetzelfde zijn als live; de volgorde kan verschillen.
- **Paginering:** het aantal nummers rond de huidige pagina, vergeleken met Timber.
- **Quirks mode:** de verschillen tussen `modern` en `compatibel` (zie `quirks-mode-notes.md`) zijn afgeleid, niet gemeten.
- **Kleurcontrast:** berekend uit de kleurwaarden (`contrast.md`), niet in een browser gemeten.
- **SVG-upload:** of WordPress een SVG accepteert hangt ook af van de bestandstypecontrole van de server (`finfo`); niet te testen zonder server.
- **Vertalingen:** er is nog geen `.pot`-bestand (volgt in fase 5); alle teksten staan wel in `__()` met het tekstdomein.
- **Node-versie:** `@wordpress/scripts` 38 vraagt Node 24.15 of hoger; gebouwd is met Node 24.12 (alleen een waarschuwing van npm, de build slaagde).
- **Categoriearchieven met kalenderitems** (fase 4): of de hoofdquery van een categoriearchief ook kalenderitems toont, hangt af van WordPress; controleren als het posttype er is.

## Fase 1.1 (herstelronde)

- **Gecontroleerd met de testsite als bron, niet op de testsite zelf:** de nieuwe CSS is beoordeeld op kopieën (via curl) van `/`, `/contact/` en de 404 van test.scouting-collect.nl, in Edge 159, met de 404-markup met de hand aangepast naar de nieuwe template. Of de geïnstalleerde zip hetzelfde laat zien, moet de test uitwijzen.
- **`:has()`** voor de sitetitel zonder logo werkt in alle huidige browsers; in een browser van vóór 2023 blijft de oude weergave (onderstreept, lager), zonder andere gevolgen.

## Fase 1.2 (herstelronde)

- Gemeten op de testsite met de geïnstalleerde zip: zie `testrapport-fase-1.2-claude.md`. `debug.log` is later bekeken (correctie in fase 3.0): alleen de emoji-melding, hersteld in 2.0.6.

## Fase 2 (banner, slider en kruimelpad)

Gelezen en statisch gecontroleerd, niet uitgevoerd in WordPress:

- Het editorpaneel (`src/js/editor.js`): of het paneel verschijnt, of de keuze van de template "Homepagina" direct wisselt tussen Banner en Slider, en of opslaan van `sss_banner` en `sss_slider` via de REST API slaagt (schema met `additionalProperties: false`).
- Het wisselen van de slides, de lus via de kopie van de eerste slide, de pauze bij hover en focus en de pauzeknop.
- De videoslider: de video-CSS is overgenomen; `#video` staat absoluut binnen `#container-video` (dat krijgt `position: relative`, net als elk element via `html *` in het oude thema). Afspelen, de kop over de video en de pauzeknop zijn niet gezien.
- `prefers-reduced-motion`: geen wisselende slides en een stilstaande video.
- Het kruimelpad bij kalenderitems (posttype-archief) is pas te testen als het posttype voor kalenderitems bestaat (latere fase); de regel staat er al.
- De vertalingen van het editorscript (`wp_set_script_translations`) werken pas met een JSON-vertaalbestand; er is nog geen vertaling, de teksten zijn al Nederlands.
- Na de test op de testsite (zie `testrapport-fase-2-claude.md`) zijn alle punten hierboven gemeten, behalve de knoppen Omhoog, Omlaag en Slide verwijderen in de editor. De vertalingen van het editorscript blijven open.

## Fase 2.1 (herstelronde)

- Gelezen en statisch gecontroleerd, nog niet op de testsite gezien: de kleinere bannerkop, de nieuwe kruimelpadteksten en de ruimte in het editorpaneel.
- Testsite: op verzoek van de gebruiker staat de slider van de oude site (2 slides) blijvend op de homepagina (pagina 24).

## Fase 3.0 (kernblokken)

- Gemeten vóór de installatie van 3.0 (met 2.0.4; de omwikkeling is niet gewijzigd): op de 12 pagina's van scouting-collect.nl, 376 blokken op 1440 en 375 px. Alle verschillen vallen onder A17 (knoppen niet over de volle kolombreedte; geen extra inspringing op mobiel).
- De editorstijl (`editor.css`, linkkleur via `block_editor_settings_all`) is gelezen en gebouwd, nog niet in de editor gezien.

## Fase 3.1 (blok Callout)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van het blok en de categorie, het editorvoorbeeld (iconenkiezer, mediakiezer, titel, tekst, knop), de uitvoer van `render.php`, de skyline-achtergrond per hoofdkleur en de URL van de skyline in `editor.css`.

## Fase 3.1.1 (herstel Callout)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de witte, onderstreepte links in de callout (site en editor), de breedte van het linkveld in de zijbalk (inline stijl op `wp-block-editor`) en de hulptekst bij de knopkleur.

## Fase 3.2 (blok Twee kolommen)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van het blok, het editorvoorbeeld (beeld, koppen, platte tekst links, binnenblokken rechts, twee knoppen), de uitvoer van `render.php`, de kleuren per hoofd- en steunkleur en de indeling op tablet en telefoon.

## Fase 3.2.1 (herstel Twee kolommen)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de `<br />` voor regelafbrekingen in de tekst links en het tekstvak zonder opmaak in de editor.

## Fase 3.3 (blok Featured items)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van beide blokken (het item alleen binnen Featured items), toevoegen, verplaatsen en verwijderen van items, het editorvoorbeeld, de uitvoer van beide `render.php`-bestanden, de kleuren per hoofd- en steunkleur en de indeling op verschillende breedtes.

## Fase 3.3.1 (herstel Featured items in de editor)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de marges van koppen in de blokken van het thema in de editor, de breedte van een item in de editor en het direct invoegen van een item met de **+**.

## Fase 3.3.2 (herstel koppen in de editor)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: marges en regelhoogte van de koppen in de blokken van het thema in de editor.

## Fase 3.4 (blok Nieuws items)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van het blok, de categorie- en berichtkeuze in de zijbalk (zoeken, volgorde, verwijderen), het servervoorbeeld in de editor, de uitvoer van `render.php` (beeld, datum in het Nederlands, 25 woorden, links), het overslaan van niet-gepubliceerde berichten, de kleuren per hoofd- en steunkleur en de indeling op verschillende breedtes.

## Fase 3.4.1 (herstel Nieuws items)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: het grijze beeldvak zonder uitgelichte afbeelding en de titel met "(niet gepubliceerd)" in de zijbalk.

## Fase 3.5 (blok Kaart)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van het blok en het laden van Leaflet alleen op pagina's met een kaart (`viewScript`/`viewStyle`), het uitstellen tot de kaart in beeld komt, de kaart zelf (tegels, speld, bronvermelding, geen muiswielzoom, geen zoomknoppen), meerdere kaarten op één pagina, het zoeken via Nominatim vanuit de editor en de instelling Tegel-URL (opslaan, ongeldige waarde, terugzetten).
- Niet te vergelijken zonder schermafbeelding: het uiterlijk naast de oude Google-kaart (de oude kaart staat op geen van de sites).

## Fase 3.6 (blok Activiteitenkalender)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de registratie van het blok, de instellingen in de zijbalk (kop, aantal), het servervoorbeeld in de editor, de lege toestand en de kleuren per hoofd- en steunkleur.
- Niet te controleren vóór fase 4: de lijst met echte activiteiten (selectie vanaf vandaag in de tijdzone van de site, volgorde, aantal, uitlichten van de eerstvolgende, datumnotatie, links), want het posttype `sss_event` bestaat nog niet.

## Fase 4.1 (kalenderitems)

- Gelezen, gebouwd en statisch gecontroleerd; de datumlogica (perioden, schrikkeljaar, ongeldige datums, opschonen van de datum) is los getest met PHP 8.0 en nagebootste WordPress-functies. Nog niet in WordPress gezien: het posttype in het beheer, het datumpaneel, het opslaan van de datum via REST, de rewrite rules (archief, datumarchieven, feeds, paginering), het automatisch flushen na het bijwerken, het opruimen bij een ander thema, de titels en het kruimelpad, en het blok Activiteitenkalender met echte items.
- Bekende beperking (ook in het oude thema): een kalenderitem waarvan het adres (slug) alleen uit vier cijfers bestaat (bijvoorbeeld "2027") is niet bereikbaar: `/kalenderitems/2027/` is het jaararchief.

## Fase 4.1.1 (herstel datumpaneel)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de nieuwe paneelnaam en het vanzelf openklappen zonder datum (en dat het paneel dicht blijft als het item al een datum heeft en de redacteur het had dichtgeklapt).

## Fase 4.2 (widgets)

- Gelezen, gebouwd en statisch gecontroleerd; nog niet in WordPress gezien: de widgets in het blokgebaseerde widgetscherm (als "verouderde widget"), in de Customizer en in het klassieke widgetscherm; de keuzelijsten en het opslaan van de volgorde; het kiezen en wissen van afbeeldingen met de mediabibliotheek; de uitvoer in de footer en de sidebar.

## Fase 4.2.1 (herstel galerij)

- Gelezen, gebouwd en statisch gecontroleerd (de regel staat in de gebouwde `theme.css`); nog niet in WordPress gezien: de galerij zonder stippen in de footer en het formulier zonder stippen.

## Fase 5.1 (updates via GitHub)

- Gelezen, statisch gecontroleerd en de controlelogica los getest met PHP 8.0 en nagebootste WordPress-functies (geldige release, tag zonder `v`, pre-release, concept, ongeldige tag, asset van een andere server of repository, verkeerde assetnaam, geen assets, HTTP 404, ongeldige JSON).
- Niet gezien in WordPress: de instelling en de hulptekst op de instellingenpagina, de regel in de diagnose, het vullen van de update-transient, de melding onder *Dashboard → Updates*, het downloaden en uitpakken van de zip, het hernoemen van de map door `upgrader_source_selection` en het behoud van de instellingen na een update.
- Niet aangeroepen: `api.github.com`. Er is nog geen repository; het echte antwoord van GitHub is alleen vergeleken met de gedocumenteerde velden (`tag_name`, `draft`, `prerelease`, `html_url`, `assets[].name`, `assets[].browser_download_url`).
- Automatische thema-updates (de knop *Automatische updates inschakelen*) zijn niet getest.

## Fase 5.2 (vertalingen en toegankelijkheid)

- Het vertaalsjabloon is gemaakt met `wp i18n make-pot` uit de bronbestanden (PHP, JS in `src/`, `block.json`, de themakop). Niet geprobeerd: een vertaling (`.po`/`.mo`) maken en laden op een site, en de vertaling van de editorscripts (daarvoor zijn ook JSON-bestanden nodig via `wp i18n make-json`, met verwijzingen naar de gebouwde bestanden).
- De regel voor `.screen-reader-text` en de Gravity Forms-wijzigingen zijn gebouwd en in de CSS gecontroleerd. Op de testsite staat geen Gravity Forms; die wijzigingen zijn niet in een browser gezien.
- Toegankelijkheid is in de code nagelopen (menu en slider met toetsenbord, `aria`, `alt`, labels, `prefers-reduced-motion`), niet met een schermlezer getest.

## Fase 5.3 (afronding)

Alleen documentatie; geen wijziging in de code. De 6 × 6-tabel in `contrast.md` is berekend uit dezelfde kleurwaarden als de tabel per kleur, niet in een browser gemeten.

## Fase 5.4 (maandkalender)

- De rekenlogica (lege cellen, vandaag, eerstvolgende, verleden en toekomst, einde van de week, grens van twee jaar, februari en maanden van vier tot zes weken) is buiten WordPress getest met vervangers voor de WordPress-functies, niet op een site.
- De opmaak is uit de CSS van de plugin overgenomen; er was geen live voorbeeld om mee te vergelijken.
- De widget in de Customizer en in een blokwidget (*Verouderde widget*) is niet gezien.
- Paginacaching: "vandaag" en de eerstvolgende activiteit volgen de cache, niet de klok.
- `noindex` op bladerpagina's: met Yoast SEO actief niet gecontroleerd (Yoast bepaalt de robots-tag ook).

## Fase 6.1 (overstap-plugin, eerste deel)

Gelezen en statisch gecontroleerd (php -l, PHPCS, ESLint, Stylelint, pakketcontrole), niet uitgevoerd in WordPress. De omzetting van de instellingen, de iconen en de oude klassen in CSS is buiten WordPress getest met vervangers voor de WordPress-functies.

- **Opslag van het oude thema:** de namen van de ACF-opties (`options_*`), de vorm van het social-media-icoon (bijvoorbeeld `fa fa-facebook`) en een logo als bijlage-ID zijn afgeleid uit de velddefinities van het oude thema, niet uit een echte database. Een logo of link die als URL of array is opgeslagen, wordt als "bestaat niet" gemeld en niet overgenomen.
- **Automatisch installeren:** `Plugin_Upgrader` met een kopie van de gebundelde zip, de controle op het oude thema via de themanaam, het eenmalig uitvoeren na `after_switch_theme`. Een thema-update zonder wisselen van thema start de controle niet.
- **Installeren met FTP-gegevens** (`Plugin_Installer_Skin` op de verborgen pagina `admin.php?page=sss-install-migration`, sinds 2.0.30 onder `options.php` geregistreerd) en de handmatige melding bij multisite of `DISALLOW_FILE_MODS`: niet te testen op de testsite, die direct kan schrijven.
- **Menulocaties:** WordPress zet bij het wisselen van thema zelf al menulocaties om als de namen lijken; hoe dat samenvalt met stap 2 is niet gezien.
- **Back-uptabel:** `dbDelta`, `INSERT IGNORE` en `TRUNCATE` op de MySQL- of MariaDB-versie van een host; het opruimen door `uninstall.php`.
- **Downloaden van de back-up (1.0.1):** het weggooien van eerdere uitvoer werkt alleen als PHP die uitvoer nog in een buffer had. Zonder buffer zijn de headers dan al verstuurd en komt de melding toch in het bestand; het inlezen vangt dat op.
- **Grote sites:** stap 3 behandelt hoogstens 2000 pagina's per keer; groter is niet geprobeerd.

## Fase 6.2 (overstap-plugin 1.1.0, stap 4 en 5)

Gelezen en statisch gecontroleerd; de omzetting is buiten WordPress getest met vervangers voor de WordPress-functies.

- **Opslag van ACF:** de sleutels `banner_*`, `slider_*` en `slider_slides_N_*`, een beeld als bijlage-ID en de datum `datum` als `Ymd` zijn afgeleid uit de velddefinities (`acf-json`) van het oude thema. De testsite heeft alleen een slider op de homepagina; banners en kalenderitems in het oude formaat moeten voor de test worden gemaakt (zie het testplan).
- **Kalenderitems:** het wisselen van het posttype met `$wpdb->update`, het opnieuw opbouwen van de permalinks en het terugzetten. Een kalenderitem dat in de prullenbak of als concept staat, gaat ook mee.
- **Grote sites:** hoogstens 2000 pagina's, berichten of kalenderitems per keer.

## Fase 6.3 (overstap-plugin 1.2.0, stap 6)

Gelezen en statisch gecontroleerd; de omzetting van blokgegevens naar nieuwe blokken is buiten WordPress getest met vervangers voor de WordPress-functies (niet met de echte `wpautop()` en `serialize_block_attributes()`).

- **Opslag van ACF-blokken:** de site heeft geen `acf/*`-blokken (stap 0 telt 0), dus de vorm van de gegevens komt uit de velddefinities en de templates van het oude thema. Beide vormen worden gelezen: vanaf ACF 5.9 plat op veldnaam (`featured_items_0_knop_tekst`, met `_naam` = veldsleutel), daarvoor genest op veldsleutel. De namen van de knop in *Callout* (gekloonde groep met voorvoegsel, verwacht `callout_knop_knop_tekst`) zijn niet aan echte gegevens gecontroleerd; de stap zoekt eerst op veldsleutel.
- **Geldigheid in de editor:** de nieuwe alinea's, lijsten en kopjes zijn geschreven zoals de blokeditor van WordPress 7 ze opslaat (`wp-block-list`, `wp-block-heading`, `has-text-align-*`). Of de editor ze zonder melding "onverwachte inhoud" opent, moet de test laten zien.
- **Opslaan met `wp_update_post()`:** maakt een revisie en zet de wijzigingsdatum; filters van andere plugins (bijvoorbeeld Yoast bij opslaan) draaien mee. Een gebruiker zonder `unfiltered_html` (multisite) krijgt de inhoud door de HTML-filter van WordPress.
- **Grote sites:** in delen van 20 pagina's; meer dan enkele tientallen pagina's is niet geprobeerd.

## Fase 6.4 (overstap-plugin 1.3.0, stap 7 en 8)

Gelezen en statisch gecontroleerd; de omzetting van widgets en klassen is buiten WordPress getest met vervangers voor de WordPress-functies.

- **Opslag van de ACF-widgets:** de opties `widget_acf_posts_widget-N_subtitel`, `_posts` en `widget_acf_gallery_widget-N_gallery` zijn afgeleid uit de code van het oude thema (ACF slaat velden van een widget op als optie `widget_<widget-ID>_<veld>`).
- **Plek van een widget:** WordPress haalt widgets van een onbekend type uit de widgetgebieden zodra het widgetscherm wordt geopend. De stap gebruikt dan de indeling in `theme_mods_<oud thema>`; is het oude thema daarna nog eens geactiveerd, dan kan die indeling anders zijn.
- **Gravity Forms:** niet aanwezig op de testsite; het aanpassen van `cssClass` via `GFAPI::update_form()` en het terugzetten zijn niet uitgevoerd.
- **Terugzetten van stap 7** zet de hele widgetindeling terug zoals vóór de stap; wijzigingen aan widgets die je daarna maakte, gaan dan verloren. De wizard waarschuwt daar niet voor (de conflictlijst kent alleen pagina's).

## Fase 6.5 (overstap-plugin 1.4.0, stap 9)

Gelezen en statisch gecontroleerd; de controles van stap 9 zijn buiten WordPress getest met vervangers voor de WordPress-functies.

- **Afhankelijkheden:** `WP_Plugin_Dependencies::has_active_dependents()` kent alleen plugins met de kop *Requires Plugins*. Een plugin die ACF of Timber gebruikt zonder die kop, ziet de wizard niet.
- **Eigen ACF-veldgroepen:** alleen veldgroepen in de database (`acf-field-group`) tellen; groepen die een andere plugin of een ander thema als JSON of PHP laadt, ziet de wizard niet.
- **Definitief verwijderen** met `delete_plugins()`: alleen bij directe bestandstoegang (`get_filesystem_method()` is `direct`); anders verwijst de wizard naar *Plugins*. Het verwijderen draait het `uninstall.php` van de plugin; wat ACF of Timber daarbij opruimt, is niet bekeken.
- **Terugzetten** activeert de plugins met `activate_plugin()`; activatiecode van de plugin draait dan opnieuw.

## Fase 6.5.2 (overstap-plugin 1.4.2)

Gelezen en statisch gecontroleerd. Dat stap 7 de oude kalenderwidget uit de instellingen van de plugin haalt, en dat terugzetten hem teruggeeft, is nog niet op een site gezien; het testplan `testplan-fase-6.5.2.md` doet dat. Een kalenderwidget die een eerdere versie van de wizard al omzette, ruimt 1.4.2 niet alsnog op: zet stap 7 dan terug en voer hem opnieuw uit.

## Fase 6.5.1 (overstap-plugin 1.4.1)

Gelezen en statisch gecontroleerd. Het verslag van stap 9 na twee keer deactiveren, en de nieuwe controle op open stappen bij verwijderen, zijn nog niet op een site gezien; het testplan `testplan-fase-6.5.1.md` doet dat.

## Stand bij de oplevering (2.0.26)

Getest op test.scouting-collect.nl (WordPress 7.2, PHP 8.3, met Yoast SEO actief) volgens de testplannen van fase 1 tot en met 5.2; de uitkomsten staan in de testrapporten. Nog niet gezien of getest:

- **Updates via GitHub, deel B:** een echte update, want de repository is nog de placeholder `OWNER/REPO` (`testplan-fase-5.1.md`).
- **Een vertaling** (`.po`/`.mo`, en JSON voor de editorscripts) laden op een site.
- **Gravity Forms:** de hulpklassen `sss-gf-*` en de toegankelijkheidswijzigingen; de plugin staat niet op de testsite.
- **Schermlezer:** toegankelijkheid is in code nagelopen en met de browser gemeten, niet met een schermlezer gebruikt.
- **ACF en Timber actief:** niet geprobeerd; het thema roept ze niet aan.
- **Customizer:** het bewerken van de widgets in de Customizer-voorvertoning.
- **Overschakelen naar een ander thema** (en terug) op de testsite: niet gedaan, omdat dat daar niet is toegestaan; het opruimen van de adresregels bij `switch_theme` is alleen gelezen.
- **Automatische thema-updates** en multisite.
