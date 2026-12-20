# Testplan fase 1: skelet en statische pagina's

Bestand: `dist/samen-slim-scouting-fase-1.zip`. Vul je bevindingen in een kopie van [testrapport-sjabloon.md](testrapport-sjabloon.md) in (per stap OK, fout of opmerking, met een schermafbeelding of foutmelding).

Vergelijkingspagina's op vrijheid.scouting.nl (daar: `menu-top`, `green-main` / `blue-support`):

- **V-home**: https://vrijheid.scouting.nl/
- **V-pagina**: https://vrijheid.scouting.nl/herdenkingen/dodenherdenking-waalsdorpervlakte/
- **V-bericht**: https://vrijheid.scouting.nl/uncategorized/nieuws/verhalenboekje-scouting-tijdens-de-tweede-wereldoorlog/
- **V-archief**: https://vrijheid.scouting.nl/category/uncategorized/nieuws/
- **V-zoeken**: https://vrijheid.scouting.nl/?s=herdenking
- **V-404**: https://vrijheid.scouting.nl/bestaat-niet-xyz/

**Nog niet in deze fase** (dus niet als fout melden): kruimelpad, banner, slider, de zes eigen blokken, kalenderitems, de twee eigen widgets en de updater. De kop staat daardoor op elke pagina direct boven de inhoud. Op de voorpagina zonder slider schuift de inhoud bij `menu-top` onder de vaste kop; dat deed het oude thema zonder slider ook.

## 0. Voorbereiding

1. Controleer dat de testsite **WordPress 7.0 of hoger** en **PHP 8.0 of hoger** draait (*Gereedschap → Sitestatus → Info*).
2. Zet in `wp-config.php`, boven de regel "That's all, stop editing!":
   ```php
   define( 'WP_DEBUG', true );
   define( 'WP_DEBUG_LOG', true );
   define( 'WP_DEBUG_DISPLAY', false );
   ```
   Meldingen komen dan in `wp-content/debug.log`. Leeg dat bestand vóór je begint en stuur na de test de regels mee waarin `samen-slim-scouting` voorkomt.
3. Je hebt geen plugins nodig. Zet ACF, Timber en Yoast uit als ze actief zijn; stap 14 test ze apart.

## 1. Installeren en activeren

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip, *Nu installeren*, *Activeren*.
   **Je ziet:** het thema "Samen Slim Scouting" met de voorlopige afbeelding (logo links, schematische pagina rechts). Geen foutmelding.
2. Open een paar pagina's van de site.
   **Je ziet:** geen witte pagina en geen PHP-melding; `debug.log` bevat niets van het thema.

## 2. Instellingenpagina

1. Ga naar *Weergave → Site-instellingen*.
   **Je ziet:** bovenaan "Aangeboden door Samen Slim Scouting" met logo; vijf tabs (Beelden, Footer, Menu, Themakleuren, Diversen); onderaan "Hulp nodig?" en "Diagnose" met themaversie, WordPress- en PHP-versie, `WP_DEBUG: aan` en "Bestanden gebouwd: ja".
2. **Beelden:** kies een logo via *Kies afbeelding*, sla op.
   **Je ziet:** een voorbeeld van het logo; na opslaan en herladen staat het er nog.
3. **Footer:** vul een kop in (bijv. "Volg ons"), voeg twee rijen toe (bijv. `Instagram` / `fab fa-instagram` / een adres en `Facebook` / `fab fa-facebook-f` / een adres), plus een derde rij zónder adres. Vul een copyright in. Sla op.
   **Je ziet:** na herladen twee rijen; de rij zonder adres is weg.
4. Ga terug naar **Beelden**.
   **Je ziet:** het logo staat er nog (opslaan van één tab wist de andere tabs niet).
5. Kopieer de tekst uit "Diagnose" naar je testrapport.

## 3. Menu en notificatie

