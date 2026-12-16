# The toolchain

Why this repository is shaped the way it is, and — just as importantly — what it
deliberately does not do.

## The rule everything here is subordinate to

**After the first afternoon, nobody should have to think about the toolchain
again.** The moment a teammate is blocked by something only one person can fix,
the tooling costs more than it returns.

Five rules adopted with it:

1. No gate ships until a teammate has hit it, fixed it alone, and can say what it
   was for. If they need you, the gate's message is wrong — not their
   understanding.
2. Every failure names the command that fixes it. `composer format` must clear the
   majority of `composer format:check` failures.
3. Warn-only for two weeks, then hard-fail — and only in CI, never in front of a
   commit. A gate that has never been red for anyone but you has not earned the
   right to block.
4. The local gate is capped at two minutes and CI at five. Measured in
   December 2026: `composer verify` takes about 20 seconds.
5. Everyone adds one composer script in their first fortnight, however trivial.
   Someone who has edited a file will read it when it breaks.

The deadline escape hatch is agreed out loud, in advance: in the last 72 hours,
working-but-red beats blocked-and-clean, and nobody has to ask permission to say
so. `composer verify` is run by hand, so nothing blocks a push.

## The gate list

There is one list, in the `scripts` of [composer.json](../composer.json). CI calls
the same scripts one per step and never restates what they run.

```
verify = commit-messages format:check checks lint analyse rector:check test build
ci     = verify test:integration test:browser audit:deps secrets-scan
```

| Gate               | Tool                         | What it catches                                     |
| ------------------ | ---------------------------- | --------------------------------------------------- |
| `commit-messages`  | scripts/check-commit-message | `type(scope): subject`, over the branch's range     |
| `format:check`     | Pint, Prettier, composer     | Layout, and an invalid or unsorted manifest         |
| `checks`           | scripts/check-\*.mjs         | The repository invariants — see below               |
| `lint`             | eslint (flat config)         | JavaScript correctness                              |
| `analyse`          | Larastan on PHPStan, level 9 | PHP types, and `env()` outside `config/`            |
| `rector:check`     | Rector                       | Outdated or needlessly long PHP                     |
| `arch`             | Pest `arch()`                | Naming and layering rules a compiler cannot see     |
| `test`             | Pest, SQLite in memory       | Behaviour                                           |
| `build`            | artisan caches + Vite        | That it builds offline, and every Blade file parses |
| `test:integration` | Pest against MySQL           | That it works on the engine production runs         |
| `audit:deps`       | composer audit, npm audit    | A vulnerable dependency                             |
| `secrets-scan`     | gitleaks, digest-pinned      | A secret anywhere in history                        |

`composer lint` is the JavaScript half and `composer analyse` is the PHP half. PHP has no
eslint-shaped tool and does not need one: what eslint's type-aware rules catch,
PHPStan catches, and what its stylistic rules catch, Pint fixes.

## The repository invariants

Each check prints its **coverage**, never "ok". `0 files` is visible and `ok` is
not, and a glob that silently stopped matching otherwise looks exactly like a
clean tree.

| Check                     | The failure it exists for                                                                                     |
| ------------------------- | ------------------------------------------------------------------------------------------------------------- |
| commit grammar self-test  | A grammar that stopped matching reports nothing, forever                                                      |
| `check-env-contract.mjs`  | A key in one template and not the other; a key nobody reads; a read with no default that no template declares |
| `check-env-usage.mjs`     | `env()` in a Blade template — null once the config is cached, with no error                                   |
| `check-line-endings.mjs`  | A file committed with Windows line endings (CRLF)                                                             |
| `check-migration-hygiene` | A missing `down()`, a duplicate timestamp, a migration filed where it never runs                              |
| `check-doc-links.mjs`     | Documentation pointing at a file that was renamed                                                             |

## Decisions worth knowing

**Pest 5, not 4.** `composer.json` requires PHP `^8.4`, which is exactly Pest 5's
floor. Pinning Pest 4 would have bought PHP 8.3 compatibility the constraint had
already given up.

