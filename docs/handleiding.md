# Handleiding: WordPress-thema Samen Slim Scouting

Deze handleiding is voor iedereen die een website van een scoutinggroep met dit thema bouwt of beheert. Je hebt geen programmeerkennis nodig, wel enige ervaring met het beheer van WordPress. Hoofdstuk 20 is voor ontwikkelaars.

Het thema wordt aangeboden door [Samen Slim Scouting](https://samenslimscouting.nl). Het is een doorontwikkeling van het thema "scoutingnl 2020" van Scouting Nederland en ziet er net zo uit, maar heeft geen plugins nodig.

## Inhoud

1. [Wat het thema doet](#1-wat-het-thema-doet)
2. [Eisen](#2-eisen)
3. [Installeren](#3-installeren)
4. [Eerste inrichting in tien stappen](#4-eerste-inrichting-in-tien-stappen)
5. [Site-instellingen](#5-site-instellingen)
6. [Menu's](#6-menus)
7. [Pagina's, berichten en templates](#7-paginas-berichten-en-templates)
8. [Banner en slider](#8-banner-en-slider)
9. [Blokken](#9-blokken)
10. [Kalenderitems](#10-kalenderitems)
11. [Widgets](#11-widgets)
12. [Kleuren](#12-kleuren)
13. [Kruimelpad, zoeken, archieven en 404](#13-kruimelpad-zoeken-archieven-en-404)
14. [Updates](#14-updates)
15. [Overstappen van scoutingnl 2020](#15-overstappen-van-scoutingnl-2020)
16. [Privacy en externe aanroepen](#16-privacy-en-externe-aanroepen)
17. [Toegankelijkheid](#17-toegankelijkheid)
18. [Snelheid en caching](#18-snelheid-en-caching)
19. [Vertalen](#19-vertalen)
20. [Voor ontwikkelaars](#20-voor-ontwikkelaars)
21. [Merk, licentie en herkomst](#21-merk-licentie-en-herkomst)
22. [Problemen oplossen](#22-problemen-oplossen)
23. [Bekende beperkingen](#23-bekende-beperkingen)
24. [Ondersteuning](#24-ondersteuning)

## 1. Wat het thema doet

- Het uiterlijk van scoutingnl 2020: de kop met logo, twee menutypen, banner of slider, de footer met de skyline, en de kaarten in archief en zoekresultaten.
- Zes hoofdkleuren en zes steunkleuren, vrij te combineren.
- Een eigen instellingenpagina, *Weergave → Site-instellingen*.
- Zes eigen blokken in de blokeditor: Callout, Twee kolommen, Featured items, Nieuws items, Kaart en Activiteitenkalender.
- Kalenderitems voor activiteiten, met een overzicht en archieven per jaar, maand en dag.
- Drie widgets: Pagina's en berichten, Galerij en Maandkalender.
- Een kruimelpad, zoeken met paginering en een eigen 404-pagina.
- Updates via GitHub, zoals bij elk ander thema onder *Dashboard → Updates*.
- Voor sites die nu scoutingnl 2020 gebruiken: een overstapwizard die de instellingen en inhoud omzet (hoofdstuk 15).

Het thema gebruikt geen ACF, Timber, Yoast SEO of andere plugins, en werkt wel samen met zulke plugins.

## 2. Eisen

- WordPress 7.2 of hoger.
- PHP 8.3 of hoger.

Is een van beide te oud, dan laadt het thema niet. Het toont dan in het beheer een melding met de versie die nodig is. De site valt terug op de weergave van WordPress zelf; er gaat niets verloren.

Het thema is getest op WordPress 7.2 met PHP 8.3.

## 3. Installeren

1. Download `samen-slim-scouting.zip` bij de nieuwste release: <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/releases/latest>. Neem de bijlage `samen-slim-scouting.zip`, niet de "Source code"-zip van GitHub; die bevat de broncode zonder de gebouwde bestanden.
2. Ga in het beheer naar *Weergave → Thema's → Nieuw thema → Thema uploaden*.
3. Kies de zip en klik op *Nu installeren*. Staat er al een versie van het thema, kies dan *Vervang huidige door geüploade*.
4. Klik op *Activeren*.

Staat het oude thema scoutingnl 2020 op de site, dan installeert en activeert het thema bij het activeren ook de plugin *Samen Slim Scouting – Overstap*. Zie hoofdstuk 15. Staat het oude thema er niet, dan installeert het thema niets.

Na het installeren zoekt het thema zelf naar updates (hoofdstuk 14). Je hoeft een volgende versie dus niet meer met de hand te uploaden.

## 4. Eerste inrichting in tien stappen

Een nieuwe site, zonder het oude thema:

1. **Logo:** *Weergave → Site-instellingen → Beelden → Logo*. Zonder logo toont het thema de naam van de site als tekst.
2. **Kleuren:** tab *Themakleuren*, kies een hoofdkleur en een steunkleur (hoofdstuk 12).
3. **Standaard bannerbeeld:** tab *Beelden*. Dit beeld staat in de banner van pagina's zonder eigen beeld en op categoriepagina's.
4. **Pagina's:** maak een voorpagina met de template *Homepagina* en de andere pagina's (hoofdstuk 7). Stel de voorpagina in bij *Instellingen → Lezen → Je homepage toont → Een statische pagina*.
5. **Slider:** open de voorpagina in de editor en zet in het paneel *Slider* rechts slides of de video aan (hoofdstuk 8).
6. **Menu:** *Weergave → Menu's*, maak een menu en zet het op de locatie *Hoofdnavigatie*. Kies in *Site-instellingen → Menu* het menutype (hoofdstuk 6).
7. **Footer:** tab *Footer*, vul de kop en de links naar social media in, en het copyright.
8. **Widgets:** *Weergave → Widgets*, zet widgets in *Footer-widgets* (rechts in de footer) en *Sidebar-widgets* (naast de inhoud bij de template *Pagina met sidebar*).
9. **Adressen:** *Instellingen → Permalinks*, kies bijvoorbeeld *Berichtnaam* en klik op *Wijzigingen opslaan*. Dat zorgt er ook voor dat `/kalenderitems/` werkt.
10. **Controleren:** bekijk de site op een telefoon en een computer, en kijk of het blok "Hulp nodig?" en het diagnoseblok onderaan de instellingenpagina geen problemen melden.

## 5. Site-instellingen

*Weergave → Site-instellingen*. Elke tab heeft een eigen knop *Wijzigingen opslaan*; opslaan in de ene tab laat de andere tabs ongemoeid. Onderaan staan het blok "Hulp nodig?" en een diagnoseblok. Het diagnoseblok bevat de versies van het thema, WordPress en PHP en een paar instellingen, zonder persoonsgegevens; kopieer het in een vraag om hulp.

### Beelden

| Instelling | Wat het doet | Standaard |
|---|---|---|
| Logo | Het logo linksboven. Zonder logo staat de naam van de site er als tekst, in de hoofdkleur. | Geen |
| Achtergrond logo tonen | Toont de stempel achter het logo. Werkt alleen bij het menutype "Menu bovenaan". | Uit |
| Standaard bannerbeeld | Achtergrond van de banner op categoriepagina's en op pagina's en berichten zonder eigen bannerbeeld. | Geen |

### Footer

| Instelling | Wat het doet | Standaard |
|---|---|---|
| Kop social media | De kop boven de iconen in de footer. | Leeg |
| Social media | Een lijst met per regel een naam, een icoon en een adres. Het icoon is een klasse van Font Awesome 5 Free, bijvoorbeeld `fab fa-instagram`, `fab fa-facebook-f`, `fab fa-youtube` of `fas fa-envelope`. Gebruik `fab` voor merken en `fas` voor andere iconen. Lege regels worden weggelaten. | Leeg |
| Copyright | De regel onderaan de footer, bijvoorbeeld "© Scouting Voorbeeld". | Leeg |
| Regel "Thema door Samen Slim Scouting" | Een kleine link onderaan de footer. Staat hij uit, dan is de footer gelijk aan die van scoutingnl 2020. | Aan |

### Menu

| Instelling | Wat het doet | Standaard |
|---|---|---|
| Menutype | *Menu bovenaan* (horizontaal) of *Menu aan de zijkant (uitschuifbaar)*. | Menu bovenaan |
| Notificatie: tekst en link | Een rood eerste menu-item, bijvoorbeeld "Inschrijven zomerkamp". Het verschijnt alleen als zowel tekst als link zijn ingevuld. | Leeg |
| Belicoon tonen en Telefoonnummer | Een telefoonicoon in het menu dat het nummer belt. | Uit |
| Mailicoon tonen en E-mailadres | Een mailicoon dat een mail opent. | Uit |
| Zoekicoon tonen en Zoekpagina | Een zoekicoon dat naar de gekozen pagina gaat. Kies een pagina met de template *Pagina met zoekformulier*. | Uit |

### Themakleuren

| Instelling | Keuzes | Standaard |
|---|---|---|
| Hoofdkleur | Groen, blauw, geel, rood, oranje, paars | Groen |
| Steunkleur | Groen, blauw, geel, rood, oranje, paars | Blauw |

### Diversen

| Instelling | Wat het doet | Standaard |
|---|---|---|
| Pagina niet gevonden | De pagina die bezoekers zien bij een adres dat niet bestaat (404). Zonder keuze toont het thema een korte standaardtekst. | Geen |
| Tegel-URL | De kaarttegels van het kaartblok. Vul alleen iets anders in als je een eigen tegelleverancier gebruikt. De URL begint met `https://` en bevat `{z}`, `{x}` en `{y}`. Een ongeldige of lege URL zet de standaard terug. | `https://tile.openstreetmap.org/{z}/{x}/{y}.png` |
| Updates via GitHub | Laat het thema naar nieuwe versies zoeken (hoofdstuk 14). | Aan |

## 6. Menu's

- **Locaties:** *Hoofdnavigatie* is het menu in de kop. *Footernavigatie* bestaat, net als in scoutingnl 2020, maar wordt nergens getoond.
- **Niveaus:** het hoofdmenu toont drie niveaus. Een dieper niveau verschijnt niet.
- **Menu bovenaan:** de items staan naast elkaar, met de submenu's eronder. Op een telefoon wordt het een menuknop.
- **Menu aan de zijkant:** een menuknop opent het menu als paneel. De knop werkt met muis, Enter en spatie, en Escape sluit het menu.
- **Notificatie en iconen:** zie hoofdstuk 5, tab Menu.

## 7. Pagina's, berichten en templates

Kies de template van een pagina rechts in de editor, onder *Pagina → Template*.

| Template | Gebruik |
|---|---|
| Standaard | Een gewone pagina met titel, banner en inhoud. |
| Homepagina | De voorpagina: geen titel, wel de slider of video (hoofdstuk 8). |
| Pagina met sidebar | Inhoud met rechts het widgetgebied *Sidebar-widgets*. |
| Pagina met zoekformulier | Inhoud met een zoekformulier eronder. Kies deze pagina als *Zoekpagina* bij het zoekicoon. |

- **Berichten** tonen de titel, de banner en de inhoud, zonder datum, auteur, tags of uitgelichte afbeelding, net als scoutingnl 2020.
- **Uitgelichte afbeelding van een pagina** staat boven de inhoud, binnen de breedte van de pagina.
- **Breedte van de inhoud:** elk blok op het hoogste niveau van een pagina staat in een container van hoogstens 1140 px breed. Gebruik voor een volle breedte de eigen blokken van het thema; die regelen hun breedte zelf.
- **Extra CSS** (*Weergave → Customizer → Extra CSS*) werkt zoals altijd. Gebruik de Engelse klassennamen van dit thema; oude Nederlandse namen uit scoutingnl 2020 werken niet meer.
- **SVG-afbeeldingen** mag alleen uploaden wie ongefilterde HTML mag plaatsen (normaal: beheerders), omdat een SVG scripts kan bevatten.

## 8. Banner en slider

Rechts in de blokeditor, onder *Bericht* of *Pagina*, staat het paneel **Banner** of **Slider**.

**Banner** (berichten en pagina's, behalve met de template *Homepagina*):

- *Banner tonen* aan of uit.
- *Achtergrondbeeld*: zonder eigen beeld gebruikt het thema het standaard bannerbeeld.
- *Kop*: de tekst op de banner.
- *Type*: Hoog (580 px) of Laag (380 px).

Categoriepagina's tonen altijd een lage banner met het standaard bannerbeeld. Kalenderitems hebben geen banner, net als in scoutingnl 2020.

**Slider** (pagina's met de template *Homepagina*; alleen zichtbaar als die pagina de voorpagina is):

- *Slider tonen* aan of uit.
- *Type Slider*: slides met elk een beeld en een kop. Bij meer dan één slide wisselen ze elke 5 seconden.
- *Type Video*: de video van het thema met een kop.

Wie met het toetsenbord door de pagina gaat, krijgt een knop *Pauzeren*. Bezoekers die in hun systeem "minder beweging" hebben ingesteld, zien geen wisselende slides en geen automatisch startende video.

## 9. Blokken

De blokken van het thema staan in de blokkenlijst onder **Samen Slim Scouting**, bovenaan.

### Callout

Een vlak in de hoofdkleur met de bewegende skyline. Links staat een afbeelding, rechts een titel, tekst en een knop.

- *Afbeelding*: kies een van de 10 iconen van het thema, of zet *Eigen beeld* aan en kies een afbeelding uit de mediabibliotheek.
- *Knop*: tekst, link en kleur (blauw, groen of zwart). Zonder link is er geen knop. Kies een andere kleur dan de hoofdkleur, anders valt de knop weg tegen de achtergrond.
- Links in de tekst zijn wit en onderstreept.

### Twee kolommen

Links een beeld met een kop erop, een korte tekst en een knop. Rechts een kop, opgemaakte tekst (alinea's, tussenkoppen, lijsten) en een knop.

- Kies het beeld rechts onder *Beeld*.
- De linkerknop heeft altijd de steunkleur; de rechterknop is blauw, groen of zwart. Zonder link is er geen knop.
- Op tablet en telefoon staan de kolommen onder elkaar.

### Featured items

Een optionele kop met daaronder een rij items. Ze staan naast elkaar zolang elk item minstens 300 px breed is; anders onder elkaar.

- Voeg een item toe met de **+** in het blok; verplaats of verwijder het met de werkbalk van het item.
- Elk item heeft een kop, een beeld (rechts onder *Beeld*), tekst en een knop in de steunkleur. Met een link wordt ook de kop een link.

### Nieuws items

Gekozen berichten in een vaste volgorde. Per bericht: de uitgelichte afbeelding met de datum erop, de titel, de eerste 25 woorden en "Lees meer". Bovenaan staat de naam van de categorie als link, onderaan een knop "Meer …".

- Kies rechts onder *Categorie* een categorie en onder *Berichten* de berichten. Typ om te zoeken; zet ze met de pijltjes in de goede volgorde.
- Alleen gepubliceerde berichten verschijnen. Van een bericht met een wachtwoord staat geen tekst.
- Een bericht zonder uitgelichte afbeelding krijgt een grijs vak.

### Kaart

Een kaart van OpenStreetMap, 400 px hoog, met een rode speld.

- Vul rechts onder *Locatie* een adres in en klik op *Zoek coördinaten*, of vul de breedte- en lengtegraad zelf in. Kies de zoom (1 tot 19).
- In de editor staat een vlak met de coördinaten en een link naar OpenStreetMap. De kaart zelf verschijnt op de site.
- Bezoekers zoomen met dubbelklikken, knijpen of het toetsenbord, niet met het muiswiel. Zo blijft de pagina gewoon scrollen.
- De kaart laadt pas als hij in beeld komt, en alleen op pagina's met een kaartblok. Zie hoofdstuk 16 voor de privacy.

### Activiteitenkalender

De komende activiteiten uit de kalenderitems: vanaf vandaag, de eerstvolgende bovenaan en uitgelicht, met de datum en de titel als link.

- Rechts onder *Instellingen*: de kop (leeg laten geeft "Komende activiteiten") en het aantal (1 tot 20, standaard 5).
- Zonder komende activiteiten staat er "Er zijn geen komende activiteiten.".

### Blokken van WordPress zelf

Alle gewone blokken werken. De editor toont de lettertypen, koppen en kleuren van de site, zodat je ziet wat je krijgt. Knoppen zonder eigen tekstkleur hebben witte tekst.

## 10. Kalenderitems

Activiteiten beheer je onder *Kalenderitems* in het beheermenu, onder Berichten.

1. Klik op *Nieuw kalenderitem*, vul titel en tekst in en eventueel een uitgelichte afbeelding.
2. Kies rechts in de zijbalk, onder **Datum activiteit**, de dag van de activiteit. Dat is niet de publicatiedatum erboven. Zonder datum staat het item niet in de kalender; het paneel klapt dan vanzelf open.
3. Publiceer.

Waar de items verschijnen:

| Adres | Wat |
|---|---|
| `/kalenderitems/` | De komende activiteiten, de eerstvolgende bovenaan, 30 per pagina. |
| `/kalenderitems/2027/` | De activiteiten van dat jaar. |
| `/kalenderitems/2027/07/` | De activiteiten van die maand. |
| `/kalenderitems/2027/07/14/` | De activiteiten van die dag. |
| `/kalenderitems/titel/` | Eén activiteit. |

Archieven gaan uit van de datum van de activiteit, niet van de publicatiedatum. Het kruimelpad is bijvoorbeeld "Home » Kalender » juli 2027". Kalenderitems kunnen categorieën en tags hebben.

Geven deze adressen "pagina niet gevonden", sla dan één keer *Instellingen → Permalinks* op.

## 11. Widgets

*Weergave → Widgets*. Er zijn twee widgetgebieden:

- **Footer-widgets:** de rechterkolom van de footer.
- **Sidebar-widgets:** naast de inhoud op pagina's met de template *Pagina met sidebar*.

De widgets van het thema:

- **Pagina's en berichten:** een titel, een subtitel en links naar gekozen pagina's en berichten, in een vaste volgorde. Kies ze in de keuzelijsten; na het opslaan verschijnen nieuwe lege regels, tot 20 links. In de lijst staan alle pagina's en de 100 nieuwste berichten. Alleen gepubliceerde pagina's en berichten verschijnen op de site.
- **Galerij:** een titel, een subtitel en kleine afbeeldingen (tot 40), elk met een link naar de grote afbeelding in een nieuw tabblad. Kies ze met *Afbeeldingen kiezen*. Vul in de mediabibliotheek bij elke afbeelding een alternatieve tekst in; anders gebruikt het thema de titel van de afbeelding.
- **Maandkalender:** een maandkalender met de kalenderitems. Een dag met een activiteit is een link naar die dag. Met de pijlen bladeren bezoekers tot twee jaar terug en vooruit. De titel is optioneel; de week begint op maandag. Dit vervangt de plugin *Scouting groepen Events calendar Widget*.

Ook de widgets van WordPress zelf werken, in beide gebieden.

## 12. Kleuren

De **hoofdkleur** bepaalt de links in de tekst, de paginatitel, de footer, de callout en de uitgelichte activiteit. De **steunkleur** bepaalt de links in het menu, het kruimelpad, "Lees verder" en de knoppen in de blokken. Elke combinatie van de zes kleuren werkt.

Let op de leesbaarheid. Niet elke kleur is als tekstkleur op wit goed leesbaar volgens de norm WCAG AA (4,5 : 1 voor gewone tekst):

| Kleur | Contrast met wit | Als tekst op wit |
|---|---|---|
| Paars | 7,8 : 1 | goed |
| Blauw | 5,9 : 1 | goed |
| Rood | 4,9 : 1 | goed |
| Groen | 3,2 : 1 | alleen grote tekst |
| Oranje | 2,3 : 1 | onvoldoende |
| Geel | 1,4 : 1 | onvoldoende |

Advies: kies voor de **steunkleur** (de menu-links) blauw, paars of rood. Groen, oranje en geel werken als hoofdkleur, maar dan zijn links in de tekst en witte tekst in de footer minder goed leesbaar. Geel als hoofdkleur geeft witte tekst op geel in de footer, wat nauwelijks leesbaar is. De volledige berekening staat in [contrast.md](contrast.md).

## 13. Kruimelpad, zoeken, archieven en 404

- **Kruimelpad:** op elke pagina behalve de voorpagina, zonder plugin. Bijvoorbeeld "Home » Ouder » Pagina", "Home » Titel" bij een bericht, "Je zocht naar x" bij zoeken en "404-fout: pagina niet gevonden". Ook met Yoast SEO actief toont het thema alleen zijn eigen kruimelpad.
- **Zoeken:** het zoekformulier staat op de pagina met de template *Pagina met zoekformulier*. De resultaten staan met een kleine afbeelding, 30 per pagina, met paginering boven de resultaten.
- **Archieven** (categorieën, tags, datum): kaarten met afbeelding, datum, titel, samenvatting en "Lees verder", met paginering.
- **404:** de pagina uit *Site-instellingen → Diversen → Pagina niet gevonden*, of anders een korte standaardtekst.

## 14. Updates

### Hoe het werkt

Het thema vraagt GitHub hoogstens twee keer per dag of er een nieuwe versie is in de repository <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme>. Dat gebeurt alleen tijdens de gewone updatecontrole van WordPress (in het beheer of via WP-Cron), nooit bij een bezoek aan de site. Een nieuwe versie verschijnt onder *Dashboard → Updates* en bij *Weergave → Thema's*. Klik op *Bijwerken*. Je instellingen en inhoud blijven staan.

Het thema gebruikt alleen een gepubliceerde release met de bijlage `samen-slim-scouting.zip`. Concepten en pre-releases slaat het over.

Elke release vermeldt welke versies van WordPress en PHP hij nodig heeft. Is de site daarvoor te oud, dan meldt WordPress dat bij de update en installeert het de update niet automatisch. Werk dan eerst WordPress of PHP bij (PHP via je hostingpartij).

### Eerste keer

Versies tot en met 2.0.37 zoeken niet naar updates. Heb je zo'n versie, installeer dan 2.1.0 of hoger één keer met de hand (hoofdstuk 3). Daarna gaan de updates vanzelf.

### Uitzetten

- *Site-instellingen → Diversen → Updates via GitHub* uitzetten, of
- in `wp-config.php`: `define( 'SSS_DISABLE_GITHUB_UPDATES', true );`.

Daarna update je met de hand: download de nieuwe zip en upload hem met *Vervang huidige door geüploade*.

### Automatische updates

WordPress kan thema-updates automatisch installeren (*Weergave → Thema's → thema → Automatische updates inschakelen*). Dat werkt ook voor dit thema. Wil je eerst zelf kijken, laat het dan uit.

### Veiligheid

- Het thema downloadt alleen van `https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/releases/download/…`, over HTTPS. WordPress controleert het certificaat.
- Er is geen controle met een checksum of handtekening. Wie schrijfrechten heeft op de repository, kan dus een release publiceren die sites installeren. Samen Slim Scouting beschermt de repository daarom met tweestapsverificatie en zo min mogelijk mensen met schrijfrechten.
- GitHub staat 60 anonieme aanvragen per uur per IP-adres toe. Op gedeelde hosting kan een andere site die limiet opmaken. De controle mislukt dan stil, en het thema probeert het 12 uur later opnieuw.

### Een update terugdraaien

WordPress kan een update niet terugdraaien. Installeer de vorige versie met de hand; alle versies staan bij de releases op GitHub. Maak vóór een update een back-up als de site belangrijk is.

## 15. Overstappen van scoutingnl 2020

Bestaande inhoud van scoutingnl 2020 werkt niet vanzelf in dit thema: de blokken, velden en instellingen hebben andere namen en een ander opslagformaat. De plugin **Samen Slim Scouting – Overstap** zet ze om. De plugin is alleen nodig voor de overstap, en kan daarna weg.

### Voorbereiden

1. **Maak een volledige back-up** van de site: bestanden en database, bijvoorbeeld via je hostingpartij. De wizard bewaart zelf ook de oude waarden, maar dat is geen volledige back-up.
2. Doe de overstap bij voorkeur eerst op een kopie van de site (een testsite of staging).
3. Laat de plugins van het oude thema (ACF Pro, Timber) voorlopig staan. De wizard heeft ze niet nodig, maar ze maken terugschakelen naar het oude thema mogelijk. Stap 9 ruimt ze aan het einde op.

### De plugin installeren

Activeer Samen Slim Scouting. Staat scoutingnl 2020 nog op de site, dan installeert en activeert het thema de plugin zelf. Lukt dat niet, bijvoorbeeld omdat de server FTP-gegevens vraagt of op een multisite, dan toont het thema een melding. Installeer de plugin dan met de hand: `samen-slim-scouting-migration.zip` staat als bijlage bij elke release op GitHub (*Plugins → Nieuwe plugin → Plugin uploaden*).

### De wizard

Open *Weergave → Overstappen*. **Stap 0** laat zien wat er op de site staat: instellingen, pagina's met oude blokken, kalenderitems, widgets en plugins. Doe daarna de stappen op volgorde. Klik bij elke stap eerst op **Voorbeeld**: dat laat zien wat er zou veranderen, zonder iets te wijzigen. Klik daarna op **Uitvoeren**.

| Stap | Wat er gebeurt |
|---|---|
| 1. Site-instellingen | Logo, banner, social media, copyright, menutype, notificatie, iconen en kleuren. Het menutype "normaal" wordt *Menu aan de zijkant*. De oude Font Awesome-klassen worden omgezet. |
| 2. Menu's, achtergrond en Extra CSS | Menu's komen op dezelfde plek, de aangepaste achtergrond en de Extra CSS gaan mee. Oude klassennamen in de Extra CSS worden gemeld. |
| 3. Paginatemplates | De templates Homepagina, Pagina met sidebar en Pagina met zoekformulier. |
| 4. Banner en slider per pagina | De banner van pagina's en berichten, en de slider of video van de voorpagina. |
| 5. Kalenderitems | De kalenderitems met hun datum. De adressen (`/kalenderitems/…`) blijven gelijk. |
| 6. Blokken in de inhoud | Featured items, Nieuws, Callout, Twee kolommen en Google Map worden de blokken van het thema (Google Map wordt Kaart). Het lege blok Activiteitenkalender verdwijnt. Dit gebeurt in delen van 20 pagina's, met een voortgangsmelding. |
| 7. Widgets | *ACF Pagina's en berichten* wordt *Pagina's en berichten*, *ACF Gallery* wordt *Galerij*, en de widget van de kalenderwidget-plugin wordt *Maandkalender*, zonder titel. Elke widget komt op dezelfde plek. |
| 8. Overige onderdelen | Klassen `scoutingnl-gf-*` in formulieren van Gravity Forms worden `sss-gf-*`. Pagina's met oude klassennamen in de tekst worden gemeld, niet aangepast. |
| 9. Plugins opruimen | Zie hieronder. |

Bij stap 1 tot en met 5 staat het vinkje *Ook overschrijven wat in het nieuwe thema al is ingesteld*. Zonder dat vinkje laat de wizard waarden staan die je in het nieuwe thema al had ingesteld.

Een stap opnieuw uitvoeren is bedoeld om veilig te zijn: wat al is omgezet, slaat de wizard over en meldt hij als "Overgeslagen".

### Stap 9: plugins opruimen

De wizard toont de plugins die alleen het oude thema nodig had: ACF of ACF Pro, Timber, Plugin Update Checker en de kalenderwidget-plugin. Per plugin staat een advies. Yoast SEO staat er ook, met het advies hem te houden: die beheert ook de SEO-titels, beschrijvingen en de sitemap.

- **Niets is vooraf aangevinkt.** Vink aan wat weg mag.
- De wizard controleert per plugin of hij weg kan. Staat er "Kan nu niet weg", dan is er geen vinkje. Dat gebeurt als:
  - er nog oude blokken in de inhoud staan;
  - de site eigen ACF-veldgroepen heeft;
  - een andere actieve plugin hem nodig heeft;
  - de kalenderwidget nog in een widgetgebied staat.
- Zijn niet alle stappen 1 tot en met 7 uitgevoerd, dan vink je aan dat je die bewust overslaat.
- **Deactiveren** is terug te zetten: *Deze stap terugzetten* activeert de plugins weer.
- **Definitief verwijderen** is een aparte knop, alleen voor plugins die al uit staan, en is niet terug te zetten. ACF Pro moet je dan met je eigen licentie opnieuw installeren. Doe dit pas als de site een tijdje goed werkt.

### Terugzetten

Vóór elke wijziging bewaart de wizard de oude waarden in een eigen back-up.

- **Deze stap terugzetten** zet één stap terug.
- **Alles terugzetten** zet alle stappen terug, in omgekeerde volgorde.
- Heb je een pagina na de overstap zelf gewijzigd, dan zet de wizard hem alleen terug als je hem aanvinkt. Zo verlies je geen nieuw werk.
- **Back-up downloaden** bewaart de back-up als bestand; **Back-up terugzetten uit bestand** leest hem weer in, bijvoorbeeld na het opnieuw installeren van de plugin.
- **Back-up verwijderen** wist de back-up. Daarna kan de wizard niets meer terugzetten.

### Afronden

Werkt alles, dan kan de plugin weg: *Plugins → Overstap deactiveren → Verwijderen*. Daarbij verdwijnen zijn back-up en zijn eigen gegevens; de instellingen en inhoud van het thema blijven. Download de back-up eerst als je hem wilt bewaren. Het oude thema scoutingnl 2020 kun je daarna ook verwijderen.

### Wat anders is of zelf moet

- Inhoud met blokken die de wizard niet kent of die beschadigd zijn, blijft staan en komt in het verslag van stap 6. Opmaak die niet in een alinea of lijst past (bijvoorbeeld een tabel), komt in een blok *Eigen HTML*.
- Oude klassennamen die je zelf in de tekst hebt gezet (bijvoorbeeld `titel` of `knop`), vervangt de wizard niet; stap 8 noemt de pagina's.
- Geneste blokken (bijvoorbeeld kolommen in kolommen) springen op tablet en telefoon niet meer per niveau extra in, en knoppen in een kolom staan niet meer over de volle breedte. Alleen blokken op het hoogste niveau krijgen de omwikkeling van het thema.
- Het kruimelpad kwam in het oude thema van Yoast SEO. Dit thema heeft een eigen kruimelpad met dezelfde opbouw en Nederlandse teksten.
- De instelling *Pagina niet gevonden* werkte in het oude thema niet en wordt niet overgenomen. Kies de pagina zo nodig opnieuw.
- De shortcode `[gallery]` doet niets, net als in het oude thema.
- De pagina's worden in standards mode getoond; het oude thema gebruikte quirks mode. Op korte pagina's kan de footer daardoor iets hoger staan, en onder een losse afbeelding kan een paar pixels extra ruimte komen.

## 16. Privacy en externe aanroepen

Het thema laadt geen bestanden van andere servers: lettertypen, iconen en scripts (ook Leaflet voor de kaart) zitten in het thema. Er is geen tracking en er zijn geen aanroepen naar samenslimscouting.nl. Drie aanroepen blijven over:

- **Kaarttegels:** op een pagina met een kaartblok haalt de browser van de bezoeker de tegels op bij de tegelserver, standaard `tile.openstreetmap.org`. Dat gebeurt pas als de kaart in beeld komt. De tegelserver ziet het IP-adres van de bezoeker. De OpenStreetMap-tegels zijn gratis voor gewoon gebruik, onder het [tegelbeleid van OpenStreetMap](https://operations.osmfoundation.org/policies/tiles/). Een drukbezochte site kan een eigen of betaalde tegelleverancier nodig hebben.
- **Adres zoeken:** de knop *Zoek coördinaten* in het kaartblok vraagt het adres op bij Nominatim van OpenStreetMap. Dat gebeurt alleen na een klik in de editor, nooit voor bezoekers.
- **Updatecontrole:** de server vraagt GitHub naar de nieuwste release (hoofdstuk 14). GitHub ziet het IP-adres van de server en de themaversie, geen gegevens van bezoekers.

Noem de kaarttegels in je privacyverklaring als je het kaartblok gebruikt. De volledige tabel staat in [external-calls.md](external-calls.md).

## 17. Toegankelijkheid

- Menu, menuknop en slider werken met het toetsenbord; de menuknop sluit met Escape.
- De slider heeft een pauzeknop voor toetsenbordgebruikers en respecteert "minder beweging".
- Afbeeldingen in de galerij, het logo en de iconen hebben een alternatieve tekst of zijn verborgen voor schermlezers als ze alleen versiering zijn. Vul zelf de alternatieve tekst van je afbeeldingen in de mediabibliotheek in.
- De maandkalender en de kaart hebben beschrijvende labels voor schermlezers.
- Tekst die alleen voor schermlezers bedoeld is, staat verborgen op het scherm.
- Let bij de kleurkeuze op het contrast (hoofdstuk 12).

## 18. Snelheid en caching

- Lettertypen en iconen worden zelf gehost, met `font-display: swap`.
- Afbeeldingen laden pas als ze in beeld komen (`loading="lazy"`) en hebben afmetingen, zodat de pagina niet verspringt.
- Scripts laden alleen waar ze nodig zijn: de kaart alleen bij een kaartblok, de slider alleen op de voorpagina.
- Er is geen jQuery nodig.
- Gebruik je een plugin voor paginacaching, dan kunnen de maandkalender en de activiteitenkalender tot het legen van de cache een eerdere dag als "vandaag" tonen. Stel de cache zo nodig in op hoogstens een dag.

## 19. Vertalen

Het thema is Nederlands. Alle teksten zijn vertaalbaar via het sjabloon `languages/samen-slim-scouting.pot` (tekstdomein `samen-slim-scouting`); de overstap-plugin heeft een eigen sjabloon (`samen-slim-scouting-migration`). Maak met bijvoorbeeld Poedit een `.po`- en `.mo`-bestand, zoals `samen-slim-scouting-en_US.mo`, en zet dat in `wp-content/languages/themes/`. Daar blijft het staan bij een update van het thema.

## 20. Voor ontwikkelaars

### Filters en constanten

| Naam | Soort | Wat |
|---|---|---|
| `sss_footer_credit` | filter | Tekst en link van de regel "Thema door Samen Slim Scouting". Geeft het filter een lege tekst terug, dan verdwijnt de regel. |
| `sss_updater_repo` | filter | De GitHub-repository (`eigenaar/naam`) waar het thema naar updates zoekt, bijvoorbeeld voor een eigen kopie. |
| `SSS_DISABLE_GITHUB_UPDATES` | constante | `true` in `wp-config.php` zet de updatecontrole uit. |

Voorbeeld, in een eigen plugin:

```php
add_filter( 'sss_footer_credit', function ( $credit ) {
	$credit['text'] = 'Website door Scouting Voorbeeld';
	$credit['url']  = 'https://voorbeeld.nl';
	return $credit;
} );
```

### Gegevens

- Instellingen: de optie `sss_settings`.
- Banner en slider: de post-meta `sss_banner` en `sss_slider`.
- Kalenderitems: het posttype `sss_event`, met de datum in de post-meta `sss_event_date` (`Ymd`).
- Blokken: de namespace `sss/` (bijvoorbeeld `sss/callout`).
- Widgets: `sss_links`, `sss_gallery` en `sss_month_calendar`.
- CSS-klassen zijn Engels. De vertaling van de oude namen staat in [class-mapping.md](class-mapping.md), en de bewuste verschillen met de markup van scoutingnl 2020 in [markup-parity.md](markup-parity.md).

### Zelf bouwen of aanpassen

De broncode, het bouwen en het maken van een release staan in de [README](../README.md) en in [releasing.md](releasing.md). Wijzig het thema liever niet rechtstreeks op een site: een update overschrijft de bestanden. Gebruik Extra CSS, een eigen plugin met de filters hierboven, of een eigen kopie met een eigen repository (filter `sss_updater_repo`).

## 21. Merk, licentie en herkomst

- De code valt onder de GNU General Public License, versie 2 of later.
- Het logo en de naam Samen Slim Scouting zijn eigendom van Samen Slim Scouting B.V. en vallen niet onder die licentie. Ze staan alleen in de themakop, de instellingenpagina, de miniatuur van het thema en de optionele footerregel, niet in de inhoud van je site.
- De afbeeldingen, de video en het lettertype UrbanJungle komen uit scoutingnl 2020 van Scouting Nederland; de andere lettertypen en iconen (Poppins, Roboto Slab, Font Awesome Free) hebben een vrije licentie. Zie `ATTRIBUTION.md` in het thema.
- Het thema is een doorontwikkeling van "scoutingnl 2020", oorspronkelijk gemaakt door RWW voor Scouting Nederland. Hoe het tot stand kwam, staat in [ontstaan.md](ontstaan.md).

## 22. Problemen oplossen

**`/kalenderitems/` geeft "pagina niet gevonden".** Sla *Instellingen → Permalinks* één keer op.

**Er verschijnt geen update.** Controleer:
- of *Updates via GitHub* aan staat;
- of je versie 2.1.0 of hoger hebt;
- of de nieuwe release al op GitHub staat.

Het thema onthoudt de laatste controle 12 uur. Een instelling opslaan op de pagina Site-instellingen wist die cache; klik daarna op *Dashboard → Updates → Opnieuw controleren*.

**Na een handmatige installatie mist het thema stijlen of staat er een tweede thema.** Je hebt waarschijnlijk de broncode-zip van GitHub geüpload. Verwijder dat thema en installeer de bijlage `samen-slim-scouting.zip`.

**Het thema laadt niet en toont een melding over PHP of WordPress.** De server is te oud; zie hoofdstuk 2.

**De overstap-plugin werd niet geïnstalleerd.** De server vraagt FTP-gegevens, of het is een multisite. Installeer de plugin met de hand (hoofdstuk 15).

**Na de overstap ziet een pagina er anders uit.** Bekijk het verslag van stap 6 en stap 8. Zet de stap zo nodig terug, pas de pagina aan in het oude thema, en voer de stap opnieuw uit.

**Iets anders.** Zet in `wp-config.php` tijdelijk `define( 'WP_DEBUG', true );` en `define( 'WP_DEBUG_LOG', true );` en kijk in `wp-content/debug.log`. Stuur de regels van het thema samen met het diagnoseblok van de instellingenpagina mee in je vraag.

## 23. Bekende beperkingen

Het thema en de overstapwizard zijn getest op een kopie van een echte scoutingsite (zie [ontstaan.md](ontstaan.md)). Deze onderdelen zijn niet in gebruik getest:

- een vertaling (`.po`/`.mo`) op een site;
- Gravity Forms: de hulpklassen `sss-gf-*` (de plugin stond niet op de testsite);
- gebruik met een schermlezer: toegankelijkheid is in de code nagelopen en in de browser gemeten;
- multisite en automatische thema-updates;
- het bewerken van widgets in de voorvertoning van de Customizer.

De updatecontrole via GitHub is op de testsite getest zonder repository (de instelling, de diagnose en dat er dan niets gebeurt). Een echte update via een release is pas mogelijk na de publicatie van de repository en is nog niet getest.

## 24. Ondersteuning

Mail naar info@samenslimscouting.nl of kijk op <https://samenslimscouting.nl>. Een fout of wens kun je ook melden als *Issue* op GitHub: <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/issues>. Stuur bij een probleem het diagnoseblok van *Site-instellingen* mee.
