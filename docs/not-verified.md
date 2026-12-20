# Niet geverifieerd

Wat zonder draaiende WordPress (of zonder toegang tot de beheeromgeving van vrijheid.scouting.nl) niet vast te stellen was. Per fase aangevuld.

## Fase 0 (verkenning)

- **Menukeuze in het oude thema:** de Timber-context vraagt de menu's `va` en `va-footer` op, terwijl de locaties `hoofdmenu` en `footermenu` heten. Waarom live toch het hoofdmenu verschijnt (een menu met slug `va` of een terugvaloptie van Timber), heb ik alleen uit de code afgeleid, niet gezien.
- **Instellingen van de live site:** de waarden in de Site Settings (bijv. of `toon_belico` aan staat, of het logo een achtergrond heeft) zijn alleen afgeleid uit de HTML.
- **Paginering in Timber:** de klassen van `span.dots` en het gedrag aan het eind van de reeks komen uit kennis van Timber 1.x, niet uit een live voorbeeld (live archieven hebben minder dan 30 items; alleen de zoekpagina toont paginering zonder "vorige").
- **Echt calloutblok, nieuwsblok, kaart, videoslider, `menu-side`, widgets, kalenderarchief:** komen live niet voor. De verwachte markup is uit de Twig- en PHP-code afgeleid, niet gezien.
- **Kalenderwidget:** alleen de code gelezen; het uiterlijk is afgeleid uit de CSS van de plugin en het thema.
- **Visueel effect van de geneste omwikkeling** op tablet en mobiel (cumulatieve padding): afgeleid uit de CSS (Bootstrap 4.2.1 `.container` + `.container.no-padding` bij ≤ 1024 px), niet gemeten.
- **Licentie van UrbanJungle:** volgens de gebruiker heeft Scouting Nederland een licentie (V9). Het licentiebestand en de voorwaarden voor herverspreiding in een publieke repo heb ik niet gezien.
- **WordPress 7-wijzigingen** in blok- en editorfuncties: nog niet nagekeken; gebeurt in fase 1 bij het opzetten van de bouwketen.
