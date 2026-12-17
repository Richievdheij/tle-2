# Contributing

Short and practical. The details are in [docs/branching.md](docs/branching.md) and
in the [wiki](https://github.com/Richievdheij/tle-2/wiki).

## Setting up

Follow [Installation](README.md#installation) in the README: `composer run setup`
does everything. After every pull or branch switch: `composer run refresh`.

## How to work

1. Every piece of work has an issue. Cut a branch from `develop`, named after the
   issue number:

   ```bash
   git switch develop && git pull
   git switch -c feature/12 # or fix/12 for a bug
   ```

2. Commit small and often, in the form `type(scope): subject`, for example
   `feat(events): let hosts upload a cover photo`. Types: feat, fix, docs, style,
   refactor, perf, test, build, ci, chore, revert. The template is in
   `.gitmessage`.
3. Run this before you push:

   ```bash
   composer verify
   ```

   If something fails, fix the code, not the check: no `@phpstan-ignore`, no
   skipped test. `composer format` fixes most formatting errors.

4. Open a pull request into **`develop`**, never into `main`. The template with the
   checklist loads by itself. Link the issue in the sidebar under _Development_.
5. Two teammates approve it, then you merge. Move the issue to _Done_ on the
   project board: a merge into `develop` does not close it.

## Agreements in the code

- Text on the site is in English and is written directly in the Blade template.
- Every change in behaviour gets a test (Pest), above all around permissions, data
  and saving. A change in only text or layout needs no test.
- Use the design tokens instead of loose colours or sizes.
- After a new migration: `php artisan erd:generate`, and commit the new ERD.
- No passwords, keys or personal data in the code. See [SECURITY.md](SECURITY.md).

## Releasing

When `develop` is ready for a release, open a pull request from `develop` into
`main`. CI runs on it; merge once everything is green.
