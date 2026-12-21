# Testrapport fase 3.0.1 (uitgevoerd door Claude, met beheertoegang)

- **Datum:** 21-12-2026
- **Testsite:** https://test.scouting-collect.nl, themaversie 2.0.6 (geïnstalleerd door de gebruiker)
- **Werkwijze:** alleen pagina's bekeken; niets gewijzigd. `debug.log` via FTP voor en na de test opgehaald.

| Stap | Resultaat | Toelichting |
|---|---|---|
| 1 | OK | `theme.css?ver=2.0.6`. |
| 2 | OK, één nieuwe bevinding | Na 7 pagina's als bezoeker (home, prijzen, over ons, contact, 404, zoeken, categorie) en 5 beheerpagina's (dashboard, widgets, Site-instellingen, editor van een pagina, home ingelogd): geen enkele regel "print_emoji_styles is verouderd" meer. Wel één andere melding, zie hieronder. |
| 3 | OK | Geen emoji-stijl of -script in de bron. |

## Bevinding (hersteld in 2.0.7)

Bij het openen van *Weergave → Widgets* schrijft WordPress: "Functie wp_enqueue_script() werd verkeerd aangeroepen. Het "wp-editor" script mag niet samen met de nieuwe widget editor (wp-edit-widgets of wp-customize-widgets) in de wachtrij worden geplaatst." In de browser staat op die pagina ook de fout `Store "core/interface" is already registered`. Dezelfde melding stond al om 13:00 in het log, dus van vóór 2.0.6.

Oorzaak: het thema laadt het script voor de panelen Banner en Slider (fase 2) met de haak `enqueue_block_editor_assets`. Die haak draait ook in de widgeteditor, en het script hangt af van `wp-editor`. Herstel in 2.0.7: het script laadt alleen nog in de editor van berichten en pagina's.

## Blijvende wijzigingen

Geen.
