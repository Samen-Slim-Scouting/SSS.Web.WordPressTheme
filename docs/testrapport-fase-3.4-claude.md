# Testrapport fase 3.4: blok Nieuws items (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.16, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.4.md`. Instellingen vooraf: hoofdkleur `blue-main`, steunkleur `green-support`.

Testinhoud (na afloop verwijderd): categorie "Nieuws test" en vijf berichten: drie gepubliceerd (twee met uitgelichte afbeelding, één met 50 woorden, een `&` en een shortcode), één concept en één gepubliceerd met wachtwoord.

## Resultaat

Alle stappen geslaagd. Twee kleine bevindingen (B1, B2).

| Stap | Uitkomst |
|---|---|
| 1. Versie | Version 2.0.16 actief. |
| 2. Invoegen | Een nieuw blok toont "Kies rechts een categorie en de berichten." De categorielijst toont "— Geen —", "Nieuws test" en "Uncategorized". |
| 2. Berichten | Zoeken op "zonder" vindt en voegt het bericht toe. Zoeken op "bericht" toont geen concept en geen al gekozen berichten. Omhoog en Verwijderen passen de volgorde aan; het voorbeeld in de editor volgt (servervoorbeeld). |
| 3. Markup | Gelijk aan `expected-markup/22` met de nieuwe klassen: `container no-padding > row no-gutters > col > #gb-news-items-1.gb-news-items > a[title] > h4`, `.news-items > .news-item (a.title > .image[style] > span.date, h5; .text; a.read-more[title="Lees meer"])`, `a.more-news`. Geen leeg `title` op `a.title`. |
| 3. Inhoud | Gekozen volgorde behouden; het concept overgeslagen. Beeld 200 px (maat medium, 300 px breed bestand); zonder uitgelichte afbeelding geen `style`. Datum "21 december 2026" linksonder op het beeld. Tekst: 25 woorden, shortcode weg, `&` goed; afgekapt op 4 regels. Bericht met wachtwoord: geen tekst, inhoud niet in de HTML. "Lees meer >" in de steunkleur. Kop en "Meer Nieuws test" linken naar het categoriearchief (200). |
| 3. Concept | Een gekozen bericht op concept gezet verdwijnt uit het blok. |
| 4. Breedtes | 1440: 3 per rij, 768: 2, 375: 1. Geen horizontale scroll. |
| 4. Kleuren | Met `red-main` + `yellow-support`: kop en titelvlakken rood; "Lees meer" donkerder geel (`rgb(246,213,3)`), knop geel; op de site en in de editor. Teruggezet en gecontroleerd. |
| 4. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. Geen JavaScript-fouten. |
| 5. Opruimen | Pagina, vijf berichten en de categorie verwijderd (200). Over: 0 berichten, categorie "Uncategorized", 12 pagina's. |

## Bevindingen

- **B1 Datum onleesbaar zonder beeld.** Bij een bericht zonder uitgelichte afbeelding staat de witte datum (met een dunne zwarte schaduw) op een wit vlak. In het oude thema was dat altijd zo, omdat het beeld door de fout nooit verscheen. Mogelijke aanpassing: het beeldvak zonder afbeelding een lichtgrijze achtergrond geven.
- **B2 Niet-gepubliceerd bericht in de lijst.** Een gekozen bericht dat (nog) niet gepubliceerd is, staat in de zijbalk als "#541" in plaats van met een titel. Op de site verschijnt het niet. Mogelijke aanpassing: de titel tonen met "(niet gepubliceerd)".

## Opmerkingen

- Bij een geel als steunkleur staat de witte tekst van de knop "Meer …" op geel (laag contrast); dat is gelijk aan het oude thema.
- Een bericht met een wachtwoord toont de titel met het voorvoegsel "Beschermd:" van WordPress.

## Blijvende wijzigingen op de testsite

Geen. De kleuren zijn teruggezet; alle testinhoud is verwijderd.
