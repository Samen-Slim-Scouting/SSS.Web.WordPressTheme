# Testrapport fase 5.4: maandkalender (uitgevoerd door Claude)

Datum: 22-12-2026 (de testdag, "vandaag" = 22 december). Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3). Thema 2.0.27, geïnstalleerd door de gebruiker. De site is nog niet vervangen door een kopie van www; Samen Slim Scouting was al actief. Testplan: `testplan-fase-5.4.md`.

Uitgangssituatie (vooraf vastgelegd, na afloop gecontroleerd):
- *Sidebar-widgets*: `block-2` t/m `block-4`.
- *Footer-widgets*: `block-10`.
- *Inactieve widgets*: `block-9`, `block-5`, `block-6`.
- Themakleuren: `green-main` / `blue-support`.

Testinhoud (na afloop definitief verwijderd, niet in de prullenbak):
- vijf kalenderitems: 17 en 22 december; twee op 25 december; een concept op 28 december;
- de pagina "Test maandkalender" met de template *Pagina met sidebar*;
- twee widgets *Maandkalender*: in de sidebar zonder titel, in de footer met de titel "Kalender".

## Resultaat

Eén bevinding (B1): in de **sidebar** krijgen de dagen met een activiteit niet de kleur van het thema. De rest is geslaagd.

| Stap | Uitkomst |
|---|---|
| 1. Installatie | 2.0.27 actief. |
| 3. Widget plaatsen | De widget "Maandkalender" staat in de lijst. Het formulier heeft één veld "Titel (optioneel)" met uitleg. |
| 4.1 Navigatie | Een balk in de steunkleur (blauw), 48 px hoog, met de pijlen en "December 2026". |
| 4.2 Rooster | Ma tot en met Zo, beginnend op maandag; 35 vakjes, waarvan 4 leeg (1 vóór de 1e, 3 na de 31e). De kolommen staan recht onder de dagnamen. |
| 4.3 Vandaag | De 22e (met een item) staat in een lichte tint van de hoofdkleur en is een link. Het rondje voor een gewone dag vandaag is niet gezien, omdat vandaag een item had. |
| 4.4 Verleden | De 17e is een grijs vakje met een link. De andere voorbije dagen zijn bijna onzichtbaar grijs, zoals de plugin. |
| 4.5 Toekomst | De 25e is een tint met een link. Het concept op de 28e heeft geen link. |
| 4.6 Footer | De titel "Kalender" staat erboven. De cijfers van de dagen met een activiteit zijn **groen (hoofdkleur)** en goed leesbaar; de 17e is grijs. In de sidebar staat geen titel. |
| 4.6 Sidebar | **B1:** de cijfers van de 22e, de 25e **en de voorbije 17e** zijn blauw (`#0066b2`) in plaats van groen en grijs. Ook valt de binnenruimte van de lijst weg. |
| 4.7 Kleurcombinatie | Met rood / paars zijn de balk paars en de tinten rood. Het cijfer is in de footer rood, in de sidebar blauw (B1). Daarna teruggezet. |
| 4 op 375 px | Hetzelfde beeld, smaller (vakjes van 40 en 46 px), geen horizontale scroll. |
| 5.1 Dagarchief | Een klik op de 25e geeft `/kalenderitems/2026/12/25/` met de kop "25 december 2026" en de twee items van die dag. |
| 5.2 Bladeren | Pijl rechts: `?vm=1&vj=2027`, "Januari 2027". Twee keer links: "November 2026". De andere argumenten blijven behouden. |
| 5.2 robots | Niet te beoordelen: op deze site staat *Zoekmachines ontmoedigen* aan, waardoor elke pagina `noindex, nofollow` heeft, ook zonder `?vm=`. |
| 5.3 Grenzen | `?vm=12&vj=2028`: de pijl rechts is een lichter `span` zonder link. `?vm=1&vj=2024`: de pijl links ook. `?vm=13&vj=1900` en `?vm=abc&vj=<x>`: de huidige maand, status 200, geen fout. |
| 5.4 Toetsenbord | De tabvolgorde is Vorige maand, Volgende maand, 17, 22, 25, daarna verder op de pagina. Elk heeft een focusrand. |
| 5.5 Toegankelijke namen | "Vorige maand", "Volgende maand", "17 december 2026: 1 activiteit", "22 december 2026: 1 activiteit", "25 december 2026: 2 activiteiten". |
| 6. Fouten | Geen JavaScript-fouten in de console. debug.log is voor en na 55678 bytes. |
| 7. Opruimen | Items, pagina en widgets zijn verwijderd. De widgetgebieden en de kleuren zijn weer zoals vooraf. |

## B1: kleuren van de kalender in de sidebar

**Oorzaak:** in `src/scss/layout/_sidebar.scss` staan `#sidebar .widget ul { padding: 0 }` en `#sidebar .widget ul a { color: $blue }`. Door het ID winnen die regels van de kalenderregels. In het oude thema had de plugin zelf een ID in zijn selectors (`#container-calendar`), waardoor de kalenderkleuren daar wel wonnen. Hetzelfde probleem in de footer was in deze fase al opgelost.

**Voorstel herstelronde 5.4.1:** dezelfde uitzondering als in de footer (`ul:not(.day-labels, .dates)`) in de sidebar. Dat is één selector.

## Blijvende wijzigingen op de testsite

Geen. Opgemerkt: de plugin *Scouting groepen Events calendar Widget* staat op de testsite actief (widgettype `scoutingnl_calendar_widget`). Die is niet aangeraakt.

Bij het eerste testscript liep de pagina zonder kalender, omdat de REST-API een nieuwe widget niet in het widgetgebied zet. Door de fout in dat script werden de kleuren op rood en paars laten staan. Ze zijn direct handmatig teruggezet en gecontroleerd. De tweede, volledige uitvoering hierboven zette alles zelf terug.
