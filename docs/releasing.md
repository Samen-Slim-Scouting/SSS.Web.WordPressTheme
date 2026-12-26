# Een release maken

Zo komt een nieuwe versie van het thema bij de sites die het gebruiken. De workflow `.github/workflows/release.yml` maakt de release; je hoeft alleen de versie te verhogen en naar `main` te pushen.

## Hoe de workflow werkt

Bij elke push naar `main` (en met de hand via *Actions → Release → Run workflow*):

1. Hij installeert de afhankelijkheden (`npm ci`, `composer install`).
2. Hij controleert met `node tools/release-info.mjs` of de versie van het thema en die van de plugin overal gelijk zijn, en of de CHANGELOG een kop voor de themaversie heeft. Hij controleert ook of de vereiste WordPress- en PHP-versie in `style.css`, `readme.txt` en `functions.php` gelijk zijn. Hij schrijft daarbij ook de releasetekst; die eindigt met een onzichtbare regel `<!-- sss-requires wp=… php=… -->`, die de updater van het thema leest. Haal die regel niet weg als je de releasetekst op GitHub bewerkt.
3. Hij draait `npm run lint`, bouwt beide zips, en draait daarna `npm run check` en PHPCS.
4. Bestaat de tag `v<versie>` nog niet, dan maakt hij die tag en een release:
   - titel: de versie;
   - tekst: het stuk van de CHANGELOG bij die versie;
   - bijlagen: `samen-slim-scouting.zip` en `samen-slim-scouting-migration.zip`;
   - gemarkeerd als *Latest*.
5. Bestaat de tag al, dan maakt hij geen release. Een push zonder nieuwe versie wordt dus alleen gebouwd en gecontroleerd.

Faalt een stap, dan komt er geen release. De fout staat bij *Actions*.

## Een nieuwe versie uitbrengen

1. **Versie verhogen** op alle plekken (bijvoorbeeld naar 2.1.1):
   - `themes/samen-slim-scouting/style.css` (`Version:`); dit is het nummer dat WordPress vergelijkt;
   - `themes/samen-slim-scouting/readme.txt` (`Stable tag:`);
   - `themes/samen-slim-scouting/inc/assets.php` (de terugvalversie voor CSS en JS);
   - `themes/samen-slim-scouting/package.json` (`version`), daarna `npm install`, zodat `package-lock.json` meeloopt.
2. **CHANGELOG:** in `themes/samen-slim-scouting/CHANGELOG.md` een kop `## 2.1.1 (datum)` met de wijzigingen. Die tekst wordt de releasetekst.
3. **Vertaalsjabloon:** `composer pot`, en `composer pot:migration` als de plugin is gewijzigd. Commit de gewijzigde `.pot`.
4. **Lokaal controleren:** `node tools/release-info.mjs`, `npm run lint`, `npm run zip`, `npm run check` en `vendor/bin/phpcs`, zonder fouten.
5. **Testen** op de testsite met de zip uit `dist/`.
6. **Pushen naar `main`.** De workflow maakt de release. Zet geen tag met de hand: de workflow maakt hem.
7. **Nakijken:**
   - bij *Releases*: de release staat er met beide bijlagen;
   - op een testsite met de vorige versie: onder *Dashboard → Updates*, *Opnieuw controleren*. De nieuwe versie verschijnt.

   Het thema vraagt GitHub hoogstens twee keer per dag. Een instelling opslaan op de pagina Site-instellingen wist die cache.

Een versie die alleen documentatie of de workflow verandert, hoeft geen nieuwe versie te krijgen; dan ontstaat er ook geen release.

## De overstap-plugin

De plugin heeft geen eigen updater. Hij zit als zip in het thema (`bundled/`), en het thema installeert hem één keer, alleen op sites met het oude thema. Een site die de plugin al heeft, krijgt een nieuwe versie dus niet via een thema-update. Die site werkt hem bij door `samen-slim-scouting-migration.zip` van de release te uploaden (*Plugins → Nieuwe plugin → Plugin uploaden → Vervang huidige door geüploade*). De releasetekst zegt dat.

Is de plugin gewijzigd:

1. Verhoog zijn versie in `plugins/samen-slim-scouting-migration/`:
   - `samen-slim-scouting-migration.php`: de kop `Version:` en de constante `SSS_MIGRATION_VERSION`;
   - `readme.txt`: `Stable tag:` en een kop `= x.y.z =` onder *Changelog*;
   - `package.json` (`version`), daarna `npm install`.
2. Verhoog ook de versie van het thema. Alleen een nieuwe themaversie geeft een release, en het thema bevat de nieuwe plugin-zip.
3. Volg verder de stappen hierboven.

De plugin-zip komt nooit in git (`bundled/` en `dist/` staan in `.gitignore`).

## Wat het thema van een release verwacht

- Een **gepubliceerde** release. Concepten en pre-releases slaat het thema over. Het kijkt alleen naar de release die GitHub als *Latest* aanwijst.
- Een tag in de vorm `v1.2.3` of `1.2.3`.
- Een bijlage `samen-slim-scouting.zip`. Zonder die bijlage is er geen update; de broncode-zip van GitHub wordt nooit gebruikt.
- Een downloadadres dat begint met `https://github.com/Samen-Slim-Scouting/SSS.Web.WordPressTheme/releases/download/`. Dat geeft GitHub vanzelf voor een bijlage.

## Een release terugtrekken

Zet de release op GitHub terug naar concept of verwijder hem. Sites die de cache al hebben, kunnen de update nog tot 12 uur zien. Een site die al heeft bijgewerkt, gaat niet vanzelf terug. Publiceer dan een nieuwe versie met een hoger nummer.

## Veiligheid van de repository

Wie naar `main` mag pushen, kan een release maken die alle sites installeren. Houd dat zo veilig mogelijk:

- tweestapsverificatie voor iedereen in de organisatie;
- zo min mogelijk mensen met schrijfrechten;
- bij voorkeur een beschermde tak `main`, met wijzigingen via een pull request.
