# OceanCleanse

A website for a (fictional) non-profit that wants to clean up seas, beaches and
oceans. Until now, the only way to support the cause was to donate through the
website. With this new and improved website, you can also help without contributing
money by organising your own cleanup event or joining an existing one.

OceanCleanse is a school project (TLE2), commissioned by an external client. The
site runs on dummy data and uses no real money and no real payment details.

## Contents

- [What the site does](#what-the-site-does)
- [Current status](#current-status)
- [Installation](#installation)
- [Test accounts](#test-accounts)
- [Everyday commands](#everyday-commands)
- [Troubleshooting](#troubleshooting)
- [How the code is organised](#how-the-code-is-organised)
- [Building a page](#building-a-page)
- [Tests and checks](#tests-and-checks)
- [Deployment](#deployment)
- [Edge cases](#edge-cases)
- [Working together](#working-together)
- [Documentation](#documentation)
- [Team](#team)
- [Licence](#licence)

## What the site does

There are three roles (`users.role`), plus the guest:

| Who         | What you can do                                                                      |
| ----------- | ------------------------------------------------------------------------------------ |
| Guest       | View events, sign up for an event, read impact pages                                 |
| `supporter` | Everything a guest can, plus donate, host events and wrap up your own event          |
| `support`   | Everything a supporter can, plus review events and manage donations                  |
| `admin`     | Everything support can, plus wrap up any event at any time and decide who is support |

**Host is not a role.** Whoever creates an event is the host of that event
(`events.host_id`).

An event goes through these statuses (`events.status`):

```
review ──▶ published ──▶ (started) ──▶ ended
   │
   └─────▶ rejected
```

1. The host fills in the form; the event gets the status `review`.
2. Support or an admin approves it (`published`) or rejects it (`rejected`).
3. A `published` event is listed on `/events`; anyone can sign up until it starts
   or is full.
4. Once it has started, the host wraps it up: a summary, a thank-you, results and
   photos. Publishing sets it to `ended`.
5. The impact page (`/events/{id}/impact`) shows what the event achieved. You can
   share it through social media, email, a link or a QR code, and download it as a
   PDF report.

Who may do what is described in [docs/policy.md](docs/policy.md).

## Current status

**Works:** registering and logging in, resetting a forgotten password, the
profile, searching and filtering events, hosting an event, the review by support,
signing up for an event (with or without an account), adding an event to your
calendar, wrapping up an event with photos and results, the thank-you email, the
impact page and the impact report as a PDF.

**Donating works too**, with an account: once or monthly, viewing your donations,
a receipt or annual statement as a PDF, and changing, pausing or cancelling a
monthly donation. Support can do that on behalf of a donor. The payment is
simulated: no money is ever charged. How it works is described in
[docs/donations.md](docs/donations.md).

**Managing users** is for admins, through **Manage users** in the account menu. It
lists every account with its role, and lets you make someone support or take that
away again. The role of an admin can only be changed in the database, see
[Deployment](#deployment).

**Not built yet:**

- **Donating as a guest or for a company.** Donating needs an account, and there
  is no company name, KvK number (Dutch Chamber of Commerce) or invoice number.
- **Real payments.** No payment provider is connected: a donation is simulated and
  does not count in the impact figures.
- **A reason for a rejection.** Support can reject an event, but cannot give a
  reason. The host only sees on the dashboard that it was rejected, and gets no
  separate message for an approval either.
- **Finding supporters who never donated.** **Manage donations** only lists people
  with a donation.
- **Cancelling or deleting an event.** Ending an event is possible, by wrapping it
  up. How cancelling should work is described in
  [docs/policy.md](docs/policy.md#cancelling-an-event-not-built-yet).
- **Editing an event, and withdrawing a sign-up.** The rule for who may edit an
  event is already in `EventPolicy`, the pages do not exist yet.
- **Deleting an account that is linked to an event.** This gives an error as soon
  as someone hosts an event, signed up for an event or has a paid donation. See
  [docs/erd.md](docs/erd.md#when-a-user-deletes-their-account).
- **An admin area with figures.** The admin uses separate pages in the account
  menu. There is no admin home page and no overview of all impact and donations.
- **Live events on the homepage.** The three events under "Upcoming events" are
  fixed in `home.blade.php`. The real events are on `/events`.
- **About us, contact, FAQ, privacy, cookies and accessibility.** The links are in
  the footer, the pages do not exist yet. Create one with the route name from
  `config/navigation.php` and its link starts working.
- **Email verification.** Turned off, see [Accounts and email](#accounts-and-email).

## Installation

You need PHP 8.4 with the GD extension, Composer, Node 24 or higher and MySQL.
[Laravel Herd](https://herd.laravel.com) covers the PHP side and can run the rest.

1. Clone the repository into your Herd folder (`~/Herd` or `C:\Users\<you>\Herd`):

   ```bash
   git clone https://github.com/Richievdheij/tle-2.git
   cd tle-2
   ```

2. Run this once in that folder:

   ```bash
   composer run setup
   ```

3. Open the URL shown at the end (usually `https://tle-2.test`), or click the site
   in the Herd app.

That is all. Log in with `test@example.com` / `password`.

`composer run setup` installs the PHP and frontend dependencies, creates `.env`
with an application key, lets Herd serve the folder, creates the MySQL database
`tle_2`, migrates and seeds it, links the storage and builds the CSS and
JavaScript. It is safe to run again.

Adding the site in the Herd app is not enough: without `composer run setup` there
is no `.env`, database or CSS, and you get an error page.

**Where to put the folder.** Herd serves a folder when it is linked, or when it
sits _directly_ in a parked folder: `~/Herd/tle-2` works right away,
`~/Herd/development/tle-2` only after linking. Setup links the folder with
`herd link --secure`. If another folder already uses the site name, setup does not
overwrite that link; choose a name yourself with `herd link --secure <other-name>`.

**Without Herd**, run `composer run dev` and open `http://localhost:8000`.

**Viewing the database.** Use phpMyAdmin at <http://phpmyadmin.test> (user `root`,
no password). If your MySQL does have a password, put it in `DB_PASSWORD` in
`.env`.

**Windows.** The `composer` and `php artisan` commands work as they are, with Herd
for Windows or any other PHP 8.4.

**GD.** Uploaded photos are resized and cropped with GD. Herd has it enabled. With
another PHP, enable `extension=gd` in your `php.ini`; without GD `composer install`
refuses to run.

## Test accounts

Setup seeds these accounts. They all have the password `password`.

| Account               | Role      | What you can try                                      |
| --------------------- | --------- | ----------------------------------------------------- |
| `test@example.com`    | supporter | Host events, sign up, wrap up a running event, donate |
| `support@example.com` | support   | Review events and manage donations                    |
| `admin@example.com`   | admin     | Everything support can, wrap up any event, give roles |

`sanne@`, `mo@` and `lotte@example.com` are other hosts, so that the events page
and the review queue have content. Which events are ready for you, and a demo from
start to end: [docs/seeding.md](docs/seeding.md).

Start over with fresh test data: `php artisan migrate:fresh --seed`.

## Everyday commands

Everything works with the normal Laravel commands (`composer`, `php artisan`,
`npm`). `composer list` shows every composer script with a short description.

| What                                    | Command                                   |
| --------------------------------------- | ----------------------------------------- |
| Open the site (Herd)                    | nothing to run, open `https://tle-2.test` |
| See what is running and what is missing | `composer site:status`                    |
| Live reload while editing SCSS/JS/Blade | `composer run dev` or `npm run dev`       |
| Run the tests                           | `composer test`                           |
| Run one test                            | `php artisan test --filter=<name>`        |
| After a `git pull` or branch switch     | `composer run refresh`                    |
| Run new migrations                      | `php artisan migrate`                     |
| Rebuild the database                    | `php artisan migrate:fresh --seed`        |
| Build the CSS and JavaScript            | `npm run build`                           |
| Fix the formatting                      | `composer format`                         |
| All checks, before you push             | `composer verify`                         |
| Stop running processes                  | `composer stop`                           |

**You never need `npm run dev` to see the styling.** Herd serves the built assets.
`composer run dev` is only for live reload: it runs Vite, the queue listener and
the log tail together (plus `php artisan serve` when Herd does not serve the
folder). Stop it with Ctrl-C; the pages then fall back to the built assets. Run
only one `composer run dev` per project.

**After a pull or branch switch: `composer run refresh`.** It installs new
dependencies, runs new migrations and rebuilds the assets, in about a second when
nothing changed. There are no git hooks: git only does git.

## Troubleshooting

| What you see                               | Solution                                                                    |
| ------------------------------------------ | --------------------------------------------------------------------------- |
| The page has no styling                    | `composer run refresh`: rebuilds and removes the hot file of a crashed Vite |
| `https://tle-2.test` says "Site not found" | `composer run setup`, or `herd link --secure` in the folder                 |
| An error about a missing table or column   | `php artisan migrate`                                                       |
| Emails or links point to the wrong URL     | `composer run setup` sets `APP_URL` to the Herd URL                         |
| Photos do not load                         | `php artisan storage:link`                                                  |
| Every form says "open for too long"        | Put `@csrf` in the form; without https it is required                       |
| `npm run dev` does not start               | Check that `node -v` is 24 or higher and run `composer run refresh`         |

## How the code is organised

**Stack.** Laravel 13 on PHP 8.4, MySQL, Blade views with Vite and SCSS. No
frontend framework. Tailwind is available, but only with the prefix `tw:` (see
[docs/tailwind.md](docs/tailwind.md)). Tests in Pest, static analysis with Larastan
(level 9).

| Path                            | What is in it                                                  |
| ------------------------------- | -------------------------------------------------------------- |
| `routes/web.php`                | Every page: public, logged in, host, support and admin         |
| `app/Http/Controllers/`         | Public pages, the dashboard, profile and donations             |
| `app/Http/Controllers/Host/`    | Wrapping up an event: results, photos and recipients           |
| `app/Http/Controllers/Support/` | Reviewing events                                               |
| `app/Http/Controllers/Admin/`   | Managing users and their role                                  |
| `app/Policies/`                 | Who may do what with an event, monthly donation or user        |
| `app/Models/`                   | Event, participants, results, photos, tags, donations, users   |
| `app/Support/Events/`           | Impact figures, share message, PDF report, QR code, calendar   |
| `resources/views/`              | Blade: layouts, partials and anonymous components              |
| `resources/views/reports/`      | The content of the PDFs: the impact report and the donations   |
| `resources/scss/`               | The design system: tokens, base, layout, components, utilities |
| `resources/css/`                | Plain CSS, for anyone who prefers not to write SCSS            |
| `database/`                     | Migrations, factories and seeders                              |
| `tests/`                        | Pest: Unit, Feature, Arch and Browser tests                    |
| `scripts/`                      | The checks and helper scripts behind the composer scripts      |
| `docs/`                         | Data model, policies, donations, seeding, branching and more   |

**Data model.** The current ERD is in [docs/erd.md](docs/erd.md) and is generated
from the migrations. `php artisan erd:generate` redraws it after a migration;
`composer test` fails while it is out of date.

### Accounts and email

| Where                                     | What                                     |
| ----------------------------------------- | ---------------------------------------- |
| `routes/auth.php`                         | All auth routes                          |
| `app/Http/Controllers/Auth/`              | One controller per flow                  |
| `app/Http/Requests/Auth/LoginRequest.php` | Logging in, five attempts at most        |
| `app/Providers/AppServiceProvider.php`    | The limits for resetting a password      |
| `app/Listeners/SendThankYouEmails.php`    | Who gets the thank-you email of an event |
| `app/Mail/`, `resources/views/mail/`      | The thank-you email itself               |
| `resources/views/auth/`, `profile/`       | The pages, on the guest and app layout   |

The site sends two emails: the link to reset a password, and the thank-you when a
host publishes an event for the first time. Both are sent after the page is shown,
so no queue worker is needed.

**Email locally.** `.env.example` sets `MAIL_MAILER=log`: nothing is sent, the
emails end up in `laravel.log` in `storage/logs/`. Find a link with:

```bash
grep -o 'https\?://[^ )"<]*reset-password[^ )"<]*' storage/logs/laravel.log | tail -1
```

**Turning on email verification.** In `app/Models/User.php`, remove the `//` in
front of `implements` on the class line:

```php
class User extends Authenticatable implements \Illuminate\Contracts\Auth\MustVerifyEmail
```

`composer format` then turns the class name into an import. From that moment a new
account gets a verification link, and `/dashboard` stays closed until it is
followed.

## Building a page

1. Add a route in `routes/web.php`, for example
   `Route::view('/about', 'about')->name('about');`.
2. Create the view `about.blade.php` in `resources/views/` and put it in the
   layout:

   ```blade
   <x-layouts.app title="About us">
       <h1>About us</h1>
       <x-button href="{{ route('home') }}">Back home</x-button>
   </x-layouts.app>
   ```

   Use `:preview` to pass a title, text and image when the page needs its own
   description in Google and in a shared link. `events/index.blade.php` is an
   example.

3. Pick components from `resources/views/components/`. The top of each file shows
   how to use it and which props it has.
4. Need extra styling? Put it in `resources/css/app.css` (plain CSS), or create
   `resources/scss/components/_<name>.scss` and `@forward` it in the `_index.scss`
   of that folder. Use the tokens (`var(--spacing-md)`,
   `var(--color-text-primary)`) instead of loose values: a hex code in a component
   is exactly what the tokens are there to prevent.

Text is written in English, directly in the Blade template. There is no
translation layer.

## Tests and checks

| Command           | What it does                                                              |
| ----------------- | ------------------------------------------------------------------------- |
| `composer test`   | Unit, Feature and Arch tests                                              |
| `composer verify` | Formatting, lint, static analysis, tests and build: run it before pushing |
| `composer ci`     | Everything CI runs                                                        |

CI only runs on the release pull request from `develop` into `main`. Why each check
exists and what it deliberately leaves out: [docs/toolchain.md](docs/toolchain.md).

## Deployment

The server needs PHP 8.4 or higher with the GD extension, Composer, Node 24 or
higher, MySQL 8.4 and a web server. Point the web server at the `public/` folder,
never at the project root, and make sure PHP can write to `storage/` and
`bootstrap/cache/`.

### First deployment

1. Get the code from `main`, then install and build:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

2. Copy `.env.production.example` to `.env` on the server and fill in every empty
   value. Create the `APP_KEY` with `php artisan key:generate --show`, and write
   `APP_URL` in full, including `https://`.
3. Fill in the `MAIL_*` values with your own mail account. The team uses Gmail:
   host `smtp.gmail.com`, port `587`, and the address as both `MAIL_USERNAME` and
   `MAIL_FROM_ADDRESS`. Ask Richie for the app password of the team account. If an
   email fails, the reason is in `storage/logs/`.
4. Create the tables and the link to the uploaded photos:

   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

5. Add the tags that events are filtered by:

   ```bash
   php artisan db:seed --class=TagSeeder --force
   ```

6. Create the first admin: register an account on the site and give it the role.

   ```bash
   php artisan tinker --execute 'App\Models\User::where("email", "you@example.com")->update(["role" => "admin"]);'
   ```

   From then on this admin makes others support through **Manage users**. Adding
   another admin is only possible with the command above.

7. Turn on the scheduler, otherwise monthly donations do not continue. Add this
   line with `crontab -e`:

   ```bash
   * * * * * cd /path/to/tle-2 && php artisan schedule:run >> /dev/null 2>&1
   ```

### Deploying a new version

Get the new code, repeat step 1 and run `php artisan migrate --force`. After any
change in `.env`, run `php artisan config:clear`.

### Watch out for

- **Never seed production with `DatabaseSeeder`.** It creates the test accounts,
  including an admin, all with the password `password`. See
  [SECURITY.md](SECURITY.md).
- **Upload limits.** The browser makes photos smaller than 1 MB before sending
  them, so the default limits of most servers are enough. Without JavaScript a
  photo is sent as it is, and the limits of the web server and of PHP
  (`upload_max_filesize`, `post_max_size`) apply.
- **Without https** the session cookie is not marked as secure, because nobody
  could log in otherwise. Use https on a public server.

## Edge cases

What the site does in situations that are easy to overlook.

### Events and signing up

| Situation                                               | What happens                                                                                     |
| ------------------------------------------------------- | ------------------------------------------------------------------------------------------------ |
| An event is full or has already started                 | Signing up is refused, also for someone who still had the form open                              |
| Someone opens an event that is in review or rejected    | A 404, so the page does not reveal that the event exists. The host, support and admins do see it |
| The same email address signs up twice                   | Refused with a message. Someone whose sign-up has the status `cancelled` can sign up again       |
| A logged-in user signs up                               | The name and email of the account are used, whatever the form sends                              |
| An event has no maximum number of participants          | `capacity` stays empty and it is never full                                                      |
| An event is still mostly empty                          | Visitors only see how full it is once 40% of the spots are taken                                 |
| An event would run past midnight                        | Not possible: an event starts and ends on the same day                                           |
| The start time passes while an event is still in review | It disappears from the review queue                                                              |
| Two people from support review the same event           | The first decision counts; the second person gets a message that it is no longer in review       |
| An event has no photo, or the file is gone              | A default photo is shown                                                                         |

### Wrapping up an event

| Situation                                        | What happens                                                                                              |
| ------------------------------------------------ | --------------------------------------------------------------------------------------------------------- |
| The host publishes before the planned end        | The event ends at that moment, and the hours in the impact figures follow                                 |
| The draft is not finished                        | It can be saved; only publishing requires a summary and a thank-you                                       |
| The results are not published yet                | The impact page says they are on their way, and the PDF gives a 404                                       |
| The host publishes twice, or edits afterwards    | The thank-you email is only sent the first time                                                           |
| One email address fails                          | The other emails are still sent; the error is in the log                                                  |
| Someone both signed up and donated               | They count as a participant and get one email at most, if the host chose them                             |
| A photo contains the location where it was taken | The photo is saved again as a new JPG, without that location                                              |
| A photo is too large or has the wrong type       | Refused with a message. At most 20 photos per event, JPG or PNG, up to 10 MB and 4500 pixels wide or high |

### Donations

| Situation                                     | What happens                                                                            |
| --------------------------------------------- | --------------------------------------------------------------------------------------- |
| The same form is sent twice                   | The donation is saved once                                                              |
| An amount with a comma, such as `12,50`       | Read as 12.50. Allowed is €0.01 to €999999.99, with two decimals at most                |
| A monthly donation starts on the 31st         | The next one falls on the last day of a shorter month, and stays on that day afterwards |
| The scheduler did not run for a while         | One donation follows; missed months are not made up for                                 |
| The scheduler runs twice on one day           | A plan that already had its donation is skipped                                         |
| The host closes the donation link of an event | Donating through that event gives a 404; donating without an event still works          |
| A cancelled monthly donation                  | Cannot be changed or resumed; earlier donations and receipts stay                       |

### Accounts

| Situation                                             | What happens                                                                                  |
| ----------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| A password reset for an unknown email address         | The same answer as for a known one, so nobody can find out who has an account                 |
| A form was open longer than the session               | Back to the form with what was filled in and a message, except for passwords                  |
| An admin wants to change their own role               | Not possible, so an admin cannot lock themselves out                                          |
| Someone deletes an account that is linked to an event | Gives an error page for now, see [docs/erd.md](docs/erd.md#when-a-user-deletes-their-account) |

### Known limitation

When two people take the last spot at exactly the same moment, both can get in: the
number of sign-ups is checked before saving, without a lock on the event.

## Working together

**Nobody commits to `main`.** `main` is always deployable, work comes together on
`develop`, and a feature branch is cut from `develop` and merged back into it. The
short version is in [CONTRIBUTING.md](CONTRIBUTING.md), the full branching model in
[docs/branching.md](docs/branching.md). How we plan the work (project board, issues,
pull requests) is in the [wiki](https://github.com/Richievdheij/tle-2/wiki).

## Documentation

| Document                                           | About                                                 |
| -------------------------------------------------- | ----------------------------------------------------- |
| [CONTRIBUTING.md](CONTRIBUTING.md)                 | Branches, commits, pull requests and reviews in short |
| [SECURITY.md](SECURITY.md)                         | Reporting a security problem, and what is in place    |
| [docs/erd.md](docs/erd.md)                         | The data model as a Mermaid diagram                   |
| [docs/policy.md](docs/policy.md)                   | Who may do what with events, donations and users      |
| [docs/donations.md](docs/donations.md)             | How donating, the PDFs and monthly donations work     |
| [docs/seeding.md](docs/seeding.md)                 | Test accounts, test data and a demo from start to end |
| [docs/branching.md](docs/branching.md)             | `main`, `develop`, feature branches and hotfixes      |
| [docs/tailwind.md](docs/tailwind.md)               | Using Tailwind next to our own design system          |
| [docs/toolchain.md](docs/toolchain.md)             | The checks and the choices behind them                |
| [AGENTS.md](AGENTS.md)                             | The guide for coding agents                           |
| [Wiki](https://github.com/Richievdheij/tle-2/wiki) | Way of working, project board, Definition of Done     |

## Team

Built by Richie, Tobias, Casper van Gameren, Max Lindner and Lieve.

## Licence

**Owned by the team, shared with the client.** The team may do anything with it,
also after the project. The client may view, run, modify and develop the code
further. Teachers may view and assess it. For everyone else it is not open source.
See [LICENSE](LICENSE).

The Laravel skeleton this is built on stays MIT (© Taylor Otwell); the LICENSE lists
which files that covers.
