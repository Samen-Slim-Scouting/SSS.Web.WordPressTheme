# Testrapport fase 5.1: updates via GitHub (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.24, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-5.1.md`, deel A (met de placeholder `OWNER/REPO`). Deel B wacht op een echte repository.

Uitgangssituatie tab *Diversen* (vooraf vastgelegd, na afloop gecontroleerd): *Pagina niet gevonden* "— Geen —", *Tegel-URL* standaard OpenStreetMap, *Updates via GitHub* aan.

Testinhoud: geen.

## Resultaat

Alle stappen van deel A geslaagd.

| Stap | Uitkomst |
|---|---|
| A1. Versie | "Samen Slim Scouting" 2.0.24 actief. |
| A2.1 Instelling | Vinkje *Updates via GitHub* staat aan, met de hulptekst over api.github.com, het IP-adres van de server en bezoekers, en de zin "Nog niet actief: de GitHub-repository van het thema is nog niet ingesteld." |
| A2.2 Opslaan | Uit gezet en opgeslagen: het vinkje blijft uit, de diagnose zegt "Updates via GitHub: uit". Weer aan gezet: het vinkje staat aan, de diagnose zegt "niet ingesteld". *Pagina niet gevonden* en *Tegel-URL* bleven beide keren gelijk. |
| A2.3 Diagnose | "Updates via GitHub: niet ingesteld". |
| A3.1 Updates | *Dashboard → Updates* met *Opnieuw controleren*: geen thema-updates, "Samen Slim Scouting" komt op de pagina niet voor. Geen JavaScript-fouten. De enige melding is een bestaande melding van Yoast SEO (zoekmachines geblokkeerd), los van het thema. |
| A3.2 Site | Home, `/kalenderitems/` en een zoekpagina: status 200, met de stijlen van het thema. |
| A3.3 Fouten | Geen meldingen in de browserconsole; debug.log voor en na 55678 bytes. |

## Blijvende wijzigingen op de testsite

Geen. *Updates via GitHub* staat weer aan, zoals vooraf.
