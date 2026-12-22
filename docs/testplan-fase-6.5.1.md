# Testplan fase 6.5.1: herstel stap 9 (plugin 1.4.1)

Testsite: **https://test.scouting-collect.nl** (kopie van www). Bestanden:

- `dist/samen-slim-scouting-fase-6.5.1.zip`: thema 2.0.36, met plugin 1.4.1 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.4.1 los.

Dit herstelt fout 1 en opmerking 2 uit `testrapport-fase-6.5-claude.md`:

- het getal in het verslag van stap 9 klopte niet na terugzetten en verwijderen;
- een tweede keer deactiveren overschreef het verslag;
- verwijderen vroeg niet naar de open stappen.

Leg vooraf vast welke plugins actief zijn, en zet dat na afloop terug. Dit plan verwijdert geen plugins.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.36 en *Samen Slim Scouting – Overstap* 1.4.1, actief. De toestand van de wizard blijft zoals hij was.

## 2. Verslag na twee keer deactiveren

1. Open *Weergave → Overstappen*, stap 9. Vink Timber en "Ik sla deze stappen bewust over" aan, klik op **Deactiveren** en bevestig.
   **Je ziet:** stap 9 "uitgevoerd", met "Om te zetten of omgezet: 1" (of meer, als het verslag al regels had van een eerdere keer) en "Timber: gedeactiveerd".
2. Doe hetzelfde met de kalenderwidget-plugin.
   **Je ziet:** het verslag noemt nu ook "Scouting groepen Events calendar Widget: gedeactiveerd", en het getal is één hoger. "Timber: gedeactiveerd" staat er nog.
3. Klik op **Deze stap terugzetten**.
   **Je ziet:** "Teruggezet: 2"; beide plugins zijn weer actief.
4. Vink Timber weer aan (met "bewust overslaan") en klik op **Deactiveren**.
   **Je ziet:** het verslag begint opnieuw: "Om te zetten of omgezet: 1" en alleen "Timber: gedeactiveerd".
5. Zet stap 9 weer terug.
   **Je ziet:** "Teruggezet: 1"; Timber is weer actief.

## 3. Verwijderen vraagt naar de open stappen

1. Vink ACF Pro aan (niet actief), **niet** "bewust overslaan", en klik op **Definitief verwijderen**. Bevestig.
   **Je ziet:** "Niet alle stappen 1 tot en met 7 zijn uitgevoerd. …". ACF Pro staat nog onder *Plugins*.

## 4. Opruimen

1. Zet de actieve plugins terug zoals vooraf.
2. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
