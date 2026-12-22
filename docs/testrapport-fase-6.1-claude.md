# Testrapport fase 6.1: overstap-plugin, eerste deel (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.30 (met herstel 6.1.1), plugin *Samen Slim Scouting – Overstap* 1.0.0. Testplan: `testplan-fase-6.1.md`.

Uitgangssituatie (vooraf vastgelegd als momentopname, na afloop vergeleken): Samen Slim Scouting actief, de plugin actief met een lege back-up en zonder uitgevoerde stappen. Site-instellingen o.a. logo 179, `menu-top`, `green-main` / `blue-support`; hoofdmenu op *Hoofdmenu*, footermenu leeg; geen Extra CSS in dit thema; achtergrond wit; pagina 24 (homepage) met template `home.php` van het oude thema. `debug.log` voor en na: 55678 bytes.

Stap 1 van het testplan (installatie door het thema) was al gedaan door de gebruiker en getest in `testrapport-fase-6.1.1-claude.md`. Stap 8.4 (site zonder oude thema) is niet uitgevoerd: daarvoor moet het oude thema van de site.

## Resultaat

Alle uitgevoerde stappen geslaagd, met één bevinding: **B1**, het gedownloade back-upbestand is op deze site niet in te lezen.

| Stap | Uitkomst |
|---|---|
| 2. Stap 0 | Geslaagd. Oude thema scoutingnl 2020 1.7.10; 17 ACF-opties; 1 menulocatie; Extra CSS ja; 1 pagina met een oude template; 0 banners, 30 pagina's met een slider; 0 kalenderitems, 0 oude blokken, 0 oude widgets; plugins ACF Pro (niet actief), Plugin Update Checker (niet actief), Scouting groepen Events calendar Widget, Timber, Yoast SEO. Stap 4–9 melden "Volgt in een volgende versie van de plugin." Het vinkje voor een eigen back-up staat er. |
| 3.1 Voorbeeld stap 1 | Geslaagd. Hoofdkleur `green-main → blue-main`, steunkleur `blue-support → green-support`; logo "al ingesteld, niet overschreven"; waarschuwing *Zoekpagina: de gekozen pagina bestaat niet of is niet gepubliceerd*. De instellingen bleven ongewijzigd. |
| 3.2–3.3 Uitvoeren stap 1 | Geslaagd. Alleen de twee kleuren veranderden; de voorkant toont `blue-main green-support`, net als www. Copyright, social media en notificatietekst zijn ook op www leeg, en het menutype is daar ook `menu-top`. |
| 3.4 Eigen wijziging | Geslaagd. Hoofdkleur met de hand op rood, stap 1 zonder vinkje: rood blijft ("al ingesteld …, niet overschreven"). Met het vinkje: `red-main → blue-main` en het logo wordt dat van www (`Beeldmerk-SC-vector.svg`). |
| 4. Stap 2 | Geslaagd. "Aangepaste achtergrond: 1 instelling", "Extra CSS: 109 regels toegevoegd". De Extra CSS van www (2161 tekens) staat precies één keer onder `/* Overgenomen van scoutingnl 2020 */`; een tweede keer uitvoeren: "Er is niets om te zetten", de CSS blijft gelijk. Achtergrond gelijk aan www. Hoofdmenu stond al op *Hoofdmenu*; het oude thema had geen footermenu. |
| 5. Stap 3 | Geslaagd. Pagina 24 krijgt *Homepagina* (`page-templates/homepage.php`); de inhoud is als op www. De slider van de homepage ontbreekt nog: dat is stap 4 (fase 6.2). |
| 6.1 Stap terugzetten | Geslaagd. "Teruggezet: 1"; pagina 24 weer `home.php`; kaart toont "teruggezet op …". |
| 6.2 Conflict | Geslaagd. Na een titelwijziging van pagina 24 toont de wizard de pagina in de lijst "Deze pagina's zijn na de overstap gewijzigd …", niet aangevinkt. Zonder vinkje: "Teruggezet: 0" en de pagina onder "Niet teruggezet (later gewijzigd)"; de template blijft nieuw. Met vinkje: "Teruggezet: 1". |
| 6.3 Alles terugzetten | Geslaagd. "Teruggezet: 3". Instellingen, menulocaties, Extra CSS, achtergrond en templates precies gelijk aan de begintoestand. De melding "Alles is teruggezet … Naar Thema's" staat er. |
| 7.1 Downloaden | Geslaagd met bevinding **B1**: het bestand bevat de back-up, maar begint met een PHP-melding van Timber (zie onder). |
| 7.2 Verwijderen | Geslaagd. "De back-up is verwijderd. Terugzetten kan niet meer."; de knop *Deze stap terugzetten* is weg. |
| 7.3 Inlezen | Geslaagd met een opgeschoonde kopie: "De back-up is ingelezen …", stap 1 weer terug te zetten en teruggezet. **Het ongewijzigde gedownloade bestand** geeft "Dit is geen back-upbestand van deze plugin." (B1). |
| 7.4 Verkeerd bestand | Geslaagd. Willekeurige JSON: "Dit is geen back-upbestand van deze plugin."; back-up van een andere site: "Dit back-upbestand hoort bij een andere site." Er veranderde niets. |
| 8.1 Verwijderen | Geslaagd. Deactiveren en verwijderen zonder fout. Met een gevulde back-up (1 waarde) verwijderd en opnieuw geïnstalleerd: back-up leeg en geen stapmarkeringen meer, dus tabel en opties zijn opgeruimd; de instellingen van het thema bleven staan. |
| 8.2 Niet opnieuw | Geslaagd. Na drie beheerpagina's geen plugin en geen melding van het thema. |
| 8.3 Losse zip | Geslaagd. `samen-slim-scouting-migration.zip` installeert ("Plugin succesvol geïnstalleerd"), activeert, en de wizard opent met voettekst. |
| 9. Fouten | Geslaagd. `debug.log` ongewijzigd; geen fouten van thema of plugin in de console (wel een melding van WordPress zelf over een paginaovergang op *Plugins*). |

