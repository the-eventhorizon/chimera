# Chimera CMS

Chimera CMS is a lightweight, extensible content management system built with Laravel. It combines a hierarchical page editor with Blade-based templates and themes, giving developers a structured CMS and content managers a simple browser-based administration interface.

> **Development status:** Chimera CMS is under active development and is not yet recommended for production use.

## Features

- Hierarchical pages with parent/child relationships and generated routes
- Blade page templates and theme selection
- Rich content editing with TipTap
- Public and authentication-protected pages
- Page elements and reusable content blocks
- Site settings and user management
- Tailwind CSS and Flowbite-powered administration UI
- SQLite, MariaDB, MySQL, or PostgreSQL support through Laravel

## Technology stack

| Area | Technology |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Blade, Tailwind CSS, Flowbite, Vite |
| Editor | TipTap |
| Database | SQLite by default; other Laravel-supported databases also available |
| Local development | DDEV, Composer, npm |

## Requirements

- PHP 8.2 or newer
- Composer 2
- Node.js and npm
- A database supported by Laravel

DDEV is included for a reproducible local development environment. Docker must be running to use it.

## Quick start with DDEV

```bash
ddev start
ddev composer install
ddev npm install
ddev artisan key:generate
ddev artisan migrate
ddev npm run dev
```

Open `https://chimera.ddev.site` and register an account to access the administration area.

## Quick start without DDEV

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run dev
```

In a second terminal, start the Laravel server:

```bash
php artisan serve
```

Open `http://localhost:8000`. Configure the `DB_*` values in `.env` before migrating if you do not want to use SQLite.

## Development

```bash
npm run dev       # Start the Vite development server
npm run build     # Create a production asset build
php artisan serve # Start the Laravel development server
php artisan test  # Run the test suite
```

## Documentation

- [Documentation index](DOCUMENTATION_INDEX.md)
- [Quick start guide](QUICK_START.md)
- [CMS feature guide](CHIMERA_CMS_GUIDE.md)
- [Development guide](DEVELOPMENT_GUIDE.md)
- [API integration guide](API_INTEGRATION_GUIDE.md)
- [Testing checklist](TESTING_CHECKLIST.md)

## Project structure

```text
app/                 Application code, CMS bootstrap, models, and controllers
database/            Migrations, factories, and seeders
resources/views/     Admin views, Blade components, and frontend themes
resources/js/        Editor and interface JavaScript
resources/css/       Tailwind and application styles
routes/chimera/      CMS authentication, admin, and frontend routes
public/              Public entry point and static assets
tests/               PHPUnit test suite
```

## Contributing

Contributions are welcome. Before submitting a change, please:

1. Create a focused branch.
2. Follow the existing Laravel, Blade, and JavaScript conventions.
3. Run the relevant tests and asset build.
4. Describe the behavior and motivation clearly in the pull request.

## Security

Please report vulnerabilities privately to [eventhorizon@chimera-cms.com](mailto:eventhorizon@chimera-cms.com). Do not open a public issue for a suspected security vulnerability.

## License

Chimera CMS is free software licensed under the [GNU GPLv3](https://www.gnu.org/licenses/gpl-3.0.html).
