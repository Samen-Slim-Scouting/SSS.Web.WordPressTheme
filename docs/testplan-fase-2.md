# Testplan fase 2: banner, slider en kruimelpad

Testsite: **https://test.scouting-collect.nl**. Vergelijk met **https://scouting-collect.nl** (oude thema). Bestand: `dist/samen-slim-scouting-fase-2.zip` (themaversie 2.0.3). Test op 1440, 768 en 375 px breed.

## 1. Installatie

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en kies **Vervang huidige door geüploade**. De zip is ongeveer 17 MB door de video; werkt het uploaden niet, zet de map dan via FTP in `wp-content/themes/`.
   **Je ziet:** "Samen Slim Scouting" 2.0.3 als actief thema; de instellingen zijn bewaard.
2. Open *Weergave → Site-instellingen → Diversen* en het diagnoseblok.
   **Je ziet:** geen "Weergavemodus" meer. De broncode van elke pagina begint met `<!DOCTYPE html>`.

## 2. Banner op een pagina

1. Open een gewone pagina (niet de homepagina) in de blokeditor. Rechts, in de tab *Pagina*, staat het paneel **Banner**.
2. Zet "Banner tonen" aan, kies een achtergrondbeeld, vul een kop in, laat het type op **Laag** staan en sla op.
   **Je ziet:** onder de kop van de site een banner van 380 px hoog met het beeld en de kop in witte UrbanJungle-letters met schaduw. Daaronder het kruimelpad.
3. Zet het type op **Hoog**.
   **Je ziet:** de banner is 580 px hoog.
4. Verwijder het beeld (knop "Verwijderen"). Stel onder *Site-instellingen → Beelden* een standaard bannerbeeld in.
   **Je ziet:** de banner toont het standaard bannerbeeld.
5. Zet "Banner tonen" uit.
   **Je ziet:** geen banner; de inhoud begint wat lager (ruimte voor de kop van de site), zoals voorheen.

## 3. Banner op een bericht en een categorie

1. Herhaal stap 2.2 bij een bericht.
   **Je ziet:** dezelfde banner.
2. Open een categoriearchief (bijvoorbeeld via een link onder een bericht).
   **Je ziet:** altijd een lage banner met het standaard bannerbeeld, zonder kop. Zonder standaard bannerbeeld een lichtgrijs vlak.

## 4. Slider op de homepagina

De voorpagina moet de template **Homepagina** hebben.

1. Open de voorpagina in de blokeditor. Rechts staat het paneel **Slider** (geen Banner).
2. Zet "Slider tonen" aan, type **Slider**, voeg met "Slide toevoegen" één slide toe met beeld en kop, en sla op.
   **Je ziet:** een slide van 380 px hoog over de volle breedte, met de kop. Er beweegt niets en er is geen kruimelpad. Het logo staat niet meer over de eerste kop van de inhoud.
3. Voeg een tweede en derde slide toe en sla op.
   **Je ziet:** elke 5 seconden schuift de volgende slide in (overgang van 1,5 s); na de laatste komt weer de eerste, zonder terugspoelen. Met de muis op de slider staat hij stil.
4. Gebruik "Omhoog", "Omlaag" en "Slide verwijderen".
   **Je ziet:** de volgorde op de site volgt de volgorde in het paneel.
5. Druk op de site op Tab tot de focus in de slider komt.
   **Je ziet:** rechtsonder een knop "Pauzeren". Enter stopt de slider en de knop heet dan "Afspelen"; nogmaals Enter laat hem weer lopen.
6. Zet het type op **Video**, vul een kop in en sla op.
   **Je ziet:** de video van het thema over de volle breedte (680 px hoog op 1440 px, 500 px op 800–1024 px, 400 px op 768 px, 300 px op 375 px), zonder geluid, in een lus, met de kop eroverheen. Vergelijk met de oude site als daar de video aan staat.
7. Tab naar de knop "Pauzeren" in de video.
   **Je ziet:** de video stopt en start met de knop.

## 5. Minder beweging

1. Zet in Windows *Instellingen → Toegankelijkheid → Visuele effecten → Animatie-effecten* uit (of in macOS *Beweging beperken* aan) en herlaad de homepagina.
   **Je ziet:** bij de slider blijft de eerste slide staan; bij de video start die niet vanzelf en staat de knop op "Afspelen".

## 6. Kruimelpad

Vergelijk met de oude site (Yoast). Het kruimelpad staat direct boven de inhoud, met " » " ertussen; het laatste deel is geen link.

| Pagina | Je ziet |
|---|---|
| Subpagina (bijvoorbeeld onder "Wat kan") | Home » Wat kan … » Subpagina |
| Bericht | Home » Titel |
| Categorie | Home » (oudercategorie ») Categorie |
| Zoeken naar "kamp" | Home » Je zocht naar kamp (sinds 2.1) |
| Niet-bestaand adres | Home » 404-fout: pagina niet gevonden (sinds 2.1) |
| Voorpagina | geen kruimelpad |

## 7. Opruimen

Zet de slider- en bannerinstellingen terug zoals ze waren en verwijder testberichten of -beelden. Noteer in het testrapport wat blijvend is gewijzigd.
