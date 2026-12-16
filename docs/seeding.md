# Database Seeding

## Introduction

Seeders populate the database with example data, making it easier to develop and test the application. This project uses Laravel factories to generate some of that data.

## Before you start

Run any outstanding migrations:

```bash
php artisan migrate
```

If the seed data includes images stored on the public disk, create the storage link:

```bash
php artisan storage:link
```

You normally need to create this link only once per local installation.

## Run seeders

### Run all seeders

Run the seeders registered in `DatabaseSeeder`:

```bash
php artisan db:seed
```

They run in the order defined in `DatabaseSeeder`.

### Run a specific seeder

For example, to run only the user seeder:

```bash
php artisan db:seed --class=UserSeeder
```

Running the seeders again is safe: accounts are only created when their email is free, and the event seeder skips a database that already has events. To start over with fresh test data:

```bash
php artisan migrate:fresh --seed
```

## Test accounts

Every account has the password `password`.

| Account               | Role      | What you can try                                                         |
| --------------------- | --------- | ------------------------------------------------------------------------ |
| `test@example.com`    | supporter | Host your own events, join other events, wrap up a running event, donate |
| `support@example.com` | support   | Review events: approve or reject them; manage monthly donations          |
| `admin@example.com`   | admin     | Everything support can, wrap up any event, and decide who is support     |

`sanne@`, `mo@` and `lotte@example.com` are other hosts, so the events page and the review queue have content.

## What the events look like

`test@example.com` hosts, and sees on the dashboard:

- an empty event (0 of 20), a half-full one (10 of 20) and a full one (15 of 15);
- one that started an hour ago, ready to wrap up;
- one that ended last Saturday, with participants, donations and a published impact page;
- one in review and one rejected.

`admin@example.com` hosts one event that started two hours ago, ready to wrap up, and one upcoming.

The other hosts add events to join (with room, full, without a limit and empty) and five in review, one of which is in the past and so stays out of the queue. `test@example.com` has already joined the forest cleanup.

## The whole flow in a demo

Log in as `admin@example.com` and follow one event from start to end:

1. **Host it**: `/host/events/create` (or "Host an event" on the homepage). Fill in the form and request a review.
2. **Review it**: account menu → **Review events** → **Review** → **Approve event** → confirm in the modal. The event is now on `/events`.
3. **Join it**: open the event on `/events` → **Join for free** → **Join event**. Try it as a guest too, in a private window.
4. **Wrap it up**: Dashboard → "Events you host" → **Wrap up** on the harbour cleanup that is running. Write the summary and the thank-you, choose who gets it, add results and photos, then **Publish**. Nobody gets the mail until you choose them; locally it lands in `laravel.log` in `storage/logs/`.
5. **See the impact**: publishing opens `/events/{id}/impact`; the event page then links to it with **See our impact**. Share it from there, or choose **Download report** for the PDF.

## Donations in a demo

1. **Donate**: log in as `test@example.com` → **Donate** → choose **Monthly** and an amount → **Simulate donation**.
2. **See it**: **My donations** shows the plan and the history. Download a receipt or the PDF of the whole year.
3. **Change it**: change the amount, pause it or cancel it on the same page.
4. **Help a donor**: log in as `support@example.com` → account menu → **Manage donations** → **Manage**. Every change is saved under **Change history**.

## Managing users in a demo

1. **Give a role**: log in as `admin@example.com` → account menu → **Manage users** → **Make support** next to a supporter.
2. **See the difference**: log in as that person. The account menu now has **Manage donations** and **Review events**.
3. **Take it away**: back as the admin, choose **Remove support access**. Your own account has no button, so you cannot lock yourself out.
