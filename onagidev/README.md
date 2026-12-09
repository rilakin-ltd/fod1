<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## FOD landing vs FODM marketplace

This app serves two surfaces from one Laravel codebase:

| Surface | Production domain | Views | Routes |
|--------|-------------------|-------|--------|
| FOD landing | `www.onagidev.net` | `resources/views/landingpage/` | `routes/landing.php` |
| FODM marketplace | `onagidev.net` | `resources/views/marketplace/` | `routes/marketplace.php` |

Configure in `.env` (see `.env.example`):

- **Production:** `DOMAIN_ROUTING=true`, `LANDING_DOMAIN`, `MARKETPLACE_DOMAIN`, `LANDING_URL`, `MARKETPLACE_URL`
- **Local (single host / XAMPP):** `DOMAIN_ROUTING=false` — landing at `/`, marketplace at `/marketplace`

Marketplace config: `config/marketplace.php`. Domain URLs: `config/domains.php`.

Controllers live under `app/Http/Controllers/Marketplace/`.

### HostPinacle / cPanel deploy (Git button)

The repo includes **`.cpanel.yml`** at the **Git repo root** (`fod1/`, not only `onagidev/`). cPanel runs `deployment.tasks` only when you **Deploy**, not when you pull.

**Two steps every release (Pull or Deploy tab):**

1. **Update from Remote** — downloads new commits from GitHub (code only).
2. **Deploy HEAD commit** — runs `.cpanel.yml`: `composer install`, **`migrate --force`**, catalogue validate, `optimize`.

If **Deploy HEAD commit** is missing or disabled: add `.cpanel.yml` at repo root, push to GitHub, ensure a clean working tree (no uncommitted edits on the server clone).

1. In **Git → Manage**, copy **Repository Path** (e.g. `/home6/onagidev/repositories/fod1`).
2. Edit **`fod1/.cpanel.yml`**: `DEPLOYPATH=<that path>/onagidev`.
3. Create **`.env`** on the server under `…/onagidev/` before the first deploy.
4. After deploy, check **`storage/logs/cpanel-deploy.log`** on the server for timestamps.

### Phase 1 (foundation)

After configuring `.env` and database:

```bash
php artisan migrate
php artisan db:seed
```

This seeds all 47 Kenyan counties, marketplace categories, platform settings, and an admin user (`admin@onagidev.net` / `password` — change in production).

Marketplace auth: register, login, account, and seller onboarding (`/seller/onboarding`) with real `seller_profiles` and public shop URLs at `/shops/{slug}`.

### Phase 2 (listings)

- `listings` + `listing_images` tables, public catalog, search/filters on `/products`
- Seller listing CRUD: `/seller/listings` (draft, submit, images, mark sold)
- Admin moderation: `/admin/listings/pending` (admin account only)
- Demo data: `seller@onagidev.net` / `password` with sample published listings

Run once for uploads:

```bash
php artisan storage:link
```

### Phase 3 (communication)

- Product enquiries: one inbox thread per buyer + seller (new products add a listing card in the same chat)
- Inbox for buyers and sellers (`/inbox`, thread replies, archive)
- Unread counts in header and mobile nav
- Saved/favourite listings (`/saved`)
- Logged-in buyers see seller phone when the seller allows public phone display; WhatsApp when configured

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
