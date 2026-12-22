# Samen Slim Scouting: WordPress-thema

Een WordPress-thema voor scoutinggroepen, aangeboden door [Samen Slim Scouting](https://samenslimscouting.nl). Het thema ziet eruit en werkt zoals het thema "scoutingnl 2020" van Scouting Nederland, maar heeft geen enkele plugin nodig.

**De volledige handleiding staat op GitHub:** <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/blob/main/docs/handleiding.md>

## Wat het thema bevat

- Instellingen onder *Weergave → Site-instellingen*: logo, bannerbeeld, footer en social media, menutype, notificatie en iconen, hoofd- en steunkleur (elk zes kleuren), 404-pagina, kaarttegels en updates.
- Twee menutypen (bovenaan of aan de zijkant), banner per pagina, slider of video op de voorpagina, en een kruimelpad.
- Zes blokken: Callout, Twee kolommen, Featured items, Nieuws items, Kaart (OpenStreetMap) en Activiteitenkalender.
- Kalenderitems met archieven per jaar, maand en dag.
- Drie widgets: Pagina's en berichten, Galerij en Maandkalender.
- De templates Homepagina, Pagina met sidebar en Pagina met zoekformulier, en zoeken, archieven en 404.
- Updates via GitHub onder *Dashboard → Updates*.
- Een overstapwizard voor sites die nu scoutingnl 2020 gebruiken.

## Eisen

- WordPress 7.0 of hoger.
- PHP 8.0 of hoger.

Bij een te oude versie laadt het thema niet en toont het een melding in het beheer.

## Installeren

1. Download `samen-slim-scouting.zip` bij de [nieuwste release](https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/releases/latest).
2. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en klik op *Nu installeren*.
3. Activeer het thema.
4. Stel het thema in onder *Weergave → Site-instellingen*, en het hoofdmenu onder *Weergave → Menu's* (locatie "Hoofdnavigatie").

Daarna verschijnen nieuwe versies vanzelf onder *Dashboard → Updates*. Uitzetten kan onder *Site-instellingen → Diversen → Updates via GitHub* of met `define( 'SSS_DISABLE_GITHUB_UPDATES', true );` in `wp-config.php`.

## Overstappen van scoutingnl 2020

Bestaande inhoud van scoutingnl 2020 werkt niet vanzelf in dit thema. Staat het oude thema op de site, dan installeert dit thema de plugin *Samen Slim Scouting – Overstap*. Die zet onder *Weergave → Overstappen* in negen stappen de instellingen, pagina's, blokken, kalenderitems en widgets om, met een eigen back-up en de mogelijkheid elke stap terug te zetten. Maak vooraf altijd een volledige back-up van de site. Zie de handleiding, hoofdstuk 15.

## Privacy

Het thema laadt geen bestanden van andere servers en heeft geen tracking. De enige externe aanroepen zijn de kaarttegels van OpenStreetMap (alleen op pagina's met een kaartblok), het opzoeken van een adres in de editor (alleen na een klik), en de updatecontrole van de server bij GitHub. Zie de handleiding, hoofdstuk 16.

## Vertalen

De teksten zijn Nederlands en vertaalbaar via `languages/samen-slim-scouting.pot` (tekstdomein `samen-slim-scouting`). Zet een vertaling in `wp-content/languages/themes/`.

## Herkomst

Doorontwikkeling van het thema "scoutingnl 2020", oorspronkelijk gemaakt door RWW voor Scouting Nederland. Het is geen child theme: het thema staat los en heeft het oude thema niet nodig. De code is opnieuw geschreven, zonder ACF, Timber, Yoast, Plugin Update Checker of TGM Plugin Activation. De bronnen van afbeeldingen en lettertypen staan in [ATTRIBUTION.md](ATTRIBUTION.md). Wat er per versie veranderde, staat in [CHANGELOG.md](CHANGELOG.md).

## Ondersteuning

Mail naar info@samenslimscouting.nl of kijk op https://samenslimscouting.nl. Fouten en wensen kun je ook melden op <https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/issues>.

## Licentie

De code valt onder de GNU General Public License, versie 2 of later (zie [LICENSE](LICENSE)). Het logo en de naam Samen Slim Scouting vallen daar niet onder (zie [assets/brand/README.md](assets/brand/README.md)).

© 2026 Samen Slim Scouting B.V. (KvK 42133615)
