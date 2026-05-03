# Budget Monitor

A government budget allocation, tracking, and auditing system built with Laravel 10. Features a glassmorphic UI with four switchable themes, role-based access control, hierarchical sector management, and real-time budget tracking.

## Features

- **Role-Based Access Control** — 5 roles (Super Admin, CEO, Ministry Head, Department Head, Viewer) with granular permissions via Spatie Laravel Permission
- **Hierarchical Sector Tree** — Self-referential parent/child sectors supporting unlimited depth
- **Budget Allocation** — CEO and officers allocate funds down the hierarchy with real-time balance tracking
- **Revocation System** — Revoke allocations with mandatory reason and automatic notifications
- **Glassmorphic UI** — Four themes (Blue Midnight, Slate Dusk, Forest Glass, Rose Noir) using CSS custom properties
- **Audit Logging** — Polymorphic audit trail on every write action
- **Notifications** — Database notifications for allocation/revocation events with bell icon dropdown
- **Alpine.js Stores** — Theme persistence, toast notifications, real-time allocation balance tracking
- **Admin Panel** — Sector CRUD, user management, budget cycle management, filterable audit reports with CSV export

## Requirements

- PHP 8.1+
- Composer
- Node.js 18+
- SQLite (default, zero-config)

## Setup

```bash
# Clone and install
git clone <repo-url> budget-monitor
cd budget-monitor
composer install
npm install

# Configure
cp .env.example .env
php artisan key:generate

# Set database (SQLite)
touch database/budget_monitor.sqlite
# Update .env: DB_CONNECTION=sqlite, DB_DATABASE=/full/path/to/database/budget_monitor.sqlite

# Run migrations and seed
php artisan migrate --seed

# Build assets
npm run build

# Start server
php artisan serve
```

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Super Admin | admin@budget.go.ke | password |
| CEO | ceo@budget.go.ke | password |
| Ministry Head (Agriculture) | agri@budget.go.ke | password |
| Ministry Head (Health) | health@budget.go.ke | password |
| Ministry Head (Education) | edu@budget.go.ke | password |

All accounts use password: `password`

## Testing

```bash
php artisan test
```

Test suites:
- `AllocationTest` — Store, validation, notifications, audit logs
- `RevocationTest` — Revoke own, forbidden, already-revoked
- `HierarchyAccessTest` — Cross-branch access denial
- `BalanceCalculationTest` — bcmath precision, balance calculations
- `TrackApiTest` — JSON structure, accuracy, recursion bounds
- `RoleGateTest` — Role/route authorization matrix

## Architecture

- **BudgetCalculationService** — All financial math using bcmath for decimal precision
- **HierarchyService** — Sector tree traversal, visibility scoping
- **NotificationService** — Allocation/revocation notifications
- **SectorObserver** — Automatic depth computation on create/update
- **CSS Token Architecture** — Theme files → tokens.css → app.css (zero hardcoded hex in templates)

## Tech Stack

- Laravel 10 (PHP 8.1+)
- SQLite
- Tailwind CSS
- Alpine.js
- Spatie Laravel Permission
- Vite

## Currency

All monetary values are in **KES (Kenyan Shillings)** with 2 decimal places. Master budget: KES 500,000,000.

---

## DocForge PDF Studio

This repository also includes **DocForge PDF Studio** — a browser-based HTML and JavaScript document generator for utility bills, invoices, receipts, and quotes.

### PDF Studio Features

- Simple builder for company name, logo, country, address, customer details, line items, tax, discount, and payment notes.
- Advanced editor for changing the printable document body HTML and CSS live.
- Utility bill, invoice, receipt, and quote presets.
- Client-side PDF export powered by `html2pdf.js`.
- Print-friendly A4 preview.

### Run PDF Studio locally

Open `index.html` directly in a browser, or run:

```bash
npm start
```
