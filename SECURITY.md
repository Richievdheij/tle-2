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
  aanmelden voor een event, en geüploade foto's.

## Wat al geregeld is

| Wat                                           | Waar                                                                          |
| --------------------------------------------- | ----------------------------------------------------------------------------- |
| Wie wat mag                                   | `app/Policies/EventPolicy.php`, uitgelegd in [docs/policy.md](docs/policy.md) |
| Inloggen: maximaal 5 pogingen                 | `app/Http/Requests/Auth/LoginRequest.php`                                     |
| Versleutelde sessies, secure cookies op https | `.env.production.example`                                                     |
| Geen secrets in git                           | `composer secrets-scan` (gitleaks, `.gitleaks.toml`)                          |
| Kwetsbare dependencies                        | `composer audit:deps`                                                         |
| Productie weigert lege credentials            | `node scripts/env.mjs production`                                             |

## Let op bij een server

- **De testaccounts horen niet op een openbare server.** `DatabaseSeeder` maakt
  onder meer `admin@example.com` aan, met het wachtwoord `password`. Seed een
  openbare server niet, of verander die wachtwoorden meteen.
- Zet `APP_DEBUG=false`. Met debug aan toont een foutpagina je configuratie.
- Draai de site op https, zodat cookies alleen versleuteld verstuurd worden.
- `.env` komt nooit in git; alleen de templates (`.env.example`,
  `.env.production.example`) staan erin.
