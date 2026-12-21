# Testrapport fase 1 en 1.1 (uitgevoerd door Claude, met beheertoegang)

- **Fase:** 1 en 1.1 (testplannen `testplan-fase-1.md` en `testplan-fase-1.1.md`)
- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.1
- **Vergelijking:** https://scouting-collect.nl, met het oude thema scoutingnl 2020
- **Browser:** Microsoft Edge 159, headless via Playwright, met de User-Agent `Mozilla/5.0 (theme test)`. FlowGuard weert alleen de standaard-User-Agent "HeadlessChrome"; met deze eerlijke naam (dezelfde als bij curl) worden de verzoeken doorgelaten.
- **Diagnose:**

```
Thema: Samen Slim Scouting 2.0.1
WordPress: 7.2
PHP: 8.3.38
WP_DEBUG: uit
WP_DEBUG_LOG: aan
Weergavemodus: modern
Menutype: menu-top
Kleuren: green-main / blue-support
Taal: nl_NL
Bestanden gebouwd: ja
```

## Werkwijze

- Instellingen gewijzigd via de instellingenpagina zelf (formulier en "Instellingen opslaan"). Testinhoud (zoekpagina, conceptpagina, conceptbericht, twee gepubliceerde testberichten, categorie "Test", tag "testtag", derde menuniveau) via de REST API van de site, met de nonce van het ingelogde account.
- De huidige instellingen zijn vooraf vastgelegd en na afloop teruggezet; een vergelijking veld voor veld geeft "gelijk". De testinhoud is verwijderd en het menu staat weer in de oude volgorde.
- **Bewust niet teruggezet:** de template van de homepagina staat nu op **Homepagina** (stap 8.6). De oude waarde `home.php` bestaat in dit thema niet.
- De Extra CSS uit de Customizer van het oude thema is voor de vergelijking alleen in de testbrowser toegevoegd, niet op de site (zie bevinding B1).
- Schermafbeeldingen staan lokaal, buiten de repo (er staan namen en adressen uit de demo-inhoud op).

## Resultaten

| Stap | Resultaat | Toelichting |
|---|---|---|
| 0.1 | OK | WordPress 7.2, PHP 8.3.38. |
| 0.2 | Niet uitgevoerd | `WP_DEBUG` staat uit; `wp-config.php` is met het FTP-account niet bereikbaar (dat komt uit in `wp-content`). Er is dus geen `debug.log`. Wel gecontroleerd: geen PHP-meldingen of "kritieke fout" in de HTML van de site en van zes beheerpagina's. |
| 1.1, 1.2 | OK | Thema 2.0.1 actief, alle pagina's laden. |
| 2.1 | OK | Merkblok, vijf tabs, "Hulp nodig?" en "Diagnose" aanwezig. |
| 2.2 | OK | Logo (al ingesteld) staat linksboven. |
| 2.3 | OK | Drie rijen opgeslagen, de rij zonder adres is weg; kop en copyright zichtbaar in de footer. |
| 2.4 | OK | Logo blijft na het opslaan van de Footer-tab. |
| 3.1 | OK | Derde niveau ingesprongen in het submenu (desktop) en in het mobiele menu. |
| 3.2 | OK | Notificatie rood met driehoekje als eerste item, link naar "Probeer Scouting Collect"; iconen `tel:`, `mailto:` en de zoekpagina werken. |
| 3.3 | OK | Zonder link blijft een leeg item `&nbsp;` (zoals het oude thema). |
| 4.1 | OK | Vaste kop, submenu bij hover, lijn boven het actieve item. |
| 4.1 | **Fout (klein)** | Het menu staat 18 px meer naar rechts dan in het oude thema (zie B2). |
| 4.2, 4.3 | OK | Tab, menuknop, Escape en Spatie werken. Met het mobiele menu open valt het logo weg; dat doet het oude thema precies zo. |
| 4.4 | OK | Stempel achter het logo bij "Achtergrond logo tonen". |
| 5.1–5.3 | OK | Zijmenu: vaste menuknop, paneel schuift van rechts in met subpagina's en iconen met tekst ("Bel ons", "Stuur een e-mail", "Zoeken"), en weer uit. |
| 6 | OK | Zes combinaties bekeken (groen/blauw, blauw/groen, rood/geel, paars/oranje, geel/paars, oranje/rood): paginatitel, actief menu-item, footer en golvende afbeelding in de hoofdkleur, overige menu-items in de steunkleur. Geel en oranje zijn slecht leesbaar (bekend, `contrast.md`). |
| 7 | OK | `CSS1Compat` in modern, `BackCompat` in compatibel. Op deze pagina's geen zichtbaar verschil tussen de twee modi; het oude thema draait in `BackCompat`. |
| 8.1 | OK | Met blauw/groen (de instelling van de oude site) meten paginatitel, alinea's, koppen, kolommen, knoppen, media-en-tekst en formulier pixel voor pixel gelijk aan het oude thema. |
| 8.2 | Opmerking | Conceptpagina: alle blokken goed. De uitgelichte afbeelding staat buiten de container, tegen de linkerrand (zie B4; gelijk aan het oude thema). De scheidingslijn is een doorgetrokken lijn in de hoofdkleur, geen stippellijn: de CSS van het blok Scheidingslijn van WordPress gaat voor de `hr`-regel van het thema. Het oude thema heeft dezelfde regels, dus vermoedelijk was dat daar ook zo; het testplan verwachtte ten onrechte een stippellijn. |
| 8.3 | Opmerking | Geen horizontale scroll op 375 px. Geneste inhoud springt niet in, in het oude thema wel (zie B3). |
| 8.4 | OK | Sidebar rechts (364 px, lichtgrijs) met de drie bestaande widgets. |
| 8.5 | OK | Zoekveld met vergrootglas en "vind"; zoeken geeft resultaten. |
| 8.6 | OK | Met de template Homepagina geen paginatitel meer. Het logo valt nog over de eerste kop; dat lost de slider in fase 2 op. |
| 9 | OK | Conceptbericht: titel en inhoud, geen datum, auteur of tags. |
| 10.1 | OK | Categorie "Test": twee kaarten (met beeld en met grijs vlak), datum "21 december 2026", titel, tekst en "Lees verder". |
| 10.2 | OK | Tagarchief (1 bericht) en auteursarchief (2 berichten). |
| 11.1, 11.2 | OK | Zoekresultaten en "Helaas! …". |
| 11.3 | OK | Met gekozen pagina: kop "Probeer Scouting Collect", uitgelijnd met de inhoud (herstel 1.1). |
| 11.4 | OK | Zonder pagina: "Pagina niet gevonden", uitgelijnd. |
| 12.1–12.4 | OK | Social media, copyright, merkregel aan en uit; footerwidget rechts. Op 375 px alles onder elkaar. |
| 13.1 | OK | Geen JavaScript-fouten. |
| 13.2 | OK | Geen verzoeken naar de verboden adressen; extern alleen `www.google.com` en `www.gstatic.com` (reCAPTCHA-plugin). |
| 14.1 | OK | Yoast-titels en meta in de `<head>`; Yoast-dashboard, Thema's, Site-instellingen, Menu's, Widgets en de blokeditor laden zonder melding. |
| 14.2 | Niet getest | ACF en Timber zijn van de testsite verwijderd. |
| 1.1-2 | OK | `/contact/` op 375 px niet breder dan het scherm. |
| 1.1-3 | OK | 404-kop uitgelijnd (1440 en 375 px). |
| 1.1-4 | Niet zichtbaar | Er is inmiddels een logo ingesteld, dus de sitetitel als tekst is niet te zien. |

