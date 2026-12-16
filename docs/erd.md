# Datamodel

Het diagram hieronder toont de tables die de migrations aanmaken. Het is in
Mermaid, dat GitHub direct tekent, en wordt gegenereerd: pas het nooit met de
hand aan. Daaronder staat wat je er niet uit kunt aflezen.

## Zo lees je het diagram

- `PK` is de primary key, `FK` een foreign key en `UK` een unique index op één
  column. Een column met `nullable` mag leeg (null) zijn.
- Een doorgetrokken lijn is een foreign key die de database afdwingt. Een
  stippellijn is een relatie die alleen uit Laravel's naamgeving volgt (een
  `user_id` naast een `users`-table), zonder constraint erachter.
- `||` betekent precies één, `|o` nul of één, `o{` nul of meer. Dus
  `users |o--o{ donations` zegt: een donation hoort bij hooguit één user (of bij
  niemand), en een user kan nul of meer donations hebben.
- De types zijn vereenvoudigd tot `int`, `string`, `text`, `datetime`, `bool`
  en dergelijke. Ze tonen de soort data, niet het exacte MySQL-type.

## Huidige database

De database bevat users, events en donaties, plus de tables die Laravel zelf
gebruikt: `sessions` voor ingelogde sessies,
`password_reset_tokens` voor wachtwoordherstel, en `cache`, `jobs` en
`failed_jobs` voor de cache en de queue.

Het blok tussen de markers `erd:start` en `erd:end` wordt gegenereerd uit de
migrations. Draai `php artisan erd:generate` nadat je een
migration hebt aangepast, en commit het resultaat. `composer test` faalt zolang het
diagram en de migrations niet overeenkomen. Alles buiten de markers mag je zelf
schrijven.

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

## Zo werkt het model

Wat je niet uit het diagram kunt aflezen.

**`users`**: iedereen met een account. `role` is `supporter`, `support` of
`admin`. Host is geen rol: wie een event aanmaakt, is de host van dat event
(`events.host_id`). In de interface heet de host "Organizer".

**`events`**: een cleanup-actie. `status` bepaalt wat zichtbaar is: `review`
en `rejected` zien alleen de host, support en admins, `published` en `ended`
ziet iedereen.
`capacity` mag leeg zijn, dan is er geen limiet.

**`event_participants`**: één aanmelding voor één event.

- Aanmelden kan met of zonder account. Een gast heeft geen `user_id`; `name` en
  `email` worden altijd opgeslagen.
- Een unique index op `event_id` + `email` voorkomt dat iemand zich twee keer
  aanmeldt.
- `status` is `registered`, `present`, `cancelled` of `no_show`.
- `show_name` bepaalt of de naam op de site staat, `gets_thank_you` of iemand de
  bedankmail krijgt.

**`event_results`** en **`event_result_images`**: wat de host bij het afronden
invult. Zolang `published_at` leeg is, is het een concept. `donations_open`
bepaalt of je via het event kunt doneren.

**`donations`**: één donatie.

- `status` is `simulated` voor alles wat via de site binnenkomt. Alleen `paid`
  telt mee in de impact-cijfers. Dat zijn nu alleen donaties uit de testdata.
- `event_id` is ingevuld als iemand via een event doneert, `subscription_id` als
  de donatie bij een maandelijkse donatie hoort.
- `user_id` mag leeg zijn en `donor_name` en `donor_email` bestaan al, zodat
  doneren als gast erbij kan. Die pagina is nog niet gebouwd.

**`subscriptions`**: een maandelijkse donatie. `status` is `active`, `paused` of
`cancelled`. Op `next_simulation_on` maakt de scheduler de volgende donatie, zie
[donations.md](donations.md#monthly-donations).

**`subscription_changes`**: elke wijziging van een maandelijkse donatie, met wie
het deed en de waarden ervoor en erna. De naam staat er los bij, zodat die
blijft staan als dat account verdwijnt.

Wie wat mag zien en wijzigen, staat in [policy.md](policy.md).

### Als een user het account verwijdert

De gesimuleerde donaties en de maandelijkse donaties met hun wijzigingen worden
verwijderd, daarna het account zelf.

**Dit werkt nog niet voor iedereen.** Host iemand een event, heeft die zich voor
een event aangemeld of een betaalde donatie, dan houdt de database het
verwijderen tegen en ziet de user een foutpagina. Om dit op te lossen kan
`user_id` leeg worden (`nullOnDelete`), zodat de aanmelding en de donatie
blijven bestaan. Voor een host moet het team nog kiezen wat er met het event
gebeurt.
