# Testrapport fase 5.2: vertalingen en toegankelijkheid (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.25, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-5.2.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd): *Footer-widgets* `block-10`, *Sidebar-widgets* `block-2` t/m `block-4`, *Inactieve widgets* `block-9`, `block-5`, `block-6`.

Testinhoud (na afloop verwijderd): een WordPress-widget *Categorieën* als keuzelijst (`categories-2`) in *Footer-widgets*.

## Resultaat

Alle uitgevoerde stappen geslaagd. Stap 4 (Gravity Forms) is overgeslagen: de plugin staat niet op de testsite.

| Stap | Uitkomst |
|---|---|
| 1. Versie | "Samen Slim Scouting" 2.0.25 actief. |
| 2.1 Vertaalsjabloon | De `.pot` is bereikbaar (status 200, `text/plain`), met `Project-Id-Version: Samen Slim Scouting 2.0.25`, `X-Domain: samen-slim-scouting` en 252 teksten, onder meer "Site-instellingen", "Updates via GitHub", "Activiteitenkalender", "Callout" en "Kaart". |
| 2.2 Beheer | Site-instellingen: kop "Site-instellingen", tabs Beelden, Footer, Menu, Themakleuren, Diversen, knop "Instellingen opslaan". Blokeditor: categorie "Samen Slim Scouting" met de blokken in het Nederlands; het blok Activiteitenkalender met de velden "Kop" en "Aantal activiteiten". |
| 3.2 Label voor schermlezers | In de footer staat het label "Categorieën" bij de keuzelijst met de klasse `screen-reader-text`: 1 × 1 px, `clip-path: inset(50%)`, `position: absolute`, dus niet zichtbaar. De keuzelijst zelf is zichtbaar en het label hoort bij de keuzelijst (`labels[0]` = "Categorieën"). De titel van de widget staat zoals gewoonlijk erboven. |
| 3.3 Site | Home, de pagina "Over ons", het categoriearchief, de zoekpagina en `/kalenderitems/` op 1440 en 375 px: status 200, geen zichtbare `screen-reader-text`, geen horizontale scroll. |
| 3.4 Fouten | Geen JavaScript-fouten. De enige 404-meldingen in de console waren de testadressen `/?p=1` en `/category/nieuws/`, die op deze site niet bestaan (de 404-pagina van het thema verscheen correct). debug.log voor en na 55678 bytes. |
| 5. Opruimen | Widget verwijderd; de widgetgebieden zijn weer precies zoals vooraf. |

## Blijvende wijzigingen op de testsite

Geen.
