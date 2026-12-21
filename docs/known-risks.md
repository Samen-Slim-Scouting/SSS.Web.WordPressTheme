# Bekende risico's

Bewuste keuzes met een restrisico, met de reden en wat het risico beperkt.

## Updates via GitHub (fase 5.1)

### Geen controle met een checksum

Het thema controleert de gedownloade zip niet met een checksum of handtekening. De releases bevatten er nu geen, en een checksum uit dezelfde release beschermt weinig: wie de release kan wijzigen, kan ook de checksum wijzigen.

Wat het risico beperkt:

- Het thema accepteert alleen een downloadadres dat begint met `https://github.com/{eigenaar}/{naam}/releases/download/`, van de ingestelde repository, over HTTPS. WordPress controleert het certificaat.
- Alleen gepubliceerde releases tellen, geen concepten of pre-releases.
- Een beheerder moet de update starten (tenzij automatische thema-updates zijn aangezet).

Restrisico: wie schrijfrechten op de GitHub-repository krijgt, kan een release met eigen code publiceren, en sites installeren die bij de volgende update. Bescherm daarom het GitHub-account met tweestapsverificatie en geef zo min mogelijk mensen schrijfrechten.

### Repository nog niet ingesteld

`SSS_UPDATER_REPO` in `inc/updater.php` is de placeholder `OWNER/REPO`. Zolang dat zo is, doet de updater niets en meldt de instellingenpagina "Nog niet actief". Sites die een versie met de placeholder hebben, vinden nooit een update en moeten de eerste versie met een echte repository met de hand installeren.

### Limiet van GitHub

GitHub staat 60 anonieme API-aanvragen per uur per IP-adres toe. Op gedeelde hosting kan een andere site op hetzelfde IP-adres die opmaken. De controle mislukt dan stil; het thema onthoudt de mislukking 12 uur en probeert het daarna opnieuw. Er is geen melding in het beheer.

### Naam van de map

WordPress pakt de zip uit en vervangt daarmee de map van het thema. Het thema geeft de uitgepakte map met `upgrader_source_selection` de naam van de huidige themamap (normaal `samen-slim-scouting`), ook als de zip een andere bovenste map heeft. Zo komt de update altijd in dezelfde map en ontstaat er geen tweede thema. Lukt het hernoemen niet, dan stopt de update met een melding en blijft de oude versie staan.
