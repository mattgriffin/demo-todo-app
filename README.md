# Todo App

A single-user todo app built to demonstrate [driver.js](https://driverjs.com/) context-aware onboarding tours. The app is structured as Folders → Lists → Items, with a guided tour on each view that auto-starts on first visit and can be restarted at any time via the **?** button.

## Stack

- **PHP 8.4** / **Laravel 13**
- **Vue 3** (TypeScript) + **Inertia.js v3** (SPA, no separate API)
- **Tailwind CSS v4** + **shadcn-vue**
- **SQLite** (sessions, cache, and queue also use SQLite)
- **Docker** — three services: PHP-FPM, nginx, Node/Vite

## Prerequisites

- [Docker](https://docs.docker.com/get-docker/) and Docker Compose

## Setup

### 1. Clone and configure environment

```bash
git clone <repo-url>
cd todo-app
cp .env.example .env
```

### 2. Start Docker services

```bash
docker compose up -d --build
```

This starts:
| Service | Host port | Purpose |
|---------|-----------|---------|
| nginx   | 8081      | Serves the app |
| node    | 5174      | Vite dev server with HMR |
| app     | —         | PHP-FPM |

### 3. Install PHP dependencies

```bash
docker compose exec app composer install
```

### 4. Generate application key

```bash
docker compose exec app php artisan key:generate
```

### 5. Run database migrations

```bash
docker compose exec app php artisan migrate
```

### 6. Open the app

Visit [http://localhost:8081](http://localhost:8081)

## driver.js Tours

Tours are implemented entirely in [resources/js/pages/Index.vue](resources/js/pages/Index.vue) using driver.js — no backend required.

| View | Tour | Trigger |
|------|------|---------|
| Home | Overview of folders | Auto-starts on first visit |
| Folder | How to create a list | Auto-starts on first visit |
| List | How to add and complete items | Auto-starts on first visit |

- First-visit state is tracked via `localStorage`
- Click the **?** button on any view to restart that view's tour
- To reset all tours: `localStorage.clear()` in the browser console

## Stopping the app

```bash
docker compose down
```

To also remove the named `node_modules` volume:

```bash
docker compose down -v
```
