# Support Desk

[![CI](https://github.com/esau3728/support-desk/actions/workflows/ci.yml/badge.svg)](https://github.com/esau3728/support-desk/actions/workflows/ci.yml)

A small support ticket app built with Laravel 13. Agents answer tickets in the browser, other systems create them through a REST API or a signed webhook.

It is small enough to read in one sitting, and shows how the usual parts of a Laravel app fit together: form requests, enums, view components, API resources, token abilities, rate limits and feature tests. The charts are plain SVG, drawn on the server without a chart library.

![The dashboard: tickets waiting for an answer, two charts and the latest tickets](docs/dashboard.png)

## Screenshots

<table>
  <tr>
    <td width="50%"><img src="docs/tickets.png" alt="The ticket list with search and filters for status, priority and channel"><br>Search and filter tickets</td>
    <td width="50%"><img src="docs/ticket.png" alt="A ticket with a customer message, an internal note and a reply"><br>Reply, or leave a note only the team sees</td>
  </tr>
  <tr>
    <td><img src="docs/new-ticket.png" alt="The form for a new ticket"><br>Add a ticket by hand</td>
    <td><img src="docs/dashboard-dark.png" alt="The dashboard in dark mode"><br>Dark mode</td>
  </tr>
</table>

On a phone, the sidebar becomes a menu:

<p>
  <img src="docs/phone-dashboard.png" width="32%" alt="The dashboard on a phone">
  <img src="docs/phone-menu.png" width="32%" alt="The menu open on a phone">
  <img src="docs/phone-ticket.png" width="32%" alt="A ticket on a phone">
</p>

## Run it

You need PHP 8.3 or newer and [Composer](https://getcomposer.org). The database is a SQLite file, so there is no server to set up, and there is no Node.js build.

```bash
git clone https://github.com/esau3728/support-desk.git
cd support-desk
composer setup
php artisan serve
```

Open http://127.0.0.1:8000 and log in with `agent@example.com` / `password`.

`composer setup` installs the packages, creates `.env` and the database, and adds demo data.

## Use the API

Create a token. Tokens are read-only unless you add `--write`, and expire after 90 days unless you set `--days`.

```bash
php artisan support:token agent@example.com --write
```

```bash
curl http://127.0.0.1:8000/api/tickets \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"customer_name": "Demo", "subject": "Help", "body": "My webhook fails"}'
```

| Method | Path | Needs |
|---|---|---|
| GET | `/api/tickets` | Token with `tickets:read` |
| POST | `/api/tickets` | Token with `tickets:write` |
| POST | `/api/webhooks/messages` | Signature, see below |

`customer_name`, `subject` and `body` are required. `customer_email` and `priority` (`low`, `normal` or `high`) are optional.

## Send a webhook

The webhook is off until `SUPPORT_WEBHOOK_SECRET` is set in `.env`. The sender signs the timestamp and the raw request body with that secret:

```bash
SECRET="the value from .env"
BODY='{"external_id": "msg-1", "customer_name": "Demo", "subject": "Help", "body": "Hello"}'
TIME=$(date +%s)
SIGNATURE=$(printf '%s.%s' "$TIME" "$BODY" | openssl dgst -sha256 -hmac "$SECRET" | sed 's/^.* //')

curl http://127.0.0.1:8000/api/webhooks/messages \
  -H "Content-Type: application/json" \
  -H "X-Webhook-Timestamp: $TIME" \
  -H "X-Webhook-Signature: sha256=$SIGNATURE" \
  -d "$BODY"
```

`external_id` is the sender's own ID for the message. Sending the same one again returns the existing ticket instead of creating a second one.

## Security

| Risk | What the app does | Where |
|---|---|---|
| Stolen API tokens | Stored as hashes, limited by ability, and they expire | [`CreateApiToken`](app/Console/Commands/CreateApiToken.php) |
| Forged, changed or replayed webhooks | HMAC-SHA256 signature over the timestamp and body, rejected after 5 minutes | [`VerifyWebhookSignature`](app/Http/Middleware/VerifyWebhookSignature.php) |
| Password guessing | Login is limited per account and per IP address | [`AppServiceProvider`](app/Providers/AppServiceProvider.php) |
| Scripts injected through ticket text | All output is escaped, and a Content Security Policy blocks inline scripts | [`SecurityHeaders`](app/Http/Middleware/SecurityHeaders.php) |
| Fields exposed or changed by accident | Input is validated in form requests, and API output is an explicit list | [`Requests`](app/Http/Requests), [`TicketResource`](app/Http/Resources/TicketResource.php) |
| Demo login on a live server | The seeder does nothing in production | [`DatabaseSeeder`](database/seeders/DatabaseSeeder.php) |

Every agent can see and change every ticket. There are no roles.

## Where things are

```
app/
  Console/Commands/   Create agents and API tokens
  Enums/              Status, priority and channel
  Http/
    Controllers/      Browser pages, with Api/ and Auth/ beside them
    Middleware/       Webhook signature and security headers
    Requests/         Validation rules
    Resources/        The shape of API responses
  Models/             Ticket, Reply, User
  Support/            Ticket filters, and the numbers for the sidebar and charts
  View/Components/    The sidebar
public/               Styles, font and the light/dark switch, no build step
resources/views/      Blade pages and components
tests/Feature/        Tests, grouped like the controllers
```

## Tests

```bash
composer test   # PHPUnit
composer lint   # code style (Pint) and static analysis (Larastan)
```

GitHub Actions runs both on every push, on PHP 8.3, 8.4 and 8.5.

## Put it online

Set these in `.env` on the server:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
```

Then create the tables and your first agent. The command asks for a password.

```bash
php artisan migrate --force
php artisan support:agent "Your Name" you@example.com
```

The app creates only `https` links in production, so the server needs a certificate.

## Contributing and license

Use it, change it and share it however you like, under the [MIT license](LICENSE). The Inter font in `public/fonts` has its own [open license](public/fonts/LICENSE.txt). Improvements are welcome, see [CONTRIBUTING.md](CONTRIBUTING.md).
