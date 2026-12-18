# E-commerce Store

A single-vendor e-commerce application on Laravel 12 with two front doors: a Blade + Livewire storefront and admin panel for the web, and a JWT-protected JSON API for mobile clients.

## Features

- **Storefront** - home page, shop listing, product details, cart, checkout and order confirmation, all Livewire components.
- **Cart** - add and remove items, increment and decrement quantities, and apply coupons. Coupons can carry a usage limit and a one-use-per-customer rule.
- **Checkout and orders** - shipping details are saved against the user, an order and its items are created, the stock is taken inside the same transaction, and the customer lands on a confirmation page.
- **Payments** - Paymob integration in `app/Services/PaymobService.php`: authenticate, register the order, request a payment key, and handle the Paymob callback that marks the order paid. Exposed as `POST /api/order/{order}/pay` (a deprecated `GET` alias still answers) plus `POST /api/paymob/callback`.
- **Customer dashboard** - order history and saved addresses.
- **Admin panel** - Livewire CRUD screens for users, categories, brands, products, orders and coupons, behind a role middleware (`role:admin`).
- **JSON API for mobile** - JWT authentication (`tymon/jwt-auth`) with register, login, current user and logout; cart and order routes for customers; product, category, brand, coupon and order routes for admins.
- **GitHub login** - Laravel Socialite sign-in that finds the user by email or creates one.
- **Repository pattern** - separate interface and repository pairs for the web layer (`app/Interface/Http/...`) and the API layer (`app/Interface/Api/...`), bound in `RepositoryProvider`.

## Stack

| | |
|---|---|
| Language | PHP 8.2+ |
| Framework | Laravel 12 (`laravel/framework ^12.0`) |
| UI | Livewire 3.6, Blade, Bootstrap 5, Tailwind CSS 4, Sass |
| API auth | `tymon/jwt-auth` 2.2, Laravel Sanctum 4 |
| OAuth | Laravel Socialite 5 |
| Web auth | `laravel/ui` 4.6 |
| Build | Vite 7 |
| Database | SQLite by default, MySQL works unchanged |

## Running locally

```bash
git clone https://github.com/Eng-Ahmed-Mostafa/e-commerce-store.git
cd e-commerce-store
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
npm install && npm run dev
php artisan serve
```

Some values the code reads are not in `.env.example` yet, so add them when you need those features:

- `JWT_SECRET` - written by `php artisan jwt:secret` (required by the API).
- `PAYMOB_API_KEY`, `PAYMOB_INTEGRATION_ID`, `PAYMOB_BASE_URL` - used by `PaymobService` for checkout.
- `GITHUB_CLIENT_ID`, `GITHUB_CLIENT_SECRET`, `GITHUB_REDIRECT_URI` - for the GitHub sign-in route.

## What it demonstrates

- Two APIs in one codebase: session-authenticated Livewire pages and a JWT-authenticated JSON API.
- A real payment gateway flow (order registration → payment key → callback) kept behind a service class.
- Repository pattern with separate contracts per layer.
- A complete purchase path from cart to paid order, plus the admin screens that manage the catalogue behind it.
