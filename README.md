# Fan Hub Plus

Fan Hub Plus is a Laravel web application for discovering and managing fandom content. It brings content catalogs, fan profiles, community interactions, events, merchandise, and administration tools together in one place.

## Features

- Browse and search fandom content, categories, articles, and FAQs.
- Create an account, manage profiles, and maintain a personal watch list and progress.
- Bookmark and rate content, write notes, and join threaded discussions with reactions.
- Explore events, RSVP, and download event calendar entries.
- Browse merchandise and access member resources.
- Use notifications, feedback, and the authenticated chatbot.
- Admin tools for managing users, content, categories, articles, events, FAQs, merchandise, resources, and site settings.
- Search engine sitemap and robots endpoints.

## Technology

- PHP 8.2+
- Laravel 12
- SQLite by default (configurable for MySQL/MariaDB)
- Blade, Tailwind CSS, Alpine.js, and Vite
- Chart.js for dashboard visualizations

## Requirements

- PHP 8.2 or newer with the PHP extensions required by Laravel (including DOM, PDO, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON, and BCMath).
- Composer 2
- Node.js and npm
- A database supported by Laravel, such as SQLite or MySQL

For Windows development, XAMPP can provide PHP and MySQL. Make sure `php` and `composer` are available in your terminal.

## Local setup

Run these commands from the project root:

```bash
composer install
npm install
```

Create your local environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use `Copy-Item .env.example .env` in place of `cp`.

The example environment uses SQLite. Create the database file if it does not exist:

```bash
touch database/database.sqlite
```

On Windows PowerShell, use `New-Item database/database.sqlite -ItemType File` if needed. Update `.env` if you prefer MySQL, then create the selected database and set its connection values.

Run migrations and build the frontend:

```bash
php artisan migrate
npm run build
```

Start the Laravel development server:

```bash
php artisan serve
```

Open the local URL printed by Artisan. During frontend development, run `npm run dev` in a second terminal instead of `npm run build`.

To run the Composer development stack (server, queue listener, logs, and Vite together), use:

```bash
composer run dev
```

## Database and uploads

Laravel migrations are in `database/migrations`. The repository also contains `fan_hub_plus.sql`, a database export intended for the project's existing deployment workflow. For a fresh development database, migrations are the recommended starting point. Treat database exports as data: review them before sharing or importing, and do not import over a database containing data you need to keep.

User-uploaded files are stored through Laravel's configured filesystem disk. For local development, configure the disk and storage permissions as needed. The production deployment notes describe this project's shared-hosting layout and storage paths.

## Tests

Run the Laravel test suite with:

```bash
php artisan test
```

## Deployment

See [DEPLOYMENT.md](DEPLOYMENT.md) and [DEPLOY-STEPS.md](DEPLOY-STEPS.md) for the project's InfinityFree/shared-hosting deployment workflow. Review all environment values and hosting requirements before deploying.

## Security and configuration

- Never commit `.env`, production credentials, application keys, SMTP passwords, or other secrets.
- Configure environment-specific values in `.env`; `.env.example` is a safe starting point.
- Set `APP_DEBUG=false` in production and use HTTPS.
- Configure a real mail transport if password resets or email notifications are needed.
- Do not expose admin credentials or production database exports in a public repository.

## License

The application is currently marked `MIT` in `composer.json`. Confirm that this license is appropriate for all code and assets in the repository before publishing it publicly.
