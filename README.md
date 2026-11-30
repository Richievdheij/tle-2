# TLE2

Een website voor een (fictief) non-profit dat zee, stranden en oceanen schoon
wil krijgen. Op dit moment kun je het goede doel alleen steunen door fysiek mee
te helpen. Met deze website kan dat ook online: door te doneren, of door zelf
een cleanup-event te starten of aan te sluiten bij een bestaand event.

Het is een schoolproject (TLE2) in opdracht van **IO**.
De site draait op dummy data en gebruikt geen echt geld en geen echte betaalgegevens.

## Snel starten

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
Geen Herd? Draai `composer run dev` en open `http://localhost:8000`.

`composer run setup` installeert de PHP- en frontend-dependencies, maakt `.env`
met een application key, laat Herd de map serveren, maakt de MySQL-database
`tle_2` aan, migreert en seedt hem, bouwt de CSS en JavaScript en zet de git
hooks aan. Je kunt het veilig opnieuw draaien.

Alleen de site toevoegen in de Herd-app is niet genoeg: zonder
`composer run setup` zijn er geen `.env`, database en CSS, en krijg je een
foutpagina.

## Benodigdheden

De database bekijk je in phpMyAdmin op <http://phpmyadmin.test> (user `root`,
geen wachtwoord). Heeft jouw MySQL wel een wachtwoord, zet het dan in
`DB_PASSWORD` in `.env`.

**Windows.** De `composer`- en `php artisan`-commando's werken gewoon, met Herd
voor Windows of een andere PHP 8.4.

## Dagelijkse commando's

Alles werkt met de gewone Laravel-commando's (`composer`, `php artisan`, `npm`).
`composer list` toont alle composer scripts met een korte uitleg.

| Wat                                 | Commando                                        |
| ----------------------------------- | ----------------------------------------------- |
| De site openen (Herd)               | niets te draaien, open `https://tle-2.test`     |
| Zien wat er draait en wat ontbreekt | `composer site:status`                          |
| Live reload tijdens SCSS/JS/Blade   | `composer run dev`                              |
| De tests draaien                    | `composer test`                                 |
| Eén test draaien                    | `php artisan test --filter=<naam>`              |
| Na een `git pull` of andere branch  | automatisch; met de hand `composer run refresh` |
| Nieuwe migrations draaien           | `php artisan migrate`                           |
| De database opnieuw opbouwen        | `php artisan migrate:fresh --seed`              |
| CSS en JavaScript bouwen            | `npm run build`                                 |
| Opmaak herstellen                   | `composer format`                               |
| Alle checks van CI, vóór het pushen | `composer verify`                               |
| Draaiende processen stoppen         | `composer stop`                                 |

**Voor de styling heb je `npm run dev` nooit nodig.** Herd serveert de gebouwde
assets. `composer run dev` is alleen voor live reload: het draait Vite, de queue
listener en de log tail samen (plus `php artisan serve` als Herd de map niet
serveert). Stop het met Ctrl-C; de pagina's vallen dan terug op de gebouwde
assets. Draai per project maar één `composer run dev`.

**Na een pull hoef je niets te onthouden.** De git hooks `post-merge`,
`post-checkout` en `post-rewrite` draaien `composer run refresh`: nieuwe
dependencies, nieuwe migrations en opnieuw gebouwde assets, in ongeveer een
seconde als er niets veranderd is.

## Als er iets mis lijkt

| Wat je ziet                                   | Oplossing                                                                             |
| --------------------------------------------- | ------------------------------------------------------------------------------------- |
| De pagina heeft geen styling                  | `composer run refresh`: bouwt opnieuw en ruimt het hot file van een gecrashte Vite op |
| `https://tle-2.test` zegt "Site not found"    | `composer run setup`, of `herd link --secure` in de map                               |
| Een fout over een ontbrekende table of column | `php artisan migrate`                                                                 |
| Mails of links wijzen naar de verkeerde URL   | `composer run setup` zet `APP_URL` op de Herd-URL                                     |

## De site openen

**Met Laravel Herd** (macOS of Windows) clone je de repository ergens onder de
Herd-map, op elke diepte. Herd serveert een map als die gelinkt is, of als hij
_direct_ in een geparkeerde map staat: `~/Herd/tle-2` werkt meteen,
`~/Herd/development/tle-2` pas na een link. `composer run setup` linkt de map met `herd link --secure`, dus de site staat er meteen
en blijft draaien.

