# Testrapport fase 1 (uitgevoerd door Claude, alleen openbare kant)

- **Fase:** 1
- **Zip:** `samen-slim-scouting-fase-1.zip` (op de testsite staan dezelfde gebouwde bestanden: `theme.css` is byte-voor-byte gelijk aan de build, `menu.js` heeft dezelfde hash `08f13a8904cc4dadb104`)
- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl
- **Browser en versie:** Microsoft Edge 159 (headless, via Playwright), plus `curl`
- **Diagnose:** niet beschikbaar (geen toegang tot het beheer)

## Hoe getest

- Geen inlog: alle stappen in het beheer (2, 3, 4.4, 5, 6, 7.2–7.4, 8.2–8.6, 9, 10, 11.4, 12.2–12.5, 14) zijn **niet** uitgevoerd.
- De beveiliging van de hosting (FlowGuard) geeft de headless browser een 403 "Blocked Request". `curl` werkt wel. Daarom haalde `curl` de pagina's op en rendert de browser die kopieën. De thema-bestanden komen uit de lokale build (gelijk aan die op de site), de afbeeldingen en bestanden van WordPress en plugins van de site zelf. Verzoeken naar derden (Google) zijn in de browser geblokkeerd. Daardoor zie je in de console twee meldingen "Failed to load resource"; die komen van die blokkade, niet van het thema.
- Bekeken op 1440, 768 en 375 px: home, `/wat-kan-scouting-collect/factureren/`, `/prijzen/`, `/contact/`, `?s=betalen`, `?s=qqxyzzy` en `/bestaat-niet-xyz/`.

## Huidige instellingen (afgeleid uit de HTML)

`menu-top`, `green-main` / `blue-support`, geen logo (de sitetitel staat er als tekst), geen achtergrond achter het logo, geen notificatietekst, geen bel-, mail- of zoekicoon, geen social media of copyright, **merkregel uit**, **geen 404-pagina gekozen**, weergavemodus `modern`. In het footer-widgetgebied staan twee knoppen (Contact, Privacy & veiligheid).

## Resultaten

