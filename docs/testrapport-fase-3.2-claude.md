# Testrapport fase 3.2: blok Twee kolommen (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.11, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.2.md`. Instellingen vooraf: hoofdkleur `blue-main`, steunkleur `green-support`.

## Resultaat

Alle stappen geslaagd. Twee kleine bevindingen (B1, B2) over verschillen tussen editor en site.

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.11 actief. |
| 2. Invoegen | De categorie "Samen Slim Scouting" staat bovenaan met Callout en Twee kolommen. In de editor: twee kolommen van 554 px, tint links `rgba(0,102,178,.2)`, kader rechts in de hoofdkleur. |
| 2. Markup | Gelijk aan `expected-markup/20` met de nieuwe klassen: `container no-padding > row no-gutters > col > #gb-two-columns-1.gb-two-columns > .col-headerimage (.image[style], .text, .button-wrapper) + .col-wysiwyg (h4, .content, .button-wrapper)`. |
| 2. Tekst | Links platte tekst, geëscaped (`&amp; &lt;b&gt;`). Rechts alinea, h3 en lijst; de h3 in de hoofdkleur. |
| 3. Beeld | Achtergrond van het vlak links, 350 px hoog; kop wit met schaduw. Na "Verwijder beeld" is het attribuut 0 en is het beeld weg in de editor. Zonder beeld ontbreekt het `style`-attribuut (A35). |
| 4. Knoppen | Zonder link: geen `<a>`, wel twee `.button-wrapper`. Met link: links `btn green` in de steunkleur (groen), rechts `btn black` zwart; beide onderaan de kolom (32 en 34 px van de rand). Bij Knop links staat geen kleurkeuze maar de uitleg; bij Knop rechts wel de keuze. Het linkveld past in de zijbalk. |
| 5. Breedtes | 1440: naast elkaar (2 × 554 px). 768 en 375: onder elkaar (688 en 343 px). Geen horizontale scroll. |
| 5. Kleuren | Met `red-main` + `purple-support`: tint, kader en h3 rood, linkerknop paars, rechterknop zwart; op de site en in de editor (`sss-preview-red-main sss-preview-purple-support`). Teruggezet naar `blue-main` + `green-support` en gecontroleerd. |
| 5. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten in de editor. |
| 6. Callout | De hulptekst bij Kleur staat er nog. |
| 7. Opruimen | Testpagina verwijderd (200). |

## Bevindingen

- **B1 Regelafbreking in de tekst links.** In de editor staat een regelafbreking op een nieuwe regel; op de site lopen de regels door ("Regel een … Regel drie" op één regel). Het oude tekstvak deed dat ook (ACF-instelling zonder regelafbreking), dus het is gelijk aan het oude thema. Mogelijke aanpassing: regelafbrekingen op de site als `<br>` tonen.
- **B2 Tekstvak links in de editor.** Het tekstvak toont een witte achtergrond en een sleephoek, en ziet er daardoor uit als een formulierveld in plaats van als de tekst op de site. Mogelijke aanpassing: het vak in de editor doorzichtig en zonder rand tonen.

## Blijvende wijzigingen op de testsite

Geen. De kleuren zijn teruggezet; de testpagina is verwijderd.
