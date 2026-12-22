# Testplan fase 6.5: overstap-plugin 1.4.0, stap 9 en documentatie

Testsite: **https://test.scouting-collect.nl** (kopie van www.scouting-collect.nl). Bestanden:

- `dist/samen-slim-scouting-fase-6.5.zip`: thema 2.0.35, met plugin 1.4.0 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.4.0 los.

Leg vooraf vast: de wizardtoestand en welke plugins actief zijn. Zet na afloop alles terug. **Let op:** stap 5 van dit plan verwijdert de plugin Plugin Update Checker definitief van de testsite (hij is daar niet actief en wordt niet gebruikt). Sla stap 5 over als hij moet blijven.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.35 en *Samen Slim Scouting – Overstap* 1.4.0, actief.
2. Open *Weergave → Overstappen*, stap 9 *Plugins opruimen*.
   **Je ziet:** een tabel met ACF Pro, Timber, Plugin Update Checker, de kalenderwidget-plugin (elk met een vinkje, niets aangevinkt) en Yoast SEO (zonder vinkje, advies "Behouden"). Bij elke plugin staat of hij actief is. Omdat niet alle stappen 1 tot en met 7 zijn uitgevoerd, staat eronder welke open zijn, met het vinkje "Ik sla deze stappen bewust over". De knoppen **Deactiveren** en **Definitief verwijderen**.

## 2. Controles

1. Klik op **Deactiveren** zonder iets aan te vinken en bevestig.
   **Je ziet:** "Niet alle stappen 1 tot en met 7 zijn uitgevoerd …" (of, met het vinkje voor de open stappen: "Er is geen plugin aangevinkt …"). Er is niets veranderd.
2. Vink Timber aan, niet "bewust overslaan", en klik op **Deactiveren**.
   **Je ziet:** de melding over de open stappen. Timber is nog actief.
3. Zet tijdelijk een widget van de kalenderwidget-plugin in de sidebar (*Weergave → Widgets*) en open de wizard opnieuw.
   **Je ziet:** bij de kalenderwidget-plugin "Kan nu niet weg: De widget van deze plugin staat nog in een widgetgebied (stap 7)", zonder vinkje. Verwijder de widget weer.

## 3. Deactiveren

1. Vink Timber en de kalenderwidget-plugin aan, en "Ik sla deze stappen bewust over". Klik op **Deactiveren** en bevestig.
   **Je ziet:** "De aangevinkte plugins zijn gedeactiveerd …". In de tabel staan beide als "niet actief". Stap 9 is "uitgevoerd", met in het verslag "Timber: gedeactiveerd" en "… : gedeactiveerd", en de knop **Deze stap terugzetten**. Onder *Plugins* zijn beide niet actief.
2. Bekijk de voorpagina en een pagina met de maandkalender.
   **Je ziet:** de site werkt zoals ervoor; de PHP-melding van Timber vóór de doctype is weg (als het tonen van meldingen aanstaat).

## 4. Terugzetten

1. Klik bij stap 9 op **Deze stap terugzetten**.
   **Je ziet:** "Teruggezet: 2". Timber en de kalenderwidget-plugin zijn weer actief; stap 9 is "teruggezet".

## 5. Definitief verwijderen

1. Vink Plugin Update Checker aan (niet actief) en klik op **Definitief verwijderen**.
   **Je ziet:** een bevestiging die zegt dat de wizard dit niet kan terugzetten. Na bevestigen: "De aangevinkte plugins zijn verwijderd." Plugin Update Checker staat niet meer onder *Plugins* en niet meer in de tabel; het verslag van stap 9 noemt "Plugin Update Checker: verwijderd".
2. Vink een actieve plugin aan (bijvoorbeeld Timber) en klik op **Definitief verwijderen**.
   **Je ziet:** "Er is geen plugin aangevinkt die de wizard kan opruimen." Timber blijft staan.

## 6. Documentatie

1. Lees in de README van het thema de sectie *Overstappen van scoutingnl 2020*, de beschrijving in `readme.txt` van de plugin en `docs/releasing.md`.
   **Je ziet:** de werkwijze met de negen stappen klopt met de wizard; niets verwijst meer naar "in aanbouw".

## 7. Opruimen

1. Zet de actieve plugins terug zoals vooraf.
2. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
