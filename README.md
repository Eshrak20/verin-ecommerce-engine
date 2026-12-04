# E-commerce Engine
https://staging-ecom.ilabs360.com/api/documentation
https://staging-ecom.ilabs360.com/database-studio

https://staging-ecom.ilabs360.com/api/documentation
https://staging-ecom.ilabs360.com/database-studio
php artisan db:seed --class=AutomationSettingSeeder

tail -f storage/logs/laravel.log

php artisan l5-swagger:generate
php artisan orders:expire-online-reservations


The backend for an e-commerce platform, built with **Laravel**. It will provide:

- **REST API**: used by the storefront (web and mobile clients).
- **Admin Panel**: built with **Filament**, for managing the catalog, orders, customers and store settings.

> **Status:** 🚧 Early stage. The project is currently a fresh Laravel skeleton. This README describes the planned direction and roadmap, and will be updated as modules are built.

---

## Stock Deducation
## Coupn 

## Table of Contents

- [Tech Stack](#tech-stack)
- [Architecture Overview](#architecture-overview)
- [Module Map](#module-map)
- [Roadmap](#roadmap)
- [Getting Started](#getting-started)
- [Development Workflow](#development-workflow)
- [Project Conventions](#project-conventions)
- [Future Goals](#future-goals)
- [License](#license)

---

## Tech Stack

| Layer            | Technology                                   | Status      |
| ---------------- | -------------------------------------------- | ----------- |
| Language         | PHP 8.3+                                     | ✅ In place |
| Framework        | Laravel 13                                   | ✅ In place |
| Admin Panel      | Filament                                     | ⏳ Planned  |
| API Auth         | Laravel Sanctum (token based)                | ⏳ Planned  |
| Roles/Permissions| spatie/laravel-permission (or Filament Shield)| ⏳ Planned  |
| Media            | spatie/laravel-medialibrary                  | ⏳ Planned  |
| Database         | SQLite (local) → MySQL / PostgreSQL (prod)   | ✅ / ⏳     |
| Queue / Cache    | Database driver (local) → Redis (prod)       | ✅ / ⏳     |
| Testing          | PHPUnit                                      | ✅ In place |
| Code Style       | Laravel Pint                                 | ✅ In place |
| API Docs         | Scribe or Scramble (OpenAPI)                 | ⏳ Planned  |

---

## Architecture Overview

```
                ┌──────────────────────┐        ┌──────────────────────┐
                │  Storefront (Web /   │        │   Admins / Staff     │
                │  Mobile clients)     │        │   (Browser)          │
                └──────────┬───────────┘        └──────────┬───────────┘
                           │ JSON over HTTPS                │
                           ▼                                ▼
                ┌──────────────────────┐        ┌──────────────────────┐
                │   REST API  /api/v1  │        │ Filament Admin /admin│
                │   (Sanctum tokens)   │        │ (session auth + RBAC)│
                └──────────┬───────────┘        └──────────┬───────────┘
                           └───────────────┬────────────────┘
                                           ▼
                           ┌───────────────────────────────┐
                           │  Domain layer (shared)        │
                           │  Models · Actions/Services ·  │
                           │  Policies · Events · Jobs     │
                           └───────────────┬───────────────┘
                                           ▼
                        Database · Queue · Cache · File Storage
```

Key principles:

- **One domain, two entry points.** The API and the admin panel share the same models, policies and business logic (Actions/Services). Controllers and Filament resources stay thin.
- **Versioned API.** All public endpoints live under `/api/v1` so future breaking changes can be introduced as `/api/v2`.
- **Consistent responses.** API output goes through Laravel API Resources, with a standard error format.
- **Async where possible.** Emails, notifications, stock syncs and webhooks run through queued jobs.

---

## Module Map

Planned domain modules and what each covers:

| Module              | Responsibilities                                                                 | API | Admin |
| ------------------- | -------------------------------------------------------------------------------- | :-: | :---: |
| **Auth & Users**    | Customer registration/login, profile, password reset, admin users                | ✅  |  ✅   |
| **Roles & Access**  | Admin roles & permissions (super admin, manager, staff)                          |  –  |  ✅   |
| **Catalog**         | Categories (nested), brands, products, attributes, variants (size/color), SKUs   | ✅  |  ✅   |
| **Media**           | Product images and galleries, category and brand images                          | ✅  |  ✅   |
| **Inventory**       | Stock per variant, low-stock alerts, stock movement history                      |  –  |  ✅   |
| **Pricing**         | Base/sale price, scheduled discounts, tax classes                                | ✅  |  ✅   |
| **Cart & Wishlist** | Guest and authenticated carts, cart merge on login, wishlist                     | ✅  |   –   |
| **Checkout**        | Address selection, shipping method, totals calculation, order placement          | ✅  |   –   |
| **Orders**          | Order lifecycle (pending → paid → shipped → delivered / cancelled / refunded)    | ✅  |  ✅   |
| **Payments**        | Gateway integration (e.g. Stripe, SSLCommerz, bKash, COD), webhooks, refunds     | ✅  |  ✅   |
| **Shipping**        | Zones, methods, rates, tracking numbers                                          | ✅  |  ✅   |
| **Coupons & Promos**| Percentage/fixed coupons, usage limits, validity windows                         | ✅  |  ✅   |
| **Reviews**         | Product ratings and reviews with moderation                                      | ✅  |  ✅   |
| **Customers**       | Customer profiles, address book, order history                                   | ✅  |  ✅   |
| **CMS**             | Banners, sliders, static pages (About, FAQ, Policies)                            | ✅  |  ✅   |
| **Notifications**   | Order emails, admin alerts, (later) SMS/push                                     |  –  |  ✅   |
| **Settings**        | Store info, currency, tax, shipping and payment configuration                    | ✅  |  ✅   |
| **Reports**         | Sales, top products, customer and inventory dashboards                           |  –  |  ✅   |

---

## Roadmap

### Phase 0: Foundation
- [x] Laravel 13 project setup
- [ ] Install Filament and create the admin panel (`/admin`)
- [ ] Install Sanctum and set up the `/api/v1` route group
- [ ] Base API response format, exception handling and API Resources
- [ ] Roles & permissions for admin users
- [ ] CI pipeline (tests + Pint)

### Phase 1: Catalog
- [ ] Categories (nested), brands
- [ ] Products, attributes and variants
- [ ] Product media
- [ ] Inventory and stock tracking
- [ ] Public catalog API: listing, filtering, sorting, search, product detail
- [ ] Filament resources for the catalog

### Phase 2: Customers & Cart
- [ ] Customer auth API (register, login, logout, forgot/reset password)
- [ ] Profile and address book
- [ ] Cart (guest + authenticated, merge on login)
- [ ] Wishlist

### Phase 3: Checkout & Orders
- [ ] Shipping zones, methods and rates
- [ ] Checkout flow and totals calculation (subtotal, discount, tax, shipping)
- [ ] Order placement and order status lifecycle
- [ ] Filament order management (status updates, invoices, notes)
- [ ] Transactional emails (order placed, shipped, delivered)

### Phase 4: Payments
- [ ] Payment gateway abstraction
- [ ] Cash on Delivery
- [ ] Online gateway(s) + webhook handling
- [ ] Refunds

### Phase 5: Marketing & Content
- [ ] Coupons and promotions
- [ ] Product reviews and ratings with moderation
- [ ] CMS: banners, sliders, static pages

### Phase 6: Insights & Hardening
- [ ] Admin dashboard widgets and sales reports
- [ ] API documentation (OpenAPI)
- [ ] Rate limiting, caching and query optimization
- [ ] Activity/audit log for admin actions
- [ ] Production deployment setup (Redis, queue workers, scheduler, backups)

---

## Getting Started

### Requirements

- PHP **8.3+**
- Composer
- Node.js & npm
- SQLite (default for local), or MySQL / PostgreSQL

### Installation

```bash
git clone https://github.com/ilabs360/ecommerce-engine.git ecommerce-engine
cd ecommerce-engine

# Installs dependencies, creates .env, generates the app key,
# runs migrations and builds frontend assets
composer setup
```

Or step by step:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

### Running Locally

```bash
composer dev
```

Once Filament is installed, the admin panel will be available at `http://localhost:8000/admin` and the API at `http://localhost:8000/api/v1`.

---

## Development Workflow

| Task               | Command                     |
| ------------------ | --------------------------- |
| Start dev server   | `composer dev`              |
| Run tests          | `composer test`             |
| Fix code style     | `./vendor/bin/pint`         |
| Run migrations     | `php artisan migrate`       |
| Fresh DB + seed    | `php artisan migrate:fresh --seed` |
| Tail logs          | `php artisan pail`          |

### Branching

- `main`: production-ready code
- `staging`: integration / pre-release testing
- `feature/*`, `fix/*`: short-lived branches merged into `staging` via pull request

---

## Project Conventions

- **Thin controllers.** Business logic lives in `app/Actions` or `app/Services` and is reused by both the API and Filament.
- **Validation** in Form Requests (`app/Http/Requests`).
- **Authorization** through Policies, applied to both API controllers and Filament resources.
- **API output** only through API Resources (`app/Http/Resources`). Never return raw models.
- **Money** stored as integers (minor units, e.g. cents/paisa) to avoid floating-point errors.
- **Enums** for statuses (order status, payment status, etc.) in `app/Enums`.
- **Tests** for every API endpoint (feature tests) and core business logic (unit tests).
- **Code style** enforced with Laravel Pint before every commit.

Planned directory layout:

```
app/
├── Actions/            # Single-purpose business operations (e.g. PlaceOrder)
├── Enums/              # OrderStatus, PaymentStatus, ...
├── Filament/           # Admin panel resources, pages, widgets
├── Http/
│   ├── Controllers/Api/V1/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Policies/
└── Services/           # Payment gateways, shipping, pricing
routes/
├── api.php             # /api/v1 routes
└── web.php
```

---

## Future Goals

Longer-term ideas beyond the initial roadmap:

- **Multi-vendor marketplace:** vendor accounts, vendor dashboards and commission payouts.
- **Multi-language & multi-currency** catalog and pricing.
- **Advanced search** with Laravel Scout (Meilisearch / Typesense).
- **Recommendations:** related products, "frequently bought together", recently viewed.
- **Loyalty & rewards:** points, referral codes, gift cards.
- **Real-time updates:** order status and stock notifications via broadcasting.
- **SMS & push notifications** for order updates.
- **Headless-ready:** a well-documented API that any frontend (Next.js, Nuxt, Flutter, React Native) can use.
- **Webhooks & integrations:** outbound webhooks for ERPs, accounting and courier services.
- **Analytics:** customer segmentation, conversion funnels and cohort reports.

---

## License

This project is licensed under the [MIT license](https://opensource.org/licenses/MIT).
# verin-ecommerce-engine
# verin-ecommerce-engine
# verin-ecommerce-engine
# verin-ecommerce-engine
