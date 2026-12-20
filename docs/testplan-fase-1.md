# Testplan fase 1: skelet en statische pagina's

Testsite: **https://www.scouting-collect.nl** (draait al de build van fase 1: `samen-slim-scouting` 2.0.0). Bestand bij een nieuwe installatie: `dist/samen-slim-scouting-fase-1.zip`. Vul je bevindingen in een kopie van [testrapport-sjabloon.md](testrapport-sjabloon.md) in (per stap OK, fout of opmerking, met een schermafbeelding of foutmelding).

**Let op: dit is een publieke site.** Bezoekers zien wat je instelt. Doe de stappen die het uiterlijk veranderen (menutype, kleuren, weergavemodus, merkregel) kort achter elkaar en zet daarna de huidige instellingen terug. Maak testinhoud bij voorkeur als **concept** en bekijk die met *Voorbeeld*. Verwijder testberichten na afloop.

Huidige instellingen (gezien op 20-12-2026 in de HTML): `menu-top`, `green-main` / `blue-support`, geen achtergrond achter het logo, geen social media, geen bel-, mail- of zoekicoon, merkregel aan, 404 toont "Probeer Scouting Collect". Noteer ze vóór je begint, zodat je ze kunt terugzetten.

Pagina's van de site die in de stappen terugkomen:

- **C-home**: https://www.scouting-collect.nl/ (kolommen, knoppen, media en tekst)
- **C-sub**: https://www.scouting-collect.nl/wat-kan-scouting-collect/factureren/ (pagina onder een ouderpagina)
- **C-pagina**: https://www.scouting-collect.nl/prijzen/ en https://www.scouting-collect.nl/contact/
- **C-zoeken**: https://www.scouting-collect.nl/?s=betalen
- **C-404**: https://www.scouting-collect.nl/bestaat-niet-xyz/

Het uiterlijk moet overeenkomen met het thema scoutingnl 2020. Weet je hoe de site er met dat thema uitzag, vergelijk dan daarmee; anders gelden de beschrijvingen bij **Je ziet**.

**Nog niet in deze fase** (dus niet als fout melden): kruimelpad, banner, slider, de zes eigen blokken, kalenderitems, de twee eigen widgets en de updater. Op de voorpagina zonder slider schuift de inhoud bij `menu-top` onder de vaste kop; dat deed het oude thema zonder slider ook.

## 0. Voorbereiding

1. Controleer dat de site **WordPress 7.0 of hoger** en **PHP 8.0 of hoger** draait (*Gereedschap → Sitestatus → Info*).
2. Zet in `wp-config.php`, boven de regel "That's all, stop editing!":
   ```php
   define( 'WP_DEBUG', true );
   define( 'WP_DEBUG_LOG', true );
   define( 'WP_DEBUG_DISPLAY', false );
   ```
   `WP_DEBUG_DISPLAY` op `false` is op deze publieke site belangrijk: bezoekers zien dan geen meldingen. Meldingen komen in `wp-content/debug.log`. Leeg dat bestand vóór je begint en stuur na de test de regels mee waarin `samen-slim-scouting` voorkomt.
3. Het thema heeft geen plugins nodig. De site gebruikt Yoast SEO; laat dat aan staan (stap 14 gaat daarover).

## 1. Installatie

1. Het thema is al actief. Ga naar *Weergave → Thema's*.
   **Je ziet:** "Samen Slim Scouting" 2.0.0 als actief thema, met de voorlopige afbeelding (logo links, schematische pagina rechts).
2. Open C-home, C-sub, C-pagina en C-404.
   **Je ziet:** geen witte pagina en geen PHP-melding; `debug.log` bevat niets van het thema.

## 2. Instellingenpagina

