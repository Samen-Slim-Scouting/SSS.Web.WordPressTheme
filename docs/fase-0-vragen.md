# Fase 0: voorstellen voor de beslispunten en vragen aan de gebruiker

Bij elk punt staat een standaard. Zonder antwoord gebruik ik die standaard.

## Beslispunten D1 tot en met D9

| Punt | Voorstel (standaard) | Toelichting / alternatief |
|---|---|---|
| **D1** Standards mode | `modern` (HTML5, standards mode) als standaard, met de tijdelijke instelling "Weergavemodus" (`modern`/`compatibel`) | `compatibel` zet `<html>` vóór de doctype, zoals het oude thema. Na jouw vergelijking verdwijnt de schakelaar. |
| **D2** Kaart | Besloten: Leaflet + OSM | Extra bevinding: het oude script werkte alleen voor de eerste kaart op een pagina; het nieuwe voor elke kaart. |
| **D3** Activiteitenkalender | **A: lijst van komende kalenderitems** in de stijl van de widget (zie hieronder) | **B:** een maandkalender zoals de oude widget (zie `expected-markup/24-…`), met bladeren per maand. Dat is meer code en bij elke paginaweergave een extra query. |
| **D4** Instellingen | Eigen pagina via de Settings API onder *Weergave → Site-instellingen*, met tabs Beelden, Footer, Menu, Themakleuren, Diversen (+ kaart en updates) | Alternatief: de Customizer (live voorbeeld, maar herhalers en paginakiezers zijn daar omslachtiger). |
| **D5** Bibliotheken | Geen jQuery, geen Bootstrap-JS, geen bxSlider: eigen kleine scripts voor menu en slider. **Bootstrap-CSS:** een uitgeklede build uit de broncode van Bootstrap 4.2.1 (MIT): alleen Reboot, raster, `img-fluid`, `navbar`, `invisible` en de basis van `.btn` | Zo blijven marges en lettergroottes van alle kernblokken gelijk, omdat Reboot de basisstijl van alle inhoud bepaalt. Alternatief: een eigen rasterbestand; kleiner, maar met meer kans op kleine visuele verschillen. |
| **D6** Namen | Themanaam "Samen Slim Scouting", map en tekstdomein `samen-slim-scouting`, blokken `sss/…`, PHP `sss_` | Kalenderitems: posttype `sss_event`, URL blijft `/kalenderitems/` (eigen keuze, zie inventory). |
| **D7** Herkomst en bestanden | Afbeeldingen uit `assets/img/stijl/` (Engelse bestandsnamen, map `assets/img/style/` met `ATTRIBUTION.md`), de video en UrbanJungle meenemen met bronvermelding; code volledig nieuw geschreven; eigen code GPL-2.0-or-later | Zie vraag V9: toestemming van Scouting Nederland, en de **licentie van UrbanJungle is onbekend** (geen licentiebestand in het oude thema). |
| **D8** Versies | Besloten: PHP 8.0+, WordPress 7.0+ | Zie V1. De WordPress 7-documentatie (block.json v3, iframe-editor, versie van `@wordpress/scripts`) controleer ik bij het opzetten van de bouwketen in fase 1. |
| **D9** Ondersteuning | "Hulp nodig?" met info@samenslimscouting.nl en https://samenslimscouting.nl; footerregel "Thema door Samen Slim Scouting" standaard aan | Bevestig dat dit adres voor themaondersteuning mag en dat de footerregel standaard aan staat. |

### D3: ontwerp A, "Komende activiteiten" (kort)

- **Instellingen in de editor:** kop (standaard "Komende activiteiten"), aantal (1–20, standaard 5).
- **Selectie:** gepubliceerde kalenderitems met eventdatum ≥ vandaag (tijdzone van de site), oplopend op datum.
- **Uitvoer:** in de stijl van de widget. Een balk in de steunkleur met de kop (zoals `.calendar-nav`), daaronder per item een regel met de datum (dd.mm.jjjj) en de titel als link. De eerstvolgende activiteit staat in de lichte tint van de hoofdkleur, zoals `a.event` in de widget.
- **Lege toestand:** de tekst "Er zijn geen komende activiteiten." (vertaalbaar).
- **Markup (concept, Engelse klassen):**

```html
<div class="gb-calendar">
  <div class="container no-padding"><div class="row no-gutters"><div class="col">
    <div class="container-calendar">
      <div class="calendar-nav"><div class="period">Komende activiteiten</div></div>
      <ul class="dates">
        <li class="date future next-event"><a class="event" href="…/kalenderitems/zomerkamp/"><span class="date-label">14.07.2027</span> Zomerkamp</a></li>
        <li class="date future"><a class="event" href="…">…</a></li>
      </ul>
    </div>
  </div></div></div>
</div>
```

Ik bouw dit pas in fase 3, na jouw akkoord.

## Vragen

