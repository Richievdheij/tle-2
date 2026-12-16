# OceanCleanse

Een website voor een (fictief) non-profit dat zee, stranden en oceanen schoon
wil krijgen. Tot nu toe kon je het goede doel alleen steunen door fysiek mee te
helpen. Met deze website kan dat ook online: door zelf een cleanup-event te
starten, je aan te sluiten bij een bestaand event, of te doneren.

OceanCleanse is een schoolproject (TLE2) in opdracht van **iO**. De site draait
op dummy data en gebruikt geen echt geld en geen echte betaalgegevens.

## Inhoud

- [Wat de site doet](#wat-de-site-doet)
- [Stand van zaken](#stand-van-zaken)
- [Snel starten](#snel-starten)
- [Testaccounts](#testaccounts)
- [Dagelijkse commando's](#dagelijkse-commandos)
- [Als er iets mis lijkt](#als-er-iets-mis-lijkt)
- [Hoe de code in elkaar zit](#hoe-de-code-in-elkaar-zit)
- [Een pagina bouwen](#een-pagina-bouwen)
- [Tests en checks](#tests-en-checks)
- [Naar productie](#naar-productie)
- [Samenwerken](#samenwerken)
- [Documentatie](#documentatie)
- [Team](#team)
- [Licentie](#licentie)

## Wat de site doet

De site is in het Engels. Er zijn drie rollen (`users.role`) plus de gast:

| Wie         | Wat je kunt                                                                        |
| ----------- | ---------------------------------------------------------------------------------- |
| Gast        | Events bekijken, zich aanmelden voor een event, impactpagina's lezen               |
| `supporter` | Alles van de gast, plus doneren, zelf events hosten en een eigen event afronden    |
| `support`   | Alles van de supporter, plus events beoordelen en donaties beheren                 |
| `admin`     | Alles van support, plus elk event op elk moment afronden en bepalen wie support is |

**Host is geen rol.** Wie een event aanmaakt, is de host van dat event
(`events.host_id`).

Een event doorloopt deze statussen (`events.status`):

```
review ──▶ published ──▶ (begonnen) ──▶ ended
   │
   └─────▶ rejected
```

1. De host vult het formulier in; het event komt op `review`.
2. Support of een admin keurt het goed (`published`) of af (`rejected`).
3. Een `published` event staat op `/events`; iedereen kan zich aanmelden tot het
   begint of vol zit.
4. Zodra het begonnen is, rondt de host het af ("wrap up"): samenvatting,
   bedankje, resultaten en foto's. Publiceren zet het op `ended`.
5. De impactpagina (`/events/{id}/impact`) laat zien wat het event opleverde. Die is te
   delen via social media, mail, een link of een QR-code, en te downloaden als
   PDF-rapport.

Wie wat mag, staat in [docs/policy.md](docs/policy.md).

## Stand van zaken

**Werkt:** registreren en inloggen, een vergeten wachtwoord resetten, profiel,
events zoeken en filteren, een event hosten, de review door support, aanmelden
voor een event (met of zonder account), een event in je agenda zetten, een event
afronden met foto's en resultaten, de bedankmail, de impactpagina en het
impactrapport als PDF.

**Doneren werkt ook**, met een account: eenmalig of maandelijks, je donaties
bekijken, een bewijs of jaaroverzicht als PDF, en een maandelijkse donatie
wijzigen, pauzeren of stoppen. Support kan dat voor een donateur doen. De
betaling is gesimuleerd: er wordt nooit geld afgeschreven. Hoe het werkt, staat
in [docs/donations.md](docs/donations.md).

**Gebruikers beheren** kan als admin, via **Manage users** in het accountmenu.
Je ziet daar alle accounts met hun rol, en maakt iemand support of haalt dat weer
weg. De rol van een admin verander je alleen in de database, zie
[Naar productie](#naar-productie).

**Nog niet gebouwd:**

- **Doneren als gast of namens een bedrijf.** Doneren kan nu alleen met een
  account, en zonder bedrijfsnaam, KvK-nummer en factuurnummer.
- **Echte betalingen.** Er is geen betaalprovider gekoppeld: een donatie wordt
  gesimuleerd en telt niet mee in de impact-cijfers.
- **Een reden bij het afwijzen.** Support kan een event afwijzen, maar geen reden
  invullen. De host ziet op het dashboard alleen dat het is afgewezen, en krijgt
  ook bij goedkeuring geen apart bericht.
- **Supporters opzoeken die nooit doneerden.** Onder **Manage donations** vindt
  support alleen mensen met een donatie.
- **Een event annuleren of verwijderen.** Een event eindigen kan wel, door het
  af te ronden. Hoe annuleren moet werken, staat in
  [docs/policy.md](docs/policy.md#cancelling-an-event-not-built-yet).
- **Een event wijzigen, en je afmelden.** De regel wie een event mag wijzigen
  staat al in `EventPolicy`, de pagina's bestaan nog niet.
- **Een account verwijderen na een aanmelding.** Dat geeft nu een fout zodra
  iemand een event host, zich voor een event heeft aangemeld of een betaalde
  donatie heeft. Zie [docs/erd.md](docs/erd.md#als-een-user-het-account-verwijdert).
- **Een adminomgeving met cijfers.** De admin gebruikt losse pagina's in het
  accountmenu. Een eigen startpagina en een overzicht van alle impact en donaties
  zijn er nog niet.
- **Events op de homepage.** De drie events onder "Upcoming events" staan vast
  in `home.blade.php`. De echte events staan op `/events`.
- **Over ons, contact, FAQ, privacy, cookies en toegankelijkheid.** De links
  staan in de footer, de pagina's bestaan nog niet. Maak je er een met de
  route-naam uit `config/navigation.php`, dan werkt de link vanzelf.
- **E-mailverificatie.** Staat uit, zie [Accounts en e-mail](#accounts-en-e-mail).

## Snel starten

Nodig: PHP 8.4 met de extensie GD, Composer, Node 24 of hoger en MySQL.
[Laravel Herd](https://herd.laravel.com) heeft dit allemaal.

1. Clone de repository in je Herd-map (`~/Herd` of `C:\Users\<jij>\Herd`):

   ```bash
   git clone https://github.com/Richievdheij/tle-2.git
   cd tle-2
   ```

2. Draai in die map één keer:

   ```bash
   composer run setup
   ```

3. Open de URL die aan het eind getoond wordt (meestal `https://tle-2.test`), of
   klik op de site in de Herd-app.

Klaar. Inloggen kan met `test@example.com` / `password`.

`composer run setup` installeert de PHP- en frontend-dependencies, maakt `.env`
met een application key, laat Herd de map serveren, maakt de MySQL-database
`tle_2` aan, migreert en seedt hem, linkt de storage en bouwt de CSS en
JavaScript. Je kunt het veilig opnieuw draaien.

Alleen de site toevoegen in de Herd-app is niet genoeg: zonder
`composer run setup` zijn er geen `.env`, database en CSS, en krijg je een
foutpagina.

**Waar je de map neerzet.** Herd serveert een map als die gelinkt is, of als hij
_direct_ in een geparkeerde map staat: `~/Herd/tle-2` werkt meteen,
`~/Herd/development/tle-2` pas na een link. Setup linkt de map met
`herd link --secure`. Gebruikt een andere map de sitenaam al, dan linkt setup
niet over die naam heen; kies dan zelf een naam met
`herd link --secure <andere-naam>`.

**Zonder Herd** draai je `composer run dev` en open je `http://localhost:8000`.

**Database bekijken.** In phpMyAdmin op <http://phpmyadmin.test> (user `root`,
geen wachtwoord). Heeft jouw MySQL wel een wachtwoord, zet het dan in
`DB_PASSWORD` in `.env`.

**Windows.** De `composer`- en `php artisan`-commando's werken gewoon, met Herd
voor Windows of een andere PHP 8.4.

**GD.** Geüploade foto's worden met GD verkleind en bijgesneden. Herd heeft die
al aan. Gebruik je een andere PHP, zet dan `extension=gd` aan in je `php.ini`;
zonder GD weigert `composer install`.

## Testaccounts

Setup seedt deze accounts. Allemaal met het wachtwoord `password`.

| Account               | Rol       | Hiermee probeer je                                  |
| --------------------- | --------- | --------------------------------------------------- |
| `test@example.com`    | supporter | Events hosten, aanmelden, een lopend event afronden |
| `support@example.com` | support   | Events beoordelen en donaties beheren               |
| `admin@example.com`   | admin     | Alles van support, elk event afronden, rollen geven |

`sanne@`, `mo@` en `lotte@example.com` zijn andere hosts, zodat de eventpagina
en de review-wachtrij gevuld zijn. Welke events er klaarstaan en een demo van
begin tot eind: [docs/seeding.md](docs/seeding.md).

Opnieuw beginnen met verse testdata: `php artisan migrate:fresh --seed`.

## Dagelijkse commando's

Alles werkt met de gewone Laravel-commando's (`composer`, `php artisan`, `npm`).
`composer list` toont alle composer scripts met een korte uitleg.

| Wat                                 | Commando                                    |
| ----------------------------------- | ------------------------------------------- |
| De site openen (Herd)               | niets te draaien, open `https://tle-2.test` |
| Zien wat er draait en wat ontbreekt | `composer site:status`                      |
| Live reload tijdens SCSS/JS/Blade   | `composer run dev` of `npm run dev`         |
| De tests draaien                    | `composer test`                             |
| Eén test draaien                    | `php artisan test --filter=<naam>`          |
| Na een `git pull` of andere branch  | `composer run refresh`                      |
| Nieuwe migrations draaien           | `php artisan migrate`                       |
| De database opnieuw opbouwen        | `php artisan migrate:fresh --seed`          |
| CSS en JavaScript bouwen            | `npm run build`                             |
| Opmaak herstellen                   | `composer format`                           |
| Alle checks, vóór het pushen        | `composer verify`                           |
| Draaiende processen stoppen         | `composer stop`                             |

**Voor de styling heb je `npm run dev` nooit nodig.** Herd serveert de gebouwde
assets. `composer run dev` is alleen voor live reload: het draait Vite, de queue
listener en de log tail samen (plus `php artisan serve` als Herd de map niet
serveert). Stop het met Ctrl-C; de pagina's vallen dan terug op de gebouwde
assets. Draai per project maar één `composer run dev`.

**Na een pull of andere branch: `composer run refresh`.** Dat installeert nieuwe
dependencies, draait nieuwe migrations en bouwt de assets opnieuw, in ongeveer een
seconde als er niets veranderd is. Er zijn geen git hooks: git doet alleen git.

## Als er iets mis lijkt

| Wat je ziet                                   | Oplossing                                                                             |
| --------------------------------------------- | ------------------------------------------------------------------------------------- |
| De pagina heeft geen styling                  | `composer run refresh`: bouwt opnieuw en ruimt het hot file van een gecrashte Vite op |
| `https://tle-2.test` zegt "Site not found"    | `composer run setup`, of `herd link --secure` in de map                               |
| Een fout over een ontbrekende table of column | `php artisan migrate`                                                                 |
| Mails of links wijzen naar de verkeerde URL   | `composer run setup` zet `APP_URL` op de Herd-URL                                     |
| Foto's laden niet                             | `php artisan storage:link`                                                            |
| Een formulier geeft "419 Page Expired"        | Zet `@csrf` in het formulier; zonder https is dat nodig                               |
| `npm run dev` start niet                      | Check dat `node -v` 24 of hoger is en draai `composer run refresh`                    |

## Hoe de code in elkaar zit

**Stack.** Laravel 13 op PHP 8.4, MySQL, Blade-views met Vite en SCSS. Geen
frontend-framework. Tailwind kan, maar alleen met het voorvoegsel `tw:` (zie
[docs/tailwind.md](docs/tailwind.md)). Tests in Pest, statische analyse met
Larastan (level 9).

| Pad                             | Wat er staat                                                   |
| ------------------------------- | -------------------------------------------------------------- |
| `routes/web.php`                | Alle pagina's: publiek, ingelogd, host, support en admin       |
| `app/Http/Controllers/`         | Publieke pagina's, het dashboard, profiel en donaties          |
| `app/Http/Controllers/Host/`    | Een event afronden: resultaten, foto's en ontvangers           |
| `app/Http/Controllers/Support/` | Events beoordelen                                              |
| `app/Http/Controllers/Admin/`   | Gebruikers en hun rol beheren                                  |
| `app/Policies/`                 | Wie wat mag met een event, maandelijkse donatie of gebruiker   |
| `app/Models/`                   | Event, deelnemers, resultaten, foto's, tags, donaties, users   |
| `app/Support/Events/`           | Impact-cijfers, deelbericht, PDF-rapport, QR-code en agenda    |
| `resources/views/`              | Blade: layouts, partials en anonieme components                |
| `resources/views/reports/`      | De inhoud van de PDF's: het impactrapport en de donaties       |
| `resources/scss/`               | Het design system: tokens, base, layout, components, utilities |
| `resources/css/`                | Gewone CSS, voor wie liever geen SCSS schrijft                 |
| `database/`                     | Migrations, factories en seeders                               |
| `tests/`                        | Pest: Unit-, Feature-, Arch- en Browser-tests                  |
| `scripts/`                      | De checks en de hulpscripts achter de composer scripts         |
| `docs/`                         | Datamodel, policies, donaties, seeding, branching en meer      |

**Datamodel.** Het actuele ERD staat in [docs/erd.md](docs/erd.md) en wordt uit
de migrations gegenereerd. `php artisan erd:generate` tekent het opnieuw na een
migration; `composer test` faalt zolang het niet klopt.

### Accounts en e-mail

| Waar                                      | Wat                                     |
| ----------------------------------------- | --------------------------------------- |
| `routes/auth.php`                         | Alle auth-routes                        |
| `app/Http/Controllers/Auth/`              | Eén controller per flow                 |
| `app/Http/Requests/Auth/LoginRequest.php` | Inloggen, maximaal vijf pogingen        |
| `app/Providers/AppServiceProvider.php`    | De limieten voor wachtwoord resetten    |
| `app/Listeners/SendThankYouEmails.php`    | Wie de bedankmail van een event krijgt  |
| `app/Mail/`, `resources/views/mail/`      | De bedankmail zelf                      |
| `resources/views/auth/`, `profile/`       | De pagina's, op de guest- en app-layout |

De site verstuurt twee mails: de link om een wachtwoord te resetten, en het
bedankje als een host een event voor het eerst publiceert. Beide gaan weg nadat
de pagina is getoond, dus een queue worker is niet nodig.

**Mail lokaal.** `.env.example` zet `MAIL_MAILER=log`: er wordt niets verstuurd,
de mails komen in `laravel.log` in `storage/logs/`. Vind een link met:

```bash
grep -o 'https\?://[^ )"<]*reset-password[^ )"<]*' storage/logs/laravel.log | tail -1
```

**E-mailverificatie aanzetten.** Haal in `app/Models/User.php` de `//` weg vóór
`implements` op de class-regel:

```php
class User extends Authenticatable implements \Illuminate\Contracts\Auth\MustVerifyEmail
```

`composer format` maakt van de class-naam daarna een import. Vanaf dan krijgt een
nieuw account een verificatielink en blijft `/dashboard` dicht tot die gevolgd
is.

## Een pagina bouwen

1. Voeg een route toe in `routes/web.php`, bijvoorbeeld
   `Route::view('/about', 'about')->name('about');`.
2. Maak de view `about.blade.php` in `resources/views/` en zet hem in de layout:

   ```blade
   <x-layouts.app title="About us">
       <h1>About us</h1>
       <x-button href="{{ route('home') }}">Back home</x-button>
   </x-layouts.app>
   ```

   Geef met `:preview` een titel, tekst en afbeelding mee als de pagina een
   eigen omschrijving nodig heeft in Google en in een gedeelde link.
   `events/index.blade.php` is een voorbeeld.

3. Kies components uit `resources/views/components/`. Bovenaan elk bestand
   staat hoe je hem gebruikt en welke props hij heeft.
4. Extra styling? Zet het in `resources/css/app.css` (gewone CSS), of maak
   `resources/scss/components/_<naam>.scss` en `@forward` hem in de
   `_index.scss` van die map. Gebruik de tokens (`var(--spacing-md)`,
   `var(--color-text-primary)`) in plaats van losse waarden: een hexcode in een
   component is precies wat de tokens moeten voorkomen.

Teksten schrijf je in het Engels, direct in de Blade-template. Er is geen
vertaallaag.

## Tests en checks

| Commando          | Wat het doet                                                           |
| ----------------- | ---------------------------------------------------------------------- |
| `composer test`   | Unit-, Feature- en Arch-tests                                          |
| `composer verify` | Opmaak, lint, statische analyse, tests en build: draai vóór het pushen |
| `composer ci`     | Alles wat CI draait                                                    |

CI draait alleen op de release-pull request van `develop` naar `main`. Waarom
elke check bestaat en wat hij bewust niet doet: [docs/toolchain.md](docs/toolchain.md).

## Naar productie

1. Installeer en bouw: `composer install --no-dev --optimize-autoloader`,
   `npm ci` en `npm run build`.
2. Kopieer `.env.production.example` naar `.env` op de server en vul elke lege
   waarde in. De `APP_KEY` maak je met `php artisan key:generate --show`.
3. Vul de `MAIL_*`-waarden in met je eigen mailaccount. Het team gebruikt Gmail:
   host `smtp.gmail.com`, poort `587`, en het adres als `MAIL_USERNAME` en
   `MAIL_FROM_ADDRESS`. Het app-wachtwoord van het teamaccount vraag je aan
   Richie. Gaat er iets mis met een mail, dan staat dat in `storage/logs/`.
4. Draai `php artisan migrate --force` en `php artisan storage:link`.
5. Zet de tags klaar waar de events op filteren:
   `php artisan db:seed --class=TagSeeder --force`.
6. Maak de eerste admin: registreer een account op de site en geef het de rol.

   ```bash
   php artisan tinker --execute 'App\Models\User::where("email", "jij@example.com")->update(["role" => "admin"]);'
   ```

   Daarna maakt deze admin anderen support via **Manage users**. Nog een admin
   toevoegen kan alleen met het commando hierboven.

7. Zet de scheduler aan, anders lopen de maandelijkse donaties niet door. Voeg
   deze regel toe met `crontab -e`:

   ```bash
   * * * * * cd /pad/naar/tle-2 && php artisan schedule:run >> /dev/null 2>&1
   ```

**Een nieuwe versie plaatsen:** haal de code op, herhaal stap 1 en draai
`php artisan migrate --force`. Draai na een wijziging in `.env` altijd
`php artisan config:clear`.

**Seed productie niet met `DatabaseSeeder`.** Die maakt de testaccounts aan,
allemaal met het wachtwoord `password`, ook een admin. Zie
[SECURITY.md](SECURITY.md).

## Samenwerken

**Niemand commit op `main`.** `main` is altijd deploybaar, op `develop` komt het
werk samen, en een feature branch maak je vanaf `develop` en merge je daar weer
in. De korte versie staat in [CONTRIBUTING.md](CONTRIBUTING.md), het volledige
branchmodel in [docs/branching.md](docs/branching.md). Hoe we het werk plannen
(projectbord, issues, pull requests) staat in de
[wiki](https://github.com/Richievdheij/tle-2/wiki).

## Documentatie

| Document                                           | Waarover                                                |
| -------------------------------------------------- | ------------------------------------------------------- |
| [CONTRIBUTING.md](CONTRIBUTING.md)                 | Branches, commits, pull requests en reviews in het kort |
| [SECURITY.md](SECURITY.md)                         | Een beveiligingsprobleem melden, en wat al geregeld is  |
| [docs/erd.md](docs/erd.md)                         | Het datamodel als Mermaid-diagram                       |
| [docs/policy.md](docs/policy.md)                   | Wie wat mag met events, donaties en gebruikers          |
| [docs/donations.md](docs/donations.md)             | Hoe doneren, de PDF's en maandelijkse donaties werken   |
| [docs/seeding.md](docs/seeding.md)                 | Testaccounts, testdata en een demo van begin tot eind   |
| [docs/branching.md](docs/branching.md)             | `main`, `develop`, feature branches en hotfixes         |
| [docs/tailwind.md](docs/tailwind.md)               | Tailwind gebruiken naast het eigen design system        |
| [docs/toolchain.md](docs/toolchain.md)             | De checks en de keuzes erachter (Engels)                |
| [AGENTS.md](AGENTS.md)                             | De handleiding voor coding agents                       |
| [Wiki](https://github.com/Richievdheij/tle-2/wiki) | Werkwijze, projectbord, Definition of Done              |

## Team

Gebouwd door Richie, Tobias, Casper van Gameren, Max Lindner en Lieve, voor iO.

## Licentie

**Van het team, gedeeld met iO.** Het team mag er alles mee doen, ook na het
project. iO mag de code inzien, draaien, aanpassen en doorontwikkelen. Docenten
mogen het bekijken en beoordelen. Voor iedereen anders is het geen open source.
Zie [LICENSE](LICENSE).

Het Laravel-skelet waarop dit gebouwd is, blijft MIT (© Taylor Otwell); welke
bestanden dat zijn, staat in de LICENSE.