1. Ga naar *Weergave → Site-instellingen*.
   **Je ziet:** bovenaan "Aangeboden door Samen Slim Scouting" met logo; vijf tabs (Beelden, Footer, Menu, Themakleuren, Diversen); onderaan "Hulp nodig?" en "Diagnose" met themaversie 2.0.0, de WordPress- en PHP-versie, `WP_DEBUG: aan` en "Bestanden gebouwd: ja".
2. **Beelden:** kies een logo via *Kies afbeelding* en sla op. (Nu toont de site de sitetitel als tekst, omdat er geen logo is ingesteld.)
   **Je ziet:** een voorbeeld van het logo; na opslaan en herladen staat het er nog; op de site staat het logo linksboven in plaats van de sitetitel.
3. **Footer:** vul een kop in (bijv. "Volg ons"), voeg twee rijen toe (bijv. `LinkedIn` / `fab fa-linkedin-in` / een adres en `Facebook` / `fab fa-facebook-f` / een adres), plus een derde rij zónder adres. Vul een copyright in (bijv. "© 2026 Samen Slim Scouting B.V."). Sla op.
   **Je ziet:** na herladen twee rijen; de rij zonder adres is weg.
4. Ga terug naar **Beelden**.
   **Je ziet:** het logo staat er nog (opslaan van één tab wist de andere tabs niet).
5. Kopieer de tekst uit "Diagnose" naar je testrapport.

## 3. Menu en notificatie

