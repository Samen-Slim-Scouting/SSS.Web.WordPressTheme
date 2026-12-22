# Testrapport fase 6.3: overstap-plugin 1.2.0, stap 6 (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.33 en plugin *Samen Slim Scouting – Overstap* 1.2.0, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.3.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop vergeleken): Samen Slim Scouting actief; plugin actief met een lege back-up; stap 0 telt 0 pagina's met oude blokken; geen berichten op de site. `debug.log` voor en na: 55678 bytes. ACF Pro is niet geactiveerd: dat was voor dit testplan niet nodig.

## Resultaat

Stap 6 werkt zoals bedoeld. Er zijn geen bevindingen aan het thema of de plugin. Eén punt in het testplan klopte niet (de revisie, zie 4.3) en is aangepast.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | Geslaagd. Plugin 1.2.0 actief, Samen Slim Scouting actief. |
| 1.2 Wizard | Geslaagd. Stap 6 heeft een beschrijving en de knoppen *Voorbeeld* en *Uitvoeren*, zonder het vinkje "Ook overschrijven". Stap 0: 0 pagina's met oude blokken. |
| 2. Testinhoud | Geslaagd, met een aanpassing. De site had geen berichten, dus eerst twee testberichten gemaakt (495, 496, categorie *Uncategorized*). `BEELD` = 335, `CAT` = 1. Pagina's "Test blokken 1" (497) en "Test blokken 2" (498) en het patroon "Test blokken 3" (499) gemaakt via de REST API in plaats van de code-editor. WordPress codeerde de blokgegevens bij het opslaan opnieuw (`<` als `\u003c`), zoals ACF ze ook echt opslaat; het kapotte blok bleef ongewijzigd. Stap 0 telde daarna 3. |
| 3.1 Voorbeeld | Geslaagd. "Test blokken 1: 5 blokken", "Test blokken 2: 1 blok", "Test blokken 3: 1 blok", met precies de vijf waarschuwingen uit het testplan. De inhoud van de drie items was daarna ongewijzigd. |
| 4.1 Uitvoeren | Geslaagd. Hetzelfde verslag; stap 6 "uitgevoerd op 22 december 2026 14:32", met de knop *Deze stap terugzetten*. |
| 4.2 Pagina 1 op de site | Geslaagd. De inleiding en het slot staan er ongewijzigd. *Featured items* "Onze speltakken":<br>– "Bevers" met beeld 335 als achtergrondbeeld, zoals in het oude thema, en een groene knop "Meer over bevers";<br>– "Welpen" zonder beeld, met de tabel.<br>*Callout* "Word lid": `pocket-knife.png`, gecentreerde alinea, zwarte knop "Aanmelden".<br>*Nieuws*: "Uncategorized" met de twee testberichten.<br>*Kaart*: 52.3731 / 4.8926, zoom 16, 400 px, rode speld, geen zoomknoppen, OpenStreetMap-tegels geladen zodra de kaart in beeld komt.<br>Geen kalenderblok. De pagina staat in standards mode. |
| 4.3 Editor | Geslaagd voor de blokken. Alle blokken zijn geldig: 0 meldingen "onverwachte of ongeldige inhoud". Featured item, Callout, Nieuws en Kaart hebben dezelfde waarden als op de site. De tabel staat in een blok *Eigen HTML*. **Revisie:** er staat één nieuwe revisie, maar geen met de oude inhoud. Dat komt doordat de testpagina's via de REST API zijn gemaakt en dus nog geen revisie hadden. Een pagina die in de editor is bewerkt, heeft die wel. Het testplan is hierop aangepast. De back-up van de wizard heeft de oude inhoud altijd. |
| 4.4 Pagina 2 | Geslaagd. Links: beeld 335, "Links", "Regel 1 / Regel 2", blauwe knop. Rechts: "Rechts", kopje h3 "Kopje", alinea, genummerde lijst, groene knop. In de editor zijn het onbekende blok (*core/missing*) en het kapotte blok ongewijzigd. De editor toont het kapotte blok als klassieke inhoud. |
| 4.5 Patroon | Geslaagd. De callout is gelijk aan die op pagina 1 en geldig in de editor. |
| 4.6 Opnieuw uitvoeren | Geslaagd. "Om te zetten of omgezet: 0 · Overgeslagen: 1" en de twee waarschuwingen voor pagina 2. De inhoud van alle drie bleef gelijk. |
| 5.1 Terugzetten zonder vinkje | Geslaagd. Inleiding van pagina 1 gewijzigd in "Gewijzigd". De conflictlijst toonde "Test blokken 1". Zonder vinkje: "Teruggezet: 2", met "Niet teruggezet (later gewijzigd): Test blokken 1". Pagina 2 en het patroon zijn teken voor teken gelijk aan de oorspronkelijke inhoud. Pagina 1 hield de nieuwe blokken en "Gewijzigd". |
| 5.2 Terugzetten met vinkje | Geslaagd. "Teruggezet: 1". Pagina 1 is teken voor teken gelijk aan de oorspronkelijke inhoud. Stap 6 is "teruggezet" en de knop *Deze stap terugzetten* is weg. |
| Extra: in delen | Geslaagd. 22 extra conceptpagina's met een oud Nieuws-blok. Voorbeeld en uitvoeren gebruikten elk 2 aanroepen, met de voortgang "Bezig… 20 verwerkt". Uitkomst: "Om te zetten of omgezet: 25", alle 22 omgezet. Het opgeslagen verslag na het verversen telt ook 25. Terugzetten: "Teruggezet: 25", alle 22 weer met het oude blok. |
| 6.1 Opruimen | Geslaagd. Pagina's 497, 498 en 504–525, patroon 499 en berichten 495 en 496 zijn definitief verwijderd. Stap 0 telt weer 0 en de back-up is leeg. |
| 6.2 Fouten | Geslaagd. `debug.log` is ongewijzigd (55678 bytes) en er waren geen fouten in de browserconsole. |

## Blijvende wijzigingen

- De wizard toont bij stap 6 "teruggezet op 22 december 2026 14:34" (zoals bij stap 1, 3 en 4 uit eerdere tests).
- De ID's 495–525 zijn verbruikt.
- Verder is de site gelijk aan vooraf.

## Opmerking

De testpagina's renderen nu in standards mode (`CSS1Compat`). De PHP-melding van Timber vóór de doctype (B1 van fase 6.2) kwam bij deze test niet voor.
