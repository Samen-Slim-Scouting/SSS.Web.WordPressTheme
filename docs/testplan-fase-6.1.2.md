# Testplan fase 6.1.2: herstel back-up downloaden (plugin 1.0.1)

Testsite: **https://test.scouting-collect.nl** (kopie van www, met de plugin Timber actief en PHP-meldingen op het scherm). Bestanden:

- `dist/samen-slim-scouting-fase-6.1.2.zip`: thema 2.0.31, met plugin 1.0.1 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.0.1 los.

Dit herstelt bevinding B1 uit `testrapport-fase-6.1-claude.md`: het gedownloade back-upbestand begon met een PHP-melding van Timber en was daardoor niet in te lezen. Leg vooraf de site-instellingen (kleuren) vast en zet ze na afloop terug.

## 1. Installatie

1. Installeer de themazip (*Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.31. De plugin blijft 1.0.0: het thema installeert hem niet opnieuw.
2. Installeer de losse plugin-zip (*Plugins → Nieuwe plugin → Plugin uploaden → Vervang huidige door geüploade*).
   **Je ziet:** *Samen Slim Scouting – Overstap* 1.0.1, actief. De back-up en de toestand van de wizard blijven zoals ze waren.

## 2. Downloaden

1. Voer in *Weergave → Overstappen* stap 1 uit. Klik op **Back-up downloaden**.
   **Je ziet:** een bestand `sss-overstap-backup-….json` dat begint met `{` en `"format": "sss-migration-backup"`, zonder "Deprecated" of andere PHP-melding ervoor.

## 3. Inlezen

1. Klik op **Back-up verwijderen** en bevestig. Lees het bestand uit stap 2 in met **Back-up terugzetten uit bestand**.
   **Je ziet:** "De back-up is ingelezen. Je kunt nu stappen terugzetten."
2. Verwijder de back-up opnieuw en lees een bestand in dat met plugin 1.0.0 is gedownload (met de PHP-melding vooraan), als je dat hebt.
   **Je ziet:** ook dat bestand wordt ingelezen.
3. Lees een willekeurig ander JSON-bestand in.
   **Je ziet:** "Dit is geen back-upbestand van deze plugin."
4. Lees het bestand uit stap 2 weer in en zet stap 1 terug.
   **Je ziet:** "Teruggezet: 1"; de kleuren zijn weer zoals vooraf.

## 4. Fouten

1. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