1. Maak onder *Weergave → Menu's* een menu met drie niveaus (bijv. "Over ons" › "Speltakken" › "Welpen", plus een paar losse items) en zet het op de locatie **Hoofdnavigatie**.
2. **Menu-tab:** vul een notificatietekst in en kies een pagina als link; zet bel-, mail- en zoekicoon aan met een telefoonnummer, een e-mailadres en een zoekpagina. Sla op.
   **Je ziet op de site:** als eerste menu-item de notificatie in rood met een driehoekje, en rechts een telefoon-, envelop- en vergrootglasicoon die werken (bellen, mailen, naar de zoekpagina).
3. Haal de notificatielink weg.
   **Je ziet:** de notificatie verdwijnt (er blijft een lege ruimte, zoals in het oude thema).

## 4. Menutype "Menu bovenaan" (`menu-top`)

1. Bekijk de site op **1440 px** (ontwikkelaarstools van de browser, schermbreedte instellen).
   **Je ziet:** zoals V-home: logo links, menu rechts in de steunkleur, vaste witte kop met schaduw die blijft staan bij scrollen; bij hover een lijn boven het item in de hoofdkleur; submenu's verschijnen bij hover.
2. Ga met **Tab** door het menu.
   **Je ziet:** een focusrand; een submenu gaat open als je erin komt.
3. Bekijk op **768 px** en **375 px**.
   **Je ziet:** een menuknop (drie streepjes) rechts; klikken opent het menu onder de kop, nog eens klikken sluit het; **Escape** sluit het ook.
4. Zet in Beelden **Achtergrond logo tonen** aan.
   **Je ziet:** de stempelvorm achter het logo.

## 5. Menutype "Menu aan de zijkant" (`menu-side`)

1. Kies in de Menu-tab "Menu aan de zijkant" en sla op. Bekijk op **1440 px**.
   **Je ziet:** de kop op containerbreedte; rechtsboven een vaste menuknop; klikken laat een wit paneel van rechts inschuiven met alle menu-items onder elkaar; nog eens klikken laat het wegschuiven.
2. Bekijk op **375 px**.
   **Je ziet:** hetzelfde mobiele menu als bij stap 4.3.
3. Zet het menutype terug op "Menu bovenaan".

## 6. Kleurcombinaties

Stel onder Themakleuren achtereenvolgens in en bekijk telkens een pagina met links en de footer:

1. `green-main` / `blue-support` (zoals vrijheid.scouting.nl)
2. `blue-main` / `green-support`
3. `red-main` / `yellow-support`
4. `purple-main` / `orange-support`
5. Steekproef: nog twee andere combinaties naar keuze.

**Je ziet:** links in de inhoud en de paginatitel in de hoofdkleur; menu-items in de steunkleur (geel iets donkerder); de footer in de hoofdkleur met de bijpassende golvende afbeelding erboven. Zie ook [contrast.md](contrast.md): geel en oranje zijn als tekstkleur slecht leesbaar, net als in het oude thema.

## 7. Weergavemodus

1. Open een pagina, open de browserconsole en typ `document.compatMode`.
   **Je ziet:** `"CSS1Compat"` (modus `modern`).
2. Zet onder Diversen de weergavemodus op **Compatibel** en herlaad.
   **Je ziet:** `"BackCompat"`.
3. Vergelijk beide modi op 375, 768 en 1440 px met dezelfde pagina op vrijheid.scouting.nl. Let op: de footer op een korte pagina (zie stap 11), de ruimte onder het logo en onder afbeeldingen, de hoogte van het menu. Zie [quirks-mode-notes.md](quirks-mode-notes.md).
4. Noteer welke modus het meest op vrijheid.scouting.nl lijkt, en zet de modus daarna terug op **Modern**.

## 8. Pagina's met tekst en afbeeldingen

