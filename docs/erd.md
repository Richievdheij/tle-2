# Data model

The diagram below shows the tables that the migrations create. It is in Mermaid,
which GitHub draws in place, and it is generated: never edit it by hand. Below it is
what the diagram cannot tell you.

## How to read the diagram

- `PK` is the primary key, `FK` a foreign key and `UK` a unique index on one column.
  A column marked `nullable` may be empty (null).
- A solid line is a foreign key that the database enforces. A dotted line is a
  relation that only follows from Laravel's naming convention (a `user_id` next to a
  `users` table), with no constraint behind it.
- `||` means exactly one, `|o` zero or one, `o{` zero or more. So
  `users |o--o{ donations` says: a donation belongs to one user at most (or to
  nobody), and a user can have zero or more donations.
- The types are simplified to `int`, `string`, `text`, `datetime`, `bool` and the
  like. They show the kind of data, not the exact MySQL type.

## Current database

The database holds users, events and donations, plus the tables that Laravel itself
uses: `sessions` for logged-in sessions, `password_reset_tokens` for resetting a
password, and `cache`, `cache_locks`, `jobs`, `job_batches` and `failed_jobs` for the
cache and the queue.

The block between the markers `erd:start` and `erd:end` is generated from the
migrations. Run `php artisan erd:generate` after changing a migration, and commit the
result. `composer test` fails while the diagram and the migrations disagree.
Everything outside the markers is yours to write.

<!-- erd:start -->

```mermaid
erDiagram
    "cache" {
        string key PK
        text value
        int expiration
    }
    "cache_locks" {
        string key PK
        string owner
        int expiration
    }
    "donations" {
        int id PK
        int user_id FK "nullable"
        int event_id FK "nullable"
        int subscription_id FK "nullable"
        string donor_name "nullable"
        string donor_email "nullable"
        decimal amount
        bool is_anonymous
        string status
        datetime created_at "nullable"
        datetime updated_at "nullable"
    }
    "event_participants" {
        int id PK
        int event_id FK
        int user_id FK "nullable"
        string name
        string email
        string status
        bool show_name
        datetime cancelled_at "nullable"
        datetime created_at "nullable"
        datetime updated_at "nullable"
        bool gets_thank_you
    }
    "event_result_images" {
        int id PK
        int event_result_id FK
        string path
        int position
        datetime created_at "nullable"
        datetime updated_at "nullable"
        string original_path "nullable"
        text crop "nullable"
    }
    "event_results" {
        int id PK
        int event_id FK, UK
        text message "nullable"
        datetime created_at "nullable"
        datetime updated_at "nullable"
        text summary "nullable"
        text own_results "nullable"
        bool donations_open
        datetime recipients_chosen_at "nullable"
        datetime published_at "nullable"
    }
    "event_tag" {
        int event_id PK, FK
        int tag_id PK, FK
    }
    "events" {
        int id PK
        int host_id FK
        string title
        text goal
        text impact
        string location
        datetime starts_at
        datetime ends_at "nullable"
        string image_path "nullable"
        string status
        datetime created_at "nullable"
        datetime updated_at "nullable"
        int capacity "nullable"
    }
    "failed_jobs" {
        int id PK
        string uuid UK
        string connection
        string queue
        text payload
        text exception
        datetime failed_at
    }
    "job_batches" {
        string id PK
        string name
        int total_jobs
        int pending_jobs
        int failed_jobs
        text failed_job_ids
        text options "nullable"
        int cancelled_at "nullable"
        int created_at
        int finished_at "nullable"
    }
    "jobs" {
        int id PK
        string queue
        text payload
        int attempts
        int reserved_at "nullable"
        int available_at
        int created_at
    }
    "password_reset_tokens" {
        string email PK
        string token
        datetime created_at "nullable"
    }
    "sessions" {
        string id PK
        int user_id FK "nullable"
        string ip_address "nullable"
        text user_agent "nullable"
        text payload
        int last_activity
    }
    "subscription_changes" {
        int id PK
        int subscription_id FK
        int actor_id FK "nullable"
        string actor_name
        string action
        decimal old_amount
        decimal new_amount
        string old_status
        string new_status
        datetime created_at "nullable"
        datetime updated_at "nullable"
    }
    "subscriptions" {
        int id PK
        int user_id FK
        decimal amount
        string frequency
        string status
        datetime created_at "nullable"
        datetime updated_at "nullable"
        date next_simulation_on "nullable"
    }
    "tags" {
        int id PK
        string name UK
        datetime created_at "nullable"
        datetime updated_at "nullable"
    }
    "users" {
        int id PK
        string role
        string first_name
        string last_name
        string email UK
        datetime email_verified_at "nullable"
        string password
        string remember_token "nullable"
        datetime created_at "nullable"
        datetime updated_at "nullable"
        string billing_address "nullable"
        string city "nullable"
        string zip_code "nullable"
        string country "nullable"
    }
    "event_results" ||--o{ "event_result_images" : "event_result_id"
    "events" |o--o{ "donations" : "event_id"
    "events" ||--o{ "event_participants" : "event_id"
    "events" ||--o{ "event_tag" : "event_id"
    "events" ||--o| "event_results" : "event_id"
    "subscriptions" |o--o{ "donations" : "subscription_id"
    "subscriptions" ||--o{ "subscription_changes" : "subscription_id"
    "tags" ||--o{ "event_tag" : "tag_id"
    "users" |o--o{ "donations" : "user_id"
    "users" |o--o{ "event_participants" : "user_id"
    "users" |o--o{ "subscription_changes" : "actor_id"
    "users" |o..o{ "sessions" : "user_id"
    "users" ||--o{ "events" : "host_id"
    "users" ||--o{ "subscriptions" : "user_id"
```

