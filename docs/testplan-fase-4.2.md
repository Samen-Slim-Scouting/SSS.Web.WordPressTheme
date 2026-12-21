# Testplan fase 4.2: widgets

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-4.2.zip` (themaversie 2.0.22). Test op 1440 en 375 px breed. Vergelijk met `docs/expected-markup/25-widgets.html` (variant "nieuw") en A41 in `docs/markup-parity.md`. Noteer vooraf welke widgets er al in *Footer-widgets* en *Sidebar-widgets* staan; zet dat na afloop terug.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.22 als actief thema.
2. Open *Weergave → Widgets* en voeg een blok toe.
   **Je ziet:** onder de widgets "Pagina's en berichten" en "Galerij".

## 2. Pagina's en berichten

1. Zet "Pagina's en berichten" in *Footer-widgets*. Titel "Snel naar", subtitel "Handige pagina's", en kies twee pagina's en een bericht in de keuzelijsten. Werk bij.
   **Je ziet:** drie keuzelijsten (met "— Geen —", de groepen Pagina's en Berichten) en een uitleg eronder. Na het opslaan staan de drie keuzes er nog, in dezelfde volgorde, met drie nieuwe lege regels.
2. Bekijk een pagina op de site.
   **Je ziet:** in de footer `<div class="widget footer"><h3>Snel naar</h3><p>Handige pagina's</p><ul class="footer-links">` met de drie links in de gekozen volgorde, wit, zonder onderstreping.
3. Zet de middelste keuze op "— Geen —" en werk bij.
   **Je ziet:** op de site nog twee links.

## 3. Galerij

1. Zet "Galerij" in *Footer-widgets*. Titel "Foto's", subtitel "Van het laatste kamp". Klik op *Afbeeldingen kiezen*, kies vier afbeeldingen en klik op *Afbeeldingen gebruiken*. Werk bij.
   **Je ziet:** vier kleine voorbeelden in het formulier en de knop *Alle afbeeldingen verwijderen*. Na herladen van het widgetscherm staan ze er nog.
2. Bekijk een pagina op de site.
   **Je ziet:** `<ul class="row no-gutters footer-gallery">` met vier kleine afbeeldingen naast elkaar (elk een kwart van de breedte); een klik opent de grote afbeelding in een nieuw tabblad. Elke `img` heeft `width`, `height`, `loading="lazy"` en een `alt` (alternatieve tekst of titel).
3. Klik opnieuw op *Afbeeldingen kiezen*.
   **Je ziet:** de vier afbeeldingen zijn al geselecteerd; voeg er één toe en werk bij: vijf afbeeldingen.
4. Klik op *Alle afbeeldingen verwijderen* en werk bij.
   **Je ziet:** op de site alleen de titel en de subtitel.

## 4. Sidebar en Customizer

1. Zet "Pagina's en berichten" in *Sidebar-widgets* en open een pagina met de template "Pagina met sidebar".
   **Je ziet:** `<div id="sss_links-…" class="widget sidebar">` met de titel als losse tekst (zonder `h3`, zoals het oude thema), de subtitel en de links.
2. Open *Weergave → Customizer → Widgets* en wijzig de subtitel van een widget.
   **Je ziet:** het voorbeeld werkt de subtitel bij.
3. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## 5. Opruimen

Verwijder de testwidgets en zet de widgetgebieden terug zoals vooraf.
