# Bijdragen

Kort en praktisch. De details staan in [docs/branching.md](docs/branching.md) en
in de [wiki](https://github.com/Richievdheij/tle-2/wiki).

## Opzetten

Volg [Snel starten](README.md#snel-starten) in de README: `composer run setup`
doet alles. Na elke pull of branchwissel: `composer run refresh`.

## Zo werk je

1. Elk stuk werk heeft een issue. Maak een branch vanaf `develop`, genoemd naar
   het issuenummer:

   ```bash
   git switch develop && git pull
   git switch -c feature/12 # of fix/12 voor een bug
   ```

2. Commit klein en vaak, in de vorm `type(scope): onderwerp`, bijvoorbeeld
   `feat(events): let hosts upload a cover photo`. Types: feat, fix, docs, style,
   refactor, perf, test, build, ci, chore, revert. Het sjabloon staat in
   `.gitmessage`.
3. Draai vóór het pushen:

   ```bash
   composer verify
   ```

   Faalt er iets, los dan de code op, niet de check: geen `@phpstan-ignore`,
   geen overgeslagen test. `composer format` herstelt de meeste opmaakfouten.

4. Open een pull request naar **`develop`**, nooit naar `main`. Het sjabloon
   met de checklist laadt vanzelf. Koppel het issue in de zijbalk onder
   _Development_.
5. Twee teamgenoten keuren het goed, daarna merge je. Verplaats het issue op het
   projectbord naar _Done_: een merge naar `develop` sluit het niet.

## Afspraken in de code

- Teksten op de site zijn Engels en staan direct in de Blade-template.
- Elke wijziging in gedrag krijgt een test (Pest), vooral rond rechten, data en
  opslaan. Alleen tekst of layout hoeft geen test.
- Gebruik de design tokens in plaats van losse kleuren of maten.
- Na een nieuwe migration: `php artisan erd:generate` en commit het nieuwe ERD.
- Geen wachtwoorden, keys of persoonsgegevens in de code. Zie
  [SECURITY.md](SECURITY.md).

## Releasen

Als `develop` klaar is voor een release, open je een pull request van `develop`
naar `main`. Daarop draait CI; merge als alles groen is.
