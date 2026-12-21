# Testrapport fase 3.6: blok Activiteitenkalender (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.19, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-3.6.md`. Instellingen vooraf: hoofdkleur `blue-main`, steunkleur `green-support`.

Testpagina (na afloop verwijderd): een alinea, drie kalenderblokken (standaard; kop "Agenda" met aantal 3; kop met alleen spaties en aantal 99) en nog een alinea. Een tweede testpagina met een kalender- en een kaartblok diende om de breedtes te vergelijken.

## Resultaat

Alle stappen geslaagd. Het posttype `sss_event` bestaat nog niet (fase 4), dus alleen de lege toestand is getest.

| Stap | Uitkomst |
|---|---|
| 1. Versie | 2.0.19 actief. |
| 2. Invoegen | Het blok staat als "Activiteitenkalender" in de categorie Samen Slim Scouting, met het kalenderpictogram. In de editor: een groene balk (steunkleur) met "Komende activiteiten" en daaronder "Er zijn geen komende activiteiten.". |
| 2. Zijbalk | Paneel *Instellingen*: *Kop* leeg, met "Komende activiteiten" als voorbeeldtekst; *Aantal activiteiten* 5, van 1 tot 20. Kop "Agenda" en aantal 3: de balk toont "Agenda", de attributen zijn `title: "Agenda"` en `count: 3`. Kop weer leeg: de balk toont weer "Komende activiteiten". Geen JavaScript-fouten. |
| 3. Markup | `.gb-calendar > .container.no-padding > .row.no-gutters > .col > .container-calendar > .calendar-nav > .period` en daaronder `p.no-events`, zoals ontwerp D3. Het blok wordt niet omwikkeld met `gb-standard`. Een kop met alleen spaties geeft de standaardkop. |
| 3. Uiterlijk | Balk 48 px hoog, witte tekst gecentreerd, achtergrond `#00a551` (steunkleur groen). Melding gecentreerd met 16 px binnenruimte en een rand van 1 px `#eee`. Witruimte 32 px boven en onder. Editor en site zien er hetzelfde uit. |
| 3. Breedte | Even breed als de tekst en de kaart: 1140 px bij 1440, 688 px bij 768 en 343 px bij 375; geen horizontale scroll. |
| 3. Kleur | Steunkleur rood: de balk wordt `#e1071a`. Teruggezet op groen en gecontroleerd. |
| 3. debug.log | Voor en na 55678 bytes: geen nieuwe meldingen. |
| 4. Opruimen | Beide testpagina's verwijderd (200). |

## Opmerkingen

- Niet getest, omdat het posttype pas in fase 4 komt: de lijst met activiteiten (selectie vanaf vandaag, volgorde, aantal, uitlichten van de eerstvolgende, datumnotatie, links) en de grens van 20 bij een aantal van 99. Dat komt in het testplan van fase 4.

## Blijvende wijzigingen op de testsite

Geen. De steunkleur staat weer op `green-support`.
