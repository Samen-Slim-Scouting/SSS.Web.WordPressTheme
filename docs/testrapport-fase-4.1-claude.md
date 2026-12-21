# Testrapport fase 4.1: kalenderitems (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3, tijdzone van de site UTC, Yoast SEO actief). Thema 2.0.20, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-4.1.md`. Permalinkstructuur `/%postname%/`.

Testinhoud (na afloop verwijderd): vier kalenderitems, "Test Verleden" (01.12.2026), "Test Vandaag" (21.12.2026), "Test Kamp" (19.02.2027, met uitgelichte afbeelding en twee alinea's) en "Test Zonder datum", en een conceptpagina met twee kalenderblokken. Op de site stond al een kalenderitem "NJO" (30.12.2026) dat niet van de test is; dat is meegenomen in de uitkomsten en blijft staan.

## Resultaat

Alle uitgevoerde stappen geslaagd, met één bevinding over het datumpaneel. Stap 5.3 (kort een ander thema activeren) is niet uitgevoerd: daarvoor was geen toestemming.

| Stap | Uitkomst |
|---|---|
| 1. Versie en menu | 2.0.20 actief. Menu *Kalenderitems* direct onder Berichten, met *Alle kalenderitems*, *Nieuw kalenderitem*, *Categorieën* en *Tags*. REST: `sss_event`, taxonomieën `category` en `post_tag`. |
| 1. Adres zonder permalinks opslaan | `/kalenderitems/` gaf meteen 200 met de kop "Kalender": de regels zijn na de installatie vanzelf geflusht. |
| 2. Datumpaneel | Zonder datum: "Nog geen datum gekozen. Zonder datum staat het item niet in de kalender." Dag 15 gekozen: "Datum van de activiteit: 15.12.2026", meta `20261215`. *Datum wissen*: weer leeg. Opgeslagen via de editor en na herladen dezelfde datum. Geen bannerpaneel en geen sleutel in *Aangepaste velden*. Geen JavaScript-fouten. Zie bevinding 1. |
| 2. Ongeldige datum | `20261332` via REST opgeslagen: de datum blijft leeg. |
| 3. Archief | `/kalenderitems/`: "Test Vandaag", "NJO", "Test Kamp" in volgorde van datum. Niet: "Test Verleden" en "Test Zonder datum". Datum als dd.mm.jjjj, uittreksel 20 woorden + " ... ", "Lees verder". Markup gelijk aan `expected-markup/14` met de Engelse klassen. Kruimelpad "Home » Kalender". |
| 3. Datumarchieven | `/2026/12/`: kop "december 2026", "Test Verleden", "Test Vandaag" en "NJO"; kruimelpad "Home » Kalender » december 2026" met "Kalender" als link. `/2027/02/19/`: "19 februari 2027", alleen "Test Kamp". `/2027/`: "2027", alleen "Test Kamp". `/2027/2/` (maand met één cijfer): "februari 2027". |
| 3. Ongeldige maand | `/2026/13/`: 200, archief zonder items, geen fout. |
| 3. Feeds | `/kalenderitems/feed/` en `/kalenderitems/2026/12/feed/`: RSS (`application/rss+xml`) met dezelfde items als de pagina's. |
| 3. Los item | `/kalenderitems/test-kamp/`: opmaak van een bericht (`#container-post.post`), geen banner, kruimelpad "Home » Kalender » Test Kamp". |
| 3. Breedte | 375 px: geen horizontale scroll. |
| 4. Blok | Aantal 1: alleen "Test Vandaag" (uitgelicht: tint `#cce9ff`, rand links 4 px `#0066b2`, tekst `#222`). Aantal 5: "Test Vandaag" (uitgelicht), "NJO", "Test Kamp", elk met datum en link naar het item. |
| 5. Permalinks | *Instellingen → Permalinks → Wijzigingen opslaan*: archief en maandarchief daarna ongewijzigd. |
| 5. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. |
| 6. Opruimen | Vier kalenderitems en de testpagina verwijderd (200). |

## Bevindingen

1. **Datumpaneel is ingeklapt en heeft een verwarrende naam.** Bij het eerste openen van een kalenderitem staat het paneel *Datum* dicht (het `initialOpen` van het paneel werkt hier niet). Direct erboven staat in het samenvattingspaneel de publicatiedatum, ook met het label "Datum" ("Datum: Onmiddellijk"). Een redacteur kan daardoor de publicatiedatum aanpassen in plaats van de datum van de activiteit. Voorstel: het paneel "Datum activiteit" noemen en het bij het eerste gebruik openklappen.
2. **Documenttitel komt van Yoast SEO.** De titel in het tabblad is "Archief Kalenderitems - Scouting Collect", ook bij een datumarchief. Yoast SEO is actief op de testsite en bepaalt de titel; zonder Yoast geeft het thema "Kalender" of de periode. Dat laatste is niet gezien.

## Blijvende wijzigingen op de testsite

Geen. De permalinks zijn opgeslagen met dezelfde structuur (`/%postname%/`), dus er is niets veranderd. Het bestaande kalenderitem "NJO" is niet aangeraakt.
