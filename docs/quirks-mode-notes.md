# Quirks mode en standards mode

Het oude thema zet `<html>` vóór de doctype. De browser ziet daardoor geen geldige doctype als eerste en rendert de pagina in **quirks mode** (`document.compatMode === "BackCompat"`). Het nieuwe thema gebruikt standaard geldige HTML5 en dus **standards mode** (`"CSS1Compat"`). De tijdelijke instelling "Weergavemodus" (`modern` of `compatibel`) om beide te vergelijken is in fase 2 verwijderd: de gebruiker heeft na de tests in fase 1 besloten standards mode te houden (21-12-2026).

Ik kan de pagina's niet renderen (geen WordPress). Hieronder staat welke regels van de oude CSS gevoelig zijn voor het verschil, en wat ik daarmee heb gedaan. De waarden van de oude CSS zijn het uitgangspunt en zijn niet aangepast.

## Gevoelige punten

1. **Hoogtes in procenten.** `#grid { height: 100% }` werkt in quirks mode vanaf het venster (body en html krijgen daar de vensterhoogte). In standards mode is de hoogte van `html` en `body` "auto", dus `height: 100%` heeft geen effect. Gevolg: op een korte pagina kan de footer in standards mode hoger op het scherm staan, met wit eronder. Bewust niet aangepast; vergelijk het op een korte pagina (bijvoorbeeld de 404).
2. **Afbeeldingen in regels.** In quirks mode krijgt een afbeelding die als enige in een regel staat geen ruimte eronder: de regel is dan zo hoog als de afbeelding. In standards mode komt er een paar pixels ruimte onder een `inline` afbeelding (de ruimte voor de onderkant van letters), bijvoorbeeld onder het logo en onder de miniaturen in de zoekresultaten. Bewust niet aangepast; let op het logo in de kop en op afbeeldingen in de inhoud.
3. **Lettergrootte in tabellen.** In quirks mode erven tabellen de lettergrootte van de pagina niet. Het oude thema zet `html * { font-size: 16px }` op elk element, waardoor dit verschil wegvalt. Die regel is overgenomen.
4. **`line-height` op `p` (190 %)** wordt in beide modi gelijk berekend. In quirks mode telt de regelhoogte van een `inline`-element soms niet mee voor de hoogte van een lege regel; dat kan het verschil geven bij lege alinea's en bij `span` met iconen (het menu, de footer-iconen).
5. **`box-sizing`.** Het oude thema zet `box-sizing: border-box` op elk element; Reboot van Bootstrap doet dat ook. Quirks mode gebruikt voor sommige formulierelementen al het oude boxmodel. Met `border-box` overal is dat verschil klein; overgenomen.
6. **`position: relative` op elk element** (`html *`) is in beide modi gelijk, maar bepaalt veel van de opbouw (onder andere het absoluut geplaatste logo). Overgenomen.
7. **Breedte van `.container`** (Bootstrap 540/720/960/1140 px) is in beide modi gelijk.

## Wat is vergeleken

In fase 1 tot en met 1.2 (zie de testplannen en -rapporten): dezelfde pagina's op de testsite test.scouting-collect.nl in de modus `modern` en `compatibel`, op 375, 768 en 1440 px, vooral de footer op korte pagina's, de ruimte onder het logo en onder afbeeldingen, en de hoogte van het menu.

## Besluit

Na de tests van fase 1 tot en met 1.2 op test.scouting-collect.nl heeft de gebruiker gekozen voor standards mode (`modern`). De instelling "Weergavemodus" en de regel in het diagnoseblok zijn in fase 2 (2.0.3) verwijderd. Een opgeslagen oude waarde wordt bij het opslaan genegeerd.
