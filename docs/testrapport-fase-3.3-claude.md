# Testrapport fase 3.3: blok Featured items (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.13, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.3.md`. Instellingen vooraf: hoofdkleur `blue-main`, steunkleur `green-support`.

## Resultaat

De site (voorkant) is in orde. In de editor zijn drie fouten gevonden (B1 tot en met B3); een herstelronde is nodig.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.13 actief. |
| 2. Blokkenlijst | Categorie bovenaan met Callout, Twee kolommen en Featured items. "Featured item" is niet los in te voegen (alleen binnen Featured items). Binnen Featured items mag alleen een item. |
| 2. Nieuw blok | Begint met één item met een alinea (sjabloon werkt). |
| 2. Beheren | Toevoegen, verplaatsen en verwijderen van items via de editor-API werken. Met de knop in het blok: zie B3. |
| 3. Markup | Gelijk aan `expected-markup/19` met de nieuwe klassen: `container no-padding > row no-gutters > col > [h4] > #gb-featured-items-1.gb-featured-items > .featured-item (a > h5 \| h5, .image[style], .text, div > a.btn)`. Lege blokkop: geen `h4`. Met blokkop: `<h4>Blokkop</h4>`. |
| 3. Inhoud | Kop 40 px in de hoofdkleur, afgekapt met "…" als hij te lang is; beeld 200 px; lijst zonder bolletjes met ronde pijltjes (›) en links in de hoofdkleur; bij hover pijltje en link in de steunkleur. |
| 4. Knop | Zonder link: geen knop en de kop is geen link. Met link: `<a class="btn …" title="Meer lezen">` in de steunkleur, de kop is een link naar hetzelfde adres (zonder leeg `title`). Bij Knop staat geen kleurkeuze, wel de uitleg. Zonder beeld geen `style`-attribuut. |
| 5. Breedtes | 1440: 3 per rij (369 px), 768: 2 per rij (336 px), 375: 1 per rij (343 px). Geen horizontale scroll. |
| 5. Kleuren | Met `red-main` + `purple-support`: koppen, pijltjes en links rood, knop paars; op de site en in de editor. Teruggezet en gecontroleerd. |
| 5. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten. |
| 6. Opruimen | Drie testpagina's verwijderd (200). |

## Bevindingen (editor)

- **B1 Kop van een item onzichtbaar.** In de editor is de `h5` 0 px hoog. De editor laadt de marge-reset van Bootstrap niet, zodat de kop de standaardmarge van de browser krijgt (1,67 em = 67 px boven en onder); dat past niet in de rij van 80 px. Op de site is de marge 0 boven en 0,5 rem onder. Dezelfde oorzaak geeft de iets grotere ruimte bij koppen in de editor van Callout en Twee kolommen (bevinding 4 van fase 3.1).
- **B2 Item te smal in de editor.** Met één item (of korte inhoud) krimpt het item tot zijn inhoud (gemeten 72 px breed in plaats van 369 px), omdat de editor blokken `margin: auto` geeft. Daardoor is ook het beeld niet te zien.
- **B3 Item toevoegen.** De knop om een item toe te voegen opent een keuzelijst in plaats van direct een item in te voegen, terwijl er maar één soort blok mag. Direct invoegen is eenvoudiger.

Voorstel herstelronde 3.3.1: in `editor.css` de koppen in de blokken van het thema de marges van de site geven (B1), een item in de editor de volle cel laten vullen (B2), en nieuwe items direct laten invoegen (B3).

## Blijvende wijzigingen op de testsite

Geen. De kleuren zijn teruggezet; de testpagina's zijn verwijderd.
