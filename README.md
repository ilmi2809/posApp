# posApp: POS & Inventory System for a Building Material Store

A web-based Point of Sale (POS) and inventory management system for a building material store. Cashiers process sales, stock admins manage incoming stock, and a superadmin manages master data, user privileges, and reports.

## Features

### Authentication & Role-Based Access Control
- Three roles: **Superadmin**, **Admin Stock**, and **Kasir** (cashier)
- Granular privilege matrix per module, managed by the Superadmin
- Sidebar menu that shows only the modules a role can access

### POS & Orders (Kasir)
- Two-column POS screen: item catalog with real-time search on the left, sticky cart on the right
- Server-side calculation of subtotal, 11% VAT (PPN), and grand total
- Real-time stock validation that rejects orders exceeding available stock
- Race-condition protection with database transactions and row-level locking (`lockForUpdate()`)
- Unique invoice numbers in the format `INV/[ROMAN_MONTH]/[YEAR]/[SEQ]`, e.g. `INV/IX/2026/001`
- Print-friendly thermal receipt layout

### Inventory (Admin Stock)
- Stock overview with status badges: *Normal*, *Low (≤ 10)*, *Out of stock*
- Stock-in entries with notes or delivery-order numbers
- Stock movement audit trail (IN / OUT) with before and after quantities, operator, and order reference

### Master Data & Reports (Superadmin)
- Items, with auto-generated, immutable SKUs (`ITM-00001`), selling prices, units of measure, and payment methods
- User and role management
- Sales report filtered by date range, with item details and prices before and after tax
- Stock position report

### Other
- Responsive layout with a mobile sidebar toggle
- Docker image ready for deployment on Render

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Auth & RBAC | Laravel Auth, Spatie Laravel-Permission |
| Frontend | Blade, Tailwind CSS 4 |
| Database | SQLite (default) or MySQL |
| Testing | PHPUnit feature tests |
| Deployment | Docker (Render) |

## Getting Started

```bash
git clone https://github.com/ilmi2809/posApp.git
cd posApp
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Open http://127.0.0.1:8000.

### Demo accounts

| Role | Username | Password |
|---|---|---|
| Superadmin | `superadmin` | `password` |
| Admin Stock | `adminstock` | `password` |
| Kasir | `kasir` | `password` |

## Tests

Feature tests cover login, transaction calculation, stock validation, invoice uniqueness, and stock-in:

```bash
php artisan test
```

## Author

**Ilmi Syahbana Hasanudin**: [GitHub](https://github.com/ilmi2809)
