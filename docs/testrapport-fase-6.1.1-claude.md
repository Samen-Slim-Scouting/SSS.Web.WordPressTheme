# Testrapport fase 6.1.1: herstel installatie van de overstap-plugin (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3), kopie van www.scouting-collect.nl. Thema 2.0.30 en plugin *Samen Slim Scouting – Overstap* 1.0.0, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-6.1.1.md`.

Uitgangssituatie: Samen Slim Scouting actief; de plugin actief. Stap 1, 2 en 3 van de wizard waren al uitgevoerd door de gebruiker (22-12-2026, 12:24–12:25). Deze test heeft alleen pagina's gelezen: geen stap uitgevoerd of teruggezet, niets gewijzigd. `debug.log` voor en na: 55678 bytes.

## Resultaat

Alle stappen geslaagd. De fout "De link die je volgde is verlopen." onder de wizard is opgelost.

| Stap | Uitkomst |
|---|---|
| 1. Installatie | Geslaagd. `style.css` op de site: versie 2.0.30. Plugin `samen-slim-scouting-migration` 1.0.0 actief, niet opnieuw geïnstalleerd. Geen meldingen van het thema. |
| 2.1 Wizardpagina | Geslaagd. *Weergave → Overstappen* (HTTP 200) toont stap 1 tot en met 9 (stap 1–3 met "uitgevoerd op …") en de voettekst "Bedankt voor het gebruiken van WordPress. Versie 7.2". Geen "De link die je volgde is verlopen." |
| 2.2 Console | Geslaagd. Geen fouten in de browserconsole. |
| 3.1 Verborgen pagina | Geslaagd. `admin.php?page=sss-install-migration` zonder parameters geeft "De link die je volgde is verlopen." (de pagina bestaat en vraagt een geldige link), geen 404. WordPress noemt het scherm `admin_page_sss-install-migration` (te zien in een link van WP Mail SMTP): een vaste hook-naam. |
| 3.2 Niet in het menu | Geslaagd. Op het dashboard verwijst geen menu-item naar de pagina. (Op de pagina zelf bevatten *Customizer* en *Achtergrond* hem alleen als terugkeeradres.) |
| 4. Foutenlog | Geslaagd. `debug.log` ongewijzigd (55678 bytes). |

## Niet getest

- Installeren met FTP-gegevens via de knop in de melding: de testsite kan direct schrijven, dus die melding verschijnt daar niet.
- *Melding verbergen* bij de installatiemelding van het thema: om dezelfde reden niet te zien.

## Blijvende wijzigingen door deze test

Geen.
