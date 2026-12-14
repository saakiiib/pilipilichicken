# Pili Pili Chicken

A bold, showcase website for **Pili Pili Chicken** — a flame-grilled peri-peri chicken restaurant brand. The site shows off the food, the story and the restaurants. There is **no ordering, no cart and no payment** — it is a brand and menu showcase with visit-us information for every location.

## Pages

- **Home** — hero slider (managed banners), featured menu, offers, story, restaurant preview, gallery and reviews
- **Menu** — the full menu grouped by category, filterable by category and spice level (0–5, mild to inferno)
- **Our Story** — the brand story with stats and values
- **Locations** — every restaurant, each with its own page: address, phone, email, opening hours and map link
- **Gallery** — filterable photo gallery with lightbox
- **Contact** — enquiry form (saved to the admin inbox) plus restaurant contact details

## Admin

Log in at `/login`:

- **Email:** `admin@gmail.com`
- **Password:** `123456` — change this immediately after first login

From the admin panel you can manage:

- Banners, homepage content blocks, menu items and categories
- Locations (address, opening hours, features, map) and the gallery
- Promotions and testimonials
- Contact messages and newsletter subscribers
- Company details, social links, logos and per-page SEO titles/descriptions (Company Details & "Other SEO")

## Running locally

Requirements: PHP 8.2+, Composer, MySQL.

```bash
composer install
# set APP_NAME, APP_KEY and DB_* in .env (database name: pilipilichicken)
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Then open http://127.0.0.1:8000

Demo contact details, addresses and phone numbers are fictional 020/0121/0161 7946 numbers — replace them in the admin panel (Locations / Company Details) before going live.

## Tech

Laravel 12, Blade + Bootstrap 5 frontend with a small custom CSS/JS layer (`public/resources/frontend/css/pilipili.css`, `pilipili.js`), SPA-style page transitions, DataTables + Velzon admin theme, Intervention Image for uploads, and `artesaos/seotools` for SEO meta/OpenGraph.
