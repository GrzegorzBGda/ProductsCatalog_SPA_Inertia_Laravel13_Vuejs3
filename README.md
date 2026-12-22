# Product Catalog

Portfolio demo of a private product catalog. After signing in, each user manages their own list of products: add items, assign a category, and keep price and weight up to date.

The app is a single-page experience built with Laravel, Inertia.js, and Vue 3. Pages are rendered on the client, while routing, validation, and persistence stay on the server.

## Features

- Registration, login, password reset, and profile management
- Per-account product list (search results never include another user's items)
- Full product CRUD: name, brand, category, price, weight, and description
- Search by product name, brand, or category, with a short debounce
- Sorting by ID, name, category, price, or weight
- Pagination with a selectable page size (`5`, `10`, `25`, `50`)
- Responsive product list: table on desktop, stacked cards on smaller screens
- Server-side validation with inline form errors
- Flash messages after create, update, and delete
- Prices stored as integer cents and shown as formatted amounts

## Tech stack

| Layer | Tools |
| --- | --- |
| Backend | PHP 8.3, Laravel 13 |
| Frontend | Vue 3, Inertia.js 2, Tailwind CSS |
| Build | Vite |
| Database | MySQL |
| Auth scaffolding | Laravel Breeze |
| Named routes in JS | Ziggy |
| Tests | PHPUnit, Inertia assertions |

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL (XAMPP is enough for local use)

## Getting started

1. Clone the repository and install PHP dependencies:

```bash
git clone https://github.com/GrzegorzBGda/spa_inertia.git
cd spa_inertia
composer install
```

2. Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, use `Copy-Item .env.example .env` instead of `cp`.

3. Create a MySQL database named `laravel_spa` (or change `DB_DATABASE` in `.env`). The default local settings match a typical XAMPP install: host `127.0.0.1`, user `root`, empty password.

4. Run migrations and seed sample categories. Categories are required before you can add products:

```bash
php artisan migrate --seed
```

Seeding also creates sample users and products. Those products belong to the seeded accounts, so a newly registered user starts with an empty catalog and the shared category list.

5. Install frontend dependencies and start the app:

```bash
npm install
composer run dev
```

Open [http://localhost:8000](http://localhost:8000), register an account, and go to **Manage products**.

If you serve the project through Apache instead of `php artisan serve`, point the virtual host (or XAMPP document root) at the `public` directory.

## Tests

Feature tests cover product listing, search, sorting, pagination, and store validation. They run against an in-memory SQLite database.

```bash
composer test
```

## Project layout

```
app/
  Http/Controllers/ProductController.php   Product CRUD, search, sort, pagination
  Http/Requests/                           Store and update validation
  Http/Resources/                          API-shaped props for Inertia pages
  Models/Product.php                       Category and user relations, price in cents
resources/js/
  Pages/Product/                           Index, create, edit, show
  Pages/Welcome.vue                        Public landing page
  Components/Pagination.vue
database/
  migrations/                              Users, categories, products
  seeders/DatabaseSeeder.php               Sample categories, users, and products
tests/Feature/                             Product index and store tests
```

## Demo notes

This repository is a portfolio sample, not a production catalog. It focuses on authenticated CRUD, list filtering, and a responsive Inertia/Vue UI on top of Laravel.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