Gebruikt een andere map de sitenaam al, dan linkt setup niet over die naam heen.
Het zegt welke map het is, en je kiest zelf een andere naam met
`herd link --secure <andere-naam>`.

**Zonder Herd** draai je `composer run dev` en open je
`http://localhost:8000`.

## Inloggen en accounts

Setup seedt één lokaal account; `php artisan migrate:fresh --seed` maakt het
opnieuw aan:

```
email:    test@example.com
password: password
```

| Waar                                      | Wat                                     |
| ----------------------------------------- | --------------------------------------- |
| `routes/auth.php`                         | Alle auth-routes                        |
| `app/Http/Controllers/Auth/`              | Eén controller per flow                 |
| `app/Http/Requests/Auth/LoginRequest.php` | Inloggen, maximaal vijf pogingen        |
| `resources/views/auth/`, `profile/`       | De pagina's, op de guest- en app-layout |

### E-mailverificatie aanzetten

Staat standaard uit. Haal in `app/Models/User.php` de `//` weg vóór
`implements` op de class-regel:

```php
class User extends Authenticatable implements \Illuminate\Contracts\Auth\MustVerifyEmail
```

`composer format` maakt van de class-naam daarna een import. Vanaf dan krijgt een
nieuw account een verificatielink, blijft `/dashboard` dicht tot die gevolgd is,
en kan de link opnieuw verstuurd worden vanaf de profielpagina.

### Waar de mails lokaal heen gaan

`.env.example` zet `MAIL_MAILER=log`: er wordt niets verstuurd, de mails komen in
`laravel.log` in `storage/logs/`. Vind de link met:

```bash
grep -o 'https\?://[^ )"<]*reset-password[^ )"<]*' storage/logs/laravel.log | tail -1
grep -o 'https\?://[^ )"<]*verify-email[^ )"<]*' storage/logs/laravel.log | tail -1
```

## Samenwerken

**Niemand commit op `main`.** `main` is altijd deploybaar, op `develop` komt het
werk samen, en een feature branch maak je vanaf `develop` en merge je daar weer
in.

```bash
git switch develop && git pull
git switch -c feature/12 # 12 is het nummer van je issue
# ... werk ...
composer verify          # ongeveer zeven seconden; de pre-push hook draait het ook
git push -u origin feature/12
```

