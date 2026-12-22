# Testplan fase 6.2: overstap-plugin 1.1.0, stap 4 en 5

Testsite: **https://test.scouting-collect.nl** (kopie van www.scouting-collect.nl). Bestanden:

- `dist/samen-slim-scouting-fase-6.2.zip`: thema 2.0.32, met plugin 1.1.0 in `bundled/`;
- `dist/samen-slim-scouting-migration.zip`: plugin 1.1.0 los.

Leg vooraf vast: de wizardtoestand, de site-instellingen, de templates van de pagina's, de indeling van de widgetgebieden (*Weergave → Widgets*) en de menulocaties. Zet na afloop alles terug en verwijder de testinhoud.

## 1. Installatie

1. Installeer de themazip en daarna de losse plugin-zip (beide *Vervang huidige door geüploade*).
   **Je ziet:** thema 2.0.32 en *Samen Slim Scouting – Overstap* 1.1.0, actief.
2. Open *Weergave → Overstappen*.
   **Je ziet:** stap 4 *Banner en slider per pagina* en stap 5 *Kalenderitems* hebben nu een beschrijving en de knoppen **Voorbeeld** en **Uitvoeren**. Stap 0 telt bij *Pagina's met een slider* alleen nog echte pagina's (op de testsite 1, de homepagina), geen revisies.

## 2. Testinhoud

Banners (met het nieuwe thema actief). Zet in de blokeditor *Voorkeuren → Algemeen → Aangepaste velden* aan.

1. Maak een pagina "Test banner hoog" met de aangepaste velden `banner_banner_tonen` = `1`, `banner_kop` = `Testkop`, `banner_type` = `hoog` en `banner_achtergrondbeeld` = de ID van een afbeelding uit de mediabibliotheek.
2. Maak een bericht "Test banner laag" met `banner_banner_tonen` = `1`, `banner_type` = `laag` en `banner_achtergrondbeeld` = `999999` (bestaat niet).
3. Maak een pagina "Test banner leeg" met alleen `banner_banner_tonen` = `0`.

Kalenderitems (in het oude formaat kan dat alleen met het oude thema actief):

4. Activeer even scoutingnl 2020. Maak onder *Kalenderitems* drie items, met het aangepaste veld `datum`: "Test kalender 1" = vandaag + 7 als `Ymd` (bijvoorbeeld `20261229`), "Test kalender 2" = `20261341` (ongeldig), "Test kalender 3" zonder `datum`. Geef item 1 een categorie.
5. Activeer Samen Slim Scouting weer. Controleer de widgetgebieden; zet ze terug als WordPress ze bij het wisselen heeft verschoven.

## 3. Stap 4: banner en slider

1. Klik bij stap 4 op **Voorbeeld**.
   **Je ziet:** "Test banner hoog: hoge banner", "Test banner laag: lage banner", de homepagina met "slider met N dia's" (N zoals op www). Waarschuwingen: het bannerbeeld van "Test banner laag" bestaat niet meer; zolang stap 3 niet is uitgevoerd ook "Voer ook stap 3 uit …". "Test banner leeg" staat er niet in. Er is niets gewijzigd.
2. Voer stap 3 en daarna stap 4 uit.
   **Je ziet:** op de homepagina de slider met dezelfde dia's en koppen als op www. Op "Test banner hoog" een hoge banner met het beeld en de kop "Testkop"; op "Test banner laag" een lage banner zonder beeld. In de blokeditor toont het documentpaneel *Banner* dezelfde waarden.
3. Zet bij "Test banner hoog" in het documentpaneel de kop op "Eigen kop" en voer stap 4 opnieuw uit zonder het vinkje.
   **Je ziet:** "Test banner hoog: banner al ingesteld in het nieuwe thema, niet overschreven." De kop blijft "Eigen kop".
4. Zet stap 4 terug.
   **Je ziet:** de lijst "Deze pagina's zijn na de overstap gewijzigd …" met "Test banner hoog". Zonder vinkje: die pagina blijft; de andere banners en de slider zijn weg. Met vinkje (opnieuw terugzetten): ook die banner is weg.

## 4. Stap 5: kalenderitems

1. **Voorbeeld**.
   **Je ziet:** "Test kalender 1: <datum>", "Test kalender 2", "Test kalender 3", met de waarschuwingen *ongeldige datum "20261341"* en *geen datum*, en, als de kalenderwidget-plugin actief is, een melding dat die plugin daarna geen activiteiten meer toont.
2. **Uitvoeren**.
   **Je ziet:** de items onder *Kalenderitems* van dit thema; item 1 met de datum in het documentpaneel en de categorie. Het adres `/kalenderitems/test-kalender-1/` werkt nog. Item 1 staat in het kalenderarchief en in het blok of de widget met activiteiten.
3. **Deze stap terugzetten**.
   **Je ziet:** de items zijn weer van het oude type (niet meer zichtbaar onder *Kalenderitems* van dit thema); de datum `sss_event_date` is weg, `datum` staat er nog.

## 5. Alles terugzetten en opruimen

1. **Alles terugzetten**.
   **Je ziet:** de site-instellingen, templates en de rest zoals vooraf.
2. Verwijder de testpagina's, het testbericht en de drie kalenderitems (voer daarvoor stap 5 eventueel opnieuw uit, zodat ze in dit thema te zien zijn, en verwijder ze dan definitief). Verwijder de back-up van de wizard.
3. Kijk in `wp-content/debug.log` en in de browserconsole.
   **Je ziet:** geen meldingen van het thema of de plugin.
4. Zet de widgetgebieden en de rest terug zoals vooraf.
