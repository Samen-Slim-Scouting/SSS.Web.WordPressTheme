# Changelog

## 2.1.3 (26-12-2026)

- **Het thema vereist nu WordPress 7.2 en PHP 8.3** (was WordPress 7.0 en PHP 8.0). PHP 8.3 is vanaf januari 2027 de oudste PHP-versie met beveiligingsupdates. Is de site te oud, dan laadt het thema niet en toont het een melding in het beheer. Het thema bevat nu de overstap-plugin 1.4.4, die dezelfde versies vereist.
- De updater geeft de vereiste WordPress- en PHP-versie van een nieuwe release door aan WordPress. Een site die te oud is, ziet de update als niet geschikt en installeert hem niet automatisch. De release-workflow zet die versies als onzichtbare regel in de releasetekst.
- Het npm-pakket `bootstrap` is geen bouwafhankelijkheid meer, en daarmee ook jQuery en popper.js niet. Bootstrap Reboot 4.2.1 staat nu met zijn MIT-licentiekop in het thema, als `src/scss/vendor/_bootstrap-reboot.scss`. Geen wijzigingen in het uiterlijk of de werking van de site.

## 2.1.2 (22-12-2026)

- Het kernblok Details heeft een eigen opmaak: een dunne lijn boven elk blok, wat ruimte, een vette samenvatting en alinea's dicht onder de samenvatting. Een rij details-blokken leest zo als een lijst met vragen. Op de site en in de editor.

## 2.1.1 (22-12-2026)

- Het thema bevat nu de overstap-plugin 1.4.3. De wizard toont een draaiend wieltje terwijl een stap, een terugzetactie of een formulier bezig is, en negeert een tweede klik op een formulier zolang het bezig is. Met *Beweging beperken* in het systeem staat het wieltje stil.
- Geen wijzigingen in het uiterlijk of de werking van de site.

## 2.1.0 (22-12-2026)

Eerste publieke release, op GitHub: https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme.

- **Updates via GitHub staan aan.** Het thema zoekt nu in de repository `Samen-Slim-Scouting/SSS.Web.WordPressTheme` naar nieuwe versies; ze verschijnen onder *Dashboard → Updates*. Sites met een eerdere versie (2.0.x) vinden geen update en installeren 2.1.0 eenmaal met de hand. Uitzetten kan onder *Site-instellingen → Diversen* of met `SSS_DISABLE_GITHUB_UPDATES` in `wp-config.php`.
- Releases worden automatisch gemaakt door een GitHub-workflow bij een nieuwe versie op de hoofdtak, met beide zips als bijlage.
- De documentatie is herschreven: een uitgebreide handleiding (`docs/handleiding.md`) en een verslag van hoe het thema tot stand kwam (`docs/ontstaan.md`). De werkdocumenten van de ontwikkeling (testplannen, testrapporten, voorstellen) staan nu alleen nog in de git-geschiedenis.
- Geen wijzigingen in het uiterlijk of de werking van de site. De overstap-plugin blijft 1.4.2.

## 2.0.37 (22-12-2026)

### Fase 6.5.2: overstap-plugin 1.4.2, oude kalenderwidget opruimen

- Het thema bevat nu de overstap-plugin 1.4.2. Stap 7 haalt de omgezette widget van de kalenderwidget-plugin uit de instellingen van die plugin. Zolang de plugin actief was, zette WordPress de oude widget anders zelf bij *Inactieve widgets* (opmerking 1 uit `testrapport-fase-6.4-claude.md`). De back-up bewaart de instellingen; terugzetten geeft de oude widget weer terug op zijn plek.

## 2.0.36 (22-12-2026)

### Fase 6.5.1: overstap-plugin 1.4.1, herstel stap 9

- Het thema bevat nu de overstap-plugin 1.4.1:
  - Het verslag van stap 9 noemt alle plugins die de stap heeft gedeactiveerd of verwijderd, ook na een tweede keer; na terugzetten begint het opnieuw. Het getal klopt nu met de regels eronder (fout 1 uit `testrapport-fase-6.5-claude.md`).
  - Ook **Definitief verwijderen** vraagt om te bevestigen dat je open stappen bewust overslaat, net als **Deactiveren** (opmerking 2).

## 2.0.35 (22-12-2026)

