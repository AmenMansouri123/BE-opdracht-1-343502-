
# Testplan – Opdracht 5

## Projectgegevens

Project: Magazijn Jamin
Opdracht: 5 – Overzicht geleverde producten
Functionaliteit: Overzicht en specificatie van geleverde producten
Testomgeving: Laravel, PHP, MySQL en SQLite
Testframework: Pest

## Testdoel

Controleren of de manager een overzicht kan bekijken van
geleverde producten binnen een gekozen periode.

Daarnaast controleren we of de specificatie correct werkt
en of de applicatie fouten goed afhandelt.

## Testgevallen

### TC01 – Overzicht geleverde producten

**Type:** Happy scenario

**Stappen:**
1. Log in.
2. Open Overzicht geleverde producten.
3. Vul startdatum 08-04-2023 in.
4. Vul einddatum 19-04-2023 in.
5. Klik op Maak Selectie.

**Verwacht resultaat:**
Mintnopjes van leverancier Venco wordt getoond
met totaal geleverd 44.

### TC02 – Specificatie bekijken

**Type:** Happy scenario

**Stappen:**
1. Open het overzicht met de periode uit TC01.
2. Klik op ? bij Mintnopjes.

**Verwacht resultaat:**
De specificatie toont:
- 09-04-2023: 23 stuks
- 18-04-2023: 21 stuks
- Allergenen: Gelatine, Gluten, AZO-Kleurstof

### TC03 – Geen leveringen gevonden

**Type:** Unhappy scenario

**Stappen:**
1. Vul startdatum 07-05-2024 in.
2. Vul einddatum 14-05-2025 in.
3. Klik op Maak Selectie.

**Verwacht resultaat:**
Er zijn geen leveringen geweest van producten in deze periode.

### TC04 – Ongeldige periode

**Type:** Validatie

**Stappen:**
1. Vul startdatum 19-04-2023 in.
2. Vul einddatum 08-04-2023 in.
3. Verstuur het formulier.

**Verwacht resultaat:**
De applicatie accepteert de periode niet
en geeft een validatiefout bij einddatum.

### TC05 – Pagination

**Type:** Functioneel

**Stappen:**
1. Zorg dat er minimaal vijf resultaten binnen de periode zijn.
2. Open het overzicht.

**Verwacht resultaat:**
Er worden maximaal vier resultaten per pagina getoond.
De overige resultaten staan op de volgende pagina.

## Automatische tests

Bestand:
tests/Feature/OverzichtGeleverdeProductenTest.php

Aantal tests: 5

Laatste gecontroleerde resultaat:
5 tests geslaagd, 22 assertions.

## Testgegevens

Leverancier: Venco
Product: Mintnopjes

Levering 1: 09-04-2023, aantal 23
Levering 2: 18-04-2023, aantal 21

Totaal geleverd: 44