## Bevinding

**B1. Gedownloade back-up niet in te lezen als PHP-meldingen op het scherm staan.** Op de testsite staat het tonen van PHP-meldingen aan. De plugin Timber geeft bij elke aanvraag een melding "Deprecated: Creation of dynamic property Timber\Integrations::$wpml …". Bij `admin-post.php` (de download) zet WordPress het tonen van meldingen niet uit, anders dan bij AJAX. Daardoor staat die melding vóór de JSON in het bestand. Inlezen van dat bestand geeft "Dit is geen back-upbestand van deze plugin." De back-up zelf is in orde. Voorstel: bij de download eerst de uitvoerbuffers leegmaken, en bij het inlezen tekst vóór de eerste `{` negeren (voor al gedownloade bestanden).

## Opmerkingen (geen fout van de plugin)

- Dezelfde Timber-melding staat bovenaan de voorkant van de site. Die komt van de plugin Timber, niet van het thema. Stap 9 van de wizard (fase 6.5) biedt aan Timber te verwijderen.
- De waarschuwing *Zoekpagina … bestaat niet of is niet gepubliceerd* is terecht: het oude thema verwees naar een pagina die er niet (meer) is. Het zoekicoon staat op www uit.

## Blijvende wijzigingen door deze test

- Pagina 24 heeft twee revisies erbij (22-12-2026, 11:42 GMT: één met de titel "… (test)", één met de oorspronkelijke titel), en de wijzigingsdatum is 11:42 GMT. Inhoud, titel en template zijn als vooraf. WordPress staat het verwijderen van revisies via de REST API niet toe; verwijder ze zo nodig met de hand.
- De plugin is twee keer verwijderd en opnieuw geïnstalleerd vanuit `dist/samen-slim-scouting-migration.zip` (dezelfde versie 1.0.0 als in het thema). Hij is actief, met een lege back-up, zoals vooraf.
- De gekozen kleuren zijn na de test met de hand teruggezet op `green-main` / `blue-support` (zoals vooraf); de instellingen zijn gelijk aan de begintoestand.
