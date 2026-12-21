# Testplan fase 3.3: blok Featured items

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.3.zip` (themaversie 2.0.13). Test op 1440, 768 en 375 px breed. Vergelijk met `docs/expected-markup/19-block-featured-items.html` (vrijheid.scouting.nl/programma-en-workshops/).

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.13 als actief thema.

## 2. Blok invoegen

1. Maak een conceptpagina en open de blokkenlijst (+).
   **Je ziet:** onder "Samen Slim Scouting" Callout, Twee kolommen en **Featured items**. "Featured item" staat er niet los in.
2. Voeg Featured items in.
   **Je ziet:** "Kop (optioneel)" en één item met "Kop", een leeg beeldvak en "Tekst…".
3. Voeg met de **+** in het blok nog twee items toe. Verplaats het derde item naar voren en verwijder er daarna een.
   **Je ziet:** de items naast elkaar; verplaatsen en verwijderen werken.

## 3. Inhoud

1. Vul per item een kop, een beeld (rechts onder *Beeld*), een alinea en een lijst met een link in.
   **Je ziet:** de kop groot in de hoofdkleur, het beeld 200 px hoog, de lijst met ronde pijltjes (›) in de hoofdkleur.
2. Laat de kop van het blok leeg.
   **Je ziet:** op de site geen `h4` boven de items.

## 4. Knop

1. Vul bij een item onder *Knop* een tekst in, zonder link.
   **Je ziet:** geen knop; de kop van het item is geen link. Er staat geen kleurkeuze, wel de uitleg.
2. Vul een link in.
   **Je ziet:** een knop in de steunkleur; op de site zijn de knop en de kop van het item een link naar dat adres.

## 5. Voorkant

1. Bekijk de pagina met *Voorbeeld* op 1440, 768 en 375 px.
   **Je ziet:** hetzelfde als in de editor; op 1440 px drie items naast elkaar, op 768 px twee, op 375 px één. Geen horizontale scroll.
2. Wissel onder *Site-instellingen → Themakleuren* de hoofd- en steunkleur en herlaad.
   **Je ziet:** koppen en pijltjes in de nieuwe hoofdkleur, de knop in de nieuwe steunkleur; op de site en in de editor. Zet de kleuren terug.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 6. Opruimen

Verwijder de testpagina en zet de instellingen terug.