### Fase 6.5: overstap-plugin 1.4.0, stap 9 en documentatie

- Het thema bevat nu de overstap-plugin 1.4.0, met **stap 9, plugins opruimen**:
  - De stap toont de plugins die alleen het oude thema nodig had (ACF of ACF Pro, Timber, Plugin Update Checker, de kalenderwidget-plugin) met advies, en Yoast SEO met het advies hem te houden.
  - Niets is vooraf aangevinkt. Vooraf controleert de wizard per plugin of hij weg kan: staan er nog oude blokken in de inhoud, heeft de site eigen ACF-veldgroepen, heeft een andere actieve plugin hem nodig, staat de kalenderwidget nog in een widgetgebied?
  - **Deactiveren** is terug te zetten: de wizard activeert de plugins dan weer. **Definitief verwijderen** is een aparte knop met een eigen bevestiging en werkt alleen voor plugins die niet actief zijn. Vraagt de server FTP-gegevens, dan verwijst de wizard naar *Plugins*.
  - Zijn niet alle stappen 1 tot en met 7 uitgevoerd, dan moet je aanvinken dat je die bewust overslaat.
- De README beschrijft het overstappen nu helemaal; `docs/releasing.md` beschrijft ook de release van de plugin.

## 2.0.34 (22-12-2026)

### Fase 6.4: overstap-plugin 1.3.0, stap 7 en 8

- Het thema bevat nu de overstap-plugin 1.3.0, met twee nieuwe stappen:
  - **Stap 7, widgets:** *ACF Pagina's en berichten* wordt de widget *Links* (titel, subtitel en de gekozen pagina's en berichten), *ACF Gallery* wordt *Galerij* (titel, subtitel, afbeeldingen), en de widget van de plugin *Scouting groepen Events calendar Widget* wordt *Maandkalender*, zonder titel, want de plugin toonde die ook niet. Elke widget komt op dezelfde plek in hetzelfde widgetgebied. Had WordPress een oude widget na het wisselen van thema uit het widgetgebied gehaald, dan zoekt de stap de plek op in de widgetindeling die WordPress van het oude thema bewaarde. Een widget zonder plek komt bij *Inactieve widgets* en in het verslag.
  - **Stap 8, overige onderdelen:** in formulieren van Gravity Forms worden de klassen `scoutingnl-gf-*` de klassen `sss-gf-*`. Pagina's met klassen van het oude thema in de tekst worden alleen gemeld (V7).
- Beide stappen zijn terug te zetten met de back-up van de wizard.

## 2.0.33 (22-12-2026)

### Fase 6.3: overstap-plugin 1.2.0, stap 6

- Het thema bevat nu de overstap-plugin 1.2.0, met **stap 6, blokken in de inhoud**. De ACF-blokken van het oude thema in pagina's, berichten, kalenderitems en herbruikbare blokken worden de blokken van dit thema:
  - *Featured items* wordt *Featured items* met per rij een *Featured item*; *Nieuws* wordt *Nieuws*; *Callout* wordt *Callout* (eigen beeld of een van de tien iconen); *Twee kolommen* wordt *Twee kolommen*; *Google Map* wordt *Kaart* (OpenStreetMap) met hetzelfde adres, dezelfde plaats en zoom.
  - Knoppen houden tekst, link en kleur. De tekst uit een tekstveld met opmaak wordt alinea's en lijsten (bij *Twee kolommen* rechts ook kopjes). Opmaak die daar niet in past, zoals een tabel, komt in een blok *Eigen HTML* en in het verslag; er gaat geen tekst verloren.
  - Het blok *Activiteitenkalender* toonde in het oude thema niets en wordt verwijderd; het verslag noemt de pagina.
  - Een blok dat niet om te zetten is (onbekend blok of kapotte gegevens) blijft staan en komt in het verslag.
  - Alleen de oude blokken veranderen; de rest van de inhoud blijft teken voor teken gelijk. De oude inhoud staat in de back-up van de wizard; pagina's en berichten krijgen ook een gewone revisie.
  - De stap werkt in delen van 20 pagina's, zodat een grote site niet vastloopt; de wizard toont de voortgang.
- Stap 0 telt bij de blokken ook kalenderitems die stap 5 al omzette, en geen pagina's in de prullenbak.

