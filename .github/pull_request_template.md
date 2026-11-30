## What and why

<!-- One or two sentences. The base branch is develop, never main. -->

Issue: #

<!-- Also link the issue by hand: in the sidebar of this pull request, under Development. `Closes #` does not link a pull request into develop. -->

## How to test it

<!-- Steps for the tester, based on the acceptance criteria of the issue. -->

1. `git switch <this branch> && git pull` (the git hooks run `composer run refresh`)
2. Open the site (`composer site:status` shows the URL) and …
3.

## Screenshots

| Before | After |
| :----: | :---: |
|        |       |

## Checklist

<!-- The Definition of Done: https://github.com/Richievdheij/tle-2/wiki/Werkwijze#definition-of-done -->

- [ ] Acceptance criteria of the issue are met
- [ ] Works on desktop and mobile
- [ ] No `dd()`, `dump()`, `console.log` or commented-out code left
- [ ] No passwords, keys or personal data in the code
- [ ] Docs and/or README updated where needed

<!-- Merge only after the issue is on Approved, then move the issue to Done on the board: a merge into develop does not close it. -->

## AI usage

<!-- Filled in by you, or by the AI tool itself when it opens the pull request. No AI used? Write "None". -->

- **Tool:**
- **Used for:**
