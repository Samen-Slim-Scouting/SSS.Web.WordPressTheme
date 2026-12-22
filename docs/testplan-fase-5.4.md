# Testplan fase 5.4: maandkalender

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-5.4.zip` (themaversie 2.0.27).

**Vooraf:** noteer hoe de widgetgebieden *Footer-widgets* en *Sidebar-widgets* zijn ingedeeld. Zet ze na afloop terug.

Staat er een kopie van www.scouting-collect.nl op de testsite met scoutingnl 2020 actief, activeer dan eerst Samen Slim Scouting (AGENTS.md, aanvulling fase 6). Noteer welk thema vooraf actief was.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.27, zonder meldingen.

## 2. Testinhoud

1. Maak vier kalenderitems, zie de tabel hieronder. "Vandaag" is de dag waarop je test.
2. Maak een vijfde kalenderitem op dezelfde dag als "vandaag + 3", zodat die dag twee activiteiten heeft.

| Item | Datum activiteit | Status |
|---|---|---|
| Test verleden | vandaag − 5 | gepubliceerd |
| Test vandaag | vandaag | gepubliceerd |
| Test eerstvolgend | vandaag + 3 | gepubliceerd |
| Test concept | vandaag + 6 | concept |

Als vandaag − 5 of vandaag + 6 in een andere maand valt, kies dan een dag in de huidige maand.

## 3. Widget plaatsen

1. Open *Weergave → Widgets* en voeg de widget **Maandkalender** toe aan *Sidebar-widgets*, zonder titel. Voeg hem ook toe aan *Footer-widgets*, met de titel "Kalender".
   **Je ziet:** de widget staat in de lijst. Het formulier heeft één veld *Titel (optioneel)* met een korte uitleg eronder.

## 4. Weergave

Bekijk een pagina met de template *Pagina met sidebar*, en de footer, op 1440 en 375 px.

1. **Navigatie:** een balk in de steunkleur met een pijl links, "<Maand> <jaar>" in het Nederlands met een hoofdletter (bijvoorbeeld "December 2026"), en een pijl rechts.
2. **Dagnamen:** Ma tot en met Zo.
   **Rooster:** begint op maandag. Lege vakjes vóór de eerste en na de laatste dag van de maand.
3. **Kleuren:**
   - "Test vandaag": vandaag staat in een lichte tint van de hoofdkleur met vet cijfer in de hoofdkleur, en is een link.
   - Een gewone dag vandaag (zonder item): een rondje in de steunkleur.
4. **Verleden:**
   - "Test verleden": een grijs vakje met een link.
   - Andere voorbije dagen: bijna onzichtbaar grijs (zoals de plugin).
5. **Toekomst:**
   - "Test eerstvolgend" (vandaag + 3): een lichte tint met een link.
   - Het concept (vandaag + 6) heeft geen link.
6. **Footer:** de titel "Kalender" staat erboven. De dagen met een activiteit zijn leesbaar (niet wit). De kolommen staan recht onder de dagnamen.
   **Sidebar:** geen titel.
7. **Kleurcombinaties:** zet onder *Site-instellingen → Themakleuren* een andere hoofd- en steunkleur, bijvoorbeeld rood en paars.
   **Je ziet:** de balk en het rondje in de nieuwe steunkleur, en de dagen met een activiteit in een tint van de nieuwe hoofdkleur.
   Zet de kleuren daarna terug.

## 5. Gedrag

1. Klik op de dag van "Test eerstvolgend".
   **Je ziet:** het dagarchief `/kalenderitems/JJJJ/MM/DD/` met die twee activiteiten.
2. Klik op de pijl rechts.
   **Je ziet:** het adres krijgt `?vm=…&vj=…` en de volgende maand verschijnt, met de goede maandnaam. In de broncode van de pagina staat `<meta name='robots' content='noindex, follow'>`.
   Klik twee keer op de pijl links.
   **Je ziet:** de vorige maand.
3. Open `?vm=1&vj=` + (dit jaar + 2) en `?vm=12&vj=` + (dit jaar + 2), en eenzelfde adres met dit jaar − 2.
   **Je ziet:** aan het einde van het bereik is de pijl lichter en geen link.
   Open `?vm=13&vj=1900`.
   **Je ziet:** de huidige maand, geen fout.
4. **Toetsenbord:** Tab door de kalender.
   **Je ziet:** eerst de twee pijlen, dan alleen de dagen met een activiteit, elk met een zichtbare focusrand.
5. **Toegankelijke namen:** bekijk de namen van de links in de toegankelijkheidsweergave van de browser.
   **Je ziet:** "Vorige maand", "Volgende maand", en bij een dag bijvoorbeeld "23 december 2026: 2 activiteiten".

## 6. Fouten

1. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 7. Opruimen

1. Verwijder de vijf kalenderitems, ook uit de prullenbak.
2. Verwijder de twee widgets en zet de widgetgebieden terug zoals vooraf.
3. Zet de themakleuren terug zoals vooraf.
4. Was vooraf een ander thema actief, zet dat terug.
