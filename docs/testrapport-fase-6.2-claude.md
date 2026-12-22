# Testrapport fase 6.2: overstap-plugin 1.1.0, stap 4 en 5 (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.32 en plugin *Samen Slim Scouting – Overstap* 1.1.0, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.2.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken): Samen Slim Scouting actief; plugin actief met een lege back-up; kleuren `green-main` / `blue-support`; hoofdmenu op *Hoofdmenu*; pagina 24 met template `home.php`; widgetgebieden *Sidebar* `block-2..4`, *Footer* `block-10`, inactief `block-9, 5, 6`. `debug.log` voor en na: 55678 bytes.

## Resultaat

Stap 4 en 5 van de wizard werken zoals bedoeld. Eén bevinding, **B1**: de slider is op de testsite niet te zien. De oorzaak ligt niet bij het thema of de plugin, maar bij een PHP-melding van de plugin Timber die de pagina in quirks mode zet (zie onder).

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Thema 2.0.32, plugin 1.1.0, actief. |
| 1.2 Wizard | Geslaagd. Stap 4 en 5 hebben een beschrijving en de knoppen *Voorbeeld* en *Uitvoeren*. Stap 0: *Pagina's met een slider* 1 (was 30, door revisies). |
| 2. Testinhoud | Geslaagd, met een aanpassing. Banners: pagina "Test banner hoog" (beeld 335, kop "Testkop", hoog), bericht "Test banner laag" (beeld 999999, laag), pagina "Test banner leeg" (alleen tonen = 0). Kalenderitems: het oude thema 10 seconden actief gezet, drie items van het type `kalenderitems` gemaakt (item 1 met categorie), daarna Samen Slim Scouting weer actief; widgets en menulocaties bleven gelijk. Het veld `datum` kon niet onder het oude thema worden gezet (zie opmerkingen); het is daarna toegevoegd door de items met stap 5 om te zetten, het veld toe te voegen en stap 5 terug te zetten. |
| 3.1 Voorbeeld stap 4 | Geslaagd. "Test banner hoog: hoge banner", "Test banner laag: lage banner", homepagina "slider met 2 dia's". Waarschuwingen: bannerbeeld van "Test banner laag" bestaat niet; 1 andere pagina heeft slidergegevens zonder de template *Homepagina* (niet overgenomen); "Voer ook stap 3 uit". "Test banner leeg" ontbreekt terecht. |
| 3.2 Uitvoeren | Geslaagd voor de gegevens. Na stap 3 en 4: `sss_slider` van de homepagina met de twee dia's van www in dezelfde volgorde (foto1 "Contributie facturen? Zo gepiept", foto2 "Kamp facturen? Zo gepiept"). "Test banner hoog" toont een hoge banner met beeld en "Testkop"; "Test banner laag" een lage banner zonder beeld. **B1:** de slider staat in de HTML maar is niet te zien. |
| 3.3 Eigen kop | Geslaagd. Kop via het documentpaneel op "Eigen kop"; stap 4 opnieuw zonder vinkje: alle drie "al ingesteld in het nieuwe thema, niet overschreven"; de kop blijft "Eigen kop". |
| 3.4 Terugzetten | Geslaagd. Conflictlijst met "Test banner hoog". Zonder vinkje: "Teruggezet: 2", "Test banner hoog" blijft; banner van "Test banner laag" en de slider weg. Opnieuw met vinkje: "Teruggezet: 1", ook die banner weg. |
| 4.1 Voorbeeld stap 5 | Geslaagd. "Test kalender 1: 29-12-2026", "Test kalender 2", "Test kalender 3"; waarschuwingen *ongeldige datum "20261341"*, *geen datum*, en dat de plugin *Scouting groepen Events calendar Widget* daarna geen activiteiten meer toont. |
| 4.2 Uitvoeren | Geslaagd. De drie items zijn `sss_event` en staan onder *Kalenderitems*; item 1 heeft `sss_event_date` 20261229 en zijn categorie. `/kalenderitems/test-kalender-1/` werkt (200, kruimelpad "Home » Kalender » Test kalender 1"). Item 1 staat in het kalenderarchief (29.12.2026) en in het dagarchief `/kalenderitems/2026/12/29/`. |
| 4.3 Terugzetten | Geslaagd. "Teruggezet: 3"; de items zijn niet meer als `sss_event` te vinden en stap 0 telt weer 3 oude kalenderitems. Bij items die na de overstap waren gewijzigd, toonde de wizard ze in de conflictlijst; met vinkje werden ze teruggezet. |
| 5.1 Alles terugzetten | Geslaagd. "Teruggezet: 5"; instellingen, menulocaties, Extra CSS, achtergrond en templates gelijk aan vooraf. |
| 5.2 Opruimen | Geslaagd. Testpagina's, testbericht en de drie kalenderitems definitief verwijderd; back-up verwijderd. |
| 5.3 Fouten | Geslaagd. `debug.log` ongewijzigd; geen fouten in de browserconsole op de wizardpagina. |

## Bevinding

**B1. Slider op de testsite niet zichtbaar (oorzaak: PHP-melding vóór de doctype).** Op de testsite staat het tonen van PHP-meldingen aan, en de plugin Timber geeft bij elke aanvraag "Deprecated: Creation of dynamic property Timber\Integrations::$wpml …". Die melding komt vóór `<!DOCTYPE html>`, waardoor de browser de pagina in quirks mode (`BackCompat`) toont. Daarin wordt de rij van de slider in de paginagrid 0 px hoog, en de inhoud ligt over de slider. Lokaal nagebouwd met de CSS van het thema: in de normale modus is de slider zichtbaar (380 px op 1440 breed, 320 px op 375 breed, met korte en lange inhoud); met de melding vooraan klapt hij in. Een CSS-aanpassing lost dat in quirks mode maar half op, dus het thema is niet aangepast. Op een site die geen PHP-meldingen toont, of zonder Timber (stap 9 van de wizard), treedt dit niet op. Voorstel: zet op de testsite het tonen van meldingen uit (`WP_DEBUG_DISPLAY` op `false`); het loggen in `debug.log` kan aan blijven.

## Opmerkingen

- **ACF onder het oude thema:** ACF Pro staat uit, maar met het oude thema actief bevat het bewerkformulier velden `_acf_*`, en het veld `datum` kon niet via het formulier voor aangepaste velden worden opgeslagen (ACF beschermt zijn veldnamen). De herkomst van die ACF-code is niet vastgesteld; van belang voor stap 9.
- De conflictcontrole werkte ook bij de voorbereiding: kalenderitems die na stap 5 waren gewijzigd, werden zonder vinkje niet teruggezet.

## Blijvende wijzigingen door deze test

- Het oude thema is twee keer kort actief geweest (10 en 6 seconden). Widgetgebieden en menulocaties zijn gecontroleerd en gelijk aan vooraf.
- De wizard toont nu bij stap 3, 4 en 5 een markering "teruggezet op …"; de back-up is leeg.
- De test-ID's 483–492 zijn gebruikt en verwijderd (met hun revisies).
