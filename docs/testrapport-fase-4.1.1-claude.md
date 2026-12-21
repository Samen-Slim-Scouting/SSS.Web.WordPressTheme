# Testrapport fase 4.1.1: herstel datumpaneel (uitgevoerd door Claude)

Datum: 21-12-2026. Testsite: test.scouting-collect.nl (WordPress 7.2, PHP 8.3, Yoast SEO actief). Thema 2.0.21, geïnstalleerd door de gebruiker. Testplan: `testplan-fase-4.1.1.md`. Instelling vooraf: het paneel stond voor de testgebruiker open (voorkeur van de editor).

Testinhoud (na afloop verwijderd): "Test F411 met datum" (01.03.2027) en een nieuw kalenderitem "Test F411 nieuw". Een eerste testrun werd halverwege onderbroken en liet twee testitems achter (576 en 577); die zijn verwijderd voordat de test opnieuw is gedraaid.

## Resultaat

Alle stappen geslaagd.

| Stap | Uitkomst |
|---|---|
| 1. Versie | 2.0.21 actief. |
| 2.1 Nieuw item | Paneel bij een item met datum dichtgeklapt; daarna *Nieuw kalenderitem*: het paneel **Datum activiteit** staat vanzelf open, met "Nog geen datum gekozen. Zonder datum staat het item niet in de kalender." en de kalender. De publicatiedatum staat apart erboven als "Datum: Onmiddellijk"; er is geen paneel meer dat alleen "Datum" heet. |
| 2.2 Met datum | Dag 20 gekozen ("Datum van de activiteit: 20.12.2026"), gepubliceerd, meta `20261220`. Paneel dichtgeklapt en het item opnieuw geopend: het paneel blijft dicht. Met de hand opengeklapt: de gekozen datum staat erin. |
| 2.3 Datum gewist | *Datum wissen*, bijgewerkt (meta leeg), paneel dichtgeklapt en het item opnieuw geopend: het paneel klapt vanzelf open. |
| 2.4 Fouten | Geen JavaScript-fouten; debug.log voor en na 55678 bytes. |
| 3. Opruimen | Beide testitems verwijderd (200). Alleen het bestaande item "NJO" staat er nog. |

## Opmerking

- Zonder gekozen datum toont de kalender vandaag (21) met een blauwe cirkel. Dat is de standaardweergave van de datumkiezer van WordPress; de tekst erboven zegt dat er nog geen datum is gekozen.

## Blijvende wijzigingen op de testsite

Geen. De open/dicht-voorkeur van het paneel voor de testgebruiker staat weer op open, zoals vooraf.
