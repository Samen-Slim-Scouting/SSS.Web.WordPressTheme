# Externe aanroepen

Het thema laadt alle lettertypen, iconen en scripts (ook Leaflet) uit het thema zelf. Er is geen tracking en er zijn geen aanroepen naar samenslimscouting.nl. Wat overblijft:

| Aanroep | Wie | Wanneer | Welke gegevens | Uitzetten |
|---|---|---|---|---|
| Kaarttegels, standaard `https://tile.openstreetmap.org/{z}/{x}/{y}.png` | De browser van de bezoeker | Alleen op een pagina met een kaartblok, pas als de kaart in beeld komt | IP-adres, browser en de pagina als verwijzer (Referer); de tegelserver ziet welk gebied wordt bekeken | Geen kaartblok gebruiken, of onder *Site-instellingen → Diversen → Tegel-URL* een eigen tegelserver invullen |
| Adres zoeken, `https://nominatim.openstreetmap.org/search` | De browser van de redacteur in de blokeditor | Alleen na een klik op *Zoek coördinaten*, hoogstens één keer per seconde | Het ingevulde adres, IP-adres, browser en het adres van de beheerpagina (alleen het domein) | Niet op de knop klikken en de coördinaten zelf invullen |

Gebruiksbeleid: de OpenStreetMap-tegels en Nominatim zijn gratis voor gewoon gebruik, onder het [tegelbeleid](https://operations.osmfoundation.org/policies/tiles/) en het [Nominatim-beleid](https://operations.osmfoundation.org/policies/nominatim/) van de OpenStreetMap Foundation (geen zwaar verkeer, geen massaal downloaden). Een drukbezochte site kan een eigen of betaalde tegelleverancier nodig hebben.

De updatecontrole via GitHub (fase 5.1) staat in de tabel hieronder.

| Aanroep | Wie | Wanneer | Welke gegevens | Uitzetten |
|---|---|---|---|---|
| Nieuwste release, `https://api.github.com/repos/{eigenaar}/{naam}/releases/latest` | De server van de site | Alleen tijdens de updatecontrole van WordPress (beheer of WP-Cron), hoogstens één keer per 12 uur, ook als de vorige keer mislukte; nooit bij een bezoek aan de site; niet zolang de repository de placeholder is | IP-adres van de server en de User-Agent `Samen-Slim-Scouting-Theme/{versie}`; geen token, geen gegevens van bezoekers of gebruikers | *Site-instellingen → Diversen → Updates via GitHub*, of `define( 'SSS_DISABLE_GITHUB_UPDATES', true );` in `wp-config.php` |
| Download van de update, `https://github.com/{eigenaar}/{naam}/releases/download/…/samen-slim-scouting.zip` | De server van de site | Alleen als een beheerder op *Bijwerken* klikt (of bij automatische thema-updates, als die aanstaan) | Als hierboven | Als hierboven |

GitHub heeft een limiet van 60 anonieme API-aanvragen per uur per IP-adres. Op gedeelde hosting kunnen andere sites op hetzelfde IP-adres die limiet opmaken; dan mislukt de controle stil en probeert het thema het 12 uur later opnieuw.
