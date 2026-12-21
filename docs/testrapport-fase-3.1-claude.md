# Testrapport fase 3.1 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.9 (geïnstalleerd door de gebruiker)
- **Browser:** Microsoft Edge, headless; voor de editor een User-Agent met "Chrome" (zie testrapport 3.0).
- **Werkwijze:** instellingen vooraf vastgelegd en na afloop vergeleken (gelijk). Testinhoud: de conceptpagina's "Callout F31" en "Callout editor F31", na afloop definitief verwijderd. De hoofdkleur is tijdens de test even op Groen gezet en teruggezet op Blauw. `debug.log` via FTP voor en na de test.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1.1 | OK | `theme.css?ver=2.0.9`. |
| 2.1 | OK | In de blokkenlijst staat "Samen Slim Scouting" als eerste categorie, met het blok Callout. |
| 2.2 | OK | Na invoegen: vlak in de hoofdkleur (blauw) met de blauwe skyline, icoon kompas, plaatshouder "Titel" en een tekstregel. |
| 2.3 | OK | Titel "Titel & test" en twee alinea's in wit. Op de site staat `<h5>Titel &amp; test</h5>` (geen dubbele codering). |
| 3.1 | OK | 10 iconen in de volgorde van het oude thema en "Geen"; elk gekozen icoon verschijnt in het voorbeeld, bij "Geen" geen afbeelding. |
| 3.2 | OK | "Eigen beeld" met de mediakiezer: de gekozen afbeelding staat in het voorbeeld en op de site (`wp_get_attachment_image`, met breedte, hoogte, `srcset` en `loading="lazy"`). |
| 4.1 | OK | Tekst zonder link: geen knop. |
| 4.2 | OK | Met link: Blauw, Groen en Zwart geven `btn blue`, `btn green` en `btn black` in de juiste kleur, in hoofdletters, met pijltje. Na opslaan dezelfde markup op de site. |
| 5.1 | OK, twee bevindingen | Vier callouts (kompas met knop, bijl, zonder beeld en zonder knop, eigen beeld) op 1440, 768 en 375 px: markup gelijk aan `expected-markup/21` (met de nieuwe klassen), skyline 400 px met animatie, tekstblok 250 px omhoog over de skyline, raster 1 : 2 op 1440 px en één kolom met gecentreerde afbeelding op 768 en 375 px. Geen horizontale scroll. Bevindingen 1 en 2 hieronder. |
| 5.2 | OK | Hoofdkleur Groen: vlak en skyline groen op de site en in de editor (`sss-preview-green-main`). |
| 5.3 | OK | `debug.log` bleef gelijk (55 194 bytes). |
| 6 | OK | Testpagina's verwijderd, instellingen gelijk aan de basislijn. |

## Bevindingen

1. **Link in de tekst onzichtbaar.** Een link in de tekst van de callout krijgt de linkkleur, en die is gelijk aan de hoofdkleur van het vlak (blauw op blauw, groen op groen). Dat komt uit de CSS van het oude thema; daar heeft de callout geen eigen linkkleur. Voorstel: links in de callout wit en onderstreept.
2. **Blauwe knop in een blauw vlak.** Met hoofdkleur Blauw valt een blauwe knop weg tegen het vlak (bij Groen een groene knop). Ook dat is gelijk aan het oude thema; de redacteur kiest de kleur. Geen voorstel; een hulptekst bij de kleurkeuze kan helpen.
3. **Linkveld in de zijbalk te breed.** Het veld "Link" onder *Knop* loopt 35 px rechts buiten de zijbalk. Cosmetisch. Voorstel: het veld de breedte van de zijbalk geven.
4. **Ruimte in het editorvoorbeeld.** In de editor staan de alinea's en de afbeelding iets verder uit elkaar dan op de site (marges van de editor). Klein; niet aangepast.

## Blijvende wijzigingen

Geen.
