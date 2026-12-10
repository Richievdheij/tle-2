# Database Seeding

## Introduction

Seeders populate the database with example data, making it easier to develop and test the application. This project uses Laravel factories to generate some of that data.

## Before you start

Run any outstanding migrations:

​`bash
php artisan migrate
​`

If the seed data includes images stored on the public disk, create the storage link:

​`bash
php artisan storage:link
​`

You normally need to create this link only once per local installation.

## Run seeders

### Run all seeders

Run the seeders registered in `DatabaseSeeder`:

​`bash
php artisan db:seed
​`

They run in the order defined in `DatabaseSeeder`.

### Run a specific seeder

For example, to run only the user seeder:

​`bash
php artisan db:seed --class=UserSeeder
​`

Running the seeders again is safe: accounts are only created when their email is free, and the event seeder skips a database that already has events. To start over with fresh test data:

```bash
php artisan migrate:fresh --seed
```

## Test accounts

Every account has the password `password`.

| Account               | Role      | What you can try                                                 |
| --------------------- | --------- | ---------------------------------------------------------------- |
| `test@example.com`    | supporter | Host your own events, join other events, wrap up a running event |
| `support@example.com` | support   | Review events: approve or reject them                            |
| `admin@example.com`   | admin     | Everything support can, plus the admin area once it exists       |

`sanne@`, `mo@` and `lotte@example.com` are other hosts, so the events page and the review queue have content.

## What the events look like

`test@example.com` hosts, and sees on the dashboard:

- an empty event (0 of 20), a half-full one (10 of 20) and a full one (15 of 15);
- one that started an hour ago, ready to wrap up;
- one that ended last Saturday, with participants, donations and a draft thank-you;
- one in review and one rejected.

The other hosts add events to join (one with room, one full, one without a limit, one empty), one approved event and five in review, one of which is in the past and so stays out of the queue. `test@example.com` has already joined the forest cleanup.
