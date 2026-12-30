# Domain Manager

A Laravel application that keeps track of internet domains: where each one is registered, when it expires and which ones need attention now.

![Domain list with calculated status](docs/screenshots/domains.png)

| Overview | On a phone, in Portuguese |
| --- | --- |
| ![Overview with the next domains to expire](docs/screenshots/dashboard.png) | <img src="docs/screenshots/mobile.png" alt="Domain list on a phone" width="240"> |

## The problem

Agencies and small companies register domains with several providers. A forgotten renewal takes a website and its email offline. This project gathers the dates in one place and warns before they arrive.

## Features

- Domains with company, expiration date and a status calculated from the date.
- Overview with totals and the next domains to expire.
- Search by domain or company, combined with a status filter.
- Daily email to administrators 30, 7, 1 and 0 days before the expiration.
- Registration of the companies where domains are hosted. A company in use cannot be deleted.
- Two roles: operators manage domains and companies; administrators also manage users.
- Interface in Portuguese and English, for desktop and phone.

## Technology

PHP 8.3+, Laravel 12, Blade, Alpine.js, Tailwind CSS 3, Vite 7, SQLite or MySQL, PHPUnit, Pint, Docker and GitHub Actions.

## Architecture

```mermaid
flowchart LR
    Browser --> Routes["Routes<br/>auth, roles, locale"]
    Routes --> Requests["Form requests<br/>validation"]
    Requests --> Controllers
    Controllers --> Models["Domain, Company, User"]
    Models --> DB[(SQLite or MySQL)]
    Scheduler["Scheduler<br/>domains:remind"] --> Models
    Scheduler --> Mail
```

- `Domain::currentStatus()` and the `withStatus` scope share one rule: the date decides, and only "pending" is stored by a person. The original `status` column remains filled, with its original values, for existing databases.
- Form requests validate and normalise the input. A pasted `https://Example.com/page` is saved as `example.com`.
- Controllers stay short and the reminder is an Artisan command, so both are covered by feature tests.

## Run locally

You need PHP 8.3 or newer, Composer and Node.js 22.

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Open <http://localhost:8000>. The seeder adds fictional domains and two accounts with the password `password`: `admin@example.com` and `operator@example.com`. Do not run it in production.

To create a real administrator, or promote an existing user:

```bash
php artisan app:create-admin you@example.com
```

## Run with Docker

```bash
SEED_DEMO_DATA=true docker compose up --build
```

Open <http://localhost:8080>. Compose also starts the scheduler that sends the reminders. Data stays in the `app-data` volume.

## Configuration

| Variable | Purpose | Default |
| --- | --- | --- |
| `DB_CONNECTION` and `DB_*` | Database | SQLite |
| `ALLOW_REGISTRATION` | Lets visitors create their own account | `false` |
| `REMINDER_DAYS` | Days before the expiration that trigger an email | `30,7,1,0` |
| `MAIL_*` | Email server. The default only writes messages to the log | `log` |

Without Docker, reminders need the Laravel scheduler in cron:

```cron
* * * * * cd /path/to/project && php artisan schedule:run
```

`php artisan domains:remind` sends the reminders of the day immediately.

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

The tests use an in-memory database. GitHub Actions runs them on two PHP versions, builds the assets, audits the dependencies and starts the Docker image.

## Security and privacy

- Passwords are hashed, sessions change at login and end at logout, and login is limited to five failures per minute.
- Every form has CSRF protection and server-side validation.
- Public registration is off by default, because every account can see and edit all domains.
- Nobody can remove the last administrator.
- Demo data uses the reserved `.example` extension.

## Known limitations

- Expiration dates are typed by hand; the application does not query WHOIS or RDAP.
- A reminder is not sent later if the scheduler was off on that day.
- There is no password recovery page.

## Roadmap

- Fill the expiration date through RDAP.
- Password recovery by email.
- Import and export of domains in CSV.

## Author

[Brayan Wosch](https://github.com/Woschbrayan)
