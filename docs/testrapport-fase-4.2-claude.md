# Testrapport fase 4.2: widgets (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3, blokgebaseerde widgeteditor). Thema 2.0.22, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-4.2.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd): *Footer-widgets* `block-10` (knoppen Contact en Privacy & veiligheid), *Sidebar-widgets* `block-2` t/m `block-4`, *Inactieve widgets* `block-9`, `block-5`, `block-6`. De site heeft geen berichten; de afbeeldingen in de mediabibliotheek hebben geen alternatieve tekst.

Testinhoud (na afloop verwijderd): twee widgets "Pagina's en berichten" (footer en sidebar), een widget "Galerij" (footer) en een conceptpagina met de template "Pagina met sidebar".

## Resultaat

Alle stappen geslaagd. De Customizer is alleen gedeeltelijk getest (zie opmerkingen).

| Stap | Uitkomst |
|---|---|
| 1. Versie en widgettypen | 2.0.22 actief; `sss_links` en `sss_gallery` staan in de widgettypen. In de widgeteditor heten ze "Pagina's en berichten" en "Galerij", met de Nederlandse omschrijving. |
| 2.1 Formulier | Velden Titel, Subtitel, drie keuzelijsten met "— Geen —" en de groep "Pagina's" (geen groep "Berichten": de site heeft geen berichten) en de uitleg. Na het opslaan van drie pagina's: zes keuzelijsten, de drie keuzes in dezelfde volgorde. |
| 2.2 Op de site | `<div class="widget footer"><h3>Snel naar</h3><p>Handige pagina's</p><ul class="footer-links">` met Over ons, Contact en Privacy & veiligheid in de gekozen volgorde; links wit, zonder onderstreping. Gelijk aan `expected-markup/25`. |
| 2.3 "— Geen —" | Middelste keuze leeg: nog twee links, volgorde behouden. |
| 3.1 Galerij kiezen | In de widgeteditor: *Afbeeldingen kiezen* opent de mediabibliotheek; vier afbeeldingen gekozen, *Afbeeldingen gebruiken*: vier voorbeelden en *Alle afbeeldingen verwijderen*. Na *Update* en herladen staan dezelfde vier er nog. Geen JavaScript-fouten. |
| 3.2 Op de site | `<ul class="row no-gutters footer-gallery">` met per afbeelding `li.col-3 > a[target=_blank][rel=noopener] > img.img-fluid` met `width="150" height="150" loading="lazy"`; de link wijst naar het volledige bestand. Vier per rij (elk 131 px bij 1440, 82 px bij 375; geen horizontale scroll). Zonder alternatieve tekst krijgt `alt` de titel van de afbeelding (bijvoorbeeld "BulkFactStap3"). |
| 3.3 Opnieuw kiezen | De vier gekozen afbeeldingen zijn in de mediabibliotheek al geselecteerd; één toegevoegd: vijf. |
| 3.4 Alles verwijderen | Op de site alleen titel en subtitel. |
| 4.1 Sidebar | `<div id="sss_links-3" class="widget sidebar">Zijlinks<p>In de sidebar</p><ul class="footer-links">…`: titel als losse tekst, zoals het oude thema. |
| 4.2 Customizer | Het script van de widgets wordt geladen; geen JavaScript-fouten. |
| 4.3 debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. |
| 5. Opruimen | Drie widgets en de testpagina verwijderd; de widgetgebieden zijn weer precies zoals vooraf. |

## Bevindingen

1. **Opsommingstekens in de footer.** Voor elke link in "Pagina's en berichten" en voor elke rij van de galerij staat een witte stip, en de lijst springt 1rem in. Dat komt uit de bestaande CSS `.widget ul` (overgenomen van het oude thema), dus waarschijnlijk zag het oude thema er ook zo uit; de widgets kwamen op de live site niet voor, dus vergelijken kan niet. Voor de links past een stip; voor de galerij oogt het slordig. Voorstel: bij de galerij geen stip en geen inspringing (`list-style: none; padding: 0`). Dat is een kleine afwijking van het oude uiterlijk.
2. **Opsommingstekens in het formulier.** De kleine voorbeelden in het Galerij-formulier hebben ook een stip ervoor (stijl van de widgeteditor). Cosmetisch; voorstel: `list-style: none` op de voorbeeldlijst.

## Opmerkingen

- Customizer: niet getest is het wijzigen van een widget in de Customizer en het bijwerken van het voorbeeld. Ook de Customizer gebruikt op deze site de blokgebaseerde widgeteditor; het formulier is daar hetzelfde.
- Bij het testen via de REST-API van WordPress bleek dat een widget die alleen met `POST /wp/v2/widgets` aan een gebied wordt toegevoegd, bij de volgende aanvraag bij de inactieve widgets staat. Dat gebeurt ook met een standaardwidget en een blokwidget van WordPress, dus het ligt niet aan het thema. De widgeteditor zelf zet daarna de volgorde van het gebied vast, en zo blijft de widget staan; het testscript doet dat nu ook.
- De opslaanknop van de widgeteditor heet op deze site "Update" (tekst van WordPress, niet van het thema).

## Blijvende wijzigingen op de testsite

Geen.