Het hoofdmenu van de site heeft al twee niveaus ("Wat kan Scouting Collect" met vier subpagina's).

1. Voeg tijdelijk een derde niveau toe onder *Weergave → Menu's* (sleep bijv. "Prijzen" onder "Factureren"), of maak een apart testmenu en zet dat kort op **Hoofdnavigatie**.
   **Je ziet:** het derde niveau staat in het submenu ingesprongen onder zijn ouder.
2. **Menu-tab:** vul een notificatietekst in (bijv. "Nieuw: probeer gratis") en kies als link de pagina "Probeer Scouting Collect"; zet bel-, mail- en zoekicoon aan met een telefoonnummer, een e-mailadres en als zoekpagina een pagina met de template "Pagina met zoekformulier" (zie 8.4). Sla op.
   **Je ziet op C-home:** als eerste menu-item de notificatie in rood met een driehoekje, en rechts een telefoon-, envelop- en vergrootglasicoon die werken (bellen, mailen, naar de zoekpagina).
3. Haal de notificatielink weg.
   **Je ziet:** de notificatie verdwijnt (er blijft een lege ruimte, zoals in het oude thema).
4. Zet de notificatie, de iconen en het menu terug zoals ze waren.

## 4. Menutype "Menu bovenaan" (`menu-top`, huidige instelling)

1. Bekijk C-home op **1440 px** (ontwikkelaarstools van de browser, schermbreedte instellen).
   **Je ziet:** logo of sitetitel links, menu rechts in de steunkleur (blauw), een vaste witte kop met schaduw die blijft staan bij scrollen; bij hover een groene lijn boven het item; het submenu van "Wat kan Scouting Collect" verschijnt bij hover.
2. Ga met **Tab** door het menu.
   **Je ziet:** een focusrand; het submenu gaat open als je erin komt.
3. Bekijk C-home op **768 px** en **375 px**.
   **Je ziet:** een menuknop (drie streepjes) rechts; klikken opent het menu onder de kop, nog eens klikken sluit het; **Escape** sluit het ook.
4. Zet in Beelden **Achtergrond logo tonen** aan (alleen zichtbaar met een logo, zie 2.2).
   **Je ziet:** de stempelvorm achter het logo. Zet het daarna terug op uit.

## 5. Menutype "Menu aan de zijkant" (`menu-side`)

1. Kies in de Menu-tab "Menu aan de zijkant" en sla op. Bekijk C-home op **1440 px**.
   **Je ziet:** de kop op containerbreedte; rechtsboven een vaste menuknop; klikken laat een wit paneel van rechts inschuiven met alle menu-items onder elkaar, inclusief de subpagina's; nog eens klikken laat het wegschuiven.
2. Bekijk op **375 px**.
   **Je ziet:** hetzelfde mobiele menu als bij stap 4.3.
3. Zet het menutype terug op "Menu bovenaan".

## 6. Kleurcombinaties

Stel onder Themakleuren achtereenvolgens in en bekijk telkens C-home en C-sub (links, menu en footer):

1. `green-main` / `blue-support` (huidige instelling)
2. `blue-main` / `green-support`
3. `red-main` / `yellow-support`
4. `purple-main` / `orange-support`
5. Steekproef: nog twee andere combinaties naar keuze.

**Je ziet:** links in de inhoud en de paginatitel in de hoofdkleur; menu-items in de steunkleur (geel iets donkerder); de footer in de hoofdkleur met de bijpassende golvende afbeelding erboven. Knoppen met een eigen kleur uit de editor (zoals op C-home) houden hun eigen kleur. Zie ook [contrast.md](contrast.md): geel en oranje zijn als tekstkleur slecht leesbaar, net als in het oude thema.

Zet daarna `green-main` / `blue-support` terug.

## 7. Weergavemodus

1. Open C-home, open de browserconsole en typ `document.compatMode`.
   **Je ziet:** `"CSS1Compat"` (modus `modern`).
2. Zet onder Diversen de weergavemodus op **Compatibel** en herlaad.
   **Je ziet:** `"BackCompat"`.
3. Vergelijk beide modi op 375, 768 en 1440 px op C-home, C-sub en C-404. Let op: de footer op een korte pagina, de ruimte onder het logo en onder afbeeldingen (het media-en-tekstblok op C-home), en de hoogte van het menu. Zie [quirks-mode-notes.md](quirks-mode-notes.md).
4. Noteer welke modus het meest lijkt op hoe de site er met scoutingnl 2020 uitzag (of welke je het mooist vindt), en zet de modus daarna terug op **Modern**.

## 8. Pagina's met tekst en afbeeldingen

1. Bekijk C-home en C-sub op **1440 px**.
   **Je ziet:** de paginatitel in de hoofdkleur (niet op C-home als die de template Homepagina heeft, zie 8.5), de inhoud op containerbreedte, kolommen naast elkaar, knoppen en het media-en-tekstblok netjes uitgelijnd.
2. Maak een **concept**pagina met: een alinea, een kop (H2 en H3), een afbeelding, een lijst, een scheidingslijn, een tabel en een blok Kolommen (twee kolommen met tekst en een lijst). Geef de pagina een uitgelichte afbeelding en bekijk haar met *Voorbeeld*.
   **Je ziet:** de uitgelichte afbeelding boven de inhoud; tekst op containerbreedte; de scheidingslijn als groene stippellijn.
3. Bekijk die pagina en C-home op **768 px** en **375 px**.
   **Je ziet:** de inhoud met 1rem marge links en rechts. Let op geneste inhoud (de lijst in de kolom): in het oude thema sprong die per niveau verder in, nu niet (zie [markup-parity.md](markup-parity.md), A17). Noteer of je dat verschil ziet en of het erg is.
4. Kies voor de conceptpagina de template **Pagina met sidebar** en zet onder *Weergave → Widgets* tijdelijk een widget in "Sidebar-widgets".
   **Je ziet:** de inhoud links (ongeveer 2/3), rechts een lichtgrijze kolom met de widget.
5. Kies voor de conceptpagina de template **Pagina met zoekformulier**.
   **Je ziet:** onder de inhoud een zoekveld met een vergrootglas links en de knop "vind" rechts; zoeken werkt.
6. Kijk welke template de voorpagina heeft (*Pagina's → Home → Template*). De voorpagina had nog een template uit het oude thema (`home.php`) die in dit thema niet bestaat; WordPress valt dan terug op de gewone paginatemplate. Kies **Homepagina** en sla op.
   **Je ziet:** C-home zonder paginatitel, alleen de inhoud. (Wil je de titel houden, kies dan "Standaardtemplate".)

## 9. Bericht

De site heeft nog geen berichten.

1. Maak een **concept**bericht met een titel, wat tekst en een afbeelding, en bekijk het met *Voorbeeld*.
   **Je ziet:** titel en inhoud, zonder datum, auteur of tags.

## 10. Archief (optioneel)

Een archief is alleen te zien met gepubliceerde berichten. Sla deze stap over als je geen berichten wilt publiceren.

1. Publiceer twee testberichten (één met en één zonder uitgelichte afbeelding) in een categorie "Test" en open het categoriearchief (`/category/test/`).
   **Je ziet:** de kop "Test" en twee kaarten met beeld (of een leeg grijs vlak), datum (bijv. "20 december 2026"), titel, een stukje tekst en "Lees verder".
2. Open ook een tagarchief en het auteursarchief van jezelf.
   **Je ziet:** de naam als kop en alleen de berichten van die tag of auteur.
3. Zet de berichten daarna terug naar concept of verwijder ze.

## 11. Zoeken en 404

1. Open C-zoeken.
   **Je ziet:** de kop "3 zoekresultaten voor ‘betalen’" en per resultaat de titel en een stukje tekst (met een miniatuur als de pagina een uitgelichte afbeelding heeft). Bij 30 of minder resultaten is er geen paginering.
2. Open https://www.scouting-collect.nl/?s=qqxyzzy.
   **Je ziet:** "Helaas! We hebben niks gevonden dat past bij ‘qqxyzzy’".
3. Open C-404.
   **Je ziet:** de titel en inhoud van de pagina "Probeer Scouting Collect" (de pagina die onder Diversen is gekozen).
4. Zet onder Diversen "Pagina niet gevonden" kort op "— Geen —" en open C-404 opnieuw.
   **Je ziet:** "Pagina niet gevonden" met een korte tekst. Zet de pagina daarna terug.

## 12. Footer

1. Bekijk de footer met social media en copyright (stap 2.3).
   **Je ziet:** links de kop, de iconen in wit en het copyright; daaronder "Thema door Samen Slim Scouting" als link. Rechts het footer-widgetgebied.
2. Zet in de Footer-tab de regel "Thema door Samen Slim Scouting" uit.
   **Je ziet:** de regel is weg; verder is de footer gelijk. Zet hem weer aan.
3. Bekijk de widget die nu in "Footer-widgets" staat.
   **Je ziet:** de widget in de rechterkolom, met de titel in wit.
4. Bekijk de footer op 375, 768 en 1440 px, met `menu-top` en `menu-side`, en de merkregel aan en uit.
5. Haal de social media en het copyright weer weg als je ze niet wilt houden.

## 13. Browser

1. Open de console op C-home, C-sub en C-zoeken.
   **Je ziet:** geen foutmeldingen.
2. Open het tabblad Netwerk en herlaad C-home.
   **Je ziet:** geen verzoeken van het thema naar `fonts.googleapis.com`, `use.fontawesome.com`, `maxcdn.bootstrapcdn.com`, `code.jquery.com` of `samenslimscouting.nl`. (Verzoeken van plugins, zoals Yoast, tellen niet mee.)

## 14. Met plugins

1. De site gebruikt Yoast SEO. Bekijk een paar pagina's en de instellingenpagina.
   **Je ziet:** geen fout; titels en meta van Yoast staan in de `<head>`; het thema gebruikt Yoast verder niet.
2. Optioneel: zet ACF en/of Timber kort aan als ze geïnstalleerd zijn.
   **Je ziet:** geen fout.

## 15. Terugzetten

Zet alle instellingen terug op de waarden die je bij het begin hebt genoteerd, verwijder testmenu's, testwidgets, testberichten en conceptpagina's, en zet `WP_DEBUG` weer uit als je dat wilt.