## 2.0.32 (22-12-2026)

### Fase 6.2: overstap-plugin 1.1.0, stap 4 en 5

- Het thema bevat nu de overstap-plugin 1.1.0, met twee nieuwe stappen:
  - **Stap 4, banner en slider:** de banner van pagina's en berichten (tonen, beeld, kop, hoog of laag) en de slider of video van de homepagina (dia's met beeld en kop, videokop) gaan naar de banner en slider van dit thema. Een dia of banner met een beeld dat niet meer in de mediabibliotheek staat, krijgt een waarschuwing. Slidergegevens op een pagina zonder de template *Homepagina* worden niet overgenomen: het oude thema toonde die ook niet.
  - **Stap 5, kalenderitems:** de kalenderitems van het oude thema worden kalenderitems van dit thema, met hun datum. Categorieën, tags, uitgelichte afbeelding en adressen blijven gelijk. Een ontbrekende of ongeldige datum komt in het verslag.
- Stap 0 telde bij banners en sliders ook de revisies van pagina's mee (bijvoorbeeld 30 sliders op de testsite); die tellen nu niet meer.
- Een site waarop de plugin al staat, werkt hem bij met `samen-slim-scouting-migration.zip` (*Vervang huidige door geüploade*).

## 2.0.31 (22-12-2026)

### Fase 6.1.2: herstel back-up downloaden (plugin 1.0.1)

- Het thema bevat nu de overstap-plugin 1.0.1. Een gedownloade back-up kon een PHP-melding van een andere plugin bevatten (als PHP-meldingen op het scherm staan) en was dan niet in te lezen. De plugin gooit zulke uitvoer nu weg vóór de download, en leest ook al gedownloade bestanden met zo'n melding in.
- Een site waarop de plugin al staat, krijgt de nieuwe versie niet via het thema: het thema installeert de plugin maar één keer. Werk de plugin bij met `samen-slim-scouting-migration.zip` (*Plugins → Nieuwe plugin → Plugin uploaden → Vervang huidige door geüploade*).

## 2.0.30 (22-12-2026)

### Fase 6.1.1: herstel installatie van de overstap-plugin

- Op *Weergave → Overstappen* stond onder de wizard "De link die je volgde is verlopen." en ontbrak de voettekst van het beheer. Oorzaak: het thema en de plugin gebruikten dezelfde naam voor een constante, waardoor de verborgen installatiepagina van het thema ook op de wizardpagina draaide. De namen in het thema hebben nu een eigen voorvoegsel; de pakketcontrole bewaakt dat.
- De verborgen pagina voor installeren met FTP-gegevens was niet te openen (404). Hersteld.
- *Melding verbergen* bij de installatiemelding van het thema werkte niet. Hersteld.

## 2.0.29 (22-12-2026)

### Fase 6.1: overstap-plugin, eerste deel

- Nieuwe, losse plugin **Samen Slim Scouting – Overstap** 1.0.0 (`samen-slim-scouting-migration.zip`). Wizard onder *Weergave → Overstappen*: controle vooraf, eigen back-up met herstel per stap of alles, back-up downloaden en inlezen, en de stappen site-instellingen, menu's met achtergrond en Extra CSS, en paginatemplates. De andere stappen volgen in fase 6.2 tot en met 6.5.
- Het thema bevat de plugin als zip en installeert en activeert hem bij het activeren van het thema, maar alleen als het oude thema scoutingnl 2020 op de site staat. Kan dat niet automatisch (geen directe schrijfrechten, multisite, bestandswijzigingen uitgezet), dan toont het thema een melding met een knop voor de installatie met FTP-gegevens of met uitleg voor handmatig installeren. Een bestaande pluginmap wordt niet overschreven.

## 2.0.28 (22-12-2026)

### Fase 5.4.1: herstel maandkalender in de sidebar

- In de sidebar krijgen de dagen van de maandkalender weer de kleuren van de kalender: een dag met een activiteit in de hoofdkleur, een voorbije dag grijs. Ze waren blauw. Ook de binnenruimte van het rooster is terug.

## 2.0.27 (22-12-2026)

### Fase 5.4: maandkalender