1. Maak een pagina met: een alinea, een kop (H2 en H3), een afbeelding, een lijst, een scheidingslijn, een tabel en een blok Kolommen (twee kolommen met tekst en een lijst). Geef de pagina een uitgelichte afbeelding.
   **Je ziet:** zoals V-pagina: groene titel, tekst op containerbreedte, lijnafstand en lettertype gelijk; de uitgelichte afbeelding boven de inhoud.
2. Bekijk dezelfde pagina op **768 px** en **375 px**.
   **Je ziet:** de inhoud met 1rem marge links en rechts. Let op geneste inhoud (de lijst in de kolom): in het oude thema sprong die per niveau verder in, nu niet (zie [markup-parity.md](markup-parity.md), A17). Noteer of je dat verschil ziet en of het erg is.
3. Kies voor een pagina de template **Pagina met sidebar** en zet onder *Weergave → Widgets* een widget in "Sidebar-widgets".
   **Je ziet:** de inhoud links (ongeveer 2/3), rechts een lichtgrijze kolom met de widget.
4. Kies voor de zoekpagina de template **Pagina met zoekformulier**.
   **Je ziet:** onder de inhoud een zoekveld met vergrootglas links en knop "vind" rechts; zoeken werkt.
5. Kies voor de voorpagina de template **Homepagina**.
   **Je ziet:** geen paginatitel, alleen de inhoud.

## 9. Bericht

1. Open een bericht.
   **Je ziet:** zoals V-bericht: titel en inhoud, geen datum, auteur of tags.

## 10. Archief

1. Open een categoriearchief.
   **Je ziet:** zoals V-archief (zonder banner): de categorienaam als kop en kaarten met beeld, datum (bijv. "01 april 2026"), titel, een stukje tekst en "Lees verder".
2. Heeft de categorie meer dan 30 berichten, ga dan naar pagina 2.
   **Je ziet:** onder de kaarten de paginanummers, met "vorige" en "volgende".
3. Open een tagarchief en een auteursarchief.
   **Je ziet:** de naam als kop en alleen de berichten van die tag of auteur.

## 11. Zoeken en 404

1. Zoek op een woord met veel resultaten.
   **Je ziet:** zoals V-zoeken: de paginering boven de resultaten, de kop "N zoekresultaten voor ‘woord’" en per resultaat titel en tekst (met miniatuur als er een uitgelichte afbeelding is).
2. Zoek op `qqxyzzy`.
   **Je ziet:** "Helaas! We hebben niks gevonden dat past bij ‘qqxyzzy’".
3. Open een adres dat niet bestaat.
   **Je ziet:** "Pagina niet gevonden" met een korte tekst.
4. Kies onder Diversen een pagina bij "Pagina niet gevonden" en open het adres opnieuw.
   **Je ziet:** de titel en inhoud van die pagina (in het oude thema werkte dit niet; V-404 toont een willekeurige pagina).

## 12. Footer

1. Bekijk de footer met social media en copyright (stap 2.3).
   **Je ziet:** links de kop, de iconen in wit en het copyright; daaronder "Thema door Samen Slim Scouting" als link.
2. Zet in de Footer-tab de regel "Thema door Samen Slim Scouting" uit.
   **Je ziet:** de regel is weg; verder is de footer gelijk.
3. Zet een widget in "Footer-widgets".
   **Je ziet:** de widget in de rechterkolom met de titel in wit.
4. Bekijk de footer op 375, 768 en 1440 px, met `menu-top` en `menu-side`, en de regel aan en uit.

## 13. Browser

1. Open de console op een paar pagina's.
   **Je ziet:** geen foutmeldingen.
2. Open het tabblad Netwerk en herlaad een pagina.
   **Je ziet:** geen verzoeken naar `fonts.googleapis.com`, `use.fontawesome.com`, `maxcdn.bootstrapcdn.com`, `code.jquery.com` of `samenslimscouting.nl`.

## 14. Met plugins (optioneel)

1. Zet ACF, Timber en/of Yoast aan en bekijk een paar pagina's en de instellingenpagina.
   **Je ziet:** geen fout; het thema gebruikt die plugins niet.
