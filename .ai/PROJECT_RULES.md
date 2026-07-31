# PROJECT_RULES.md

*Strict conventions that all code and migrations must follow. Violations are architectural defects.*

## Rule 1 — Financials
Never use floats for currency. The `transactions` table (and all derived columns) must use **integers (minor units)**. Financial records are immutable. Corrections are expressed as reversal entries against the original `reversal_of_id`.

## Rule 2 — Storage
All dental X-rays and attachments are stored on the **local disk**. Only metadata (paths, hashes, MIME types, etc.) is persisted in the database using SQLite **`json`** columns.

## Rule 3 — Authorization
One unified Filament panel. No separate admin/doctor panels. Access control is governed exclusively by **Spatie Laravel-Permission** and **Filament Shield**.

## Rule 4 — Database Engine
The runtime database is **SQLite** with WAL (Write-Ahead Logging) mode enforced. All migrations use standard SQL and SQLite-safe conventions. Use **`uuid`** (UUID v4) for all primary keys of domain tables to guarantee synchronization safety for future PostgreSQL compatibility. Keep **`BIGINT`** for Spatie Laravel-Permission and Filament Shield tables to avoid breaking third-party package compatibility.

## Rule 5 — Onboarding Lifecycle
Implement a **first-run check** inside `AppServiceProvider::boot()`. If the app is not activated, Filament must redirect the user to a local **Setup Wizard** screen. The wizard handles:
- License key validation against the central cloud (one-time).
- Capture of the device hardware UUID to lock the license.
- Secure storage of activation state locally on disk using NativePHP's Setting/Storage API.
After activation, all external web dependencies are cut.

## Rule 6 — Modularity
The Inventory module must be dynamically gated behind `config('app.features.inventory')`. UI routes, Filament resources, relationships, and posting logic must not load or be visible when the flag is false.