- Nieuwe widget *Maandkalender*: een maandkalender met de kalenderitems, met het uiterlijk van de kalenderwidget-plugin die bij scoutingnl 2020 hoorde. Een dag met een activiteit is een link naar het dagarchief; bladeren per maand met de pijlen (tot twee jaar terug en vooruit). De kleuren volgen de hoofd- en steunkleur.
- De plugin *Scouting groepen Events calendar Widget* is daarmee niet meer nodig.

## 2.0.26 (21-12-2026)

Eerste volledige versie: een zelfstandig thema van Samen Slim Scouting, zonder verplichte plugins, met het uiterlijk en de functies van scoutingnl 2020. Niet automatisch uitwisselbaar met de inhoud van scoutingnl 2020 (zie README, "Overstappen"). De versies 2.0.0 tot en met 2.0.25 waren testrondes; het versienummer ging per ronde omhoog, zodat browsers de nieuwe CSS laden. Hieronder per fase wat erbij kwam.

### Fase 5.3: afronding

- Documentatie afgerond: pagina "Merk" (`docs/brand.md`), kleurcontrast per kleurcombinatie (`docs/contrast.md`), README en `readme.txt` bijgewerkt.
- Geen wijzigingen in de code van het thema.

### Fase 5.2: vertalingen en toegankelijkheid

- Vertaalsjabloon `languages/samen-slim-scouting.pot` met alle teksten van het beheer, de blokken en de site (252 teksten), zodat het thema in andere talen kan worden vertaald.
- Tekst die alleen voor schermlezers is (de WordPress-klasse `screen-reader-text`, bijvoorbeeld in kernwidgets en de paginanavigatie), staat nu verborgen op het scherm en wordt wel voorgelezen.
- Gravity Forms: de verborgen labels van naam, e-mail, adres, plaats en land worden nu voorgelezen door schermlezers (ze waren ook voor schermlezers weg); het bestandsveld toont weer een focusrand bij bediening met het toetsenbord.

### Fase 5.1: updates via GitHub

- Het thema kan nieuwe versies vinden via de publieke GitHub-repository: ze verschijnen dan gewoon onder *Dashboard → Updates*. Alleen een gepubliceerde release met het bestand `samen-slim-scouting.zip` telt; concepten en pre-releases niet.
- Nieuwe instelling *Updates via GitHub* (tab Diversen, standaard aan). Uit te zetten met de instelling of met de constante `SSS_DISABLE_GITHUB_UPDATES` in `wp-config.php`.
- Nog niet actief: de repository is nog niet ingesteld. De instellingenpagina meldt dat.

### Fase 4.2.1: herstel galerij

- De galerij in de footer heeft geen opsommingstekens en geen inspringing meer; de afbeeldingen beginnen op de linkerkant van de widget.
- De voorbeeldafbeeldingen in het formulier van de Galerij-widget staan zonder opsommingstekens.

### Fase 4.2: widgets

- Nieuwe widget **Pagina's en berichten**: titel, subtitel en een lijst met links naar gekozen pagina's en berichten, in een vaste volgorde.
- Nieuwe widget **Galerij**: titel, subtitel en kleine afbeeldingen die naar de grote afbeelding linken. De afbeeldingen kies je met de mediabibliotheek.
- Beide werken in de footer en in de sidebar, met dezelfde markup als het oude thema, maar zonder ACF.

### Fase 4.1.1: herstel datumpaneel

- Het paneel heet nu *Datum activiteit*, zodat het niet te verwarren is met de publicatiedatum erboven.
- Heeft een kalenderitem nog geen datum, dan klapt het paneel bij het openen van de editor vanzelf open.

### Fase 4.1: kalenderitems

- Nieuw posttype **Kalenderitems** (menu onder Berichten, adres `/kalenderitems/titel/`), met titel, inhoud, uitgelichte afbeelding, volgorde, categorieën en tags.
- In de editor kies je de datum van de activiteit in het paneel *Datum* rechts in de zijbalk.
- Archief `/kalenderitems/`: de komende activiteiten, de eerstvolgende bovenaan, 30 per pagina. Datumarchieven `/kalenderitems/2026/`, `/kalenderitems/2026/12/` en `/kalenderitems/2026/12/23/` tonen de activiteiten van dat jaar, die maand of die dag (op de datum van de activiteit), met feed en paginering. Per item de datum als dd.mm.jjjj en de eerste 20 woorden.
- Kruimelpad: "Home » Kalender » Titel" en "Home » Kalender » december 2026".
- Het blok Activiteitenkalender toont nu de komende kalenderitems.
- De adressen werken direct na het activeren of bijwerken van het thema; bij het overschakelen naar een ander thema blijven ze niet achter.

