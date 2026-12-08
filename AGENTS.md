# Agent guide

Laravel 13 on PHP 8.4. Blade + Vite + SCSS, no frontend framework.
Tailwind is opt-in: only classes that start with `tw:` work, see [docs/tailwind.md](docs/tailwind.md).
Pest 5, Larastan level 9, Pint for PHP layout, Prettier for everything else.

## Composer is the front door

`composer list` shows every script with its description, under "Available
commands". Do not invent a command a script already wraps: `composer.json` holds
the single list, and CI calls the same scripts one per step.

| Need               | Command                                                       |
| ------------------ | ------------------------------------------------------------- |
| Set up a clone     | `composer run setup`                                          |
| Run it             | `composer run dev` · `composer site:status` · `composer stop` |
| After a pull       | `composer run refresh`                                        |
| Serve through Herd | `composer herd` (`composer run setup` runs it)                |
| Find the site URL  | `composer site:status` — the `site` line                      |
| Check your work    | `composer verify` (about 7 seconds)                           |
| Fix formatting     | `composer format`                                             |
| Apply refactorings | `composer rector`                                             |
| Everything CI runs | `composer ci`                                                 |
| Redraw the ERD     | `php artisan erd:generate`                                    |

**Evidence is pasted output.** "All checks pass" with no command, exit code or
count is not evidence.

## Branching

Nobody commits to `main`. Work on `develop`, or on a branch cut from it and named
after its issue number: `feature/12` for issue #12, `fix/27` for a defect. See
[docs/branching.md](docs/branching.md).

## Commit grammar

`type(scope): subject` — lower case, imperative, no full stop, at most 90
characters. Types: feat, fix, docs, style, refactor, perf, test, build, ci, chore,
revert. This is the recommended form, not a gate: `composer commit-messages` warns about a
message written another way and still accepts it. A commit is never blocked over its wording.

## Pull requests

Open every pull request into `develop` with
[.github/pull_request_template.md](.github/pull_request_template.md) as its body,
so the checklist is always there. An agent that opens one fills in **AI usage**
itself: the tool, and what it did in this pull request.

CaspervGameren is requested as reviewer by default
([.github/CODEOWNERS](.github/CODEOWNERS)), and a pull request into `develop`
needs two approvals before it can merge. CI runs only on the release
pull request from `develop` into `main`; into `develop`, run `composer verify`
yourself before you push. There are no git hooks.

## Never suppress a gate

When a gate fails, the fix is the code or the rule. Never a `@phpstan-ignore`, a
regenerated baseline, an `eslint-disable`, a skipped test, `--no-verify`, a
lowered PHPStan level, or a widened glob — each turns a red gate green and leaves
the defect exactly where it was. If a finding genuinely is not a defect, add a
narrow exception **carrying its reason**: `ignoreErrors` in `phpstan.neon`,
`RUNTIME_ONLY` in `scripts/env.mjs`, `DECLARED_ONLY` in
`scripts/check-env-contract.mjs`, or a value-based entry in `.gitleaks.toml` —
never a path-based one.

## Locale

The platform is English only, in `Europe/Amsterdam`. User-facing text is
written in English, directly in the template: `<h1>Dashboard</h1>`, not
`{{ __('Dashboard') }}`. There is no translation layer. The one exception is
Laravel's own message keys (`__($status)` for password resets,
`__('auth.throttle')`), which only resolve through `__()`.

## More

Per-directory conventions are in `.claude/rules/`, loaded only when you touch that
directory. Why the toolchain looks like this: [docs/toolchain.md](docs/toolchain.md).
Laravel Boost's framework guidelines live in [CLAUDE.md](CLAUDE.md).
