# Testplan fase 3.1: blok Callout

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.1.zip` (themaversie 2.0.9). Test op 1440, 768 en 375 px breed.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.9 als actief thema.

## 2. Blok invoegen

1. Maak een conceptpagina en open de blokkenlijst (+).
   **Je ziet:** bovenaan de categorie "Samen Slim Scouting" met het blok **Callout**.
2. Voeg het blok in.
   **Je ziet:** een vlak in de hoofdkleur met de skyline, links het icoon kompas, rechts "Titel" en een tekstregel.
3. Vul een titel en twee alinea's tekst in, en voeg een lijst toe.
   **Je ziet:** witte tekst in het vlak.

## 3. Afbeelding

1. Kies rechts onder *Afbeelding* elk van de 10 iconen en daarna "Geen".
   **Je ziet:** het gekozen icoon links in het vlak; bij "Geen" geen afbeelding.
2. Zet "Eigen beeld" aan en kies een afbeelding uit de mediabibliotheek.
   **Je ziet:** die afbeelding links in het vlak.

## 4. Knop

1. Vul onder *Knop* een tekst in, zonder link.
   **Je ziet:** geen knop.
2. Vul een link in en kies achtereenvolgens Blauw, Groen en Zwart.
   **Je ziet:** een ronde knop in hoofdletters met een pijltje, in de gekozen kleur.

## 5. Voorkant

1. Bekijk de pagina met *Voorbeeld* op 1440, 768 en 375 px.
   **Je ziet:** hetzelfde als in de editor; de skyline beweegt langzaam. Op 1024 px en smaller staat de afbeelding gecentreerd boven de tekst. De knop opent de link.
2. Wissel onder *Site-instellingen → Themakleuren* de hoofdkleur en herlaad.
   **Je ziet:** het vlak en de skyline in de nieuwe kleur, op de site en in de editor. Zet de kleur terug.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 6. Opruimen

Verwijder de testpagina en zet de instellingen terug.
