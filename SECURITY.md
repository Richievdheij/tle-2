# Beveiliging

## Een probleem melden

Vind je een beveiligingsprobleem, meld het dan **niet** in een openbaar issue of
pull request. Stuur een privébericht aan de eigenaar van de repository
(Richievdheij op GitHub) of aan iemand uit het team. Beschrijf wat je zag, hoe je
het kunt herhalen en welke pagina of welk bestand het betreft.

Dit is een schoolproject zonder vaste bezetting: reken op een reactie binnen een
paar werkdagen, niet binnen uren.

## Wat de site wel en niet bewaart

- Geen echt geld en geen echte betaalgegevens. Donaties zijn dummy data.
- Wel persoonsgegevens: naam en e-mailadres van accounts en van gasten die zich
  aanmelden voor een event, het factuuradres als iemand dat in het profiel
  invult, en geüploade foto's.

## Wat al geregeld is

| Wat                                           | Waar                                                                          |
| --------------------------------------------- | ----------------------------------------------------------------------------- |
| Wie wat mag                                   | `app/Policies/EventPolicy.php`, uitgelegd in [docs/policy.md](docs/policy.md) |
| Inloggen: maximaal 5 pogingen                 | `app/Http/Requests/Auth/LoginRequest.php`                                     |
| Wachtwoord resetten: limieten                 | `app/Providers/AppServiceProvider.php`, zie hieronder                         |
| Formulieren alleen vanaf de eigen site        | `@csrf` in elk formulier: zonder https geeft Laravel anders een 419           |
| Versleutelde sessies, secure cookies op https | `.env.production.example`                                                     |
| Geen secrets in git                           | `composer secrets-scan` (gitleaks, `.gitleaks.toml`)                          |
| Kwetsbare dependencies                        | `composer audit:deps`                                                         |
| Productie weigert lege credentials            | `node scripts/env.mjs production`                                             |

### Wachtwoord resetten

- De site geeft voor elk e-mailadres hetzelfde antwoord, zodat je niet kunt
  uitzoeken wie een account heeft. De mail gaat pas na dat antwoord weg.
- Een link werkt één keer en maximaal 60 minuten.
- Een link aanvragen kan 5 keer per minuut per bezoeker en 5 keer per uur per
  e-mailadres. Een account krijgt hooguit één mail per minuut.
- Een nieuw wachtwoord opslaan kan 10 keer per minuut per bezoeker.

## Wat nog niet geregeld is

- Registreren meldt dat een e-mailadres al in gebruik is, en heeft geen limiet.
- Wie op een ander apparaat is ingelogd, blijft dat na een wachtwoordreset.
- E-mailverificatie staat uit: iemand kan zich registreren met een adres dat
  niet van hem of haar is.

## Let op bij een server

- **De testaccounts horen niet op een openbare server.** `DatabaseSeeder` maakt
  onder meer `admin@example.com` aan, met het wachtwoord `password`. Seed een
  openbare server niet, of verander die wachtwoorden meteen.
- Zet `APP_DEBUG=false`. Met debug aan toont een foutpagina je configuratie.
- Draai de site op https, zodat cookies alleen versleuteld verstuurd worden.
- Het wachtwoord van het mailaccount staat alleen in de `.env` van de server.
- `.env` komt nooit in git; alleen de templates (`.env.example`,
  `.env.production.example`) staan erin.