**PHPStan level 9, and no baseline.** Measured rather than assumed: levels 7, 8, 9
and 10 all reach zero errors on this tree, and getting there took exactly one real
fix -- `config/filesystems.php` called `rtrim()` on `env('APP_URL')`, which is
`bool|string` because Laravel's `env()` returns a bool for the literal strings
"true" and "false". It is narrowed with a fallback rather than cast: `(string) true`
is `"1"`, and the public disk would have served every file from `1/storage`.

9 rather than 10, deliberately. Both are clean today only because there is barely
any code yet; the difference shows in what they demand of code written later, and
level 10 treats every `mixed` as explicit -- which on a template other people build
on turns an ordinary `$request->input('x')` into a wall a teammate cannot climb.
Raising to 10 is one line in `phpstan.neon` and is free today. A day-one baseline
is an ignore comment applied to the whole repository, so there is none.

**`.env`, never `.env.local`.** Laravel loads `.env` unless `APP_ENV` is already
set in the process environment. `scripts/env.mjs` therefore writes `.env` for
local and `.env.production` only for production.

**APP_KEY is not a GENERATED value.** `php artisan key:generate` already owns
writing it. Registering it in `scripts/env.mjs` would give one value two writers,
overwriting each other on every run.

**`composer test:integration` receives five variables, not the env file.** PHPUnit does not
overwrite a variable the process already has — which is why forcing
`DB_CONNECTION=mysql` works, and equally why sourcing `.env` would export
`APP_ENV=local` and silently defeat every setting in `phpunit.xml`. CSRF switches
back on and the POST half of the suite fails with 419.
`tests/Feature/DatabaseConnectionTest.php` fails loudly if the driver is not the
one asked for.

**`phpunit.xml` is hand-edited.** `pest --init` overwrites it. Losing the database
configuration does not fail: the suite quietly reverts to SQLite in memory and
stays green while testing a different engine than production.

**Vite runs with `strictPort`.** Without it a busy 5173 moves silently to 5174,
and you load a page served by one Vite against a manifest written by another — a
blank screen with nothing in any log.

**Laravel Boost is pinned EXACTLY, not with a caret.** `laravel/boost` is
`2.10.4` rather than `^2.10` because it is beta: a minor release can change the
guidelines it writes into AGENTS.md and CLAUDE.md, and a tool that edits the
repository's own instructions should not do so on an unreviewed upgrade. Bump it
deliberately with `composer require --dev laravel/boost:<version>` and read the
diff.

`php artisan boost:install` appends a guidelines block to BOTH AGENTS.md and
CLAUDE.md. AGENTS.md is kept short by hand, so that block lives in
CLAUDE.md alone; `boost:update` will re-append it to AGENTS.md, and it should be
removed from there again.

**Boost's skill files are generated, and not tracked.** They were committed once and
that was a mistake: the vendored Laravel guidance includes a teaching example
holding a realistic-looking Stripe live key, and gitleaks scans HISTORY -- so one
commit of documentation put a permanent finding in the log that no later deletion
could remove. They are now gitignored like `vendor/`, boost.json records which
ones are wanted, and one command brings them back:

```bash
php artisan boost:install --skills
```

The alternative was a value-based allowlist entry, which the scanner supports and
this repository documents. Untracking beat it because it removes the finding
rather than agreeing to ignore it, and it also removed a second exception the
documentation-link check had needed for the same files. The cost is that a fresh
clone has no skill files until somebody runs that command.

**No Makefile.** The team chose plain composer scripts over make: they are what
every Laravel developer already knows, and they run on Windows without WSL2.
Anything a script needs beyond a one-line command lives in `scripts/*.mjs`, so it
behaves the same on every platform.

**CI runs on ubuntu-latest only.** There was briefly a second job on
`windows-latest`; it found `ext-sockets` missing from the composite action's
extension list before it was removed to halve the Actions minutes.

What stays is the part that was never platform-specific: `.gitattributes` pinning
`eol=lf`, and `check-line-endings.mjs` catching a CRLF file the moment it is
committed, from whichever machine committed it.

