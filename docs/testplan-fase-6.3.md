# Testplan fase 6.3: overstap-plugin 1.2.0, stap 6

Testsite: **https://test.scouting-collect.nl** (kopie van www.scouting-collect.nl). Bestanden:

- `dist/samen-slim-scouting-fase-6.3.zip`: thema 2.0.33, met plugin 1.2.0 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.2.0 los.

Leg vooraf vast: de wizardtoestand en de indeling van de widgetgebieden. Zet na afloop alles terug en verwijder de testinhoud.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.33 en *Samen Slim Scouting – Overstap* 1.2.0, actief.
2. Open *Weergave → Overstappen*.
   **Je ziet:** stap 6 *Blokken in de inhoud* heeft een beschrijving en de knoppen **Voorbeeld** en **Uitvoeren**, zonder het vinkje "Ook overschrijven". Stap 0 telt bij de blokken 0 (de site heeft geen oude blokken).

## 2. Testinhoud

De site heeft geen blokken van het oude thema, dus die maak je met de hand. Kies vooraf:

- `BEELD`: de ID van een afbeelding uit de mediabibliotheek;
- `CAT`: de ID van een berichtcategorie;
- `POST1` en `POST2`: de ID's van twee gepubliceerde berichten.

Maak de inhoud met het nieuwe thema actief, in de blokeditor met *Opties (⋮) → Code-editor*. Plak de tekst en vervang de hoofdletterwoorden door de ID's. De editor meldt dat hij de `acf/*`-blokken niet kent; dat is goed. Sla op. Controleer daarna in de code-editor dat de tekst ongewijzigd is opgeslagen; past de editor het kapotte blok van pagina 2 aan, sla de inhoud dan op via de REST API (`POST /wp-json/wp/v2/pages/<id>` met `content`).

**Pagina "Test blokken 1"** (gegevens zoals ACF 5.9 en later ze opslaan):

```html
<!-- wp:paragraph -->
<p>Inleiding blijft staan.</p>
<!-- /wp:paragraph -->

<!-- wp:acf/featured-block {"id":"block_t1","name":"acf/featured-block","data":{"kop":"Onze speltakken","_kop":"field_5f7d54945cee4","featured_items":2,"_featured_items":"field_5f7d549e5cee5","featured_items_0_kop":"Bevers","_featured_items_0_kop":"field_5f7d54c45cee7","featured_items_0_beeld":BEELD,"_featured_items_0_beeld":"field_5f7d54b95cee6","featured_items_0_tekst":"Voor kinderen van 5 tot 7 jaar.\r\n\r\n<ul>\r\n \t<li>spelen</li>\r\n \t<li>knutselen</li>\r\n</ul>","_featured_items_0_tekst":"field_5f7d55415cee8","featured_items_0_knop_tekst":"Meer over bevers","_featured_items_0_knop_tekst":"field_5f7d558b84e7a_field_5f3102e5c77b9","featured_items_0_knop_url":{"title":"","url":"https://test.scouting-collect.nl/","target":""},"_featured_items_0_knop_url":"field_5f7d558b84e7a_field_5f3102fac77ba","featured_items_0_knop_kleur":"groen","_featured_items_0_knop_kleur":"field_5f7d558b84e7a_field_5f310320c77bb","featured_items_1_kop":"Welpen","_featured_items_1_kop":"field_5f7d54c45cee7","featured_items_1_beeld":999999,"_featured_items_1_beeld":"field_5f7d54b95cee6","featured_items_1_tekst":"<table><tbody><tr><td>Tabel</td></tr></tbody></table>","_featured_items_1_tekst":"field_5f7d55415cee8"},"mode":"preview"} /-->

<!-- wp:acf/callout-block {"id":"block_t2","name":"acf/callout-block","data":{"callout_eigen_beeld":"nee","_callout_eigen_beeld":"field_5f9a91196d55d","callout_beeldenlijst":"zakmes.png","_callout_beeldenlijst":"field_5f9a913b6d55e","callout_titel":"Word lid","_callout_titel":"field_5f7d9d1ee5591","callout_tekst":"<p style=\"text-align: center;\">Kom eens <strong>kijken</strong>!</p>","_callout_tekst":"field_5f7d9d29e5592","callout_knop_knop_tekst":"Aanmelden","_callout_knop_knop_tekst":"field_5f31034db584b_field_5f3102e5c77b9","callout_knop_knop_url":{"title":"","url":"https://test.scouting-collect.nl/","target":"_blank"},"_callout_knop_knop_url":"field_5f31034db584b_field_5f3102fac77ba","callout_knop_knop_kleur":"zwart","_callout_knop_knop_kleur":"field_5f31034db584b_field_5f310320c77bb"},"mode":"preview"} /-->

<!-- wp:acf/news-block {"id":"block_t3","name":"acf/news-block","data":{"titel":["CAT"],"_titel":"field_5f7d72478576f","news_items":["POST1","POST2"],"_news_items":"field_5f7d73b90e87c"},"mode":"preview"} /-->

<!-- wp:acf/gmap-block {"id":"block_t4","name":"acf/gmap-block","data":{"google_map":{"address":"Dam 1, Amsterdam","lat":52.3731,"lng":4.8926,"zoom":16},"_google_map":"field_5f3a24f3da4ca"},"mode":"preview"} /-->

<!-- wp:acf/calendar-block {"id":"block_t5","name":"acf/calendar-block","mode":"preview"} /-->

<!-- wp:paragraph -->
<p>Slot blijft staan.</p>
<!-- /wp:paragraph -->
```

