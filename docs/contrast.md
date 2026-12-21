# Kleurcontrast per kleur (fase 1)

Berekend met de WCAG 2-formule op de kleurwaarden uit de CSS (niet in een browser gemeten). Norm WCAG AA: **4,5 : 1** voor gewone tekst, **3 : 1** voor grote tekst (vanaf 24 px, of 18,7 px vet).

## Waar de kleuren voor tekst worden gebruikt

- **Hoofdkleur** (`*-main`): links in de inhoud, `h1.title`, koppen in het archief, de achtergrond van de footer (met witte tekst) en de hoverkleur van het menu.
- **Steunkleur** (`*-support`): de links in het hoofdmenu (18,2 px, dun), het kruimelpad, "Lees verder" in het archief en de links in de zoekresultaten. Alle op wit.

## Contrast

| Kleur | Waarde | Op wit (links, menu) | Wit erop (footer) | AA gewone tekst | AA grote tekst |
|---|---|---|---|---|---|
| blauw | `#0066b2` | 5,93 | 5,93 | ja | ja |
| paars | `#921c7f` | 7,79 | 7,79 | ja | ja |
| rood | `#e1071a` | 4,94 | 4,94 | ja | ja |
| groen | `#00a551` | 3,23 | 3,23 | **nee** | ja |
| oranje | `#f2940a` | 2,33 | 2,33 | **nee** | **nee** |
| geel | `#fcdd17` | 1,36 | 1,36 | **nee** | **nee** |
| geel, menu (5 % donkerder) | `#f6d503` | 1,45 | n.v.t. | **nee** | **nee** |

Overige tekst: `#222` op wit 15,91 en op `#fbfbfb` (archiefkaarten) 15,37; de notificatie in rood `#e1071a` op wit 4,94.

## Activiteitenkalender (fase 3.6)

De eerstvolgende activiteit staat op de lichte tint van de hoofdkleur (dezelfde tint als in het oude thema). Tekst `#222` op de tint, en ter vergelijking de hoofdkleur op de tint (zoals in de oude widget):

| Hoofdkleur | Tint | `#222` erop | Hoofdkleur erop |
|---|---|---|---|
| groen | `#cbffe5` | 14,38 | 2,92 |
| blauw | `#cce9ff` | 12,63 | 4,70 |
| rood | `#fed0d4` | 11,51 | 3,58 |
| geel | `#fffbe0` | 15,25 | 1,30 |
| oranje | `#fde9cb` | 13,41 | 1,96 |
| paars | `#fae6f7` | 13,43 | 6,58 |

Daarom is de tekst donker. De balk met de kop heeft witte tekst op de steunkleur; dat contrast staat in de tabel hierboven (kolom "Wit erop").

## Gevolgen

- **Groen** haalt AA alleen voor grote tekst. De `h1.title` (40 px vet) is in orde; links in lopende tekst, het menu en de footertekst in groen niet. Dit is ook de kleur van vrijheid.scouting.nl.
- **Oranje en geel** zijn als tekstkleur op wit, en als footerachtergrond met witte tekst, slecht leesbaar.
- Het thema neemt de kleuren ongewijzigd over, omdat het uiterlijk gelijk moet blijven aan scoutingnl 2020. **Beslissing voor de gebruiker (open vraag):** de kleuren zo laten, of voor geel en oranje (en eventueel groen) een donkerdere tekstvariant gebruiken. Dat verandert het uiterlijk.
