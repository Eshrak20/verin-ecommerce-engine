# Ecommerce Engine

Ecommerce Engine is a Laravel backend with a storefront REST API and a Filament admin panel. It covers products and variants, inventory, customer accounts, carts, coupons, checkout, payments, and orders.

**Standout feature — order automation.** Staff can work manually or enable fraud checks and courier booking. A configurable fraud threshold can send risky orders to staff for review.

| Area | Basic ecommerce setup | Ecommerce Engine |
| --- | --- | --- |
| Fulfillment | Staff review orders and arrange shipping manually. | Configurable fraud screening, manual review, and courier booking. |
| Checkout inventory | Checkout uses the current stock count. | Selected cart items reserve stock. Expired online payment reservations release it. |
| Shipping charges | A flat delivery fee per order. | Delivery charges can vary by product and whether the address is inside or outside Dhaka. |

## Install locally

Use PHP 8.4+ with PDO MySQL, Composer, MySQL, and Node.js 22.12+ with npm. Clone the repository, open its directory, and create an empty MySQL database named `ecommerce_engine`.

```bash
cp .env.example .env
composer install
php artisan key:generate
```

Set these values in `.env`. Use your local database credentials and choose a local API token.

```dotenv
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_engine
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
API_TOKEN=your_local_api_token
MAIL_MAILER=log
```

```bash
php artisan migrate --seed
php artisan permissions:sync --apply
php artisan storage:link
npm ci
npm run build
php artisan l5-swagger:generate
php artisan serve
```

Open `/admin` on the local server. The local seed account is `admin@example.com` with password `password`. Use these credentials only on your local test installation. For background payment and automation jobs, run `php artisan queue:work --queue=payments,default` and `php artisan schedule:work` in separate terminals.

## Test the API in Swagger

1. Open `/api/documentation` on the same local server. Click **Authorize** and paste the value of `API_TOKEN` from `.env` into **apiToken**.
2. Open **Home → GET /api/v1/home** or **Products → POST /api/v1/products/search**. Click **Try it out**, then **Execute**. A `200` with an empty catalog is expected before you add products.
3. Run **POST /api/v1/auth/signup** with the sample JSON. Use a new email if you already signed up. Copy the six-digit code from the latest verification email in `storage/logs/laravel.log` into **POST /api/v1/auth/verify-email** and use the same email. A verified account can also use **POST /api/v1/auth/login**.
4. Copy `data.token` from the response into **customerToken** under **Authorize**. Paste the raw token. Run **GET /api/v1/auth/myprofile** to confirm that both credentials work.
5. To try checkout, create an active product with an in-stock variant in the admin panel. Search for the product, open **GET /api/v1/products/{slug}**, and copy a variant ID from `data.variants`. In **Cart and checkout**, add the variant with **POST /api/v1/cart/items**. Copy the cart item's `id` from `data.items` into `cart_item_ids` in **POST /api/v1/orders**. Keep `payment_method` set to `cod` and courier automation off for this local demo. A successful order returns `201`.

If the API returns `401`, check the app token and, for customer endpoints, the bearer token. Regenerate the docs with `php artisan l5-swagger:generate` after editing the OpenAPI definitions.