| Stap | Resultaat | Toelichting |
|---|---|---|
| 0.1 | Niet getest | Geen beheertoegang. |
| 1.1 | OK (deels) | Thema `samen-slim-scouting` 2.0.0 actief (`style.css`, `body`-klasse `wp-theme-samen-slim-scouting`). |
| 1.2 | OK | Alle pagina's geven 200 (404-pagina 404), volledige HTML, geen PHP-melding in de uitvoer. `inc/settings.php` direct openen geeft een lege pagina (ABSPATH-controle werkt). `debug.log` niet gezien. |
| 2, 3 | Niet getest | Beheer. Wel gezien: de lege notificatie (`li.notify` met `&nbsp;`) staat als eerste menu-item, zoals bedoeld. |
| 4.1 | OK | Sitetitel links, menu rechts in blauw (`#0066b2`), vaste kop (`position: fixed`, blijft bovenaan bij scrollen), submenu verschijnt bij hover, groene lijn boven het actieve en het gehoverde item. |
| 4.2 | OK | Tab: sitetitel → Home → "Wat kan Scouting Collect?" → "Leden eenvoudig inzien". Het submenu gaat open zodra de focus erop komt; er is een zichtbare focusrand. |
| 4.3 | OK | Op 768 en 375 px: menuknop rechts; klikken opent het menu (`aria-expanded="true"`), nog eens klikken sluit het, Escape sluit het, Spatie opent het. |
| 4.3 | Opmerking | Met het mobiele menu open dekt het menupaneel de sitetitel af, met een groene lijn bovenaan. De CSS is gelijk aan die van het oude thema; graag vergelijken met hoe het er toen uitzag. |
| 4.4, 5, 6 | Niet getest | Beheer. Kleuren in de huidige instelling kloppen: paginatitel en footer groen (`#00a551`), menu blauw. |
| 7.1 | OK | `document.compatMode` is `CSS1Compat` op alle pagina's. |
| 7.2–7.4 | Niet getest | Beheer. |
| 8.1 | OK | C-sub: titel in groen, inhoud op containerbreedte, drie kolommen naast elkaar, afbeelding netjes. C-home: kolommen en media-en-tekstblok goed uitgelijnd. |
| 8.1 | Opmerking | C-home heeft twee `h1`'s: de paginatitel en de eerste kop in de inhoud. Oorzaak: de pagina heeft nog de template `home.php` van het oude thema (`page-template-home-php`). Zie stap 8.6: kies "Homepagina". |
| 8.3 | OK (deels) | Op 375 en 768 px: inhoud met marge links en rechts, kolommen onder elkaar. |
| 8.3 | **Fout** | `/contact/` op 375 px is 435 px breed: horizontaal scrollen. Oorzaak: het keuzemenu (`select`) van Contact Form 7 is 386 px breed, door de lange optie "Organisatorische vraag over Scouting Collect". Het thema begrenst de breedte van `select` niet. |
| 9, 10 | Niet getest | Beheer (concepten). De site heeft geen berichten; `/category/uncategorized/` toont de kop "Uncategorized" zonder kaarten. |
| 11.1 | OK | "3 zoekresultaten voor ‘betalen’", drie resultaten met titel en tekst, geen paginering. |
| 11.2 | OK | "Helaas! We hebben niks gevonden dat past bij ‘qqxyzzy’". |
| 11.3 | Opmerking | Er is geen 404-pagina gekozen, dus de standaardtekst verschijnt ("Pagina niet gevonden"). Op www.scouting-collect.nl stond eerder "Probeer Scouting Collect". |
| 11.3 | **Fout** | Op de 404 staat de kop "Pagina niet gevonden" tegen de linkerrand van het venster, terwijl de tekst eronder op containerbreedte staat. Dezelfde markup als het oude thema (`h1` direct in `#container-page`, zonder `.container`), dus waarschijnlijk deed het oude thema dit ook. Het ziet er wel fout uit. |
| 12.1 | Opmerking | Geen social media, copyright of merkregel ingesteld: de linkerkolom van de footer is leeg. De twee knoppen in het footer-widgetgebied hebben dezelfde groene achtergrond (`#04a457`) als de footer en zijn daardoor alleen als witte tekst te zien. Dat is inhoud, geen themafout. |
| 12.2–12.5 | Niet getest | Beheer. |
| 13.1 | OK | Geen JavaScript-fouten van het thema (`pageerror`: geen). |
| 13.2 | OK | Het thema laadt alleen van de eigen site: `theme.css`, `fontawesome.css`, `menu.js`, Poppins, Roboto Slab, UrbanJungle, Font Awesome en de stijlafbeeldingen geven allemaal 200. Externe adressen in de HTML (`www.google.com`, `www.googletagmanager.com`) komen van de plugins Site Kit en reCAPTCHA. |
| 14.1 | OK (deels) | Yoast SEO 29.1 schrijft titel en meta in de `<head>`; geen fout. Contact Form 7 werkt samen met het thema (afgezien van de breedte hierboven). |
| Overig | Opmerking | Zonder logo staat de sitetitel er als onderstreepte link, zwart, in Roboto Slab, en lager dan het menu. Het oude thema had geen tekstvariant (er moest altijd een logo zijn). Ziet er onaf uit; met een logo (stap 2.2) speelt dit niet. |
| Overig | OK | Afbeeldingen hebben `alt` en afmetingen. |

## Voorstellen voor een herstelronde (fase 1.1)

1. `select { max-width: 100%; }` in de formulierstijl (lost de horizontale scroll op `/contact/` op).
2. De `h1` van de 404 in `<div class="container no-padding">` zetten, net als op gewone pagina's; vastleggen als afwijking in `markup-parity.md`.
3. De sitetitel zonder logo: geen onderstreping, uitgelijnd met het menu, in de hoofdkleur.

## debug.log

Niet beschikbaar (geen toegang tot de server).
