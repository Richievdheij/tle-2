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

For example, to run only the event seeder:

​`bash
php artisan db:seed --class=EventSeeder
​`

Running a seeder again may add duplicate data, depending on how it is written. The event seeder currently adds 10 new events each time it runs.
