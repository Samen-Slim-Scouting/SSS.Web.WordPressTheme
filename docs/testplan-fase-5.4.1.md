# Testplan fase 5.4.1: maandkalender in de sidebar

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-5.4.1.zip` (themaversie 2.0.28).

Dit is een herstel van bevinding B1 uit `testrapport-fase-5.4-claude.md`. Noteer vooraf de indeling van *Footer-widgets* en *Sidebar-widgets* en de themakleuren, en zet ze na afloop terug.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.28, zonder meldingen.

## 2. Testinhoud

Maak dezelfde testinhoud als in testplan 5.4, stap 2 en 3:
- kalenderitems op vandaag − 5, vandaag en twee keer vandaag + 3 (gepubliceerd), en een concept op vandaag + 6;
- een pagina met de template *Pagina met sidebar*;
- de widget **Maandkalender** in *Sidebar-widgets* en in *Footer-widgets*.

## 3. Sidebar

Bekijk de testpagina op 1440 en 375 px.

1. **Je ziet:** de cijfers van vandaag en van vandaag + 3 zijn vet in de **hoofdkleur** (groen bij `green-main`), op een lichte tint. Het cijfer van vandaag − 5 is **grijs** op een grijs vakje. Rondom het rooster is een kleine witte rand (0,25rem) binnen het witte vlak.
2. Zet de kleuren op rood / paars.
   **Je ziet:** de cijfers in rood, in de sidebar en in de footer.
   Zet de kleuren terug.

## 4. Geen bijwerkingen

1. Andere widgets met een lijst in de sidebar en de footer, zoals *Pagina's en berichten*, *Galerij* of een WordPress-widget met een lijst, zien er uit als in fase 5.4.
   **Je ziet:** in de sidebar blauwe links zonder opsommingsteken, in de footer witte links met inspringing.

## 5. Fouten en opruimen

1. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema.
2. Ruim op: verwijder de testitems, de pagina en de widgets, en zet de widgetgebieden en de kleuren terug zoals vooraf.