### Fase 3.6: blok Activiteitenkalender

- Nieuw blok **Activiteitenkalender** (het oude blok was leeg): een lijst met de komende activiteiten uit de kalenderitems, met een balk in de steunkleur met de kop (standaard "Komende activiteiten") en per activiteit de datum (dd.mm.jjjj) en de titel als link. De eerstvolgende activiteit staat in de lichte tint van de hoofdkleur. Kop en aantal (1 tot 20, standaard 5) zijn rechts in de zijbalk in te stellen.
- De kalenderitems zelf komen in fase 4. Tot die tijd toont het blok "Er zijn geen komende activiteiten."

### Fase 3.5: blok Kaart

- Nieuw blok **Kaart** (was Google Map): OpenStreetMap met Leaflet, lokaal meegeleverd, zonder API-sleutel en zonder Google. 400 px hoog, een rode speld, geen zoomen met het muiswiel en geen zoomknoppen, zoals de oude kaart. De kaart en de tegels laden alleen op pagina's met een kaartblok en pas als de kaart in beeld komt.
- In de editor: adres, breedte- en lengtegraad en zoom; de knop *Zoek coördinaten* zoekt het adres op via Nominatim (alleen na een klik).
- Nieuwe instelling *Diversen → Tegel-URL* voor een eigen tegelleverancier (standaard OpenStreetMap).

### Fase 3.4.1: herstel Nieuws items

- Een bericht zonder uitgelichte afbeelding krijgt een grijs beeldvak, zodat de witte datum leesbaar blijft.
- Een gekozen bericht dat niet gepubliceerd is, staat in de zijbalk met zijn titel en "(niet gepubliceerd)" in plaats van een nummer.

### Fase 3.4: blok Nieuws items

- Nieuw blok **Nieuws items**: gekozen berichten in een vaste volgorde, elk met de uitgelichte afbeelding en de datum erop, de titel, de eerste 25 woorden en "Lees meer". Daarboven de naam van een categorie als link naar het archief, onderaan de knop "Meer {categorie}". Kies de categorie en de berichten rechts in de zijbalk; de editor toont het blok zoals op de site.

### Fase 3.3.2: herstel koppen in de editor

- Koppen in de blokken van het thema hebben in de editor nu precies de marges (1 rem boven, 0,5 rem onder) en de regelhoogte (1,2) van de site. In 3.3.1 was de marge boven 0.

### Fase 3.3.1: herstel Featured items in de editor

- De kop van een item is in de editor weer zichtbaar: koppen in de blokken van het thema krijgen in de editor een marge in plaats van de standaardmarge van de browser.
- Een item vult in de editor de hele kolombreedte, ook met weinig inhoud.
- De **+** in Featured items voegt direct een nieuw item in.

### Fase 3.3: blok Featured items

