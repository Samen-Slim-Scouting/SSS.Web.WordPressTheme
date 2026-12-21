# Samen Slim Scouting: WordPress-thema

Een WordPress-thema voor scoutingverenigingen, aangeboden door [Samen Slim Scouting](https://samenslimscouting.nl). Het thema ziet eruit en werkt zoals het Scouting Nederland-thema "scoutingnl 2020", maar vereist geen enkele plugin.

> **Status: in ontwikkeling (fase 1 van 5).** Deze versie bevat het skelet: instellingen, menu's, kleuren, de templates voor pagina's, berichten, archieven, zoeken en 404, en de footer. Banner, slider, kruimelpad, de zes blokken, kalenderitems en de widgets volgen in de volgende fasen.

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
- **Diversen:** pagina voor "niet gevonden" (404) en de tijdelijke weergavemodus.

### Weergavemodus (tijdelijk)

Het oude thema liet de browser in "quirks mode" werken. Dit thema gebruikt standaard geldige HTML5 (`modern`). Met de modus `compatibel` gedraagt de browser zich weer zoals bij het oude thema, zodat je beide kunt vergelijken. **Deze schakelaar is een tijdelijk testmiddel en verdwijnt zodra er een keuze is gemaakt.**

## Overstappen van scoutingnl 2020

Wat gelijk blijft: het uiterlijk, de kleurcombinaties, de menutypen, de instellingen en (vanaf fase 3) dezelfde zes blokken.

Wat **niet** automatisch meegaat:

- De blokken en velden hebben andere namen en een ander opslagformaat. Bestaande inhoud met `acf/*`-blokken, de ACF-instellingen ("Site Settings") en de velden per pagina (banner, slider) worden **niet** overgenomen. Stel ze in dit thema opnieuw in.
- Het thema is dus geen drop-in-vervanging. Een migratiescript valt buiten dit thema.
- **Extra CSS** (*Weergave → Customizer → Extra CSS*) bewaart WordPress per thema. Gebruikte je die in het oude thema (bijvoorbeeld voor eigen klassen als vinkjes in lijsten of schaduw op afbeeldingen), kopieer de CSS dan vóór het wisselen en plak hem daarna in de Customizer van dit thema. Anders verdwijnt die opmaak.
- Geneste blokken (bijvoorbeeld kolommen in kolommen) springen op tablet en mobiel niet meer per niveau extra in, en knoppen in een kolom worden niet meer over de volle breedte getoond. Alleen bovenliggende blokken krijgen de omwikkeling `gb-standard container no-padding`.
- Het kruimelpad kwam in het oude thema van Yoast SEO; dit thema heeft een eigen kruimelpad (vanaf fase 2).
- Gravity Forms-hulpklassen heten nu `sss-gf-name`, `sss-gf-email`, `sss-gf-address`, `sss-gf-city`, `sss-gf-country` en `sss-gf-html` (was `scoutingnl-gf-…`).
- Social-media-iconen: Font Awesome 5 Free, stijlen `fas` (solid) en `fab` (brands).
- De shortcode `[gallery]` doet niets, net als in het oude thema.

## Privacy en externe aanroepen

Het thema laadt geen bestanden van andere servers: lettertypen, iconen en scripts staan in het thema zelf. Er is geen tracking. Latere fasen voegen een kaart (OpenStreetMap-tegels, alleen op pagina's met een kaartblok) en een updatecontrole via GitHub toe; die staan dan hier beschreven.

## Ondersteuning

Mail naar info@samenslimscouting.nl of kijk op https://samenslimscouting.nl.

## Licentie

De code valt onder de GNU General Public License, versie 2 of later (zie [LICENSE](LICENSE)). Het logo en de naam Samen Slim Scouting vallen daar niet onder (zie [assets/brand/README.md](assets/brand/README.md)).

© 2026 Samen Slim Scouting B.V. (KvK 42133615)
