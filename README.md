# Egg shop web app

A small farm shop for free-range eggs. A visitor can read the welcome page, choose one of three boxes, change quantities in a session cart, and place a one-off order without an account. Card payment is not part of this app.

## Stack

- PHP 8.3 and Laravel 13
- Blade templates
- Tailwind CSS 3, built with Vite
- Alpine.js for the mobile menu, the cart total, and the questions list
- MySQL for orders in the local shop database. Laravel migrations also run on SQLite, which is what `.env.example` and the test suite use
- Laravel Breeze (Blade) for optional registration, login, and profile pages. Checkout does not require an account

## What the shop does

The catalog is a static list in `App\Catalog\EggPackageCatalog`, not a database table:

| Package | Eggs | Price |
| --- | --- | --- |
| Standard package | 30 | 950 RSD |
| Family package | 60 | 1800 RSD |
| Maxi package | 90 | 3400 RSD |

The cart lives in the Laravel session (`App\Cart\SessionCart`). Changing a quantity updates the line and the total in the browser, then saves the new quantity with the cart form.

Placing an order asks for a name, phone, address, and an optional note. Payment is one of two choices: cash on delivery, or a confirmation call before the eggs leave the farm. There is no card form. The order is stored with a random public reference, the cart is cleared, and the confirmation page is shown at `/orders/{reference}`.

Copy on the site says delivery is free in Novi Sad and the surrounding area. The farm is in Gospođinci. There is no delivery-zone engine, subscription checkout, or admin panel yet. The welcome page describes subscriptions as a later step.

## Language

Serbian is the default locale (`APP_LOCALE=sr`) and English is the fallback. English strings in the templates are the translation keys. Serbian copy lives in `lang/sr.json` and `lang/sr/`. A session value switches the locale through `GET /locale/{locale}`. The switcher is in the header.

## Look

Headings use Trirong and body text uses Figtree, both loaded from Bunny Fonts. The palette is olive, leaf green, yolk yellow, soil brown, and cream, defined in `tailwind.config.js`. The header and footer use the hen logo in `public/images/logo.png`. The browser tab uses the nest icon in `public/favicon.png`.

## Run it locally

You need PHP 8.3, Composer, and Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

For MySQL, set `DB_CONNECTION=mysql` and the database name, user, and password in `.env`, and create that database first. Leave the SQLite default if you only want a local file database.

```bash
php artisan migrate
npm install
npm run dev
php artisan serve
```

Open the URL printed by `php artisan serve` (usually `http://127.0.0.1:8000`). Keep `npm run dev` running so Vite serves the CSS and JavaScript. `.env` stays on your machine; it is listed in `.gitignore`.

```bash
php artisan test
```
