# My Blog

A personal Laravel application used as a blog, portfolio, and a place to learn and try web application features. The app also contains independently maintained feature modules for a migraine diary, support chat, and module administration.

## Stack

- PHP `^8.4`, Laravel Framework `^13.0`
- MariaDB `11.4` in DDEV
- Node.js `22`, Vite `8`, React `19`, TypeScript, Tailwind CSS, and Livewire `3`
- Sanctum for API authentication; Reverb for broadcasting
- `nwidart/laravel-modules` `^12.0`

Dependency versions are defined in `composer.json`, `package.json`, and `.ddev/config.yaml`.

## Features

- Blog and portfolio pages, localization, registration, login, profile, and account settings.
- Authenticated API for the current user and application bootstrap data.
- Optional modules:
  - **MigraineDiary**: attack diary, dashboard, statistics, dictionaries, and PDF/Excel/email reports.
  - **ModuleManager**: module administration and role-based module access settings.
  - **SupportChat**: support conversations, messages, delivery/read state, and admin tools.

Each module is a separate Git repository, not a Git submodule. The local `Modules/TesstModule` directory is only a development fixture. React module entry points are collected during Vite configuration from enabled modules that contain `resources/ts/index.ts`.

## Local setup with DDEV

Requirements: Git, Docker Desktop, DDEV, Node.js support through DDEV, and GNU Make (or run the equivalent commands directly).

Clone the host repository, then clone each module repository you need into its matching directory:

```sh
git clone https://github.com/mikitosina1/my_blog.git
cd my_blog
git clone https://github.com/mikitosina1/migraine_diary.git Modules/MigraineDiary
git clone https://github.com/mikitosina1/module_manager.git Modules/ModuleManager
git clone https://github.com/mikitosina1/support_chat.git Modules/SupportChat
```

Initialize and build the local application:

```sh
make setup
ddev launch
```

`make setup` starts DDEV, creates `.env` from `.env.example` only when needed, installs Composer and npm dependencies, generates `APP_KEY` only when it is missing, creates the public storage link, runs migrations, and builds frontend assets. Composer and npm lockfiles are ignored by this repository, so dependency versions are resolved from the declared constraints on install. Set `APP_URL` in `.env` to the project's HTTPS URL (for this DDEV config: `https://test.ddev.site`) before using the app; this also keeps generated storage URLs on HTTPS. Configure mail or other external services as needed.

To enable a module that is present but disabled, use `ddev artisan module:enable <ModuleName>`. Module status is stored in `modules_statuses.json`. Rebuild after changing module frontend files or enabled-module status with `make npm-build`.

## Frontend and broadcasting

The host Vite build collects the application entry points and enabled module assets. A module is added to the React registry when it has `resources/ts/index.ts` and is enabled. Build from the host root so Vite can regenerate `resources/ts/app/generated/modules.ts`:

```sh
make npm-build
```

DDEV runs Laravel Reverb as a web-container daemon and exposes it through the configured DDEV ports. Broadcasting settings are in `.env.example` and `config/broadcasting.php`; local Reverb settings should be kept aligned with the DDEV hostname and exposed port.

## API

Core API routes are in `routes/api.php`:

| Method | Endpoint | Purpose | Access |
| --- | --- | --- | --- |
| `GET` | `/api/v1/me` | Current authenticated user | `auth:sanctum` |
| `PATCH` | `/api/v1/me` | Update profile | `auth:sanctum` |
| `DELETE` | `/api/v1/me` | Delete account | `auth:sanctum` |
| `GET` | `/api/v1/app/bootstrap` | Client bootstrap data | `web` middleware |

Module API endpoints are listed in each module README. To inspect the routes actually registered by the host, run `ddev artisan route:list`.

## Useful commands

```sh
make start
make composer
make npm-install
make migrate
make npm-dev
make npm-build
make clear-cache
ddev artisan route:list
ddev artisan test
ddev exec ./vendor/bin/pint
```

See `Makefile` for all targets. `make clean` clears Laravel caches only; it does not remove installed dependencies or application data.

## Without DDEV

Use PHP `8.4`, Composer 2, Node.js `22`, and MariaDB `11.4` (or a compatible configured database). Clone required modules as described above, configure `.env`, then run:

```sh
composer install
npm install
php artisan key:generate
php artisan storage:link
php artisan migrate
npm run build
```

Serve the `public/` directory through a configured web server. Configure queues, scheduler, HTTPS, storage permissions, mail, and Reverb for the deployment environment as required. Do not expose debug settings or development credentials in production.
