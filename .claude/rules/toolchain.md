---
paths:
  - composer.json
  - scripts/**
  - .github/**
description: Conventions for the composer scripts, the check harness and CI.
---

# Toolchain

## Composer scripts

- **The gate list lives in `composer.json`.** `verify` and `ci` are composer
  scripts; CI calls the same scripts one per step.
- **Never name a script after a built-in Composer command** (`status`, `audit`,
  `install`, `update`, …). Composer skips it with only a warning. That is why
  they are called `site:status` and `audit:deps`.
- Anything longer than Composer's 300-second timeout starts with
  `Composer\Config::disableProcessTimeout`.
- Logic that needs more than a one-line command goes in `scripts/*.mjs`, not in
  shell syntax: Node runs the same on Windows, shell syntax does not.
- Adding a gate means adding it to `verify` or `ci` **and** to the workflow.

## The check harness

Every check uses `createCheck` from `scripts/lib/check.mjs`, so there is one
output format.

- **`finish(summary)` states coverage, never "ok".** `0 files` is visible; `ok` is
  not. A glob that silently stopped matching otherwise looks like a clean tree.
- **`hint` names where the convention is written down**, once, after the findings.
  A check that says a thing is wrong without saying where the rule lives produces
  an argument rather than a repair.
- **`process.exitCode`, never `process.exit(1)`.** On POSIX, stderr to a pipe is
  async, so `composer checks 2>&1 | tee build.log` can lose every finding while still
  exiting non-zero — a red build with an empty reason.
- Walk `git ls-files`, not the filesystem: `vendor/` and `node_modules/` are then
  excluded by construction rather than by a list that drifts from `.gitignore`.
- An allowlist entry carries a **reason**, and is keyed on a file and a selector —
  never on a line number, which moves and then exempts something else.
- **Do not give one opinion two homes.** Larastan already owns `env()` outside
  `config/`, so `check-env-usage.mjs` owns only Blade, which PHPStan cannot see.

## No git hooks

There are none, on purpose: they failed on Windows. Do not add one. Anything that
should run after a pull belongs in `composer run refresh`, anything before a push
in `composer verify`.

## Starting a process

Start `composer`, `npm`, `herd` or `php` through `run` in `scripts/lib/run.mjs`, and
PHP as `php` from `scripts/lib/site.mjs`. On Windows those are .bat/.cmd shims that
only start through cmd.exe.

## CI

- **Every step is `run: composer <script>`.** A raw command in the workflow is a
  step nobody can run locally.
- **Pin every action to a 40-character SHA** with a `# vN` comment. A tag is
  mutable and these run with a token.
- `fetch-depth: 0` on any job reading history — the default clone is one commit
  deep.
- Cache keys include `github.job`; with one key per commit the first job to finish
  claims it and every later job saves nothing.
