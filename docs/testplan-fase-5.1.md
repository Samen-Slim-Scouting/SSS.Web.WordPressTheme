# Testplan fase 5.1: updates via GitHub

Testsite: **https://test.scouting-collect.nl**. Bestand: `dist/samen-slim-scouting-fase-5.1.zip` (themaversie 2.0.24). Noteer vooraf de instellingen van de tab *Diversen*; zet ze na afloop terug.

De repository is nog de placeholder `OWNER/REPO`. Deel A test daarom alleen dat de updater netjes uit blijft. Deel B is voor later, als de repository bekend is.

## Deel A: met de placeholder

### 1. Installatie

1. Installeer de zip (*Vervang huidige door geüploade*).
   **Je ziet:** "Samen Slim Scouting" 2.0.24 als actief thema.

### 2. Instelling

1. Open *Weergave → Site-instellingen → Diversen*.
   **Je ziet:** een vinkje *Updates via GitHub*, standaard aan, met een hulptekst: het thema kijkt twee keer per dag bij api.github.com, GitHub ziet het IP-adres van de server, bezoekers merken er niets van, en "Nog niet actief: de GitHub-repository van het thema is nog niet ingesteld."
2. Zet het vinkje uit, sla op, en zet het weer aan en sla op.
   **Je ziet:** het vinkje blijft na opslaan in de gekozen stand; de andere instellingen van de tab blijven gelijk.
3. Kijk in de diagnose onderaan de instellingenpagina.
   **Je ziet:** "Updates via GitHub: niet ingesteld" (met het vinkje uit: "uit").

### 3. Geen update, geen aanroep

1. Open *Dashboard → Updates* en klik op *Opnieuw controleren*.
   **Je ziet:** geen update voor "Samen Slim Scouting"; de pagina laadt zonder foutmelding.
2. Bekijk een paar pagina's op de site.
   **Je ziet:** de site zoals in fase 4.2.1.
3. Kijk in `wp-content/debug.log` en de browserconsole.
   **Je ziet:** geen meldingen van het thema.

## Deel B: met een echte repository (later)

Pas uitvoeren als de repository is ingesteld in `inc/updater.php` en er twee releases volgens `docs/releasing.md` zijn gemaakt, bijvoorbeeld 2.1.0 en 2.1.1.

1. Installeer de zip van 2.1.0 met de hand.
2. Publiceer op GitHub de release `v2.1.1` met de bijlage `samen-slim-scouting.zip`.
3. Open *Dashboard → Updates* en klik op *Opnieuw controleren*. (Zit er nog een oude controle in de cache, wijzig en sla dan een instelling op in de Site-instellingen.)
   **Je ziet:** een update van "Samen Slim Scouting" naar 2.1.1, met een link *Bekijk details* naar de release op GitHub.
4. Werk het thema bij.
   **Je ziet:** "Thema bijgewerkt", daarna 2.1.1 als actief thema in de map `wp-content/themes/samen-slim-scouting` (geen tweede thema in *Weergave → Thema's*); de instellingen, menu's en widgets zijn onveranderd.
5. Maak een pre-release `v2.1.2`, en een release `v2.1.3` zonder bijlage. Controleer na elke stap opnieuw (cache wissen zoals bij 3).
   **Je ziet:** in beide gevallen geen update.
6. Zet *Updates via GitHub* uit, of zet `define( 'SSS_DISABLE_GITHUB_UPDATES', true );` in `wp-config.php`, met een nieuwere release op GitHub.
   **Je ziet:** geen update; de diagnose zegt "uit".
7. Kijk in `wp-content/debug.log`.
   **Je ziet:** geen meldingen van het thema.

## Opruimen

Zet de tab *Diversen* terug zoals vooraf.
