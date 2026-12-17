# Branching

**Nobody commits to `main`.** Work happens on `develop`, or on a branch cut from
it. That is the whole rule; the rest of this page is why, and how.

## The three kinds of branch

| Branch            | What it means                                         | Who writes to it              |
| ----------------- | ----------------------------------------------------- | ----------------------------- |
| `main`            | Always deployable. The last thing that was released.  | Nobody directly — only merges |
| `develop`         | Where finished work is integrated and tested together | Merges from feature branches  |
| `feature/<issue>` | One piece of work, start to finish                    | One person                    |

Two more, used only when they are needed:

| Branch           | For                                                          |
| ---------------- | ------------------------------------------------------------ |
| `fix/<issue>`    | A defect, cut from `develop` like any other work             |
| `hotfix/<issue>` | A production emergency, cut from `main` and merged into BOTH |

## The normal day

```bash
git switch develop
git pull

git switch -c feature/12                # one issue, one branch
# ... work, committing as you go ...
composer verify                         # about 20 seconds
git push -u origin feature/12
# open a pull request into develop
```

CaspervGameren is asked to review every pull request by default, and a pull
request into `develop` merges only after two teammates approved it. When
it is reviewed and tested, merge it into `develop`. On the project board that is
the moment the issue is on _Approved_; the
[wiki](https://github.com/Richievdheij/tle-2/wiki/Way-of-working) has the full flow.
When `develop` is worth releasing, open a pull request from `develop` into `main`
and merge it once CI is green.

## Why not just commit to main

Three reasons, and none of them is ceremony:

1. **`main` stays deployable.** If every commit lands on `main`, then `main` is
   whatever the last person happened to push, and nobody can tell whether it
   works. With this model the answer is always yes, by construction.
2. **Review has somewhere to happen.** A pull request is a diff someone can read
   before it is permanent. Committing straight to `main` gives reviewers nothing
   to look at until it is already shipped.
3. **The gates get somewhere to run.** CI runs on the pull request from `develop`
   into `main`, so a red gate blocks a release rather than arriving after the
   fact.

## Naming

`type/issue-number`: the type, a slash and the number of the issue on the board,
without the `#`. Every branch belongs to one issue, so the name says which one:

```
feature/12
fix/27
hotfix/31
```

Work without an issue gets a short name instead, such as `fix/logo-contrast`.

Keep a branch small enough that it merges within a few days. A branch that lives
for three weeks stops being a branch and becomes a second project.

## How this connects to the toolchain

- **`composer verify` before every push.** Run it yourself; it takes about 20
  seconds. There are no git hooks.
- **`composer commit-messages` judges what your branch adds.** It resolves the range
  against `origin/develop` or `origin/main`, so it reports on your commits and not
  on everybody else's.
- **CI runs only on pull requests into `main`**, which is the release from
  `develop`. A feature branch into `develop` is covered by `composer verify` and
  the review.
- **Merging keeps the merge commit.** `Merge` subjects are exempt from the commit
  grammar, deliberately: refusing a merge message would fail _after_ the merge, with
  a full index and no clean way back.

## Working together on one branch

Sometimes two people genuinely need the same branch. Then:

- **Pull before you push.** `git pull --rebase` keeps the history linear and
  avoids a merge commit for every exchange.
- **Push often.** A branch that lives only on your laptop is invisible to everyone
  and unrecoverable if the laptop dies.
- **Never force-push a shared branch.** It rewrites history under someone else's
  feet. If you must — and it is rare — say so first, and use
  `--force-with-lease`, which refuses when the remote has moved.

## The one deliberate exception

In the last 72 hours before a deadline, working-but-red beats blocked-and-clean.
Nothing blocks a push, and CI still runs on the release into `main`. This is agreed out
loud, in advance, so that nobody has to ask permission at the worst moment. See
[toolchain.md](toolchain.md).
