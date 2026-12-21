# Testplan fase 3.2: blok Twee kolommen

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-3.2.zip` (themaversie 2.0.11). Test op 1440, 768 en 375 px breed. Vergelijk met `docs/expected-markup/20-block-two-columns.html` (vrijheid.scouting.nl/scouts-in-de-oorlog/).

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.11 als actief thema.

## 2. Blok invoegen

1. Maak een conceptpagina en open de blokkenlijst (+).
   **Je ziet:** onder "Samen Slim Scouting" de blokken **Callout** en **Twee kolommen**.
2. Voeg Twee kolommen in.
   **Je ziet:** twee kolommen naast elkaar. Links een vlak van 350 px met "Kop", daaronder "Tekst…", alles op een lichte tint van de hoofdkleur. Rechts een kader in de hoofdkleur met "Kop" en een tekstregel.
3. Vul links een kop en een tekst in (met een regelafbreking), rechts een kop, een alinea, een tussenkop en een lijst.
   **Je ziet:** de linkertekst als platte tekst; rechts de tussenkop in de hoofdkleur.

## 3. Beeld

1. Kies rechts onder *Beeld* een afbeelding.
   **Je ziet:** de afbeelding als achtergrond van het vlak links boven (350 px hoog), met de kop in wit en een schaduw erop.
2. Klik *Verwijder beeld*.
   **Je ziet:** het vlak zonder afbeelding.

## 4. Knoppen

1. Vul onder *Knop links* en *Knop rechts* een tekst in, zonder link.
   **Je ziet:** geen knoppen.
2. Vul bij beide een link in. Kies bij *Knop rechts* achtereenvolgens Blauw, Groen en Zwart.
   **Je ziet:** links een knop in de steunkleur (bij *Knop links* staat geen kleurkeuze, wel de uitleg); rechts een knop in de gekozen kleur. Beide staan onderaan hun kolom.

## 5. Voorkant

1. Bekijk de pagina met *Voorbeeld* op 1440, 768 en 375 px.
   **Je ziet:** hetzelfde als in de editor. Op 1024 px en smaller staan de kolommen onder elkaar. De knoppen openen hun link.
2. Wissel onder *Site-instellingen → Themakleuren* de hoofd- en steunkleur en herlaad.
   **Je ziet:** de tint links, het kader en de tussenkoppen rechts in de nieuwe hoofdkleur, de linkerknop in de nieuwe steunkleur; op de site en in de editor. Zet de kleuren terug.
3. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## 6. Callout (regressie)

1. Voeg een Callout in en open *Knop*.
   **Je ziet:** de hulptekst bij Kleur, zoals in fase 3.1.1.

## 7. Opruimen

Verwijder de testpagina en zet de instellingen terug.
