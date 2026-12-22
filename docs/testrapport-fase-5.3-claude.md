# Testrapport fase 5.3: afronding (uitgevoerd door Claude)

Datum: 22-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.26, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-5.3.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd): tab *Footer*, regel "Thema door Samen Slim Scouting" **uit**.

Testinhoud: geen.

## Resultaat

Alle stappen geslaagd.

| Stap | Uitkomst |
|---|---|
| 1.1 Installatie | "Samen Slim Scouting" 2.0.26 actief, geen meldingen op *Thema's*. Vereist WordPress 7.0 en PHP 8.0. |
| 1.2 Themagegevens | Miniatuur met het logo van Samen Slim Scouting (1200 px breed, `screenshot.png?ver=2.0.26`), "Versie: 2.0.26", "Door Samen Slim Scouting" met een link naar https://samenslimscouting.nl/, en de Nederlandse beschrijving ("Thema voor scoutingverenigingen. Een uitbreiding op het Scouting Nederland-thema 'scoutingnl 2020', zonder verplichte plugins. Aangeboden door Samen Slim Scouting."). |
| 2.1 Site-instellingen | Bovenaan "Aangeboden door Samen Slim Scouting", met het logo en een link. Onderaan "Hulp nodig? Mail naar info@samenslimscouting.nl of kijk op samenslimscouting.nl", met een `mailto:`-link en een link naar de website. Het diagnoseblok toont "Thema: Samen Slim Scouting 2.0.26". |
| 2.2 Blokeditor | In de blok-inserter staat de categorie "Samen Slim Scouting" met Callout, Twee kolommen, Featured items, Nieuws items, Kaart en Activiteitenkalender. Het binnenblok Featured item staat ook in die categorie, maar kan alleen binnen Featured items worden ingevoegd. |
| 2.3 Footerregel | Aan: onderaan de footer staat "Thema door Samen Slim Scouting", met een link naar https://samenslimscouting.nl/. De voorpagina noemt het merk precies één keer. Uit: geen regel, het merk komt niet voor in de HTML en de footer blijft even hoog (287 px). Met de regel uit noemen ook de pagina "Over ons", het categoriearchief, de zoekpagina, `/kalenderitems/` en de 404-pagina het merk nergens. |
| 3.1 Rondgang | Voorpagina, "Over ons", categoriearchief, zoekpagina, `/kalenderitems/` en een niet-bestaand adres (status 404, "Pagina niet gevonden") op 1440 en 375 px: alles in standards mode, geen horizontale scroll, uiterlijk zoals in fase 5.2. |
| 3.2 Fouten | Geen JavaScript-fouten. De enige 404-melding in de console is het opzettelijk niet-bestaande testadres zelf. Er ontbreken geen stijlbladen, scripts of afbeeldingen. debug.log is voor en na 55678 bytes. |
| 4. Opruimen | De footerregel staat weer uit, zoals vooraf. |

## Blijvende wijzigingen op de testsite

Geen.
