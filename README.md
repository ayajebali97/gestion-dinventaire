# Inventory Management System (Laravel)

Web application and REST API to manage products, categories, suppliers, stock levels, and stock movements. Built with **Laravel 10**, **Blade**, **Tailwind CSS**, **Vite**, **Laravel Breeze** (session auth for the UI), and **Laravel Sanctum** (token auth for the API).

---

## Requirements

- PHP 8.1+
- Composer
- Node.js 18+ and npm
- MySQL 8 (or MariaDB) — e.g. XAMPP

---

## Quick start

```bash
cp .env.example .env
php artisan key:generate
```

Configure `.env` (MySQL example):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_inventaire
DB_USERNAME=root
DB_PASSWORD=
```

Create the database, then:

```bash
composer install
npm install
npm run build
php artisan migrate:fresh --seed
php artisan serve
```

- **Web UI:** `http://127.0.0.1:8000` → redirects to login; after login, dashboard is `/dashboard`.
- **API base URL:** `http://127.0.0.1:8000/api` (protected routes need a `Bearer` Sanctum token).

Seeded web user (`DatabaseSeeder`): **admin@inventory.com** / **password** (from `UserFactory`).

---

## Architecture (MVC)

| Layer | Role |
|--------|------|
| **Routes** | `routes/web.php` (Blade + Breeze), `routes/api.php` (JSON + Sanctum), `routes/auth.php` (Breeze) |
| **Controllers** | `App\Http\Controllers\Web\*` (inventory UI), `App\Http\Controllers\Api\*` (REST), `Auth\*`, `ProfileController` |
| **Models** | `App\Models\*` — Eloquent entities and relationships |
| **Views** | `resources/views` — Blade layouts and pages |
| **Services** | `App\Services\StockLedgerService` — transactional stock updates |

---

## Controllers

### Web — inventory (`App\Http\Controllers\Web`)

| Controller | Purpose |
|------------|---------|
| `DashboardController` | Dashboard metrics, low-stock alerts, recent movements |
| `ProductController` | CRUD products (Blade forms) |
| `CategoryController` | CRUD categories |
| `SupplierController` | CRUD suppliers |
| `StockLevelController` | Read-only “stocks” overview (quantities vs thresholds) |
| `StockMovementController` | List movements, create movement (uses `StockLedgerService`) |
| `ReportController` | Reports page (aggregates) |

### API — REST (`App\Http\Controllers\Api`)

| Controller | Purpose |
|------------|---------|
| `AuthController` | Register, login, profile, logout (Sanctum tokens) |
| `CategoryController` | `apiResource` categories |
| `ProductController` | `apiResource` products + `GET products/low-stock` |
| `SupplierController` | `apiResource` suppliers |
| `StockMovementController` | Movements, add/remove shortcuts, reports JSON |

### Other

| Controller | Purpose |
|------------|---------|
| `ProfileController` | Breeze profile edit / password / delete account |
| `App\Http\Controllers\Auth\*` | Login, register, password reset, verification (Breeze) |

---

## Database

Migrations live in `database/migrations/`. Main business tables (order matters for foreign keys):

| Migration | Table | Notes |
|-----------|--------|--------|
| `2026_01_24_212705_create_suppliers_table` | `suppliers` | name, email, phone, address |
| `2026_01_24_212706_create_categories_table` | `categories` | name (unique), description |
| `2026_01_24_212707_create_products_table` | `products` | name, description, price, `quantity`, `minimum_stock_level`, `category_id`, optional `supplier_id` |
| `2026_01_24_212708_create_stock_movements_table` | `stock_movements` | `product_id`, optional `supplier_id`, `type` (`entry` / `exit`), `quantity`, `reason` |

Laravel defaults: `users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`.

### Model relationships

- **Category** `hasMany` **Product**
- **Supplier** `hasMany` **Product**, `hasMany` **StockMovement**
- **Product** `belongsTo` **Category**, `belongsTo` **Supplier** (optional), `hasMany` **StockMovement**
- **StockMovement** `belongsTo` **Product**, `belongsTo` **Supplier** (optional)

Stock on hand is stored on **`products.quantity`**. Movements are logged in **`stock_movements`**; updates go through **`StockLedgerService`** (transaction + row lock + `increment`/`decrement`).

---

## Web routes (`routes/web.php`)

All inventory routes are behind `auth` middleware.

| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | `/` | — | Redirect: guest → login, user → dashboard |
| GET | `/dashboard` | `dashboard` | `Web\DashboardController@index` |
| CRUD | `/products` | `admin.products.*` | `Web\ProductController` |
| CRUD | `/categories` | `admin.categories.*` | `Web\CategoryController` |
| CRUD | `/suppliers` | `admin.suppliers.*` | `Web\SupplierController` |
| GET | `/stocks` | `admin.stocks.index` | `Web\StockLevelController@index` |
| GET/POST | `/stock-movements`, `/stock-movements/create` | `admin.stock-movements.*` | `Web\StockMovementController` |
| GET | `/reports` | `admin.reports.index` | `Web\ReportController@index` |
| — | `/profile` | `profile.*` | Breeze `ProfileController` |

Logout and other auth routes: `routes/auth.php`.

---

## API routes (`routes/api.php`)

Prefix: `/api`. Public: `POST /api/auth/register`, `POST /api/auth/login`.  
All other endpoints below use `auth:sanctum`.

- **Auth:** `GET auth/profile`, `POST auth/logout`
- **Resources:** `categories`, `products`, `suppliers` (REST)
- **Products:** `GET products/low-stock` (declared before `products/{id}`)
- **Stock movements:** `index`, `store`, `show`; plus `POST stock-movements/add`, `POST stock-movements/remove`, `GET stock-movements/product/{product}`
- **Reports:** `reports/low-stock`, `reports/stock-by-category`, `reports/inventory-value`, `reports/movement-summary`

---

## Views (`resources/views`)

| Path | Role |
|------|------|
| `layouts/saas.blade.php` | Main authenticated shell: sidebar, navbar, footer, `@yield('content')` + Breeze `$slot` |
| `layouts/guest.blade.php` | Login / register layouts |
| `components/sidebar.blade.php` | Left navigation |
| `components/navbar.blade.php` | Top bar, user menu, stock alerts |
| `components/flash.blade.php` | Success / error messages |
| `dashboard.blade.php` | Dashboard |
| `products/*`, `categories/*`, `suppliers/*` | CRUD screens |
| `stocks/index.blade.php` | Stock levels overview |
| `stock-movements/*` | Movement list + form |
| `reports/index.blade.php` | Reports |
| `auth/*` | Breeze authentication views |
| `profile/*` | Profile settings |

`App\View\Components\AppLayout` renders `layouts.saas` (used by Breeze profile with `<x-app-layout>`).

---

## Seeders

`database/seeders/DatabaseSeeder.php` calls:

- `CategorySeeder`
- `SupplierSeeder`
- `ProductSeeder`

Plus user **admin@inventory.com** (password `password`).

---

## Front-end assets

- **Tailwind** + **Vite**: `resources/css/app.css`, `resources/js/app.js` (Alpine.js via Breeze), `resources/js/bootstrap.js` (axios + CSRF).
- Build: `npm run dev` or `npm run build`.

---

## Optional improvements

- API route name prefix `api.*` to avoid any name collision with web `admin.*`.
- Form Request classes for larger validation blocks.
- Feature tests for `StockLedgerService` and API endpoints.

---

## License

MIT (same as Laravel skeleton).
