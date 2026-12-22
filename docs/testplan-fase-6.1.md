# Testplan fase 6.1: overstap-plugin, eerste deel

Testsite: **https://test.scouting-collect.nl**, als **kopie van www.scouting-collect.nl** met het oude thema scoutingnl 2020 actief (besluit V2). Bestanden:

- `dist/samen-slim-scouting-fase-6.1.zip`: thema 2.0.29, met de plugin erin (`bundled/`);
- `dist/samen-slim-scouting-migration.zip`: de plugin 1.0.0 los, voor stap 8.

Leg vooraf vast (schermafbeelding of notitie): het actieve thema, de lijst met plugins, *Weergave → Menu's → Locaties beheren*, *Weergave → Achtergrond*, de Extra CSS van het oude thema, de templates van de pagina's met een eigen template, en de waarden onder *Site Settings* van het oude thema. Zet na afloop alles terug (stap 9).

## 1. Thema installeren en activeren

1. Upload de themazip (*Weergave → Thema's → Nieuw thema → Thema uploaden*) en activeer Samen Slim Scouting.
2. Open daarna een willekeurige beheerpagina.
   **Je ziet:** onder *Plugins* staat **Samen Slim Scouting – Overstap 1.0.0**, actief. Bovenaan een melding "Deze site gebruikte het thema scoutingnl 2020 …" met de knop **Overstappen starten**. Geen foutmelding.
3. Kan WordPress niet zelf schrijven (FTP-gegevens nodig), dan zie je in plaats daarvan een melding met de knop **Plugin installeren**. Klik erop, vul de FTP-gegevens in.
   **Je ziet:** de plugin wordt geïnstalleerd en geactiveerd; knop **Naar Overstappen**.
4. Deactiveer en activeer het thema niet opnieuw; de plugin wordt maar één keer geïnstalleerd.

## 2. Stap 0: controle vooraf

Open *Weergave → Overstappen*.

**Je ziet:** een tabel met wat er op de site staat: het oude thema, de site-instellingen, banners, sliders, kalenderitems, blokken, templates, widgets, plugins, menu's en Extra CSS, met aantallen die passen bij de kopie van www. Daaronder het advies om eerst een eigen back-up te maken, het blok *Back-up* en negen stapkaarten. Stap 4 tot en met 9 melden "Volgt in een volgende versie van de plugin."

## 3. Stap 1: site-instellingen

1. Klik bij stap 1 op **Voorbeeld**.
   **Je ziet:** "Voorbeeld: er is nog niets gewijzigd." met een lijst van de instellingen die worden omgezet (logo, banner, social media met Font Awesome 5-iconen, copyright, menutype, notificatie, iconen, kleuren) en eventuele waarschuwingen (bijvoorbeeld *Pagina niet gevonden: niet overgenomen*, of een onbekend icoon). Onder *Site-instellingen* van het nieuwe thema is niets veranderd.
2. Klik op **Uitvoeren** en bevestig.
   **Je ziet:** "Uitgevoerd." met dezelfde lijst; de pagina ververst; stap 1 toont "uitgevoerd op …".
3. Open *Weergave → Site-instellingen*.
   **Je ziet:** de waarden van het oude thema. Een oud menutype "normaal" of leeg is nu *Menu aan de zijkant*. Op de voorkant: logo, kleuren, footer en social media als op www.
4. Zet onder *Site-instellingen* één veld met de hand om (bijvoorbeeld de copyright-tekst) en voer stap 1 opnieuw uit zonder het vinkje **Ook overschrijven wat in het nieuwe thema al is ingesteld**.
   **Je ziet:** dat veld blijft zoals je het zette (overgeslagen). Met het vinkje aan wordt het weer de oude waarde.

## 4. Stap 2: menu's, achtergrond en Extra CSS

1. **Voorbeeld**, daarna **Uitvoeren**.
   **Je ziet:** het hoofdmenu op *Hoofdmenu* en het footermenu op *Footermenu*; de achtergrond van het oude thema; de Extra CSS van het oude thema onderaan de Extra CSS van dit thema, na de regel `/* Overgenomen van scoutingnl 2020 */`. Komen er oude klassen in de CSS voor (bijvoorbeeld `.titel`), dan staat er een waarschuwing met de nieuwe naam.
2. Voer stap 2 nog een keer uit.
   **Je ziet:** de CSS staat er niet dubbel in.

## 5. Stap 3: paginatemplates

1. **Voorbeeld**, daarna **Uitvoeren**.
   **Je ziet:** de pagina's met *Homepagina*, *Pagina met sidebar* en *Pagina met zoekformulier* van het oude thema, met hun nieuwe template. Op de voorkant zien die pagina's eruit als op www (homepage, sidebar, zoekpagina).

## 6. Terugzetten

1. Klik bij stap 3 op **Deze stap terugzetten** en bevestig.
   **Je ziet:** "Teruggezet:" met de pagina's; de templates zijn weer de oude waarde.
2. Voer stap 3 opnieuw uit. Bewerk daarna één van die pagina's (wijzig de titel en sla op). Zet stap 3 opnieuw terug.
   **Je ziet:** eerst een lijst "Deze pagina's zijn na de overstap gewijzigd …" met die pagina, niet aangevinkt. Klik **Terugzetten** zonder vinkje: die pagina staat bij "Niet teruggezet (later gewijzigd)". Draai daarna de titelwijziging terug.
3. Klik in het blok *Back-up* op **Alles terugzetten** en bevestig.
   **Je ziet:** stap 2 en 1 worden teruggezet (in omgekeerde volgorde). *Site-instellingen* staan weer op de waarden van vóór stap 1; de menulocaties, achtergrond en Extra CSS van dit thema zijn als vóór stap 2. Er staat een link naar *Thema's* om het oude thema terug te zetten.

## 7. Back-up downloaden en inlezen

1. Voer stap 1 uit. Klik op **Back-up downloaden**.
   **Je ziet:** een bestand `sss-overstap-backup-….json`.
2. Klik op **Back-up verwijderen** en bevestig.
   **Je ziet:** "De back-up is verwijderd. Terugzetten kan niet meer." Stap 1 heeft geen knop **Deze stap terugzetten** meer.
3. Kies het gedownloade bestand bij **Back-up terugzetten uit bestand** en bevestig.
   **Je ziet:** "De back-up is ingelezen …". Stap 1 is weer terug te zetten. Zet stap 1 terug.
4. Probeer een willekeurig ander JSON-bestand in te lezen.
   **Je ziet:** "Dit is geen back-upbestand van deze plugin." Er verandert niets.

## 8. Verwijderen en geen oude thema

1. Zet alles terug (stap 6.3). Deactiveer en **verwijder** de plugin onder *Plugins*.
   **Je ziet:** geen foutmelding. (De tabel `…sss_migration_backup` en de opties `sss_migration_state` en `sss_migration_db_version` zijn weg; alleen te zien met databasetoegang.)
2. Open een beheerpagina.
   **Je ziet:** het thema installeert de plugin **niet** opnieuw.
3. Installeer de losse plugin-zip met de hand (*Plugins → Nieuwe plugin → Plugin uploaden*) en activeer hem.
   **Je ziet:** de wizard werkt als in stap 2. Verwijder de plugin weer.
4. Op een site **zonder** scoutingnl 2020 (bijvoorbeeld na het verwijderen van het oude thema, alleen als dat op de kopie mag): activeer een ander thema en daarna weer Samen Slim Scouting.
   **Je ziet:** geen plugin, geen melding.

## 9. Fouten en opruimen

1. Kijk in `wp-content/debug.log` en in de browserconsole op de wizardpagina.
   **Je ziet:** geen meldingen van het thema of de plugin.
2. Zet de site terug zoals vooraf vastgelegd: oude thema actief, plugin verwijderd, menulocaties, achtergrond en Extra CSS zoals vooraf. Noem in het testrapport wat blijvend anders is (bijvoorbeeld de vlag `sss_migration_plugin_installed`, of de Extra CSS van Samen Slim Scouting).
