# Merk

Waar het merk Samen Slim Scouting in het thema staat, en waar je het aanpast. Het merk staat alleen op deze plekken (opdracht 5.8); het uiterlijk van de website blijft dat van scoutingnl 2020.

Paden zijn relatief aan `themes/samen-slim-scouting/`.

## Plekken

| # | Plek | Wat | Aanpassen in |
|---|---|---|---|
| 1 | Themakop | `Theme Name`, `Theme URI`, `Author`, `Author URI`, `Description`, `Text Domain`, `License` | `style.css` |
| 2 | Themaminiatuur | Voorlopige `screenshot.png` (1200 × 900) met logo, themanaam en een schematische indeling | `src/screenshot/screenshot.html`, zie "Screenshot vervangen" hieronder |
| 3 | Instellingenpagina | Kop "Aangeboden door Samen Slim Scouting" met logo en link; blok "Hulp nodig?" met e-mailadres en website | `inc/settings-page.php` (functie `sss_render_settings_page`); stijl in `src/scss/admin.scss` |
| 4 | Footer van de site | Regel "Thema door Samen Slim Scouting" met link, standaard aan | Aan of uit: *Site-instellingen → Footer*. Tekst en link: filter `sss_footer_credit` (zie hieronder); standaard in `inc/template-tags.php` (functie `sss_footer_credit`) |
| 5 | Blokkencategorie | Categorie "Samen Slim Scouting" (slug `samen-slim-scouting`) voor de zes blokken | `inc/blocks.php`; de `category` in elk `src/blocks/*/block.json` |
| 6 | Metadata | `textdomain` en `description` in elk `block.json`; `Project-Id-Version` en `Language-Team` in de `.pot` | `src/blocks/*/block.json`; de `.pot` via `composer pot` (de headers staan in `composer.json`) |
| 7 | README en `readme.txt` | Titel, beschrijving, over Samen Slim Scouting, herkomst, installatie, overstappen, ondersteuning, licentie, copyright | `README.md`, `readme.txt` |
| 8 | Code | `@package Samen_Slim_Scouting`, `@author Samen Slim Scouting`, `@copyright 2026 Samen Slim Scouting B.V.` in de bestandskoppen; `LICENSE` | Elk PHP-bestand; `LICENSE` |
| 9 | Inlogpagina | Niet aangepast: het oude thema had geen eigen inlogscherm (`_custom-login.scss` was leeg) | — |
| 10 | Favicon | Geen vaste favicon; het thema gebruikt het WordPress-siteicoon (*Weergave → Customizer → Site-identiteit*) | — |
| 11 | Standaardlogo | Zonder ingesteld logo toont het thema de sitetitel als tekst, niet het Samen Slim Scouting-logo | — |
| 12 | Deze pagina | | `docs/brand.md` |

Ook in de beheerteksten: de melding bij een te oude PHP- of WordPress-versie (`functions.php`) en de regel "Thema:" in het diagnoseblok.

## Teksten en gegevens

| Gegeven | Waarde | Staat in |
|---|---|---|
| Naam | Samen Slim Scouting | overal hierboven |
| Website | https://samenslimscouting.nl | `style.css`, `inc/settings-page.php`, `inc/template-tags.php`, README, `readme.txt` |
| E-mail ondersteuning | info@samenslimscouting.nl | `inc/settings-page.php`, README, `readme.txt`, `composer.json` (`Language-Team`) |
| Juridische naam | Samen Slim Scouting B.V. (KvK 42133615) | `@copyright` in de code, README, `readme.txt`, `assets/brand/README.md` |
| Kleuren | Groen `#1fb253` en donkerblauw `#162a5b` (uit het logo) | Alleen in `src/screenshot/screenshot.html` en `src/scss/admin.scss` (kop van de instellingenpagina) |
| Lettertype | Poppins | Alleen in `src/screenshot/screenshot.html` |

De teksten in PHP lopen via gettext (tekstdomein `samen-slim-scouting`), dus een vertaling kan ze ook aanpassen.

## Footerregel aanpassen

De regel staat standaard aan; de beheerder zet hem uit in *Site-instellingen → Footer*. Staat hij uit, dan is er geen verschil met het oude thema. Tekst of link wijzigen kan met een filter, bijvoorbeeld in een eigen plugin:

```php
add_filter( 'sss_footer_credit', function ( $credit ) {
	$credit['text'] = 'Website door Scouting Voorbeeld';
	$credit['url']  = 'https://voorbeeld.nl';
	return $credit;
} );
```

Geeft het filter een lege tekst terug, dan verdwijnt de regel.

## Logo

Het logo staat in `assets/brand/`: het origineel `samen_slim_scouting.svg` (ongewijzigd) en een opgeschoonde kopie `samen-slim-scouting.svg`, die het thema gebruikt. Het logo en de naam vallen niet onder de licentie van de code; zie `assets/brand/README.md`. Vervang het logo alleen door een nieuwe versie van Samen Slim Scouting zelf, met dezelfde bestandsnaam.

## Screenshot vervangen

De huidige `screenshot.png` is een voorlopige afbeelding, gemaakt uit `src/screenshot/screenshot.html`, geen schermafbeelding van een echte site. Zo vervang je hem:

- **Voorlopige afbeelding opnieuw maken** (na een wijziging in `screenshot.html`): in de hoofdmap `node tools/make-screenshot.mjs themes/samen-slim-scouting`.
- **Echte schermafbeelding:** maak op een site met het thema (bijvoorbeeld de testsite) een schermafbeelding van de voorpagina op 1200 px breed, met de footerregel uit, en snijd hem bij tot precies 1200 × 900 pixels. Sla hem op als `themes/samen-slim-scouting/screenshot.png`, PNG, liefst kleiner dan 1 MB. Gebruik alleen een site met inhoud die je mag tonen, zonder persoonsgegevens.

Bouw daarna een nieuwe zip.