<!-- erd:end -->

## How the model works

What you cannot read from the diagram.

**`users`**: everyone with an account. `role` is `supporter`, `support` or `admin`.
Host is not a role: whoever creates an event is the host of that event
(`events.host_id`). The interface calls the host "Organizer".

**`events`**: a cleanup event. `status` decides who can see it: `review` and
`rejected` are only visible to the host, support and admins, `published` and `ended`
to everyone. `capacity` may be empty, which means there is no limit.

**`tags`** and **`event_tag`**: the kinds of event that visitors filter by. An event
can have several tags, and a tag belongs to many events.

**`event_participants`**: one sign-up for one event.

- You can sign up with or without an account. A guest has no `user_id`; `name` and
  `email` are always stored.
- A unique index on `event_id` + `email` prevents someone from signing up twice.
- `status` is `registered`, `present`, `cancelled` or `no_show`.
- `show_name` decides whether the name is shown on the site, `gets_thank_you` whether
  someone gets the thank-you email.

**`event_results`** and **`event_result_images`**: what the host fills in when
wrapping up. An event has one result at most. As long as `published_at` is empty, it
is a draft. `donations_open` decides whether you can donate through the event.

**`donations`**: one donation.

- `status` is `simulated` for everything that comes in through the site. Only `paid`
  counts in the impact figures. For now those are only donations from the test data.
- `event_id` is filled in when someone donates through an event, `subscription_id`
  when the donation belongs to a monthly donation.
- `user_id` may be empty, and `donor_name` and `donor_email` already exist, so that
  donating as a guest can be added. That page is not built yet.

**`subscriptions`**: a monthly donation. `status` is `active`, `paused` or
`cancelled`. On `next_simulation_on` the scheduler creates the next donation, see
[donations.md](donations.md#monthly-donations).

**`subscription_changes`**: every change to a monthly donation, with who made it and
the values before and after. The name is stored separately, so that it stays when
that account disappears.

Who may see and change what is described in [policy.md](policy.md).

### When a user deletes their account

The simulated donations and the monthly donations with their changes are deleted,
and then the account itself.

**This does not work for everyone yet.** If someone hosts an event, signed up for an
event or has a paid donation, the database blocks the deletion and the user sees an
error page. To solve this, `user_id` can be emptied (`nullOnDelete`), so that the
sign-up and the donation remain. For a host, the team still has to choose what
happens to the event.