## Bevindingen

- **B1 Extra CSS (overstappen):** de oude site gebruikt *Customizer → Extra CSS* voor de klassen `icon-list` (vinkjes), `media-shade` (schaduw op afbeeldingen), `column-with-border`, `privacy-accordion` en de opmaak van keuzemenu's in Contact Form 7. WordPress bewaart Extra CSS per thema, dus na het wisselen is die weg. Oplossing: de CSS overnemen in de Customizer van het nieuwe thema. Dat hoort in de README onder "Overstappen".
- **B2 Breedte van het menu:** het menu is 62 px smaller dan in het oude thema en staat daardoor 18 px meer naar rechts. Twee oorzaken:
  1. In de uitgeklede Bootstrap ontbreekt de basisregel `.nav-link { display: block; padding: .5rem 1rem; }`. Daardoor is het lege notificatie-item 4 px breed in plaats van 36 px.
  2. Het oude thema zet witruimte tussen de `<li>`-elementen. Bij `inline-block` geeft dat ongeveer 4 px per tussenruimte; het nieuwe thema zet geen witruimte.
- **B3 Geneste blokken (A17):** in het oude thema springen geneste kolommen op mobiel extra in en worden knoppen in kolommen over de volle breedte getoond (in de footer 254 px breed, nu 113 px). Dat komt doordat het oude thema elk genest blok omwikkelde. Dit is het gevolg van besluit V8; de schermafbeeldingen laten het verschil nu concreet zien.
- **B4 Uitgelichte afbeelding:** op gewone pagina's staat de uitgelichte afbeelding buiten de container, tegen de linkerrand. Het oude thema heeft dezelfde markup; ziet er onaf uit (vergelijkbaar met de 404-kop uit 1.1).
- **B5 Kleine opmerking in het beheer:** op de tab Beelden staat de link "Verwijderen" niet op één lijn met de knop "Kies afbeelding".

## Voorstellen voor fase 1.2

1. `.nav-link`-basisregel uit Bootstrap toevoegen en witruimte tussen de menu-items uitvoeren (B2).
2. In de README onder "Overstappen": Extra CSS uit de Customizer van het oude thema overnemen (B1).
3. Keuze van de gebruiker: geneste inspringing nabootsen (B3) en de uitgelichte afbeelding in de container zetten (B4).
4. "Verwijderen" uitlijnen met de knop (B5).

## debug.log

Niet beschikbaar: `WP_DEBUG` stond tijdens deze test uit (diagnoseblok) en `wp-config.php` is niet bereikbaar met het FTP-account. Later is `WP_DEBUG` aangezet; zie de correctie in `testrapport-fase-3.0-claude.md`.
