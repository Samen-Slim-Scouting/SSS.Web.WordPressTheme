# Bronvermelding

## Herkomst

Dit thema is een uitbreiding op het Scouting Nederland-thema "scoutingnl 2020" (versie 1.7.10), oorspronkelijk gemaakt door RWW voor Scouting Nederland. De code is volledig opnieuw geschreven. Het uiterlijk, de stijlafbeeldingen, de video voor de videoslider en het lettertype UrbanJungle komen uit dat thema en worden met bronvermelding hergebruikt.

## Bestanden van derden

| Onderdeel | Map | Bron | Licentie |
|---|---|---|---|
| Stijlafbeeldingen (achtergronden, iconen, stempel) | `assets/img/style/` | Thema "scoutingnl 2020" van Scouting Nederland | Hergebruik met bronvermelding |
| Lettertype UrbanJungle | `assets/fonts/` | Thema "scoutingnl 2020" van Scouting Nederland | Licentie van Scouting Nederland |
| Video voor de videoslider (`video-banner.mp4`) | `assets/video/` | Thema "scoutingnl 2020" van Scouting Nederland | Hergebruik met bronvermelding |
| Poppins | `assets/build/fonts/` | The Poppins Project Authors (Indian Type Foundry), via het npm-pakket `@fontsource/poppins` | SIL Open Font License 1.1 |
| Roboto Slab | `assets/build/fonts/` | Christian Robertson (Google), via het npm-pakket `@fontsource/roboto-slab` | Apache License 2.0 |
| Font Awesome Free 5.15.4 (CSS, solid en brands) | `assets/build/fontawesome/` | Fonticons, Inc. | CSS: MIT, lettertypen: SIL OFL 1.1, iconen: CC BY 4.0 |
| Bootstrap 4.2.1 (Reboot en een klein deel van de CSS) | `src/scss/vendor/_bootstrap-reboot.scss` en `src/scss/vendor/_bootstrap.scss`, gebouwd in `assets/build/css/theme.css` | The Bootstrap Authors, Twitter, Inc.; Reboot is afgeleid van Normalize.css | MIT |
| Leaflet 1.9.4 (kaartblok) | `assets/build/leaflet/` | Vladimir Agafonkin en de Leaflet-bijdragers, via het npm-pakket `leaflet` | BSD 2-Clause |
| Kaarttegels (geladen bij de bezoeker, niet in het thema) | `tile.openstreetmap.org` | © OpenStreetMap-bijdragers | Kaartgegevens: ODbL; bronvermelding staat op elke kaart |

De licentieteksten van Poppins, Roboto Slab, Font Awesome en Leaflet staan naast de bestanden in `assets/build/`.

Bootstrap Reboot is ongewijzigd overgenomen uit `dist/css/bootstrap-reboot.css` van het npm-pakket `bootstrap` 4.2.1; alleen de verwijzing naar het bronkaartbestand (`sourceMappingURL`) is weggelaten. Het npm-pakket is geen afhankelijkheid meer. De MIT-licentievermelding van Bootstrap staat als `/*! … */`-kop bovenaan beide bronbestanden en blijft in de gebouwde `theme.css` staan.

## Logo

Het logo van Samen Slim Scouting staat in `assets/brand/` en valt niet onder de licentie van de code. Zie `assets/brand/README.md`.
