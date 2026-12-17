# Security

## Reporting a problem

If you find a security problem, do **not** report it in a public issue or pull
request. Send a private message to the owner of the repository (Richievdheij on
GitHub) or to someone on the team. Describe what you saw, how to repeat it and
which page or file it concerns.

This is a school project without permanent staff: expect an answer within a few
working days, not within hours.

## What the site does and does not store

- No real money and no real payment details. Donations are dummy data.
- It does store personal data: the name and email address of accounts and of guests
  who sign up for an event, the billing address if someone fills it in on their
  profile, and uploaded photos.

## What is in place

| What                                        | Where                                                                  |
| ------------------------------------------- | ---------------------------------------------------------------------- |
| Who may do what                             | `app/Policies/`, explained in [docs/policy.md](docs/policy.md)         |
| Logging in: 5 attempts at most              | `app/Http/Requests/Auth/LoginRequest.php`                              |
| Resetting a password: limits                | `app/Providers/AppServiceProvider.php`, see below                      |
| Forms only from our own site                | `@csrf` in every form: without https Laravel refuses a form without it |
| Encrypted sessions, secure cookies on https | `.env.production.example`                                              |
| No secrets in git                           | `composer secrets-scan` (gitleaks, `.gitleaks.toml`)                   |
| Vulnerable dependencies                     | `composer audit:deps`                                                  |
| Production refuses empty credentials        | `node scripts/env.mjs production`                                      |

### Resetting a password

- The site gives the same answer for every email address, so nobody can find out who
  has an account. The email is only sent after that answer.
- A link works once, for 60 minutes at most.
- A link can be requested 5 times per minute per visitor and 5 times per hour per
  email address. An account gets one email per minute at most.
- A new password can be saved 10 times per minute per visitor.

## What is not in place yet

- Registering reveals that an email address is already in use, and has no limit.
- Someone who is logged in on another device stays logged in after a password reset.
- Email verification is turned off: someone can register with an address that is not
  theirs.

## Watch out on a server

- **The test accounts do not belong on a public server.** `DatabaseSeeder` creates
  `admin@example.com`, among others, with the password `password`. Do not seed a
  public server, or change those passwords right away.
- Set `APP_DEBUG=false`. With debug on, an error page shows your configuration.
- Run the site on https, so that cookies are only sent encrypted.
- The password of the mail account is only in the `.env` of the server.
- `.env` never goes into git; only the templates (`.env.example`,
  `.env.production.example`) do.
