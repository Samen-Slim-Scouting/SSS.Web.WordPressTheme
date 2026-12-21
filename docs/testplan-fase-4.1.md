# Testplan fase 4.1: kalenderitems

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-4.1.zip` (themaversie 2.0.20). Test op 1440 en 375 px breed. Vergelijk het archief met `docs/expected-markup/14-archive-kalenderitems.html` (met de Engelse klassen) en de verschillen in `docs/markup-parity.md` (A40). De twee widgets volgen in fase 4.2.

## 1. Installatie en adressen

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.20 als actief thema en in het beheermenu, onder Berichten, *Kalenderitems* met een kalenderpictogram.
2. Open `https://test.scouting-collect.nl/kalenderitems/` zonder eerst de permalinks op te slaan.
   **Je ziet:** een archiefpagina met de kop "Kalender" (geen "pagina niet gevonden").

## 2. Kalenderitems maken

1. Maak vier kalenderitems en publiceer ze. Kies de datum rechts in de zijbalk onder *Datum*:
   - "Test Verleden": een datum in de afgelopen maand;
   - "Test Vandaag": vandaag;
   - "Test Kamp": een dag over ongeveer twee maanden, met een uitgelichte afbeelding en een paar alinea's tekst;
   - "Test Zonder datum": geen datum.
   **Je ziet:** het paneel *Datum* met een kalender (week begint op maandag). Na het kiezen staat er "Datum van de activiteit: dd.mm.jjjj"; met *Datum wissen* is de datum weer leeg. Geen bannerpaneel.
2. Herlaad de editor van "Test Kamp".
   **Je ziet:** dezelfde datum in het paneel.

## 3. Archief

1. Open `/kalenderitems/`.
   **Je ziet:** "Test Vandaag" en daarna "Test Kamp", elk met de datum als dd.mm.jjjj, de titel, de eerste 20 woorden en "Lees verder". Niet: "Test Verleden" en "Test Zonder datum". Kruimelpad "Home » Kalender".
2. Open `/kalenderitems/` gevolgd door het jaar en de maand van "Test Verleden" (bijvoorbeeld `/kalenderitems/2026/11/`).
   **Je ziet:** kop met de maand en het jaar (bijvoorbeeld "november 2026"), alleen de items met een datum in die maand (ook die uit het verleden). Kruimelpad "Home » Kalender » november 2026", met "Kalender" als link.
3. Open het dagarchief van "Test Kamp" (`/kalenderitems/JJJJ/MM/DD/`) en het jaararchief (`/kalenderitems/JJJJ/`).
   **Je ziet:** alleen "Test Kamp" op die dag; in het jaar alle items met een datum in dat jaar.
4. Open `/kalenderitems/2026/13/`.
   **Je ziet:** een archief zonder items, geen foutmelding.
5. Open de feed `/kalenderitems/feed/` en `/kalenderitems/JJJJ/MM/feed/`.
   **Je ziet:** een RSS-feed met dezelfde items als de pagina.
6. Open "Test Kamp" zelf.
   **Je ziet:** dezelfde opmaak als een bericht, adres `/kalenderitems/test-kamp/`, kruimelpad "Home » Kalender » Test Kamp".

## 4. Blok Activiteitenkalender

1. Zet het blok Activiteitenkalender op een conceptpagina, met het aantal op 1, en bekijk het voorbeeld; zet daarna het aantal op 5.
   **Je ziet:** bij 1 alleen "Test Vandaag"; bij 5 "Test Vandaag" (uitgelicht, in de lichte tint van de hoofdkleur met een rand links) en "Test Kamp", elk met de datum en de titel als link naar het item.

## 5. Permalinks en ander thema

1. Ga naar *Instellingen → Permalinks* en klik op *Wijzigingen opslaan*. Open daarna `/kalenderitems/` en een datumarchief.
   **Je ziet:** alles werkt nog.
2. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.
3. (Optioneel, alleen als het mag op de testsite) Activeer kort een standaardthema (bijvoorbeeld Twenty Twenty-Five), open `/kalenderitems/2026/` en activeer daarna Samen Slim Scouting weer.
   **Je ziet:** met het andere thema een "pagina niet gevonden" (de regels zijn weg); terug in dit thema werkt het adres weer zonder de permalinks op te slaan.

## 6. Opruimen

Verwijder de testpagina en de vier kalenderitems.