- Nieuw blok **Featured items**: een optionele kop en een rij items (zoveel als je wilt, naast elkaar zolang ze minstens 300 px breed zijn). Elk item heeft een kop, een beeld, tekst (alinea's en lijsten met ronde pijltjes) en een knop in de steunkleur. Met een link wordt ook de kop van het item een link.

### Fase 3.2.1: herstel Twee kolommen

- Een regelafbreking in de tekst links staat op de site ook op een nieuwe regel, zoals in de editor.
- Het tekstvak links ziet er in de editor uit als de tekst op de site (geen witte achtergrond, rand of sleephoek).

### Fase 3.2: blok Twee kolommen

- Nieuw blok **Twee kolommen**: links een beeld met een kop erop, een tekst en een knop in de steunkleur; rechts een kop, opgemaakte tekst (alinea's, tussenkoppen, lijsten) en een knop (blauw, groen of zwart). Op tablet en telefoon staan de kolommen onder elkaar.

### Fase 3.1.1: herstel Callout

- Links in de tekst van een callout zijn wit en onderstreept (ze hadden de hoofdkleur, dezelfde kleur als de achtergrond, en waren onzichtbaar).
- Het linkveld van de knop is zo breed als de zijbalk (het stak 35 px buiten de zijbalk uit).
- Bij de knopkleur staat een hulptekst: kies een andere kleur dan de hoofdkleur van de site.

### Fase 3.1: blok Callout

- Nieuw blok **Callout** in de blokcategorie "Samen Slim Scouting": een vlak in de hoofdkleur met de bewegende skyline, links een afbeelding (eigen beeld of een van de 10 iconen van het thema) en rechts een titel, tekst en een knop (blauw, groen of zwart).
- De blokcategorie "Samen Slim Scouting" staat bovenaan in de blokkenlijst.

### Fase 3.0.3: knoptekst

- Knoppen zonder eigen tekstkleur hebben witte tekst (was de linkkleur, slecht leesbaar op een donkere of gekleurde knop), op de site en in de editor.

### Fase 3.0.2: herstel

- Geen melding over "wp-editor" meer bij *Weergave → Widgets*: het script van de panelen Banner en Slider laadt alleen nog in de editor van berichten en pagina's.

### Fase 3.0.1: herstel

- Geen melding "print_emoji_styles is verouderd" meer in `debug.log`: het thema koppelt de verouderde functie nu ook los.

### Fase 3.0: kernblokken

- Editorstijl: de blokeditor toont de lettertypen (Poppins, Roboto Slab), de tekstgrootte, de koppen en de linkkleur (hoofdkleur) van de voorkant, met een inhoudsbreedte van 1140 px zoals de container. De rode rand rond kolommen uit de oude editorstijl (een ontwikkelrestje) is niet overgenomen.
- De omwikkeling van bovenliggende kernblokken (sinds fase 1) is op alle pagina's van scouting-collect.nl vergeleken met het oude thema.

### Fase 2.1: herstelronde

- De kop van de banner wordt kleiner op tablet (2,5 rem) en mobiel (2 rem), zoals de kop van de slider; op mobiel breken woorden niet meer en scrolt de pagina niet meer opzij.
- Kruimelpad: "404-fout: pagina niet gevonden" en "Je zocht naar x", gelijk aan de Nederlandse teksten van Yoast SEO op de oude site.
- Editorpaneel: ruimte tussen de velden.

### Fase 2: banner, slider en kruimelpad

- Banner per bericht en pagina (beeld, kop, hoog of laag), op categoriearchieven altijd, met het standaard bannerbeeld als terugval.
- Slider op de voorpagina met de template "Homepagina": slides (beeld en kop) of de video van het thema. Eigen script zonder jQuery of bxSlider, met een pauzeknop voor het toetsenbord en zonder beweging bij "minder beweging".
- Paneel "Banner" of "Slider" in de blokeditor; de waarden staan in de post-meta `sss_banner` en `sss_slider`.
- Eigen kruimelpad met de markup van Yoast SEO en Nederlandse teksten, op alles behalve de voorpagina.
- De tijdelijke instelling "Weergavemodus" is verwijderd: het thema gebruikt altijd standards mode (HTML5).
- Let op: de zip is ongeveer 17 MB groter door de video.

### Fase 1.2: herstelronde

- Menu even breed als in scoutingnl 2020: de basisregel `.nav-link` uit Bootstrap is toegevoegd (ook het lege notificatie-item krijgt weer zijn ruimte) en tussen de menu-items staat weer witruimte.
- De uitgelichte afbeelding van pagina's (ook Homepagina, Pagina met zoekformulier en de gekozen 404-pagina) staat in de container in plaats van tegen de linkerrand.
- Instellingenpagina: "Verwijderen" staat op één lijn met "Kies afbeelding".
- README: Extra CSS uit de Customizer en de inspringing van geneste blokken bij het overstappen.

### Fase 1.1: herstelronde

- Keuzemenu's (`select`) zijn nooit breder dan hun ruimte; het contactformulier op een smal scherm scrollt niet meer horizontaal.
- De kop van de 404-pagina staat in de container, uitgelijnd met de tekst eronder.
- Sitetitel zonder logo: niet onderstreept, op de hoogte van het menu, in de hoofdkleur.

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
