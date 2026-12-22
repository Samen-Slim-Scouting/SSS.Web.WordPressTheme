# Testrapport fase 6.1.2: herstel back-up downloaden (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl, met de plugin Timber actief en PHP-meldingen op het scherm. Thema 2.0.31 en plugin *Samen Slim Scouting – Overstap* 1.0.1, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.1.2.md`.

Uitgangssituatie (vooraf vastgelegd als momentopname, na afloop vergeleken): plugin actief met een lege back-up en zonder uitgevoerde stappen; themakleuren `green-main` / `blue-support`. `debug.log` voor en na: 55678 bytes.

## Resultaat

Alle stappen geslaagd. Bevinding B1 uit fase 6.1 is opgelost.

| Stap | Uitkomst |
|---|---|
| 1.1 Thema | Geslaagd. `style.css` op de site: versie 2.0.31. |
| 1.2 Plugin | Geslaagd. *Samen Slim Scouting – Overstap* 1.0.1, actief; back-up en wizardtoestand zoals vooraf. |
| 2.1 Downloaden | Geslaagd. Na het uitvoeren van stap 1 begint het gedownloade bestand met `{` en `"format": "sss-migration-backup"`. Er staat geen "Deprecated" in, en het hele bestand is geldige JSON (1 bewaarde waarde). |
| 3.1 Inlezen | Geslaagd. Na *Back-up verwijderen* ("De back-up is verwijderd …") wordt het bestand ingelezen: "De back-up is ingelezen. Je kunt nu stappen terugzetten." |
| 3.2 Bestand van 1.0.0 | Geslaagd. Het bestand dat in fase 6.1 met plugin 1.0.0 is gedownload, begint met `<br /><b>Deprecated</b>: …` en wordt nu ook ingelezen. |
| 3.3 Ander JSON-bestand | Geslaagd. "Dit is geen back-upbestand van deze plugin." |
| 3.4 Terugzetten | Geslaagd. Het nieuwe bestand opnieuw ingelezen, stap 1 teruggezet: "Teruggezet: 1". Instellingen, menulocaties, Extra CSS, achtergrond en templates gelijk aan vooraf. |
| 4. Fouten | Geslaagd. `debug.log` ongewijzigd; geen fouten in de browserconsole op de wizardpagina. |

## Blijvende wijzigingen door deze test

- De kaart van stap 1 toont nu "teruggezet op 22 december 2026 12:54"; vooraf had stap 1 geen markering. De back-up is leeg, zoals vooraf.
