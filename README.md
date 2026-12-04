Futbalový prehľad – evidencia tímov, hráčov a zápasov

Meno a priezvisko študenta: Gongalschi Oleg

Študijná skupina: 5ZYI35

Stručný opis projektu

Cieľom projektu je vytvoriť webovú aplikáciu na evidenciu futbalových tímov, hráčov a zápasov. Používatelia budú môcť prezerať tímy, informácie o hráčoch a výsledky zápasov.

Aplikácia bude obsahovať administrátorskú časť na správu údajov a používateľskú časť s možnosťou registrácie a prihlásenia. Projekt bude zameraný na prácu s databázou, správu údajov a zabezpečenie používateľských účtov.

Role v projekte
Návštevník: Môže prezerať tímy, hráčov a výsledky zápasov.
Registrovaný používateľ: Môže sa prihlásiť a spravovať zoznam obľúbených tímov.
Administrátor: Môže pridávať, upravovať a mazať tímy, hráčov a zápasy.
Prípady použitia podľa rolí

Návštevník

Zobrazí zoznam tímov a hráčov.
Vyhľadá tím alebo hráča.
Prezrie si výsledky zápasov.

Registrovaný používateľ

Vytvorí si účet a prihlási sa.
Pridá tím medzi obľúbené.
Zobrazí si obľúbené tímy.

Administrátor

Pridá, upraví alebo odstráni tím.
Spravuje hráčov a ich priradenie k tímom.
Pridá, upraví alebo odstráni zápas.
Plánované entity
Tím: ID, názov, krajina, rok založenia, štadión, logo.
Hráč: ID, meno, priezvisko, pozícia, číslo dresu, ID tímu.
Zápas: ID, dátum, domáci tím, hosťujúci tím, výsledok.
Používateľ: ID, meno, e-mail, heslo, rola.
Obľúbený tím: ID používateľa, ID tímu.
Vzťahy medzi entitami
Tím – Hráč (1:N): Jeden tím môže mať viacero hráčov.
Tím – Zápas (1:N): Jeden tím môže odohrať viacero zápasov ako domáci alebo hosťujúci tím.
Používateľ – Tím (M:N): Používateľ môže mať viacero obľúbených tímov a jeden tím môže byť obľúbený viacerými používateľmi.
Hlavné stránky aplikácie
Domovská stránka: Prehľad tímov a posledných zápasov.
Zoznam tímov: Zobrazenie a vyhľadávanie tímov.
Detail tímu: Informácie o tíme a jeho hráčoch.
Zoznam hráčov: Prehľad a filtrovanie hráčov.
Zápasy: Zobrazenie dátumov a výsledkov zápasov.
Prihlásenie a registrácia: Správa používateľského účtu.
Administrácia: Správa tímov, hráčov a zápasov.
Rozdelenie funkcionality
Základné funkcie
Zobrazovanie a vyhľadávanie tímov, hráčov a zápasov.
Kompletné CRUD operácie nad tímami a hráčmi.
Pridávanie, úprava a mazanie zápasov.
Registrácia a prihlásenie používateľov.
Rozdelenie oprávnení podľa používateľských rolí.
Dve AJAX operácie, napríklad filtrovanie hráčov a odosielanie formulára.
Nahrávanie a správa log tímov.
Validácia vstupov a zabezpečenie aplikácie.
Responzívne používateľské rozhranie.

## Databázové CRUD

Aplikácia obsahuje entitu `Player` uloženú v tabuľke `players`. Stránka **Hráči** umožňuje
pomocou vstavaného ORM frameworku Vaííčko záznamy načítať, pridať, upraviť a odstrániť.
SQL skript na vytvorenie tabuľky a vloženie ukážkových údajov sa nachádza v
`docker/sql/001_players.sql` a Docker ho automaticky importuje pri inicializácii databázy.

Entita `Team` je s hráčmi prepojená vzťahom 1:N cez cudzí kľúč `players.teamId`.
Stránka **Tímy** obsahuje kompletný CRUD tímov. Detail tímu zobrazuje priradených
hráčov a pri úprave hráča je možné jeho tím zmeniť alebo odstrániť.

## Autentifikácia a oprávnenia

Prihlasovanie používa session autentifikátor frameworku Vaííčko a používateľské účty
uložené v tabuľke `users`. Heslá sa ukladajú pomocou `password_hash()` a overujú
pomocou `password_verify()`. Registrácia vytvára iba účty s rolou `user`; rolu
administrátora môže mať iba účet vytvorený správcom. Verejní návštevníci môžu
prehliadať tímy a hráčov, zatiaľ čo pridávanie, úprava a mazanie záznamov aj
administrácia sú kontrolované na serveri a povolené iba administrátorovi.

Testovacie účty (heslo je v oboch prípadoch `password`):

| Používateľské meno | Heslo | Rola |
| --- | --- | --- |
| `admin` | `password` | administrátor |
| `fan` | `password` | používateľ |

SQL skript [docker/sql/001_players.sql](docker/sql/001_players.sql) vytvorí tabuľky
a ukážkové dáta vrátane týchto testovacích účtov pri prvej inicializácii databázy
v Docker Compose.

Technické požiadavky
PHP a framework VAJKO.
Oddelenie aplikačnej logiky od prezentačnej vrstvy.
Minimálne 5 dynamických stránok.
Minimálne 3 používané doménové databázové entity.
Vlastný JavaScript a CSS.
Spustenie aplikácie cez Docker s ukážkovými dátami.