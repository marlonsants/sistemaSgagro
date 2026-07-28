# Repository Guidelines

## Project Structure & Module Organization

This is a Laravel 5.3 application. Application code lives in `app/`, with HTTP middleware in `app/Http/Middleware`, mail classes in `app/Mail`, and Eloquent models in `app/Model`. Define web routes in `routes/web.php`; keep the legacy `routes/web_old.php` unchanged unless deliberately maintaining historical behavior. Blade templates are under `resources/views/`, grouped by site area (for example, `usuarios/administradores`). Front-end source is in `resources/assets/js` and `resources/assets/sass`; compiled public files belong in `public/`. Database migrations, factories, and seeders are in `database/`; tests are in `tests/`.

## Build, Test, and Development Commands

- `composer install` installs the PHP dependencies (PHP 5.6.4+ is required).
- `copy .env.example .env` then `php artisan key:generate` prepares local configuration.
- `php artisan serve` starts the Laravel development server.
- `php artisan migrate` applies database migrations; use a configured local database.
- `npm install` installs the Gulp/Elixir asset toolchain.
- `npm run dev` watches and rebuilds Sass and JavaScript; `npm run prod` creates production assets.
- `vendor\bin\phpunit` runs the PHPUnit suite using `phpunit.xml`.

## Coding Style & Naming Conventions

Follow the surrounding Laravel/PHP style: four-space indentation, braces on the same line, and `StudlyCase` class names. Keep namespaces under `App\\`. Use descriptive controller, middleware, and mail class names; retain existing Portuguese domain terminology where it represents a business concept. Name Blade files in lowercase with underscores when extending current areas (for example, `listar_avaliadores.blade.php`). Keep route, view, and model changes focused on the same feature.

## Testing Guidelines

Tests extend `tests/TestCase.php` and PHPUnit discovers files ending in `Test.php` under `tests/`. Name test methods `test...` and cover changed routes, authorization, and persistence behavior. PHPUnit is configured with `APP_ENV=testing`, array cache/session drivers, and synchronous queues. Add or update tests with each behavior change and run `vendor\bin\phpunit` before submitting.

## Commit & Pull Request Guidelines

This checkout has no committed history, so no repository-specific commit convention is established. Use short, imperative subjects such as `Add evaluator assignment validation`. Keep commits scoped to one logical change. Pull requests should explain the user-facing impact, list database or configuration changes, link the relevant issue when available, include test results, and attach screenshots for Blade or asset changes.

## Security & Configuration

Do not commit `.env`, credentials, API keys, or generated logs. Document any new required environment variable in the pull request and provide a safe example value in `.env.example` when that file is available.
