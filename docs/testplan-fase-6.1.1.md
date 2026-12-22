# Testplan fase 6.1.1: herstel installatie van de overstap-plugin

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-6.1.1.zip` (themaversie 2.0.30, plugin ongewijzigd 1.0.0).

Dit herstelt de foutmelding "De link die je volgde is verlopen." onder de wizard (gemeld na installatie van 2.0.29). Het ging niet om timing: het thema en de plugin gebruikten dezelfde constante `SSS_MIGRATION_PAGE`, waardoor de verborgen installatiepagina van het thema ook op de wizardpagina draaide en daar stopte.

## 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.30, zonder meldingen. De plugin *Samen Slim Scouting – Overstap* blijft actief en wordt niet opnieuw geïnstalleerd.

## 2. Wizardpagina

1. Klik in de melding op **Overstappen starten** (of *Weergave → Overstappen*).
   **Je ziet:** de wizard met stap 0 tot en met 9, en daaronder gewoon de voettekst van het beheer ("Bedankt voor het gebruiken van WordPress" en het versienummer). **Geen** "De link die je volgde is verlopen."
2. Kijk in de browserconsole.
   **Je ziet:** geen fouten van de plugin of het thema.

## 3. Verborgen installatiepagina

1. Open `/wp-admin/admin.php?page=sss-install-migration` zonder verdere parameters.
   **Je ziet:** "De link die je volgde is verlopen." (de pagina bestaat, maar vraagt een geldige link uit de melding). **Niet** een 404 of "Je hebt geen toegang tot deze pagina".
2. De pagina staat niet in het menu.

## 4. Fouten

1. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema of de plugin, ook geen "Constant … already defined".

Testplan 6.1 (stap 2 tot en met 9) geldt verder ongewijzigd.