1. **V1 Testsite:** draait je testsite op WordPress 7.0 of hoger en PHP 8.0 of hoger? Mag ik daar `WP_DEBUG` en `WP_DEBUG_LOG` laten aanzetten?
2. **V2 Merkmateriaal:**
   - Logo: ik gebruik `reference/samen_slim_scouting.svg`. Het bevat geen scripts, afbeeldingen of externe verwijzingen, alleen Inkscape-editorgegevens; die haal ik weg in de geoptimaliseerde kopie, zonder het beeld te veranderen.
   - Kleuren afgeleid uit het logo: groen `#1fb253` en donkerblauw `#162a5b`. Klopt dat als huisstijl?
   - Ontbrekend, voorlopig met plaatshouders: het huisstijllettertype, de juridische naam en het KvK-nummer (anders alleen "Samen Slim Scouting"), en een icoonversie of donkere variant van het logo (optioneel).
3. **V3 Footermenu:** het oude thema registreert de menulocatie "footernavigatie", maar toont die nergens. Voorstel: de locatie wel registreren maar niets tonen (pariteit). Alternatief: het menu tonen in de linkerfootkolom.
4. **V4 SVG-upload:** het oude thema staat SVG (en SWF) toe voor iedereen die mag uploaden. Een SVG kan scripts bevatten. Voorstel: SWF vervalt, SVG alleen voor gebruikers met de bevoegdheid `unfiltered_html` (beheerders). Alternatief: SVG helemaal weg (een plugin kan dat veilig regelen).
5. **V5 Font Awesome:** social-media-iconen zijn vrije Font Awesome-klassen. Voorstel: Font Awesome Free 5 zelf hosten (CSS + woff2, solid en brands; licenties OFL/MIT/CC BY 4.0, vermeld in `ATTRIBUTION.md`). Alternatief: alleen de paar vaste iconen als SVG; dan werken eigen social-iconen niet meer.
6. **V6 Copyright:** in het oude thema verschijnt het copyright alleen als er social-mediabronnen zijn. Voorstel: copyright ook zonder social media tonen (kleine afwijking). Of liever exact zoals het was?
7. **V7 Kruimelpad bij berichten:** live is het "Home » Titel" (Yoast, zonder categorie); de opdracht zegt "via categorie". Voorstel: zoals live (pariteit). Alternatief: "Home » Categorie » Titel".
8. **V8 Omwikkeling van kernblokken (ter informatie, fase 3):** live worden blokken genest omwikkeld, tot rond elk lijst-item (ongeldige HTML). Daardoor springt inhoud op ≤ 1024 px per niveau 1rem in. Voorstel: alleen bovenliggende blokken omwikkelen en dat inspringen zo nodig met gerichte CSS nabootsen. Jij vergelijkt het dan op 375 en 768 px.
9. **V9 Toestemming (D7):** heeft Scouting Nederland toestemming gegeven voor deze uitbreiding en voor het hergebruik van de stijlafbeeldingen, de video en het lettertype UrbanJungle? Is de bronvermelding "Uitbreiding op het Scouting Nederland-thema 'scoutingnl 2020', oorspronkelijk gemaakt door RWW voor Scouting Nederland" zo goed? Weet je onder welke licentie UrbanJungle valt?
10. **V10 Gelekte sleutels (actie voor jou, geen vraag):** in het oude thema staan Bitbucket-gegevens (`functions.php`) en een Google Maps-API-sleutel, die op twee plekken: `assets/scripts/js/kaart.js` én `lib/plugins.php`. Is de zip ooit gedeeld, beschouw ze dan als gelekt en laat ze intrekken of vervangen. Ik heb ze nergens overgenomen of getoond.

## Antwoorden van de gebruiker (20-12-2026)

| Vraag | Antwoord | Gevolg |
|---|---|---|
| V1 | Testsite draait WordPress 7 en PHP 8; `WP_DEBUG` en `WP_DEBUG_LOG` mogen aan | Testplannen vragen om `wp-content/debug.log` na elke test. |
| V2 | Huisstijllettertype **Poppins**; juridische naam **Samen Slim Scouting B.V.**, KvK **42133615** | Copyrightregel in README en `readme.txt`: "© Samen Slim Scouting B.V. (KvK 42133615)". Kop van de instellingenpagina en `screenshot.png` in Poppins. Kleuren: groen `#1fb253` en donkerblauw `#162a5b` uit het logo (niet tegengesproken). |
| V3 | Akkoord | Locatie "Footernavigatie" registreren, niet tonen. |
| V4 | Akkoord | Geen SWF; SVG-upload alleen met `unfiltered_html`. |
| V5 | Akkoord | Font Awesome Free 5 zelf hosten (solid en brands). |
| V6 | Akkoord | Copyright ook zonder social media (afwijking in `markup-parity.md`). |
| V7 | Akkoord | Kruimelpad bij berichten: "Home » Titel", zoals live. |
| V8 | Akkoord | Alleen bovenliggende blokken omwikkelen; inspringen met CSS nabootsen. |
| V9 | Bronvermelding akkoord. Scouting Nederland heeft een licentie voor UrbanJungle; het lettertype wordt gebruikt | Afbeeldingen, video en UrbanJungle gaan mee met bronvermelding in `ATTRIBUTION.md`. |
| V10 | Afgehandeld | Niet meer noemen in rapportages. |

Geen apart antwoord op D3 en D9: de standaard geldt (D3 ontwerp A, lijst van komende activiteiten; D9 info@samenslimscouting.nl en footerregel standaard aan).