Het volledige model, met hotfixes en hoe twee mensen één branch delen, staat in
[docs/branching.md](docs/branching.md). Hoe we het werk plannen (projectbord,
issues, pull requests) staat in de [wiki](https://github.com/Richievdheij/tle-2/wiki).

## Projectstructuur

| Pad                | Wat er staat                                                   |
| ------------------ | -------------------------------------------------------------- |
| `app/`             | Models, controllers, form requests, policies, resources        |
| `resources/views/` | Blade: layouts, partials en anonieme components                |
| `resources/scss/`  | Het design system: tokens, base, layout, components, utilities |
| `resources/css/`   | Gewone CSS, voor wie liever geen SCSS schrijft                 |
| `database/`        | Migrations, factories en seeders                               |
| `tests/`           | Pest: Unit-, Feature- en Arch-tests                            |
| `scripts/`         | De checks en de hulpscripts                                    |
| `docs/`            | Branchmodel, datamodel (ERD) en de keuzes achter de toolchain  |

## Pagina's

Elke pagina staat al klaar: een route, een controller-methode en een lege view
met de paginatitel. Je bouwt je story dus meteen in de view uit de tabel. De
pagina's voor supportmedewerkers en beheerders zitten nu alleen achter de login;
de rollen komen in [US-08a](https://github.com/Richievdheij/tle-2/issues/37) en
[US-32](https://github.com/Richievdheij/tle-2/issues/36).

**Publiek** (zonder account)

| Pagina                     | URL                                     | Route                               | View                                   | Story                                                                                                              |
| -------------------------- | --------------------------------------- | ----------------------------------- | -------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| Home                       | `/`                                     | `home`                              | `home/index.blade.php`                 | [US-01](https://github.com/Richievdheij/tle-2/issues/5)                                                            |
| About us                   | `/about`                                | `about`                             | `about/index.blade.php`                | [US-27](https://github.com/Richievdheij/tle-2/issues/31)                                                           |
| Frequently asked questions | `/faq`                                  | `faq`                               | `faq/index.blade.php`                  | [US-28](https://github.com/Richievdheij/tle-2/issues/32)                                                           |
| Privacy                    | `/privacy`                              | `privacy`                           | `privacy/index.blade.php`              | [US-29](https://github.com/Richievdheij/tle-2/issues/33)                                                           |
| Contact                    | `/contact`                              | `contact`                           | `contact/create.blade.php`             | [US-22](https://github.com/Richievdheij/tle-2/issues/26)                                                           |
| Events                     | `/events`                               | `events.index`                      | `events/index.blade.php`               | [US-02](https://github.com/Richievdheij/tle-2/issues/6)                                                            |
| Event                      | `/events/{event}`                       | `events.show`                       | `events/show.blade.php`                | [US-03](https://github.com/Richievdheij/tle-2/issues/7), [US-04](https://github.com/Richievdheij/tle-2/issues/8)   |
| Sign up                    | `/events/{event}/register`              | `events.registrations.create`       | `registrations/create.blade.php`       | [US-05](https://github.com/Richievdheij/tle-2/issues/9)                                                            |
| Sign-up confirmed          | `/events/{event}/register/confirmation` | `events.registrations.confirmation` | `registrations/confirmation.blade.php` | [US-05](https://github.com/Richievdheij/tle-2/issues/9)                                                            |
| Leave event                | `/events/{event}/leave`                 | `events.registrations.leave`        | `registrations/leave.blade.php`        | [US-06](https://github.com/Richievdheij/tle-2/issues/10)                                                           |
| Impact                     | `/events/{event}/impact`                | `events.impact`                     | `impact/show.blade.php`                | [US-13](https://github.com/Richievdheij/tle-2/issues/17)                                                           |
| Donate                     | `/donate`                               | `donate`                            | `donations/create.blade.php`           | [US-17](https://github.com/Richievdheij/tle-2/issues/21)                                                           |
| Donation confirmed         | `/donate/confirmation`                  | `donations.confirmation`            | `donations/confirmation.blade.php`     | [US-17](https://github.com/Richievdheij/tle-2/issues/21), [US-18](https://github.com/Richievdheij/tle-2/issues/22) |

**Supporter** (ingelogd)

| Pagina           | URL                  | Route                    | View                               | Story                                                                                                              |
| ---------------- | -------------------- | ------------------------ | ---------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| My donations     | `/donations`         | `donations.index`        | `donations/index.blade.php`        | [US-18](https://github.com/Richievdheij/tle-2/issues/22)                                                           |
| Monthly donation | `/donations/monthly` | `donations.monthly.edit` | `monthly-donations/edit.blade.php` | [US-19](https://github.com/Richievdheij/tle-2/issues/23)                                                           |
| Profile          | `/profile`           | `profile.edit`           | `profile/edit.blade.php`           | [US-20](https://github.com/Richievdheij/tle-2/issues/24)                                                           |
| Dashboard        | `/dashboard`         | `dashboard`              | `dashboard/index.blade.php`        | [US-24](https://github.com/Richievdheij/tle-2/issues/28), [US-25](https://github.com/Richievdheij/tle-2/issues/29) |

**Host** (ingelogd)

| Pagina               | URL                            | Route                 | View                      | Story                                                                                                                                                                        |
| -------------------- | ------------------------------ | --------------------- | ------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Host an event        | `/events/create`               | `events.create`       | `events/create.blade.php` | [US-07](https://github.com/Richievdheij/tle-2/issues/11)                                                                                                                     |
| Edit event           | `/events/{event}/edit`         | `events.edit`         | `events/edit.blade.php`   | [US-10](https://github.com/Richievdheij/tle-2/issues/14)                                                                                                                     |
| Manage event         | `/events/{event}/host`         | `events.host.show`    | `host/show.blade.php`     | [US-09](https://github.com/Richievdheij/tle-2/issues/13), [US-15](https://github.com/Richievdheij/tle-2/issues/19), [US-16](https://github.com/Richievdheij/tle-2/issues/20) |
| End event            | `/events/{event}/host/end`     | `events.host.end`     | `host/end.blade.php`      | [US-11](https://github.com/Richievdheij/tle-2/issues/15)                                                                                                                     |
| Message participants | `/events/{event}/host/message` | `events.host.message` | `host/message.blade.php`  | [US-12](https://github.com/Richievdheij/tle-2/issues/16)                                                                                                                     |

**Supportmedewerker** (ingelogd, rol volgt in US-08a)

| Pagina        | URL                          | Route                      | View                                 | Story                                                    |
| ------------- | ---------------------------- | -------------------------- | ------------------------------------ | -------------------------------------------------------- |
| Event reviews | `/support/reviews`           | `support.reviews.index`    | `support/reviews/index.blade.php`    | [US-08](https://github.com/Richievdheij/tle-2/issues/12) |
| Review event  | `/support/reviews/{event}`   | `support.reviews.show`     | `support/reviews/show.blade.php`     | [US-08](https://github.com/Richievdheij/tle-2/issues/12) |
| Supporters    | `/support/supporters`        | `support.supporters.index` | `support/supporters/index.blade.php` | [US-21](https://github.com/Richievdheij/tle-2/issues/25) |
| Supporter     | `/support/supporters/{user}` | `support.supporters.show`  | `support/supporters/show.blade.php`  | [US-21](https://github.com/Richievdheij/tle-2/issues/25) |
| Questions     | `/support/questions`         | `support.questions.index`  | `support/questions/index.blade.php`  | [US-31](https://github.com/Richievdheij/tle-2/issues/35) |

**Beheerder** (ingelogd, rol volgt in US-32)

| Pagina     | URL                 | Route                    | View                               | Story                                                    |
| ---------- | ------------------- | ------------------------ | ---------------------------------- | -------------------------------------------------------- |
| Admin      | `/admin`            | `admin.index`            | `admin/index.blade.php`            | [US-32](https://github.com/Richievdheij/tle-2/issues/36) |
| Statistics | `/admin/statistics` | `admin.statistics.index` | `admin/statistics/index.blade.php` | [US-23](https://github.com/Richievdheij/tle-2/issues/27) |
| Roles      | `/admin/roles`      | `admin.roles.index`      | `admin/roles/index.blade.php`      | [US-26](https://github.com/Richievdheij/tle-2/issues/30) |

## Een pagina bouwen

1. Open de view uit de tabel hierboven. Hij staat al in de layout:

   ```blade
   <x-layouts.app title="About us">
       <x-slot:header>
           <h1>About us</h1>
       </x-slot:header>

       <x-button href="{{ route('home') }}">Back home</x-button>
   </x-layouts.app>
   ```

2. Kies components uit `resources/views/components/`. Bovenaan elk bestand
   staat hoe je hem gebruikt en welke props hij heeft.
3. Extra styling? Zet het in `resources/css/app.css` (gewone CSS), of maak
   `resources/scss/components/_<naam>.scss` en `@forward` hem in de
   `_index.scss` van die map. Gebruik de tokens (`var(--spacing-md)`,
   `var(--color-text-primary)`) in plaats van losse waarden.
4. Een nieuwe pagina? Voeg een route met een controller-methode toe in
   `routes/web.php`, zet de view in een eigen map onder `resources/views/`, en
   zet de pagina in de tabel hierboven en in een van de twee lijsten in
   `tests/Feature/PageTest.php`. Die test faalt tot de pagina erin staat.

## Styling

**SCSS of CSS, allebei goed.** In de browser komt gewone CSS aan. Schrijf SCSS
in `resources/scss/`, of gewone CSS in `resources/css/app.css`: dezelfde tokens
en classes, native CSS nesting, en de `app`-laag die altijd boven het design
system wint. Voeg eerst een token toe voordat je een losse waarde gebruikt; een
hexcode in een component is precies wat de tokens moeten voorkomen.

## Documentatie

- [Wiki](https://github.com/Richievdheij/tle-2/wiki): hoe we het werk plannen en
  bijhouden: het projectbord, statussen, issues en pull requests.
- [docs/branching.md](docs/branching.md): `main`, `develop` en feature branches.
- [docs/erd.md](docs/erd.md): het datamodel als Mermaid-diagram. `php artisan erd:generate`
  tekent het opnieuw na een migration.
- [docs/toolchain.md](docs/toolchain.md): de checks en de keuzes erachter
  (Engels).
- [AGENTS.md](AGENTS.md): de handleiding voor coding agents.

## Licentie

**Van het hele team.** Iedereen met toegang tot deze repository mag er alles mee
doen: gebruiken, aanpassen, deployen en laten zien in een portfolio, ook na het
project. Docenten mogen het bekijken en beoordelen. Voor iedereen anders is het
geen open source: zij mogen het niet kopiëren, gebruiken of verspreiden. Zie
[LICENSE](LICENSE).

Het Laravel-skelet waarop dit gebouwd is, blijft MIT (© Taylor Otwell); welke
bestanden dat zijn, staat in de LICENSE.
