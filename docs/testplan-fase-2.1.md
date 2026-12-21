# Testplan fase 2.1: herstelronde

Testsite: **https://test.scouting-collect.nl**. Vergelijk met **https://scouting-collect.nl** (oude thema). Bestand: `dist/samen-slim-scouting-fase-2.1.zip` (themaversie 2.0.4). Achtergrond: [testrapport-fase-2-claude.md](testrapport-fase-2-claude.md).

## 1. Installatie

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en kies **Vervang huidige door geüploade**.
   **Je ziet:** "Samen Slim Scouting" 2.0.4 als actief thema; de instellingen en de slider op de homepagina zijn bewaard.

## 2. Bannerkop op kleine schermen

1. Zet bij een pagina "Banner tonen" aan met een kop van een paar woorden (bijvoorbeeld "Zomerkamp 2027") en bekijk haar op 1440, 768 en 375 px.
   **Je ziet:** op 1440 px een kop van 80 px (zoals voorheen); op 768 px 40 px, op 375 px 32 px. Woorden breken niet midden in en de pagina scrolt niet opzij.

## 3. Kruimelpad

1. Zoek naar `kamp` en open een niet-bestaand adres, op de testsite en op de oude site.
   **Je ziet:** op beide "Home » Je zocht naar kamp" en "Home » 404-fout: pagina niet gevonden".

## 4. Editorpaneel

1. Open een pagina in de blokeditor en zet in het paneel "Banner" de schakelaar "Banner tonen" aan. Doe hetzelfde met "Slider tonen" bij de homepagina.
   **Je ziet:** ruimte tussen de schakelaar en de velden eronder, en tussen de velden onderling.
2. Gebruik bij de slider "Omhoog", "Omlaag" en "Slide verwijderen" en kijk met *Voorbeeld* (niet opslaan, of zet het daarna terug).
   **Je ziet:** de volgorde in het voorbeeld volgt het paneel.

## 5. Slider

1. Open de homepagina.
   **Je ziet:** de slider met de twee slides van de oude site, wisselend om de 5 seconden.
