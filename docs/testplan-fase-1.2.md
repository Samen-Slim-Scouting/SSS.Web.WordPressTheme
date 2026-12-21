# Testplan fase 1.2: herstelronde

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-1.2.zip` (themaversie 2.0.2). Achtergrond: [testrapport-fase-1.1-claude.md](testrapport-fase-1.1-claude.md).

## 1. Installatie

1. *Weergave → Thema's → Nieuw thema → Thema uploaden*, kies de zip en kies **Vervang huidige door geüploade**.
   **Je ziet:** "Samen Slim Scouting" 2.0.2 als actief thema; de instellingen zijn bewaard.

## 2. Menu

1. Zet https://test.scouting-collect.nl/prijzen/ en https://scouting-collect.nl/prijzen/ naast elkaar op 1440 px.
   **Je ziet:** de menu-items staan op dezelfde plek (het eerste item "Home" begint even ver van de rechterkant).
2. Zet een notificatie aan (tekst en link) en kijk opnieuw.
   **Je ziet:** de notificatie heeft dezelfde ruimte als de andere items; het menu loopt niet over het logo.

## 3. Uitgelichte afbeelding

1. Geef een (concept)pagina een uitgelichte afbeelding en bekijk haar met *Voorbeeld* op 1440 en 375 px, met de standaardtemplate en met **Pagina met zoekformulier**.
   **Je ziet:** de afbeelding op containerbreedte, links gelijk met de titel en de tekst, niet meer tegen de rand van het venster.
2. Optioneel: kies die pagina onder *Site-instellingen → Diversen* als "Pagina niet gevonden" en open een niet-bestaand adres.
   **Je ziet:** ook daar de afbeelding in de container.

## 4. Instellingenpagina

1. Open *Site-instellingen → Beelden* met een logo ingesteld.
   **Je ziet:** "Verwijderen" op één lijn met de knop "Kies afbeelding", met wat ruimte ertussen.

## 5. Extra CSS (overstappen)

1. Open op www.scouting-collect.nl (oude thema) *Weergave → Customizer → Extra CSS* en kopieer de inhoud. Plak die op de testsite in *Weergave → Customizer → Extra CSS* en publiceer.
   **Je ziet:** op de homepagina vinkjes in de lijst "Zo werkt het in de praktijk" en een schaduw rond de afbeelding van het media-en-tekstblok, zoals op de oude site.
