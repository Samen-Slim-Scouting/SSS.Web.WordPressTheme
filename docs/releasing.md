# Een release maken

Zo komt een nieuwe versie van het thema bij de sites die het gebruiken. Sites zien de update onder *Dashboard → Updates* zodra de release op GitHub staat, met het bestand `samen-slim-scouting.zip` als bijlage (asset).

De overstap-plugin (`plugins/samen-slim-scouting-migration/`) heeft geen eigen updater. Hij zit als zip in het thema (`bundled/`) en het thema installeert hem één keer, alleen op sites met het oude thema. Een nieuwe versie van de plugin bereikt een site waarop hij al staat dus niet via een thema-update: die site werkt hem bij door `samen-slim-scouting-migration.zip` te uploaden (*Plugins → Nieuwe plugin → Plugin uploaden → Vervang huidige door geüploade*). Zie "De overstap-plugin" hieronder.

## Voorwaarde

De repository is ingesteld in `themes/samen-slim-scouting/inc/updater.php`: de constante `SSS_UPDATER_REPO` bevat `eigenaar/naam` in plaats van de placeholder `OWNER/REPO`. Zolang de placeholder er staat, zoekt geen enkele site naar updates. Na het invullen moet die versie eerst één keer met de hand geïnstalleerd worden; vanaf dan werken de updates vanzelf.

## Stappen

1. **Versie verhogen** (bijvoorbeeld 2.1.0) op alle plekken:
   - `themes/samen-slim-scouting/style.css` (`Version:`), dit is het nummer dat WordPress vergelijkt;
   - `themes/samen-slim-scouting/readme.txt` (`Stable tag:`);
   - `themes/samen-slim-scouting/inc/assets.php` (de versie voor de CSS en JS, tegen verouderde bestanden in de browser);
   - `themes/samen-slim-scouting/package.json` (`version`), daarna `npm install` zodat `package-lock.json` meeloopt.
   - Is de overstap-plugin gewijzigd, verhoog dan ook zijn versie (zie "De overstap-plugin").
2. **CHANGELOG bijwerken:** in `themes/samen-slim-scouting/CHANGELOG.md` een kop `## 2.1.0` met de wijzigingen, zonder "(in ontwikkeling)".
3. **Vertaalsjabloon bijwerken:** `composer pot` in de hoofdmap (en `composer pot:migration` als de plugin is gewijzigd). Dat leest alleen de bronbestanden; er is geen WordPress-site voor nodig. Commit de gewijzigde `languages/samen-slim-scouting.pot`.
4. **Controleren:** `npm run lint`, `npm run check` en PHPCS (zie de README in de hoofdmap), zonder fouten.
5. **Zip bouwen:** in `themes/samen-slim-scouting/` het commando `npm run zip:release`. Dat bouwt de scripts en stijlen, maakt de zip van de overstap-plugin in `bundled/` en maakt `dist/samen-slim-scouting.zip`. Zonder de plugin-zip in `bundled/` weigert het zipscript te bouwen. De zip is reproduceerbaar: twee keer bouwen geeft hetzelfde bestand. Controleer dat de bovenste map `samen-slim-scouting/` heet, dat `bundled/samen-slim-scouting-migration.zip` erin zit en dat er geen `node_modules`, `src`, `docs`, `tests`, `tools` of `.git` in zit.
6. **Committen en taggen:** commit de versiewijziging, maak de tag `v2.1.0` (met `v`, gelijk aan de versie in `style.css`) en push commit en tag.
7. **GitHub Release maken:** op GitHub *Releases → Draft a new release*, kies de tag `v2.1.0`, titel `2.1.0`, de tekst uit de CHANGELOG, en voeg `dist/samen-slim-scouting.zip` toe als bijlage. De naam moet precies `samen-slim-scouting.zip` zijn. Voeg ook `dist/samen-slim-scouting-migration.zip` toe (zie hieronder); het thema negeert die bijlage. Laat *Set as a pre-release* uit en klik op *Publish release*.
8. **Nakijken:** op een testsite met de vorige versie, onder *Dashboard → Updates*, *Opnieuw controleren*. De nieuwe versie verschijnt; het thema vraagt GitHub hoogstens twee keer per dag, dus een eerdere controle kan nog in de cache zitten. Een instelling wijzigen en opslaan op de pagina Site-instellingen wist die cache.

## De overstap-plugin

1. **Versie verhogen** op alle plekken in `plugins/samen-slim-scouting-migration/`:
   - `samen-slim-scouting-migration.php`: de kop `Version:` en de constante `SSS_MIGRATION_VERSION`;
   - `readme.txt`: `Stable tag:` en een kop `= x.y.z =` onder *Changelog*;
   - `package.json` (`version`), daarna `npm install` in de hoofdmap zodat `package-lock.json` meeloopt.
2. **Vertaalsjabloon:** `composer pot:migration`.
3. **Controleren:** `npm run lint`, `npm run check` (ook de plugincontrole `tools/check-plugin.mjs`) en PHPCS.
4. **Zip bouwen:** in `plugins/samen-slim-scouting-migration/` het commando `npm run zip`. Dat maakt `dist/samen-slim-scouting-migration.zip` met de bovenste map `samen-slim-scouting-migration/`. Bouw daarna ook het thema opnieuw (stap 5 hierboven), zodat de nieuwe plugin in `bundled/` zit.
5. **Publiceren:** zet `samen-slim-scouting-migration.zip` als tweede bijlage bij de GitHub Release van het thema, en noem in de releasetekst dat sites met de plugin hem met de hand moeten bijwerken.

De plugin-zip komt nooit in git (`bundled/` en `dist/` staan in `.gitignore`).

## Wat het thema van een release verwacht

- Een **gepubliceerde** release: concepten en pre-releases slaat het thema over. Het kijkt alleen naar de release die GitHub als *Latest* aanwijst.
- Een tag in de vorm `v1.2.3` of `1.2.3`. Andere vormen (bijvoorbeeld `v1.2` of `release-1`) negeert het thema.
- Een bijlage `samen-slim-scouting.zip`. Zonder die bijlage is er geen update; de automatische broncode-zip van GitHub wordt nooit gebruikt.
- Een downloadadres dat begint met `https://github.com/{eigenaar}/{naam}/releases/download/`. Dat geeft GitHub vanzelf voor een bijlage.

## Een release terugtrekken

Zet de release op GitHub terug naar concept of verwijder hem. Sites die de cache al hebben, kunnen de update nog tot 12 uur zien. Een site die al heeft bijgewerkt, gaat niet vanzelf terug: publiceer dan een nieuwe release met een hoger versienummer.

## GitHub Actions

Een workflow die de zip bouwt en bij de release zet is mogelijk, maar is niet toegevoegd: het met de hand bouwen houdt de release eenvoudig en controleerbaar.
