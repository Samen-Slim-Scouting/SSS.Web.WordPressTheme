# Externe aanroepen

Het thema laadt alle lettertypen, iconen en scripts (ook Leaflet) uit het thema zelf. Er is geen tracking en er zijn geen aanroepen naar samenslimscouting.nl. Wat overblijft:

| Aanroep | Wie | Wanneer | Welke gegevens | Uitzetten |
|---|---|---|---|---|
| Kaarttegels, standaard `https://tile.openstreetmap.org/{z}/{x}/{y}.png` | De browser van de bezoeker | Alleen op een pagina met een kaartblok, pas als de kaart in beeld komt | IP-adres, browser en de pagina als verwijzer (Referer); de tegelserver ziet welk gebied wordt bekeken | Geen kaartblok gebruiken, of onder *Site-instellingen → Diversen → Tegel-URL* een eigen tegelserver invullen |
| Adres zoeken, `https://nominatim.openstreetmap.org/search` | De browser van de redacteur in de blokeditor | Alleen na een klik op *Zoek coördinaten*, hoogstens één keer per seconde | Het ingevulde adres, IP-adres, browser en het adres van de beheerpagina (alleen het domein) | Niet op de knop klikken en de coördinaten zelf invullen |

Gebruiksbeleid: de OpenStreetMap-tegels en Nominatim zijn gratis voor gewoon gebruik, onder het [tegelbeleid](https://operations.osmfoundation.org/policies/tiles/) en het [Nominatim-beleid](https://operations.osmfoundation.org/policies/nominatim/) van de OpenStreetMap Foundation (geen zwaar verkeer, geen massaal downloaden). Een drukbezochte site kan een eigen of betaalde tegelleverancier nodig hebben.

Een latere fase voegt de updatecontrole via GitHub toe; die komt dan in deze tabel.