**Pagina "Test blokken 2"** (gegevens zoals ACF vóór 5.9 ze opslaat, op veldsleutel; plus een onbekend en een kapot blok):

```html
<!-- wp:acf/two-columns-block {"id":"block_t6","name":"acf/two-columns-block","data":{"field_5f7ead7076768":{"field_5f7eadb576769":"BEELD","field_5f7eadbf7676a":"Links","field_5f7eadc57676b":"Regel 1\r\nRegel 2","field_5f7eadd77676c":{"field_5f3102c2c77b8":{"field_5f3102e5c77b9":"Knop links","field_5f3102fac77ba":{"url":"https://test.scouting-collect.nl/"},"field_5f310320c77bb":"blauw"}}},"field_5f7eae117676d":{"field_5f7eae317676e":"Rechts","field_5f7eae3d7676f":"<h3>Kopje</h3>\r\nEen alinea.\r\n<ol>\r\n \t<li>een</li>\r\n \t<li>twee</li>\r\n</ol>","field_5f7eae5376770":{"field_5f3102c2c77b8":{"field_5f3102e5c77b9":"Knop rechts","field_5f3102fac77ba":{"url":"https://test.scouting-collect.nl/"},"field_5f310320c77bb":"groen"}}}},"mode":"preview"} /-->

<!-- wp:acf/onbekend-block {"id":"block_t7","name":"acf/onbekend-block","data":{}} /-->

<!-- wp:acf/news-block {kapot /-->
```

**Herbruikbaar blok "Test blokken 3"** (*Weergave → Patronen → Patroon toevoegen*, gesynchroniseerd), met alleen het callout-blok uit pagina 1.

## 3. Voorbeeld

1. Klik bij stap 6 op **Voorbeeld**.
   **Je ziet:** "Test blokken 1: 5 blokken" (vier omgezet, één verwijderd), "Test blokken 2: 1 blok", "Test blokken 3: 1 blok". Bij *Let op*:
   - Test blokken 1: een afbeelding bestaat niet meer; een deel van de tekst staat in een blok Eigen HTML; het blok Activiteitenkalender is verwijderd;
   - Test blokken 2: 1 blok acf/onbekend-block en 1 blok acf/news-block zijn niet omgezet en blijven staan.

   Er is niets gewijzigd (de pagina's tonen in de code-editor nog de `acf/*`-blokken).

## 4. Uitvoeren

1. Klik op **Uitvoeren**.
   **Je ziet:** hetzelfde verslag als het voorbeeld, daarna ververst de pagina. Stap 6 is "uitgevoerd op …"; de knop **Deze stap terugzetten** staat erbij.
2. Open "Test blokken 1" op de site.
   **Je ziet:** de inleiding; Featured items met de kop "Onze speltakken" en twee items: "Bevers" met het beeld, de tekst, de lijst en een groene knop "Meer over bevers"; "Welpen" zonder beeld, met de tabel. Daarna de callout "Word lid" met het zakmes-icoon, de gecentreerde tekst en een zwarte knop "Aanmelden"; Nieuws met de categorienaam en de twee berichten; een kaart van de Dam (400 px hoog, rode speld). Geen kalenderblok. Het slot.
3. Open "Test blokken 1" in de blokeditor.
   **Je ziet:** de nieuwe blokken met dezelfde waarden in de instellingen (knoppen, icoon, categorie, berichten, adres). **Geen** melding "Dit blok bevat onverwachte of ongeldige inhoud" bij de alinea's, lijsten of andere blokken. Onder *Revisies* staat een nieuwe revisie. Een revisie met de oude inhoud staat er alleen als de pagina vóór de stap al een revisie had; via de REST API gemaakte testpagina's hebben die niet. De back-up van de wizard heeft de oude inhoud altijd.
4. Open "Test blokken 2" op de site en in de editor.
   **Je ziet:** Twee kolommen met links het beeld, "Links", de twee regels en een blauwe knop; rechts "Rechts", het kopje, de alinea en de genummerde lijst, en een groene knop. In de code-editor staan het onbekende en het kapotte blok nog ongewijzigd.
5. Open het patroon "Test blokken 3".
   **Je ziet:** de callout zoals op pagina 1.
6. Voer stap 6 nog een keer uit.
   **Je ziet:** "Test blokken 2" komt alleen nog bij *Overgeslagen* en in de waarschuwingen (de twee blokken die blijven staan); er verandert niets.

## 5. Terugzetten

1. Wijzig in "Test blokken 1" de inleiding in "Gewijzigd" en sla op. Klik bij stap 6 op **Deze stap terugzetten**.
   **Je ziet:** de lijst "Deze pagina's zijn na de overstap gewijzigd …" met "Test blokken 1". Zet terug zonder vinkje.
   **Je ziet daarna:** "Test blokken 2" en het patroon hebben weer de `acf/*`-blokken; "Test blokken 1" houdt de nieuwe blokken en "Gewijzigd".
2. Zet stap 6 nog eens terug, nu met het vinkje bij "Test blokken 1".
   **Je ziet:** ook "Test blokken 1" heeft weer de oude blokken en de oude inleiding.

## 6. Opruimen

1. Verwijder de twee testpagina's en het patroon definitief, en de back-up van de wizard (of zet de toestand terug zoals vooraf).
2. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
