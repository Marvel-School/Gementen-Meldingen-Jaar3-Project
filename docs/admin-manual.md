# Gebruikershandleiding Admin Interface

## Inhoudsopgave

1. [Inloggen](#inloggen)
2. [Dashboard](#dashboard)
3. [Kaartweergave](#kaartweergave)
4. [Klachtbeheer](#klachtbeheer)
5. [Zoeken en Filteren](#zoeken-en-filteren)
6. [Data Export](#data-export)
7. [Privacy en AVG](#privacy-en-avg)

## Inloggen

### Toegang tot het Admin Panel

1. Navigeer naar `https://uw-domein.nl/admin/login`
2. Voer uw email en wachtwoord in
3. Klik op "Inloggen"

### Eerste Keer Inloggen

Bij de eerste installatie is er een standaard admin account:
- **Email**: admin@gemeente.nl
- **Wachtwoord**: admin123

**BELANGRIJK**: Wijzig dit wachtwoord direct na de eerste login!

### Wachtwoord Vergeten

Neem contact op met uw systeembeheerder voor een wachtwoord reset.

### Sessie Timeout

Uw sessie verloopt automatisch na 30 minuten inactiviteit. U krijgt een melding en wordt doorgestuurd naar de loginpagina.

## Dashboard

### Overzicht

Het dashboard toont:
- **Statistieken**: Totaal aantal klachten, open/gesloten ratio
- **Recente Klachten**: De 5 meest recente klachten
- **Snelle Acties**: Directe links naar kaart en zoekfunctie

### Statistieken Widgets

#### Totaal Klachten
Toont het totale aantal klachten in het systeem (exclusief gearchiveerde).

#### Status Verdeling
- **Open**: Nieuwe klachten die nog niet in behandeling zijn
- **In Behandeling**: Klachten waar actie op wordt ondernomen
- **Gesloten**: Afgehandelde klachten

#### Categorie Verdeling
Toont de verdeling van klachten per categorie:
- Straatverlichting
- Zwerfvuil
- Groenvoorziening
- Wegdek
- Overig

### Recente Klachten Tabel

Voor elke klacht wordt getoond:
- **ID**: Uniek klachtnummer
- **Datum**: Indiendatum
- **Naam**: Naam van de melder
- **Categorie**: Type probleem
- **Status**: Huidige status
- **Acties**: Bekijk, bewerk, archiveer

## Kaartweergave

### Toegang

Klik op "Kaart" in het hoofdmenu of gebruik de snelkoppeling op het dashboard.

### Kaartfuncties

#### Klacht Markers
- **Rode pins**: Open klachten
- **Oranje pins**: Klachten in behandeling
- **Groene pins**: Gesloten klachten

#### Popup Informatie
Klik op een pin om te zien:
- Klacht ID
- Categorie
- Korte beschrijving
- Link naar volledige details

#### Navigatie
- **Zoom**: Gebruik muiswiel of +/- knoppen
- **Pannen**: Sleep de kaart
- **Volledig scherm**: Klik op het volledig scherm icoon

### Kaart Tips

- Gebruik de kaart om geografische patronen te herkennen
- Cluster van klachten kan wijzen op een groter probleem
- Plan efficiënte routes voor veldwerk

## Klachtbeheer

### Klacht Details Bekijken

1. Klik op "Bekijk" bij een klacht in het dashboard of zoekresultaten
2. Of klik op een pin in de kaartweergave

### Klacht Detail Pagina

#### Informatie Sectie
- **Persoonlijke gegevens**: Naam en email van melder
- **Klacht details**: Categorie, beschrijving, datum
- **Locatie**: Adres en/of GPS coördinaten
- **Status**: Huidige behandelstatus

#### Foto's
- Bekijk alle geüploade foto's
- Klik op een foto voor vergroting
- Download foto's indien nodig

#### Locatie Kaart
- Mini-kaart toont exacte locatie
- Klik voor volledig scherm weergave

### Status Wijzigen

1. Selecteer nieuwe status uit dropdown:
   - **Open**: Klacht is nog niet opgepakt
   - **In Behandeling**: Er wordt actie ondernomen
   - **Gesloten**: Klacht is afgehandeld

2. Klik op "Status Bijwerken"
3. Bevestiging verschijnt bij succesvolle wijziging

### Notities Toevoegen

#### Interne Communicatie
1. Scroll naar "Admin Notities" sectie
2. Typ uw notitie in het tekstveld
3. Klik op "Notitie Toevoegen"

#### Notitie Richtlijnen
- Gebruik notities voor interne communicatie
- Noteer belangrijke updates en acties
- Vermeld contactmomenten met externe partijen
- Notities zijn NIET zichtbaar voor burgers

#### Notitie Geschiedenis
- Alle notities worden chronologisch getoond
- Elke notitie toont auteur en tijdstip
- Notities kunnen niet worden bewerkt of verwijderd

### Klacht Archiveren

#### Wanneer Archiveren
- Klacht is definitief afgehandeld
- Geen verdere actie vereist
- Na 6 maanden worden klachten automatisch gearchiveerd

#### Archivering Process
1. Klik op "Archiveren" knop
2. Bevestig de actie in het popup venster
3. Gearchiveerde klachten verdwijnen uit normale weergave

#### Gearchiveerde Klachten
- Blijven beschikbaar voor rapportage
- Kunnen worden geëxporteerd
- Worden na langere tijd permanent verwijderd (conform AVG)

### Klacht Verwijderen

#### Wanneer Verwijderen
- Alleen in uitzonderlijke gevallen
- Bij spam of misbruik
- Na overleg met leidinggevende

#### Verwijdering Process
1. Klik op "Verwijderen" knop (rood)
2. Bevestig de permanente verwijdering
3. **LET OP**: Deze actie kan NIET ongedaan worden gemaakt

## Zoeken en Filteren

### Zoekfunctie

#### Basis Zoeken
1. Gebruik het zoekvenster op het dashboard
2. Zoek op:
   - Klacht ID (exacte match)
   - Naam van melder (gedeeltelijke match)
   - Email adres
   - Beschrijving tekst

#### Geavanceerd Filteren
1. Klik op "Geavanceerd Zoeken"
2. Combineer meerdere criteria:
   - **Status**: Open, In behandeling, Gesloten
   - **Categorie**: Alle beschikbare categorieën
   - **Datum bereik**: Van/tot datum
   - **Locatie**: Postcode of stadsdeel

### Filter Resultaten

#### Resultaten Weergave
- Tabel met alle relevante klachten
- Sorteerbaar op kolommen
- Paginering voor grote resultatensets

#### Bulk Acties
- Selecteer meerdere klachten
- Wijzig status van geselecteerde klachten
- Export geselecteerde klachten

## Data Export

### Export Functionaliteit

#### Toegang
1. Ga naar "Export" in het hoofdmenu
2. Of gebruik "Export" knop bij zoekresultaten

#### Export Opties
- **Formaat**: CSV of JSON
- **Datum bereik**: Specificeer periode
- **Status filter**: Alleen bepaalde statussen
- **Categorie filter**: Specifieke categorieën
- **Inclusief gearchiveerd**: Ook oude klachten

#### Export Inhoud
- Alle klachtgegevens
- Admin notities
- Foto referenties (niet de bestanden zelf)
- Tijdstempels en metadata

### Gebruik Cases

#### Rapportage
- Maandelijkse/kwartaal rapporten
- Trend analyse
- Performance indicatoren

#### Data Analyse
- Import in Excel/Google Sheets
- Statistische analyse
- Geografische analyse

#### Backup
- Regelmatige data backup
- Archivering voor lange termijn
- Compliance documentatie

## Privacy en AVG

### Gegevensbescherming

#### Minimale Data Verzameling
Het systeem verzamelt alleen noodzakelijke gegevens:
- Naam en email (voor contact)
- Klachtbeschrijving
- Locatie informatie
- IP adres (voor misbruik preventie)

#### Automatische Verwijdering
- **IP adressen**: Worden na 30 dagen gehashed
- **Klachten**: Automatisch gearchiveerd na 6 maanden
- **Foto's**: Verwijderd bij klacht verwijdering

### Burger Rechten

#### Inzage Verzoeken
Burgers kunnen verzoeken om:
1. Inzage in hun gegevens
2. Correctie van onjuiste gegevens
3. Verwijdering van hun gegevens

#### Verzoek Afhandeling
1. Verzoeken komen binnen via contact formulier
2. Controleer identiteit van verzoeker
3. Zoek alle relevante gegevens
4. Verstrek informatie of voer actie uit
5. Documenteer de afhandeling

#### Gegevens Portabiliteit
- Export functie kan worden gebruikt
- Gegevens in machine-leesbaar formaat
- Inclusief alle gerelateerde informatie

### Compliance Tips

#### Dagelijkse Praktijk
- Behandel persoonlijke gegevens vertrouwelijk
- Deel geen gegevens met onbevoegden
- Log uit na gebruik
- Rapporteer verdachte activiteiten

#### Incident Management
Bij een data incident:
1. Meld direct aan leidinggevende
2. Documenteer het incident
3. Neem beschermende maatregelen
4. Informeer betrokkenen indien nodig

## Veelgestelde Vragen

### Technische Vragen

**Q: Ik kan niet inloggen, wat nu?**
A: Controleer uw inloggegevens. Neem contact op met de systeembeheerder als het probleem aanhoudt.

**Q: De kaart laadt niet, wat is er aan de hand?**
A: Controleer uw internetverbinding. De kaart heeft een actieve verbinding nodig voor de kaartlagen.

**Q: Kan ik klachten bewerken?**
A: Nee, klachtgegevens kunnen niet worden bewerkt om integriteit te waarborgen. U kunt wel de status wijzigen en notities toevoegen.

### Proces Vragen

**Q: Hoe lang bewaren we klachten?**
A: Klachten worden na 6 maanden automatisch gearchiveerd en conform AVG-beleid uiteindelijk verwijderd.

**Q: Kunnen burgers de status van hun klacht zien?**
A: Nee, het systeem heeft geen publieke status tracking. Communicatie verloopt via email of telefoon.

**Q: Wat als er een klacht over meerdere categorieën gaat?**
A: Kies de meest relevante categorie en vermeld de andere aspecten in een notitie.

### Privacy Vragen

**Q: Mogen we klachtgegevens delen met andere afdelingen?**
A: Alleen indien noodzakelijk voor behandeling en binnen de gemeente organisatie.

**Q: Wat als iemand verwijdering van zijn gegevens vraagt?**
A: Controleer de identiteit en verwijder de gegevens, tenzij er wettelijke bewaartermijnen gelden.

**Q: Kunnen we foto's gebruiken voor publiciteit?**
A: Nee, zonder expliciete toestemming mogen foto's niet voor andere doeleinden worden gebruikt.

## Contact en Ondersteuning

### Technische Ondersteuning
- **Email**: it-support@gemeente.nl
- **Telefoon**: 14-[gemeente-nummer]
- **Beschikbaarheid**: Werkdagen 08:00-17:00

### Functionele Vragen
- **Email**: klachten-admin@gemeente.nl
- **Telefoon**: [direct nummer]
- **Beschikbaarheid**: Werkdagen 09:00-16:00

### Spoedgevallen
Voor urgente technische problemen buiten kantooruren:
- **Telefoon**: [spoednummer]
- **Email**: spoed-it@gemeente.nl

---

*Laatste update: [Datum]*
*Versie: 1.0*