=== Samen Slim Scouting – Overstap ===
Contributors: samenslimscouting
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.4.3
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Zet de instellingen en inhoud van het thema scoutingnl 2020 over naar het thema Samen Slim Scouting.

== Description ==

Deze plugin hoort bij het thema Samen Slim Scouting en is alleen nodig voor sites die van het thema scoutingnl 2020 overstappen. Het thema installeert en activeert de plugin zelf als scoutingnl 2020 op de site staat.

De wizard staat onder *Weergave → Overstappen*. Stap 0 laat zien wat er op de site staat. Daarna volgen negen stappen, elk met eerst een voorbeeld:

1. Site-instellingen (logo, banner, social media, copyright, menu, notificatie, iconen, kleuren).
2. Menu's op hun plek, de aangepaste achtergrond en de Extra CSS.
3. Paginatemplates (Homepagina, Pagina met sidebar, Pagina met zoekformulier).
4. Banner en slider per pagina.
5. Kalenderitems met hun datum; de adressen blijven gelijk.
6. Blokken in de inhoud: Featured items, Nieuws, Callout, Twee kolommen en Google Map worden de blokken van het thema. Dit gebeurt in delen van 20 pagina's.
7. Widgets: Links, Galerij en Maandkalender, op dezelfde plek. De omgezette widget van de kalenderwidget-plugin verdwijnt bij die plugin.
8. Overige onderdelen: klassen in Gravity Forms; oude klassen in de tekst worden gemeld.
9. Plugins opruimen: ACF, Timber, Plugin Update Checker en de kalenderwidget-plugin. Per plugin kies je zelf; eerst deactiveren (terug te zetten), daarna eventueel definitief verwijderen (niet terug te zetten). Yoast SEO wordt alleen genoemd: die beheert ook de SEO-titels en de sitemap.

Vóór elke wijziging bewaart de wizard de oude waarden in een eigen back-up. Je kunt elke stap, of alles, terugzetten. De back-up is ook als bestand te downloaden en weer in te lezen. Het is geen volledige back-up van de site: maak die ook zelf, bijvoorbeeld via de hostingpartij.

Na de overstap kan de plugin weg (*Plugins → Verwijderen*). Daarbij verwijdert hij zijn back-up en zijn eigen gegevens; de instellingen en inhoud van het thema blijven staan. Download de back-up eerst als je hem wilt bewaren.

De plugin doet geen aanroepen naar andere servers.

Aangeboden door Samen Slim Scouting, https://samenslimscouting.nl.

== Changelog ==

= Nog niet uitgebracht =
* Vereist nu WordPress 7.2 en PHP 8.3 (was WordPress 7.0 en PHP 8.0).

= 1.4.3 =
* Wizard: tijdens Voorbeeld, Uitvoeren, Terugzetten en het versturen van een formulier (back-up inlezen of verwijderen, plugins opruimen) staat er een draaiend wieltje bij. Een tweede klik op een formulier wordt genegeerd zolang het bezig is. Met "Beweging beperken" in het systeem draait het wieltje niet.

= 1.4.2 =
* Stap 7: de omgezette widget van de kalenderwidget-plugin verdwijnt uit de instellingen van die plugin, zodat WordPress hem niet meer bij Inactieve widgets zet. Terugzetten zet hem terug.

= 1.4.1 =
* Stap 9: het verslag noemt alle plugins die de stap heeft gedeactiveerd of verwijderd, ook na een tweede keer; na terugzetten begint het opnieuw. Het getal klopt nu met de regels eronder.
* Stap 9: ook Definitief verwijderen vraagt om te bevestigen dat je open stappen bewust overslaat.

= 1.4.0 =
* Stap 9: plugins van het oude thema opruimen, met toestemming per plugin. Deactiveren is terug te zetten; definitief verwijderen is een aparte knop. De wizard controleert vooraf of een plugin weg kan (nog oude blokken, eigen ACF-veldgroepen, een plugin die hem nodig heeft, de kalenderwidget nog in gebruik).
* De beschrijving van de plugin is herschreven.

= 1.3.0 =
* Stap 7: de widgets ACF Pagina's en berichten en ACF Gallery worden de widgets Links en Galerij van het thema; de widget van de kalenderwidget-plugin wordt de widget Maandkalender (zonder titel). Elke widget komt op dezelfde plek, ook als WordPress hem na het wisselen van thema uit het widgetgebied had gehaald.
* Stap 8: de klassen scoutingnl-gf-* in formuliervelden van Gravity Forms worden sss-gf-*; pagina's met klassen van het oude thema in de tekst worden gemeld.

= 1.2.0 =
* Stap 6: de blokken Featured items, Nieuws, Callout, Twee kolommen en Google Map van het oude thema worden de blokken van dit thema, in pagina's, berichten, kalenderitems en herbruikbare blokken. Het lege blok Activiteitenkalender wordt verwijderd. De stap werkt in delen van 20 pagina's.
* Stap 0 telt bij de blokken ook kalenderitems die stap 5 al omzette, en geen pagina's in de prullenbak.

= 1.1.0 =
* Stap 4: banner van pagina's en berichten, en slider of video van de homepagina.
* Stap 5: kalenderitems met hun datum; de adressen blijven gelijk.
* Stap 0 telt banners en sliders zonder de revisies van pagina's.

= 1.0.1 =
* Herstel: een gedownloade back-up bevatte soms een PHP-melding van een andere plugin en was dan niet in te lezen. Al gedownloade bestanden met zo'n melding zijn nu ook in te lezen.

= 1.0.0 =
* Eerste versie: controle vooraf, back-up en herstel, stap 1 tot en met 3.
