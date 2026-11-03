# SF Enterprise

Website and online store for SF Enterprise, a battery marketer in Bangladesh (Pollo Supreme, Nexcell, China Power Man, VOXA).

Built with Laravel 13 and PHP 8.3. Public site in Blade with hand-written CSS and the Alpine.js CSP build (no front-end build step). Admin panel on Tabler.

## Features

- Battery catalogue by category, brand and capacity, with compare, wishlist and product galleries
- Cart and checkout with cash on delivery or bank transfer, electrolyte option per battery, order tracking and printable invoices
- Admin switches: hide all prices, and turn the dealer system on or off
- Find a Dealer by district and thana, online dealership applications
- Careers (job posts, applications with CV upload), Notice Board, photo gallery, leadership messages
- Admin: products, orders, call center, couriers, dealers, settings, roles and permissions

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# set the DB_ values, SEED_ADMIN_EMAIL and SEED_ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8080
```

Change the seeded admin password after the first login.

## Not in this repository

`.env`, databases and dumps, uploaded files, CVs and dealer documents, and backups are kept out of git on purpose. Production secrets live only in the server's `.env`.

Developed by Fara IT Fusion Ltd.