**No git hooks.** They ran `composer verify` before a push and `composer run refresh`
after a pull or branch switch, and on Windows they failed in ways that read like
git errors: Herd's `php.bat`, `node` missing from a git client's PATH, a commit
refused over a hook. Git now does only git. Run `composer run refresh` after a pull
or branch switch and `composer verify` before a pull request. `composer run setup`
and `composer run refresh` switch off the hooks an older clone still has configured.

## Deliberately not set up

Stated so the next person adds them **on purpose** rather than assuming they
exist.

Release tagging and deployment · container image publishing, scanning, SBOM and
provenance · an encrypted secret store · the dependency upgrade drill ·
build-output byte reproducibility · path-gated CI · a
licence gate · task-graph caching · automated dependency updates · generated API
documentation · queue and scheduler supervision.

Specific omissions with their reasons:

- **Containers (Phase J), skipped as a unit.** `docker=no`. There is no compose
  file, no bind mounts and no container scripts. The way in is Sail, which is
  **not** a dependency here — so the command does not exist until you add it:

  ```bash
  composer require laravel/sail --dev
  php artisan sail:install
  ```

  Sail is about thirty lines of compose that every teammate can look up, which is
  why it beats a hand-written stack. `composer secrets-scan` is the one gate that
  touches Docker, as a tool runner rather than a runtime, and it fails loudly
  rather than skipping when Docker is absent.

- **No automated dependency updates.** Dependabot was configured and then removed
  deliberately. Every one of its pull requests asks for a review, and an update
  nobody reviews is worse than no update at all. This is NOT the same as being unprotected: `composer audit:deps` runs
  `composer audit --locked` and `npm audit --audit-level=high` on every CI run and
  fails on a vulnerable dependency, and Composer itself refuses a known
  vulnerable version during `composer update`. `roave/security-advisories` used to
  do that job; it was removed because it also lists PHP itself, so a server one
  PHP patch behind could not run `composer install` at all. What is absent is the
  robot that opens the bump, not the gate that catches the problem. Upgrade with
  `composer update` and `npm update`, deliberately, and read the diff.
- **No `typecheck` script.** There is no TypeScript here, so there is no frontend
  type checker. A script that runs nothing and exits 0 reads as coverage on every
  future audit, so this is an omission rather than a faked slot. PHP's types are
  `composer analyse`.
- **PHP 8.5 locally.** Requested, but Herd has no `php85` binary on this machine
  and the project permits no global installs. `^8.4` already admits 8.5, so
  nothing in the toolchain changes. To resume: install PHP 8.5 in Herd, then
  `herd isolate 8.5` in this directory.
- **No PHPat and no Deptrac.** Pest's `arch()` covers the naming and layering this
  layout actually relies on. Three rules written for a mistake you have seen beat
  forty-five inherited from another repository.
- **`GENERATED` and `OPTIONAL` in `scripts/env.mjs` are empty**, and truthfully so.
  A stock Laravel app has one secret of that shape — `APP_KEY` — and artisan owns
  it; every key the production template ships empty is genuinely required.
- **Accessibility is partially covered, not gated.** The layout ships a skip link,
  a visible focus ring, `aria-current`, labelled fields with
  `aria-invalid`/`aria-describedby`, and a reduced-motion rule. There is no
  automated WCAG check. If your assessment rubric grades WCAG, one Playwright
  viewport/a11y check is the cheapest thing you could add next.

## What "done" means

- [ ] `composer verify` passes, and you have seen it pass.
- [ ] You have seen the change run in the application, not only in a test.
- [ ] A new test fails without your change and passes with it.
- [ ] No gate was widened, skipped, baselined or `--no-verify`'d to get there.
- [ ] Anything a future reader would ask "why?" about has the answer next to it.
- [ ] Names follow the conventions `composer arch` enforces.
- [ ] Configuration is read through `config()`, not `env()`.
- [ ] Anything you decided not to do is written down, not silently dropped.
