# Samen Slim Scouting: WordPress-thema

Een WordPress-thema voor scoutingverenigingen, aangeboden door [Samen Slim Scouting](https://samenslimscouting.nl). Het thema ziet eruit en werkt zoals het Scouting Nederland-thema "scoutingnl 2020", maar vereist geen enkele plugin.

Het thema bevat de instellingen, beide menutypen, de zes kleuren voor hoofd- en steunkleur, alle templates, banner, slider, kruimelpad, de zes blokken, de kalenderitems, drie widgets, een vertaalsjabloon en de updatecontrole via GitHub.

## Over Samen Slim Scouting

Samen Slim Scouting is het overkoepelende initiatief voor digitale diensten voor scoutingverenigingen. Dit thema is een van die diensten.

## Herkomst

Uitbreiding op het Scouting Nederland-thema "scoutingnl 2020", oorspronkelijk gemaakt door RWW voor Scouting Nederland. Het is **geen child theme**: het thema staat los en heeft het oude thema niet nodig. De code is opnieuw geschreven, zonder ACF, Timber, Yoast, Plugin Update Checker of TGM Plugin Activation. Zie [ATTRIBUTION.md](ATTRIBUTION.md) voor de bronnen van afbeeldingen en lettertypen.

## Eisen

- WordPress 7.0 of hoger
- PHP 8.0 of hoger

Bij een te oude versie laadt het thema niet en toont het een melding in het beheer.

## Installatie

1. Ga in het beheer naar *Weergave → Thema's → Nieuw thema → Thema uploaden*.
2. Kies `samen-slim-scouting.zip` (of de zip van een fase) en klik op *Nu installeren*.
3. Activeer het thema.
4. Stel het thema in onder *Weergave → Site-instellingen*, en het hoofdmenu onder *Weergave → Menu's* (locatie "Hoofdnavigatie").

## Instellingen

Onder *Weergave → Site-instellingen*, in vijf tabs:

- **Beelden:** logo (zonder logo toont het thema de sitetitel als tekst), achtergrond achter het logo, standaard bannerbeeld.
- **Footer:** kop en lijst van social media (naam, Font Awesome-icoon, adres), copyright, en de regel "Thema door Samen Slim Scouting" (standaard aan).
- **Menu:** menutype (bovenaan of aan de zijkant), notificatie (tekst en link), bel-, mail- en zoekicoon.
- **Themakleuren:** hoofdkleur en steunkleur, elk groen, blauw, geel, rood, oranje of paars.
- **Diversen:** pagina voor "niet gevonden" (404), de tegel-URL van het kaartblok (standaard OpenStreetMap) en *Updates via GitHub*.

### Banner, slider en kruimelpad

In de blokeditor staat rechts, onder *Bericht* of *Pagina*, een paneel:

- **Banner** (berichten en pagina's, behalve met de template "Homepagina"): "Banner tonen", een achtergrondbeeld (zonder eigen beeld gebruikt het thema het standaard bannerbeeld uit *Beelden*), een kop en het type Hoog (580 px) of Laag (380 px). Categoriearchieven tonen altijd een lage banner met het standaard bannerbeeld.
- **Slider** (pagina's met de template "Homepagina", alleen zichtbaar als die pagina de voorpagina is): "Slider tonen" en het type **Slider** (slides met elk een beeld en een kop; bij meer dan één slide wisselen ze elke 5 seconden) of **Video** (de video van het thema met een kop). Met de Tab-toets verschijnt een knop "Pauzeren". Bezoekers die in hun systeem minder beweging hebben gekozen, zien geen wisselende slides en geen automatisch startende video.
### Blokken

In de blokeditor staan de blokken van het thema onder **Samen Slim Scouting**:

- **Callout:** een vlak in de hoofdkleur met links een afbeelding en rechts een titel, tekst en een knop. Kies rechts onder *Afbeelding* een van de 10 iconen of zet "Eigen beeld" aan voor een afbeelding uit de mediabibliotheek. Onder *Knop* staan de tekst, de link en de kleur; zonder link is er geen knop.

- **Twee kolommen:** links een beeld met een kop erop, een korte tekst en een knop; rechts een kop, opgemaakte tekst en een knop. Kies het beeld rechts onder *Beeld*. De linkerknop krijgt altijd de steunkleur van de site; voor de rechterknop kies je blauw, groen of zwart. Zonder link is er geen knop.

- **Featured items:** een optionele kop met daaronder een rij items. Voeg items toe met de **+** in het blok; verplaats of verwijder ze met de werkbalk van het item. Elk item heeft een kop, een beeld (rechts onder *Beeld*), tekst en een knop. De knop krijgt altijd de steunkleur van de site; met een link wordt ook de kop van het item een link.

- **Nieuws items:** kies rechts onder *Categorie* een categorie en onder *Berichten* de berichten (typ om te zoeken; zet ze met de pijltjes in de goede volgorde). Per bericht staan de uitgelichte afbeelding met de datum, de titel, de eerste 25 woorden en "Lees meer". Alleen gepubliceerde berichten verschijnen; van een bericht met een wachtwoord staat geen tekst.

- **Kaart:** een kaart van OpenStreetMap, 400 px hoog, met een rode speld. Vul rechts onder *Locatie* een adres in en klik op *Zoek coördinaten*, of vul de breedte- en lengtegraad zelf in; kies de zoom (1 tot 19). In de editor staat een vlak met de coördinaten en een link naar OpenStreetMap; de kaart zelf verschijnt op de site. Zoomen kan met dubbelklikken, knijpen of het toetsenbord, niet met het muiswiel (zoals de oude Google-kaart).

- **Activiteitenkalender:** de komende activiteiten uit de kalenderitems (vanaf vandaag, de eerstvolgende bovenaan en uitgelicht), met de datum en de titel als link. Kies rechts onder *Instellingen* de kop (leeg laten geeft "Komende activiteiten") en het aantal (1 tot 20, standaard 5). Zonder komende activiteiten staat er "Er zijn geen komende activiteiten.".

- **Kalenderitems:** in het beheer onder *Kalenderitems* (onder Berichten). Kies bij elk item rechts in de zijbalk onder *Datum activiteit* de dag van de activiteit (niet de publicatiedatum erboven); zonder datum staat het item niet in de kalender. De pagina `/kalenderitems/` toont de komende activiteiten; `/kalenderitems/2026/12/` (of een jaar of een dag) de activiteiten van die periode. Werken de adressen niet (een "pagina niet gevonden"), sla dan eenmaal *Instellingen → Permalinks* op.

- **Widgets** (*Weergave → Widgets*, gebied *Footer-widgets* of *Sidebar-widgets*):
  - *Pagina's en berichten*: een titel, een subtitel en links naar gekozen pagina's en berichten. Kies ze op volgorde in de keuzelijsten; na het opslaan verschijnen er nieuwe lege regels (tot 20 links). In de lijst staan alle pagina's en de 100 nieuwste berichten.
  - *Galerij*: een titel, een subtitel en kleine afbeeldingen (tot 40), elk met een link naar de grote afbeelding in een nieuw tabblad. Kies ze met *Afbeeldingen kiezen*. Vul in de mediabibliotheek bij elke afbeelding een alternatieve tekst in; anders gebruikt het thema de titel van de afbeelding.
  - *Maandkalender*: een maandkalender met de kalenderitems, zoals de kalenderwidget-plugin bij het oude thema. Een dag met een activiteit is een link naar de activiteiten van die dag; met de pijlen bladeren bezoekers tot twee jaar terug en vooruit. De titel is optioneel. De week begint op maandag. Gebruik je een plugin voor paginacaching, dan kan "vandaag" tot het legen van de cache op een eerdere dag blijven staan.

- **Kruimelpad:** staat op elke pagina behalve de voorpagina, zonder plugin. Bijvoorbeeld "Home » Ouder » Pagina" of "Home » Titel" bij een bericht.

## Overstappen van scoutingnl 2020

Bestaande inhoud van het oude thema werkt niet vanzelf in dit thema: de blokken, velden en instellingen hebben andere namen en een ander opslagformaat. De plugin **Samen Slim Scouting – Overstap** zet ze om.

**Installeren.** Staat het oude thema scoutingnl 2020 op de site, dan installeert en activeert dit thema de plugin zelf bij het activeren. Lukt dat niet (bijvoorbeeld omdat de server FTP-gegevens vraagt, of op een multisite), dan toont het thema een melding met wat je kunt doen. De plugin staat ook los als `samen-slim-scouting-migration.zip`. Staat het oude thema er niet, dan installeert het thema niets.

**Werkwijze.**

1. Maak een volledige back-up van de site (bijvoorbeeld via de hostingpartij).
2. Activeer Samen Slim Scouting. Open *Weergave → Overstappen*.
3. Stap 0 laat zien wat er op de site staat. Doe daarna de stappen op volgorde; bekijk bij elke stap eerst het **Voorbeeld** en klik dan op **Uitvoeren**:
   1. site-instellingen;
   2. menu's, achtergrond en Extra CSS;
   3. paginatemplates;
   4. banner en slider per pagina;
   5. kalenderitems (de adressen blijven gelijk);
   6. blokken in de inhoud (Featured items, Nieuws, Callout, Twee kolommen, Google Map wordt Kaart);
   7. widgets (Links, Galerij en Maandkalender, op dezelfde plek; de oude widget van de kalenderwidget-plugin verdwijnt daarbij);
   8. overige onderdelen (klassen in Gravity Forms; oude klassen in de tekst worden alleen gemeld);
   9. plugins opruimen.
4. Controleer de site. Klopt iets niet, zet dan de stap terug met **Deze stap terugzetten**, of alles met **Alles terugzetten**. Pagina's die je na de overstap hebt gewijzigd, zet de wizard alleen terug als je ze aanvinkt.
5. Stap 9 ruimt de plugins op die alleen het oude thema nodig had: ACF (Pro), Timber, Plugin Update Checker en de kalenderwidget-plugin. Niets is vooraf aangevinkt. **Deactiveren** is terug te zetten; **Definitief verwijderen** niet (ACF Pro moet je dan met je eigen licentie opnieuw installeren). Doe dat pas als de site een tijdje goed werkt. Yoast SEO blijft staan: die beheert ook de SEO-titels, beschrijvingen en de sitemap.
6. Is alles goed, dan kan de plugin weg (*Plugins → Verwijderen*). Download de back-up van de wizard eerst als je hem wilt bewaren.

**Wat de wizard bewaart.** Vóór elke wijziging bewaart hij de oude waarden in een eigen back-up, ook als bestand te downloaden. Dat is geen volledige back-up van de site: media, bestanden en wijzigingen van andere plugins vallen erbuiten.

**Wat anders is of zelf moet:**

- Inhoud met blokken die de wizard niet kent of die beschadigd zijn, blijft staan en komt in het verslag van stap 6. Opmaak die niet in een alinea of lijst past (zoals een tabel), komt in een blok *Eigen HTML*.
- Klassen van het oude thema die je zelf in de tekst hebt gezet (bijvoorbeeld `titel` of `knop`), vervangt de wizard niet; stap 8 noemt de pagina's. De Extra CSS neemt stap 2 over en noemt oude klassen daarin.
- Geneste blokken (bijvoorbeeld kolommen in kolommen) springen op tablet en mobiel niet meer per niveau extra in, en knoppen in een kolom worden niet meer over de volle breedte getoond. Alleen bovenliggende blokken krijgen de omwikkeling `gb-standard container no-padding`.
- Het kruimelpad kwam in het oude thema van Yoast SEO; dit thema heeft een eigen kruimelpad met dezelfde markup en Nederlandse teksten. Ook met Yoast SEO actief toont het thema alleen zijn eigen kruimelpad.
- Gravity Forms-hulpklassen heten nu `sss-gf-name`, `sss-gf-email`, `sss-gf-address`, `sss-gf-city`, `sss-gf-country` en `sss-gf-html` (was `scoutingnl-gf-…`); stap 8 past ze aan.
- Social-media-iconen: Font Awesome 5 Free, stijlen `fas` (solid) en `fab` (brands); stap 1 zet de oude klassen om.
- De instelling *Pagina niet gevonden* werkte in het oude thema niet en wordt niet overgenomen; de 404-pagina toont de standaardtekst.
- De shortcode `[gallery]` doet niets, net als in het oude thema.

Wat gelijk blijft: het uiterlijk, de kleurcombinaties, de menutypen, de instellingen en dezelfde zes blokken.

## Privacy en externe aanroepen

Het thema laadt geen bestanden van andere servers: lettertypen, iconen en scripts (ook Leaflet voor de kaart) staan in het thema zelf. Er is geen tracking. Drie externe aanroepen blijven over:

- **Kaarttegels (kaartblok):** op een pagina met een kaartblok haalt de browser van de bezoeker de kaarttegels op bij de tegelserver (standaard `tile.openstreetmap.org`), pas als de kaart in beeld komt. Daarbij ziet de tegelserver het IP-adres van de bezoeker. Pagina's zonder kaartblok laden geen kaart en geen tegels. De OpenStreetMap-tegels zijn gratis voor gewoon gebruik, maar vallen onder het [gebruiksbeleid van OpenStreetMap](https://operations.osmfoundation.org/policies/tiles/): geen zwaar verkeer, geen massaal downloaden. Voor een drukbezochte site kan een eigen of betaalde tegelleverancier nodig zijn; vul die in onder *Site-instellingen → Diversen → Tegel-URL*.
- **Adres zoeken (alleen in de editor):** de knop *Zoek coördinaten* in het kaartblok vraagt het adres op bij Nominatim van OpenStreetMap, alleen na een klik, hoogstens één keer per seconde. Bezoekers van de site doen deze aanroep nooit. Wil je dat niet, vul dan de coördinaten zelf in.

- **Updatecontrole (alleen de server):** de server vraagt hoogstens twee keer per dag bij `api.github.com` de nieuwste release van het thema op, alleen tijdens de gewone updatecontrole van WordPress (in het beheer of via WP-Cron), nooit bij een bezoek aan de site. GitHub ziet daarbij het IP-adres van de server en de themaversie (in de User-Agent), geen gegevens van bezoekers of gebruikers. Er is geen token of account nodig. Zet het uit onder *Site-instellingen → Diversen → Updates via GitHub*, of zet in `wp-config.php`: `define( 'SSS_DISABLE_GITHUB_UPDATES', true );`.

## Vertalen

De teksten van het thema zijn Nederlands. Het vertaalsjabloon staat in `languages/samen-slim-scouting.pot` (tekstdomein `samen-slim-scouting`). Maak daarmee bijvoorbeeld met Poedit een `.po`- en `.mo`-bestand, zoals `samen-slim-scouting-en_US.mo`, en zet dat in `wp-content/languages/themes/`, zodat het bij een update van het thema blijft staan.

## Updates

Nieuwe versies verschijnen onder *Dashboard → Updates*, zoals bij elk ander thema. Het thema kijkt naar de nieuwste gepubliceerde release in de GitHub-repository en installeert alleen het bijgevoegde bestand `samen-slim-scouting.zip`; concepten en pre-releases worden overgeslagen. Je instellingen blijven bij een update bewaard.

Zolang de repository niet is ingesteld, doet de updatecontrole niets; de instellingenpagina meldt dan "Nog niet actief". Een andere repository (bijvoorbeeld een eigen kopie) stel je in met het filter `sss_updater_repo`, dat `eigenaar/naam` teruggeeft.

Hoe je een release maakt, staat in [docs/releasing.md](../../docs/releasing.md).

## Ondersteuning

Mail naar info@samenslimscouting.nl of kijk op https://samenslimscouting.nl.

## Licentie

De code valt onder de GNU General Public License, versie 2 of later (zie [LICENSE](LICENSE)). Het logo en de naam Samen Slim Scouting vallen daar niet onder (zie [assets/brand/README.md](assets/brand/README.md)). Waar het merk in het thema staat en hoe je het aanpast: [docs/brand.md](../../docs/brand.md).

© 2026 Samen Slim Scouting B.V. (KvK 42133615)
